<?php

namespace App\Services;

use App\Modules\Company\Models\CompanyModel;
use App\Modules\Departments\Models\DepartmentsModel;
use App\Modules\Hr\Models\DocumentsModel;
use CodeIgniter\HTTP\Response;
use DateTime;
use Andegna\DateTime as EthiopianDateTime;   // ← Andegna Ethiopian Calendar
use TCPDF;

class EmployeePdfService
{
    protected CompanyModel $companyModel;
    protected DepartmentsModel $departmentsModel;
    protected DocumentsModel $documentsModel;

    public function __construct()
    {
        $this->companyModel = new CompanyModel();
        $this->departmentsModel = new DepartmentsModel();
        $this->documentsModel = new DocumentsModel();
    }

    /**
     * Generate PDF for offer letter or permanent employment letter
     */
    public function generate(object $employee, object $user, string $type, ?string $status = null): Response
    {
        if (!in_array($type, ['offer_letter', 'permanent_letter'])) {
            throw new \InvalidArgumentException('Invalid document type.');
        }

        if ($type === 'permanent_letter' && $status !== 'active') {
            return redirect()->back()->with('error', 'Employee must be active to generate permanent employment letter.');
        }

        $company = $this->companyModel->first();
        if (!$company) {
            return redirect()->back()->with('error', 'Company information not found.');
        }

        $data = $this->prepareData($employee, $user, $company);
        $documentNumber = $this->getOrCreateDocumentNumber($employee->id, $type);

        return $this->createPdf($data, $type, $documentNumber);
    }

    private function prepareData(object $employee, object $user, object $company): array
    {
        $departments = $this->departmentsModel->getDepartmentsName($employee->department_id ?? null);

        // ====================== ETHIOPIAN DATE CONVERSION (Andegna) ======================
        $gregorianNow = new DateTime();
        $ethiopianNow = new EthiopianDateTime($gregorianNow);
        $generatedDateEth = $ethiopianNow->format('F j ቀን Y ዓ.ም');

        $effectiveGregorian = !empty($employee->status_updated_at)
            ? new DateTime($employee->status_updated_at)
            : new DateTime($employee->hire_date ?? 'now');

        $ethiopianEffective = new EthiopianDateTime($effectiveGregorian);
        $effectiveDateEth = $ethiopianEffective->format('F j ቀን Y ዓ.ም');
        // ============================================================================

        return [
            'employeeName'       => htmlspecialchars(trim(
                ($user->first_name ?? '') . ' ' .
                ($employee->father_name ?? '') . ' ' .
                ($employee->grand_father_name ?? '')
            )),
            'jobTitle'           => htmlspecialchars($employee->job_title ?? 'Employee'),
            'salary'             => number_format($employee->basic_salary ?? 0, 2),
            'salaryInWords'      => $this->numberToWords($employee->basic_salary ?? 0),
            'placeOfAssignment'  => htmlspecialchars($employee->place_of_assignment ?? 'Not Specified'),
            'departments'        => $departments,
            'companyName'        => htmlspecialchars($company->company_name ?? 'Company Name'),
            'companyAddress'     => htmlspecialchars(trim(
                ($company->address ?? '') . ', ' .
                ($company->city ?? '') . ', ' .
                ($company->region ?? '') . ', ' .
                ($company->country ?? '')
            )),
            'companyTelephone'   => '+251 ' . htmlspecialchars($company->telephone_number ?? 'Not Provided'),
            'companyEmail'       => htmlspecialchars($company->email ?? 'Not Provided'),
            'generalManager'     => htmlspecialchars($company->general_manager_name ?? 'General Manager'),
            'companyLogo'        => FCPATH . 'assets/img/companyLogo.png',
            'generatedDate'      => $generatedDateEth,      // ← Now Ethiopian
            'effectiveDate'      => $effectiveDateEth,      // ← Now Ethiopian
        ];
    }

    /**
     * Convert number to English words (you can replace with Amharic version later)
     */
    private function numberToWords(float $number): string
    {
        $number = abs($number);
        $intPart = (int) floor($number);
        $decPart = round(($number - $intPart) * 100);

        $intWords = $this->integerToWords($intPart);

        if ($decPart > 0) {
            $decWords = $this->integerToWords($decPart);
            return ucfirst($intWords . ' Birr and ' . $decWords . ' Cents');
        }

        return ucfirst($intWords . ' Birr');
    }

