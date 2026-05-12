<?php

namespace App\Modules\Payroll\Controllers;

use App\Controllers\BaseController;
use App\Modules\Company\Models\CompanyModel;
use App\Modules\Payroll\Models\PayrollPeriodsModel;
use App\Modules\Payroll\Models\PayrollSheetsModel;

class PublicPayrollErcaController extends BaseController
{
    private function filterOutOnholdSheets(array $sheets): array
    {
        return array_values(array_filter($sheets, static function ($sheet) {
            $status = '';
            if (is_object($sheet)) {
                $status = (string) ($sheet->status ?? '');
            } elseif (is_array($sheet)) {
                $status = (string) ($sheet['status'] ?? '');
            }
            return $status !== 'Onhold';
        }));
    }

    private function filterOutZeroPensionContributions(array $sheets): array
    {
        return array_values(array_filter($sheets, static function ($sheet) {
            $pensionEmployeeAmount = 0;
            $pensionEmployerAmount = 0;
            
            if (is_object($sheet)) {
                $pensionEmployeeAmount = (float) ($sheet->pension_employee_amount ?? 0);
                $pensionEmployerAmount = (float) ($sheet->pension_employer_amount ?? 0);
            } elseif (is_array($sheet)) {
                $pensionEmployeeAmount = (float) ($sheet['pension_employee_amount'] ?? 0);
                $pensionEmployerAmount = (float) ($sheet['pension_employer_amount'] ?? 0);
            }
            
            $totalPensionContribution = $pensionEmployeeAmount + $pensionEmployerAmount;
            return $totalPensionContribution > 0;
        }));
    }

    private function renderErca(string $hashId, string $title)
    {
        $payrollPeriodsModel = model(PayrollPeriodsModel::class);
        $payrollSheetsModel = model(PayrollSheetsModel::class);
        $companyModel = model(CompanyModel::class);
        $period = $payrollPeriodsModel->findByHashId($hashId);

        if (! $period) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $selectedBranchId = (int) ($this->request->getGet('branch_id') ?? 0);
        $sheets = $payrollSheetsModel->getWithDetails($period->id, $selectedBranchId > 0 ? $selectedBranchId : null);
        $sheets = $this->filterOutOnholdSheets($sheets);
        $company = $companyModel->first();

        return view('App\\Modules\\Payroll\\Views\\Public\\erca_template', [
            'title' => $title,
            'period' => $period,
            'sheets' => $sheets,
            'selectedBranchId' => $selectedBranchId,
            'company' => $company,
        ]);
    }

    private function renderErcaDetails(string $hashId, string $title)
    {
        $payrollPeriodsModel = model(PayrollPeriodsModel::class);
        $payrollSheetsModel = model(PayrollSheetsModel::class);
        $companyModel = model(CompanyModel::class);
        $period = $payrollPeriodsModel->findByHashId($hashId);

        if (! $period) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $selectedBranchId = (int) ($this->request->getGet('branch_id') ?? 0);
        $sheets = $payrollSheetsModel->getWithDetails($period->id, $selectedBranchId > 0 ? $selectedBranchId : null);
        $sheets = $this->filterOutOnholdSheets($sheets);
        $company = $companyModel->first();

        return view('App\\Modules\\Payroll\\Views\\Public\\erca_income_tax_details', [
            'title' => $title,
            'period' => $period,
            'sheets' => $sheets,
            'selectedBranchId' => $selectedBranchId,
            'company' => $company,
        ]);
    }

    public function incomeTaxSummary(string $hashId)
    {
        return $this->renderErca($hashId, 'Income Tax Summary');
    }

    public function incomeTaxDetails(string $hashId)
    {
        return $this->renderErcaDetails($hashId, 'Income Tax Details');
    }

    public function pensionTaxSummary(string $hashId)
    {
        $payrollPeriodsModel = model(PayrollPeriodsModel::class);
        $payrollSheetsModel = model(PayrollSheetsModel::class);
        $companyModel = model(CompanyModel::class);
        $period = $payrollPeriodsModel->findByHashId($hashId);

        if (! $period) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $selectedBranchId = (int) ($this->request->getGet('branch_id') ?? 0);
        $sheets = $payrollSheetsModel->getWithDetails($period->id, $selectedBranchId > 0 ? $selectedBranchId : null);
        $sheets = $this->filterOutOnholdSheets($sheets);
        $sheets = $this->filterOutZeroPensionContributions($sheets);
        $company = $companyModel->first();

        return view('App\\Modules\\Payroll\\Views\\Public\\erca_pension_tax_summary', [
            'title' => 'Pension Tax Summary',
            'period' => $period,
            'sheets' => $sheets,
            'selectedBranchId' => $selectedBranchId,
            'company' => $company,
        ]);
    }

    public function pensionTaxDetails(string $hashId)
    {
        $payrollPeriodsModel = model(PayrollPeriodsModel::class);
        $payrollSheetsModel = model(PayrollSheetsModel::class);
        $companyModel = model(CompanyModel::class);
        $period = $payrollPeriodsModel->findByHashId($hashId);

        if (! $period) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $selectedBranchId = (int) ($this->request->getGet('branch_id') ?? 0);
        $sheets = $payrollSheetsModel->getWithDetails($period->id, $selectedBranchId > 0 ? $selectedBranchId : null);
        $sheets = $this->filterOutOnholdSheets($sheets);
        $sheets = $this->filterOutZeroPensionContributions($sheets);
        $company = $companyModel->first();

        return view('App\\Modules\\Payroll\\Views\\Public\\erca_pension_tax_details', [
            'title' => 'Pension Tax Details',
            'period' => $period,
            'sheets' => $sheets,
            'selectedBranchId' => $selectedBranchId,
            'company' => $company,
        ]);
    }
}
