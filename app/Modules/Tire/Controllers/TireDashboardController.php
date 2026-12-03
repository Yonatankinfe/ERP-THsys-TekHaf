<?php

declare(strict_types=1);

namespace App\Modules\Tire\Controllers;

use App\Modules\Tire\Constants\TireDashboardPermissions;
use App\Modules\Tire\Constants\TireMasterPermissions;
use App\Modules\Tire\Services\TireDashboardService;
use Bonfire\Core\AdminController;

/** Read-only management dashboard for the tire module. */
final class TireDashboardController extends AdminController
{
    protected $theme = 'Admin';

    public function index()
    {
        if (! TireDashboardPermissions::allows(auth()->user())) {
            return redirect()->to(site_url(ADMIN_AREA))->with('error', 'You do not have the correct permissions.');
        }

        helper('form');
        $data = (new TireDashboardService())->dashboard($this->request->getGet() ?? []);
        $data['canViewTires'] = auth()->user()?->can(TireMasterPermissions::VIEW) ?? false;
        $data['canViewActivity'] = auth()->user()?->can('tireactivity.view') ?? false;
        $data['dataUrl'] = url_to('tire-dashboard-data');
        $data['chartUrl'] = url_to('tire-dashboard-chart-data');
        $data['dayUrl'] = url_to('tire-dashboard-day-data');
        $data['ledgerUrl'] = url_to('tire-dashboard-ledger-data');
        $data['leadersUrl'] = url_to('tire-dashboard-leaders-data');
        $data['pageUrl'] = url_to('tire-dashboard');
        $data['tireShowBase'] = site_url(ADMIN_AREA . '/tires');

        return $this->render('App\\Modules\\Tire\\Views\\dashboard\\index', $data);
    }

    public function data()
    {
        if (! TireDashboardPermissions::allows(auth()->user())) {
            return $this->response->setStatusCode(403)->setJSON(['message' => 'You do not have the correct permissions.']);
        }

        $data = (new TireDashboardService())->dashboard($this->request->getGet() ?? []);
        $data['canViewTires'] = auth()->user()?->can(TireMasterPermissions::VIEW) ?? false;

        return $this->response
            ->setHeader('Cache-Control', 'no-store')
            ->setJSON($data);
    }

    public function day()
    {
        if (! TireDashboardPermissions::allows(auth()->user())) {
            return $this->response->setStatusCode(403)->setJSON(['message' => 'You do not have the correct permissions.']);
        }

        $date = trim((string) $this->request->getGet('date'));
        $dateValue = \DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        $dateErrors = \DateTimeImmutable::getLastErrors();
        if ($dateValue === false || $dateValue->format('Y-m-d') !== $date
            || ($dateErrors !== false && ($dateErrors['warning_count'] > 0 || $dateErrors['error_count'] > 0))) {
            return $this->response->setStatusCode(400)->setJSON(['message' => 'Choose a valid calendar date.']);
        }

        $result = (new TireDashboardService())->calendarDayDetails($date, $this->request->getGet() ?? []);

        return $this->response
            ->setHeader('Cache-Control', 'no-store')
            ->setJSON($result);
    }

    public function chart()
    {
        if (! TireDashboardPermissions::allows(auth()->user())) {
            return $this->response->setStatusCode(403)->setJSON(['message' => 'You do not have the correct permissions.']);
        }

        $chart = strtolower(trim((string) $this->request->getGet('chart')));
        if (! in_array($chart, ['service', 'monthly', 'lifecycle', 'condition', 'pipeline', 'brand', 'inspection'], true)) {
            return $this->response->setStatusCode(400)->setJSON(['message' => 'Choose a valid tire report chart.']);
        }

        $result = (new TireDashboardService())->chartData($chart, $this->request->getGet() ?? []);

        return $this->response
            ->setHeader('Cache-Control', 'no-store')
            ->setJSON($result);
    }

    public function ledger()
    {
        if (! TireDashboardPermissions::allows(auth()->user())) {
            return $this->response->setStatusCode(403)->setJSON(['message' => 'You do not have the correct permissions.']);
        }

        $result = (new TireDashboardService())->ledgerPage($this->request->getGet() ?? []);

        return $this->response
            ->setHeader('Cache-Control', 'no-store')
            ->setJSON($result);
    }

    public function leaders()
    {
        if (! TireDashboardPermissions::allows(auth()->user())) {
            return $this->response->setStatusCode(403)->setJSON(['message' => 'You do not have the correct permissions.']);
        }

        $result = (new TireDashboardService())->leaderPage($this->request->getGet() ?? []);

        return $this->response
            ->setHeader('Cache-Control', 'no-store')
            ->setJSON($result);
    }
}
