<?php

namespace App\Config;

use Bonfire\Menus\MenuItem;

class Menus
{
    public static function sidebar()
    {
        $sidebar = service('menus');

        // HRMS Group (Parent - Collapsible)
        $hrmsGroup = new MenuItem([
            'title' => 'HRMS', // This will be the group title
            'icon' => 'fas fa-users-cog', // Group Icon
            'namedRoute' => '#', // Dummy URL for the parent (won't be used for navigation)
            'isCollapsible' => true, // Mark as collapsible
            'active' => false, // Initial Active status
        ]);
        $sidebar->menu('sidebar')->collection('main')->addItem($hrmsGroup); // Add to a collection

        // HRMS Group (Children)
        $employees = new MenuItem([
            'title' => 'Employees',
            'namedRoute' => site_url('/admin/hrms/employees'),
            'icon' => 'fas fa-user-tie',
            'parent' => $hrmsGroup->getId(), // VERY IMPORTANT: Link to the parent
            'permission' => 'hrms.employees.list',
        ]);
        $sidebar->menu('sidebar')->collection('main')->addItem($employees);


        $attendance = new MenuItem([
            'title' => 'Attendance',
            'url' => site_url('/admin/hrms/attendance'),
            'icon' => 'fas fa-calendar-check',
            'parent' => $hrmsGroup->getId(), // VERY IMPORTANT: Link to the parent
            'permission' => 'hrms.attendance.list',
        ]);
        $sidebar->menu('sidebar')->collection('main')->addItem($attendance);

        $payroll = new MenuItem([
            'title' => 'Payroll',
            'url' => site_url('/admin/hrms/payroll'),
            'icon' => 'fas fa-money-check',
            'parent' => $hrmsGroup->getId(), // VERY IMPORTANT: Link to the parent
            'permission' => 'hrms.payroll.list',
        ]);
        $sidebar->menu('sidebar')->collection('main')->addItem($payroll);

        // Dashboard (Regular Item)
        $dashboard = new MenuItem([
            'title' => 'Dashboard',
            'url' => site_url('/admin/dashboard'),
            'icon' => 'fas fa-tachometer-alt',
            'permission' => 'dashboard.view',
        ]);
        $sidebar->menu('sidebar')->collection('main')->addItem($dashboard); // Add to the same collection

        $documentsReports = new MenuItem([
            'title' => 'Documents Reports',
            'url' => site_url(ADMIN_AREA . '/reports/documents'),
            'icon' => 'fas fa-chart-column',
            'permission' => 'documents.list',
        ]);
        $sidebar->menu('sidebar')->collection('main')->addItem($documentsReports);

        return $sidebar;
    }
}