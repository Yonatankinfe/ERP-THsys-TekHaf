<?php

namespace App\Services;

use App\Modules\Company\Models\CompanyModel;
use App\Modules\Departments\Models\DepartmentsModel;
use App\Modules\Hr\Models\DocumentsModel;
use CodeIgniter\HTTP\Response;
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
     *
     * @param object $employee   Full employee record (with user_id, hire_date, etc.)
     * @param object $user       User record (first_name, etc.)
     * @param string $type       'offer_letter' or 'permanent_letter'
     * @param string|null $status Optional: current employment status (for validation)
     * @return Response
     */
    public function generate(object $employee, object $user, string $type, ?string $status = null): Response
    {
        // Validate type
        if (!in_array($type, ['offer_letter', 'permanent_letter'])) {
            throw new \InvalidArgumentException('Invalid document type.');
        }

        // Enforce active status for permanent letter
        if ($type === 'permanent_letter' && $status !== 'active') {
            return redirect()->back()->with('error', 'Employee must be active to generate permanent employment letter.');
        }

        // Load company
        $company = $this->companyModel->first();
        if (!$company) {
            return redirect()->back()->with('error', 'Company information not found.');
        }

        // Prepare data
        $data = $this->prepareData($employee, $user, $company);

        // Get document number
        $documentNumber = $this->getOrCreateDocumentNumber($employee->id, $type);

        // Generate PDF
        return $this->createPdf($data, $type, $documentNumber);
    }

    /**
     * Prepare all data needed for PDF
     */
    private function prepareData(object $employee, object $user, object $company): array
    {
        $departments = $this->departmentsModel->getDepartmentsName($employee->department_id ?? null);

        return [
            'employeeName'       => htmlspecialchars(trim(
                ($user->first_name ?? '') . ' ' .
                ($employee->father_name ?? '') . ' ' .
                ($employee->grand_father_name ?? '')
            )),
            'jobTitle'           => htmlspecialchars($employee->job_title ?? 'Employee'),
            'salary'             => number_format($employee->basic_salary ?? 0, 2),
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
            'generatedDate'      => date('Y-m-d'),
            'effectiveDate'      => !empty($employee->status_updated_at)
                ? date('Y-m-d', strtotime($employee->status_updated_at))
                : date('Y-m-d', strtotime($employee->hire_date ?? 'today')),
        ];
    }

    /**
     * Get or create document number (OF/AI/001, PL/AI/001, etc.)
     */
    private function getOrCreateDocumentNumber(int $employeeId, string $type): string
    {
        $prefixes = [
            'offer_letter'     => 'OF/AI/',
            'permanent_letter' => 'PL/AI/',
        ];
        $prefix = $prefixes[$type];

        $document = $this->documentsModel
            ->where('type_id', $employeeId)
            ->where('document_type', $type)
            ->first();

        if ($document) {
            return $document->document_number;
        }

        $last = $this->documentsModel
            ->where('document_type', $type)
            ->orderBy('id', 'DESC')
            ->first();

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

    /**
     * Generate unique hash (reuse your existing method logic or create a helper)
     */
    private function generateUniqueHashId(): string
    {
        // Replace with your actual implementation
        return bin2hex(random_bytes(16));
    }

    /**
     * Create and return the PDF response
     */
    private function createPdf(array $data, string $type, string $documentNumber): Response
    {
        $config = [
            'offer_letter' => [
                'title'    => 'Employment Offer',
                'subject'  => 'Employment Offer',
                'filename' => 'offerletter.pdf',
            ],
            'permanent_letter' => [
                'title'    => 'Permanent Employment Confirmation',
                'subject'  => 'Permanent Employment Confirmation',
                'filename' => 'permanentletter.pdf',
            ],
        ][$type];

        $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
        $pdf->SetCreator(PDF_CREATOR);
        $pdf->SetAuthor($data['companyName']);
        $pdf->SetTitle($config['title']);
        //$pdf->SetHeaderData('', 20, $data['companyName'], "{$data['companyAddress']}\n{$data['companyTelephone']} | {$data['companyEmail']}");
        $pdf->setHeaderFont([PDF_FONT_NAME_MAIN, '', 10]);
        $pdf->setFooterFont([PDF_FONT_NAME_DATA, '', 8]);
        $pdf->SetMargins(20, 30, 20);
        $pdf->SetHeaderMargin(20);
        $pdf->SetFooterMargin(10);
        $pdf->SetAutoPageBreak(true, 15);
        $pdf->AddPage();

        // Dynamic document type for bottom middle cell (matches your "LETTERFORM" example)
        $letterForm = ($type === 'offer_letter') 
            ? 'OFFER LETTER' 
            : 'PERMANENT EMPLOYMENT LETTER';

        // Get page number aliases
        $numPageAlias = $pdf->getAliasNumPage();
        $totalPagesAlias = $pdf->getAliasNbPages();

        // Custom header table (exactly 3 columns, 2 rows, matches your image)
        $headerHtml = '
        <table border="1" cellpadding="5" cellspacing="0" style="width:100%; border-collapse:collapse; border:1px solid #000000;">
            <tr>
                <!-- Column 1: Logo (replaces "TH") -->
                <td width="17%" style="text-align:center; vertical-align:middle; background-color:#f0f0f0; border:1px solid #000000; height:52px;">
                    ' . (file_exists($data['companyLogo']) 
                        ? '<img src="' . $data['companyLogo'] . '" width="58" height="48" style="margin:auto;" />' 
                        : '<strong style="font-size:28pt; color:#333;">TH</strong>') . '
                </td>
                
                <!-- Column 2: Company name -->
                <td width="53%" style="text-align:center; vertical-align:middle; border:1px solid #000000; font-size:11.5pt; font-weight:bold;">
                    Company Name:<br>
                    <span style="font-size:13pt;">' . $data['companyName'] . '</span>
                </td>
                
                <!-- Column 3: Document number + Page (top-right cell) -->
                <td width="30%" style="text-align:center; vertical-align:top; border:1px solid #000000; font-size:9.5pt; line-height:1.3;">
                    Document number: <strong>' . htmlspecialchars($documentNumber) . '</strong><br>
                    Page: Page ' . $numPageAlias . ' of ' . $totalPagesAlias . '
                </td>
            </tr>
            
            <tr>
                <!-- Column 1 bottom: TITLE -->
                <td width="17%" style="text-align:center; vertical-align:middle; background-color:#f0f0f0; border:1px solid #000000; font-size:10pt; font-weight:bold;">
                    TITLE
                </td>
                
                <!-- Column 2 bottom: LETTERFORM (dynamic) -->
                <td width="53%" style="text-align:center; vertical-align:middle; border:1px solid #000000; font-size:13.5pt; font-weight:bold;">
                    ' . $letterForm . '
                </td>
                
                <!-- Column 3 bottom: empty -->
                <td width="30%" style="border:1px solid #000000;"></td>
            </tr>
        </table>
        ';

        $pdf->writeHTML($headerHtml, true, false, true, false, '');

        // === Place Date right below the table (right-aligned, only date now) ===
        $pdf->SetY($pdf->GetY() + 6);
        $dateHtml = '<p style="text-align:right; font-size:10pt;">
            Date: <u>' . $data['generatedDate'] . '</u>
        </p>';
        $pdf->writeHTMLCell(70, 15, 135, $pdf->GetY(), $dateHtml, 0, 1, false, true, 'R');

        // === Move the rest of the content down (updated Y positions) ===
        // Greeting (was at y=80)
        $greetingHtml = "<p><strong>Dear {$data['employeeName']},</strong><br>
            <u><strong>{$data['placeOfAssignment']}</strong></u></p>";
        $pdf->writeHTMLCell(80, 20, 20, $pdf->GetY() + 12, $greetingHtml, 0, 1, false, true, 'L');

        // Subject (was at y=100)
        $subjectHtml = "<h4 style='text-align:center;'>Subject: <u>{$config['subject']}</u></h4>";
        $pdf->writeHTMLCell(170, 5, 20, $pdf->GetY() + 8, $subjectHtml, 0, 1, false, true, 'C');

        // Body
        if ($type === 'offer_letter') {
            $body = "<p>
                As per our company's advertisement for the post of <strong>{$data['jobTitle']}</strong>,
                you have been selected as the best among the competing applicants.
                We are pleased to offer you the position of <strong>{$data['jobTitle']}</strong>
                with <strong>{$data['companyName']}</strong>.
                You will be employed as a <strong>{$data['jobTitle']}</strong>,
                based at <strong>{$data['placeOfAssignment']}</strong>,
                under the company's {$data['departments']} project.
                Your basic salary will be <strong>{$data['salary']}</strong> ETB per month,
                payable in accordance with the company's standard payroll procedures.
                Kindly confirm your acceptance of this offer at your earliest convenience.
            </p>";
        } else {
            $body = "<p>
                We are pleased to confirm your permanent employment with <strong>{$data['companyName']}</strong>
                as <strong>{$data['jobTitle']}</strong>, effective from <strong>{$data['effectiveDate']}</strong>.
                Following the successful completion of your probation period, you are now a permanent employee.
                You will continue to be based at <strong>{$data['placeOfAssignment']}</strong>,
                under the company's {$data['departments']} project.
                Your basic salary remains <strong>{$data['salary']}</strong> ETB per month,
                payable in accordance with the company's standard payroll procedures.
                We look forward to your continued contributions to the company.
            </p>";
        }

        $body .= "<p>Sincerely,<br>{$data['generalManager']}<br>General Manager</p>";

        $pdf->writeHTML($body, true, false, true, false, '');

        $pdfContent = $pdf->Output('', 'S');

        return service('response')
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="' . $config['filename'] . '"')
            ->setBody($pdfContent);
    }
}
