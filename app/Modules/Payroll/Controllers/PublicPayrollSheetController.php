<?php

namespace App\Modules\Payroll\Controllers;

use App\Controllers\BaseController;
use App\Modules\Branches\Models\BranchesModel;
use App\Modules\Payroll\Models\PayrollPeriodsModel;
use App\Modules\Payroll\Models\PayrollSheetsModel;

class PublicPayrollSheetController extends BaseController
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

    public function show(string $hashId)
    {
        $payrollPeriodsModel = model(PayrollPeriodsModel::class);
        $payrollSheetsModel  = model(PayrollSheetsModel::class);
        $period = $payrollPeriodsModel->findByHashId($hashId);

        if (! $period) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $selectedBranchId = (int) ($this->request->getGet('branch_id') ?? 0);
        $sheets = $payrollSheetsModel->getWithDetails($period->id, $selectedBranchId > 0 ? $selectedBranchId : null);
        $sheets = $this->filterOutOnholdSheets($sheets);

        $branchesModel = model(BranchesModel::class);
        $branches = $branchesModel->getBranchesForDropdown();
        $branchNameById = [];
        foreach (($branches ?? []) as $branch) {
            if (is_object($branch) && isset($branch->id)) {
                $branchNameById[(int) $branch->id] = (string) ($branch->branch_name ?? '');
            } elseif (is_array($branch) && isset($branch['id'])) {
                $branchNameById[(int) $branch['id']] = (string) ($branch['branch_name'] ?? '');
            }
        }

        return view('App\\Modules\\Payroll\\Views\\Public\\payroll_sheet_view', [
            'period' => $period,
            'sheets' => $sheets,
            'branchNameById' => $branchNameById,
            'branches' => $branches,
            'selectedBranchId' => $selectedBranchId,
        ]);
    }
}