    private function integerToWords(int $number): string
    {
        $dictionary = [
            0 => 'zero', 1 => 'one', 2 => 'two', 3 => 'three', 4 => 'four', 5 => 'five',
            6 => 'six', 7 => 'seven', 8 => 'eight', 9 => 'nine', 10 => 'ten',
            11 => 'eleven', 12 => 'twelve', 13 => 'thirteen', 14 => 'fourteen',
            15 => 'fifteen', 16 => 'sixteen', 17 => 'seventeen', 18 => 'eighteen',
            19 => 'nineteen', 20 => 'twenty', 30 => 'thirty', 40 => 'forty',
            50 => 'fifty', 60 => 'sixty', 70 => 'seventy', 80 => 'eighty', 90 => 'ninety',
            100 => 'hundred', 1000 => 'thousand', 1000000 => 'million'
        ];

        if ($number < 20) return $dictionary[$number];
        if ($number < 100) {
            $tens = $dictionary[10 * floor($number / 10)];
            $remainder = $number % 10;
            return $tens . ($remainder ? '-' . $dictionary[$remainder] : '');
        }
        if ($number < 1000) {
            $hundreds = $dictionary[floor($number / 100)] . ' hundred';
            $remainder = $number % 100;
            return $hundreds . ($remainder ? ' ' . $this->integerToWords($remainder) : '');
        }
        if ($number < 1000000) {
            $thousands = $this->integerToWords(floor($number / 1000)) . ' thousand';
            $remainder = $number % 1000;
            return $thousands . ($remainder ? ' ' . $this->integerToWords($remainder) : '');
        }
        return 'zero';
    }

    private function getOrCreateDocumentNumber(int $employeeId, string $type): string
    {
        $prefixes = [
            'offer_letter'     => 'TH/GM/',
            'permanent_letter' => 'TH/GM/',
        ];
        $prefix = $prefixes[$type];

        $document = $this->documentsModel
            ->where('type_id', $employeeId)
            ->where('document_type', $type)
            ->first();

        if ($document) {
            return $document->document_number;
        }

        $nextNumber = random_int(10000, 99999);
        $documentNumber = $prefix . sprintf("%03d", $nextNumber);

        $this->documentsModel->insert([
            'document_number'  => $documentNumber,
            'document_type'    => $type,
            'employee_id'      => $employeeId,
            'hash_id'          => $this->generateUniqueHashId(),
            'generated_date'   => date('Y-m-d'),
        ]);

        return $documentNumber;
    }

    private function generateUniqueHashId(): string
    {
        return bin2hex(random_bytes(16));
    }

    /**
     * Create PDF with Amharic support + Ethiopian dates
     */
    private function createPdf(array $data, string $type, string $documentNumber): Response
    {
        $config = [
            'offer_letter' => [
                'title'      => 'Employment Offer',
                'subject'    => 'ጉዳዩ፡ ድርጅታችን የተቀበለዎ መሆኑን ስለማሳወቅ',
                'letterForm' => 'የስራ ቅጥር ደብዳቤ',
                'filename'   => 'offerletter.pdf',
            ],
            'permanent_letter' => [
                'title'      => 'Permanent Employment Letter',
                'subject'    => 'ጉዳዩ፡ የሙከራ ቅጥር ደብዳቤ ስለመስጠት',
                'letterForm' => 'የሙከራ ቅጥር ደብዳቤ',
                'filename'   => 'permanentletter.pdf',
            ],
        ][$type];

        $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
        $pdf->SetCreator(PDF_CREATOR);
        $pdf->SetAuthor($data['companyName']);
        $pdf->SetTitle($config['title']);
        $pdf->setHeaderFont([PDF_FONT_NAME_MAIN, '', 10]);
        $pdf->setFooterFont([PDF_FONT_NAME_DATA, '', 8]);
        $pdf->SetMargins(20, 30, 20);
        $pdf->SetHeaderMargin(20);
        $pdf->SetFooterMargin(10);
        $pdf->SetAutoPageBreak(true, 15);
        $pdf->AddPage();

        $pdf->SetFont('freeserif', '', 12);   // Amharic support

        // Header
        $headerHtml = '
        <table border="1" cellpadding="5" cellspacing="0" style="width:100%; border-collapse:collapse; border:1px solid #000000;">
            <tr>
                <td width="17%" style="text-align:center; vertical-align:middle; background-color:#f0f0f0; border:1px solid #000000; height:52px;">
                    ' . (file_exists($data['companyLogo']) 
                        ? '<img src="' . $data['companyLogo'] . '" width="58" height="48" style="margin:auto;" />' 
                        : '<strong style="font-size:28pt; color:#333;">TH</strong>') . '
                </td>
                <td width="53%" style="text-align:center; vertical-align:middle; border:1px solid #000000; font-size:11.5pt; font-weight:bold;">
                    Company Name:<br>
                    <span style="font-size:13pt;">' . $data['companyName'] . '</span>
                </td>
                <td width="30%" style="border:1px solid #000000; font-size:9.5pt; line-height:1.3;">
                    Document number: <br/><strong>' . htmlspecialchars($documentNumber) . '</strong><hr/>
                    Page: Page ' . $pdf->getAliasNumPage() . ' of ' . $pdf->getAliasNbPages() . '
                </td>
            </tr>
            <tr>
                <td width="17%" style="text-align:center; vertical-align:middle; background-color:#f0f0f0; border:1px solid #000000; font-size:10pt; font-weight:bold;">
                    TITLE
                </td>
                <td width="53%" style="text-align:center; vertical-align:middle; border:1px solid #000000; font-size:13.5pt; font-weight:bold;">
                    ' . $config['letterForm'] . '
                </td>
                <td width="30%" style="border:1px solid #000000;"></td>
            </tr>
        </table>';

        $pdf->writeHTML($headerHtml, true, false, true, false, '');

        // Date & Number
        $dateHtml = '<p style="text-align:right; font-size:10pt;">
            ቀን: <u>' . $data['generatedDate'] . '</u><br/>
            ቁጥር: <u>' . htmlspecialchars($documentNumber) . '</u>
        </p>';
        $pdf->writeHTMLCell(70, 15, 135, $pdf->GetY(), $dateHtml, 0, 1, false, true, 'R');

        // Greeting
        $greetingHtml = "<p>ለ አቶ {$data['employeeName']}<br>
            <u><strong>{$data['placeOfAssignment']}</strong></u></p>";
        $pdf->writeHTMLCell(80, 20, 20, $pdf->GetY() + 12, $greetingHtml, 0, 1, false, true, 'L');

        // Subject
        $subjectHtml = "<u>{$config['subject']}</u>";
        $pdf->writeHTMLCell(170, 5, 20, $pdf->GetY() + 8, $subjectHtml, 0, 1, false, true, 'C');

        // ====================== BODY (separate for each type) ======================
        if ($type === 'permanent_letter') {
            $body = "<p style=\"text-align: justify; line-height: 1.6;\">
                ጉዳዩ፡ የሙከራ ቅጥር ደብዳቤ ስለመስጠት<br><br>
                ድርጅታችን {$data['companyName']} በ {$data['jobTitle']} የስራ መደብ ባወጣው ማስታወቂያ መሰረት ከተወዳደሩ አመልካቾች መካከል የተሻሉ ሆነው በመገኘትዎ ኧርስዎ ተመርጠዋል፡፡ 
                <br><br>
                በመሆኑም ከ <strong>{$data['effectiveDate']}</strong> ጀምሮ በ {$data['jobTitle']} የስራ መደብ ተቀጥረው በወር ያልተጣራ ደመወዝ ብር <strong>{$data['salary']}</strong> 
                ({$data['salaryInWords']}) እየተከፈለዎት ለ 60 (ስልሳ) የስራ ቀናት በሙከራ የቅጥር ጊዜ እንዲሰሩ የተወሰነ ሲሆን የሙከራ ጊዜዎን ሲያጠናቅቁ የስራ አፈጻጸምዎ ተገምግሞ አጥጋቢ ሆኖ ከተገኘ 
                የቋሚ ቅጥር ደብዳቤ የሚሰጥዎት መሆኑን እየገለጽን የፋይናንስ መምሪያም በየወሩ ደመወዝዎትን በተገቢው ሁኔታ እንዲከፍል የዚህ ደብዳቤ ግልባጭ እንዲደርሰው የተደረገ መሆኑን እናሳውቃለን።
            </p>";
        } else {
            // Offer letter (clean version)
            $body = "<p style=\"text-align: justify; line-height: 1.6;\">
                ድርጅታችን {$data['companyName']} በ {$data['jobTitle']} የስራ መደብ ባወጣው ማስታወቂያ መሰረት ከተወዳደሩ አመልካቾች መካከል የተሻሉ ሆነው በመገኘትዎ ኧርስዎ ተመርጠዋል፡፡ 
                <br><br>
                በመሆኑም ከ <strong>{$data['effectiveDate']}</strong> ጀምሮ በ {$data['jobTitle']} የስራ መደብ ተቀጥረው በወር ያልተጣራ ደመወዝ ብር <strong>{$data['salary']}</strong> 
                ({$data['salaryInWords']}) እየተከፈለዎት ለሙከራ ጊዜ እንዲሰሩ በታላቅ ደስታ እንገልጻለን።
            </p>";
        }

        // Signature + Copy list (common for both)
        $body .= '<p style="text-align: right; margin-top: 40px;">
            ከሰላምታ ጋር<br/><br/><br/><br>
            የሰው ሀይል አስተዳደር ስራ አስኪያጅ
        </p>';

        $body .= '<p style="text-align: left; margin-top: 30px;">
            ግልባጭ :<br style="padding:5px 0;">
            - ለ ፋይናንስ መምሪያ <br/>
            - ለ አይሲቲ ፕሮጀክት<br/>
            - ለ ትራንስፖርት መምሪያ<br/>
            - ለ ግዥና ንብረት አስተዳደር መምሪያ<br/>
            - ለ ግል ማህደር
        </p>';

        $pdf->writeHTML($body, true, false, true, false, '');

        $pdfContent = $pdf->Output('', 'S');

        return service('response')
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="' . $config['filename'] . '"')
            ->setBody($pdfContent);
    }
}