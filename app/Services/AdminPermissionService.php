<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class AdminPermissionService
{
    public const STAFF_ROLES = [
        'front_desk' => 'Front Desk',
        'account'    => 'Account',
        'sales'      => 'Sales',
        'telecaller' => 'Telecaller',
    ];

    public const ALL_ROLES = [
        'admin'      => 'Super Admin',
        'front_desk' => 'Front Desk',
        'account'    => 'Account',
        'sales'      => 'Sales',
        'telecaller' => 'Telecaller',
    ];

    public const TABS = [
        'dashboard'                  => ['label' => 'Dashboard',             'route' => 'admin.dashboard'],
        'reports'                    => ['label' => 'Reports & Analytics',   'route' => 'admin.reports.index'],
        'doctors'                    => ['label' => 'Doctors',               'route' => 'admin.users.doctorsindex'],
        'doctor_slots'               => ['label' => 'Doctor Slots',          'route' => 'admin.doctors.slots.overview'],
        'patients'                   => ['label' => 'Patients',              'route' => 'admin.users.index'],
        'patient_documents'          => ['label' => 'Patient Documents',     'route' => 'admin.patient-documents.index'],
        'appointments'               => ['label' => 'Appointments',          'route' => 'admin.appointments.index'],
        'invoices'                   => ['label' => 'Invoices',              'route' => 'admin.invoices.index'],
        'leads'                      => ['label' => 'Leads CRM',             'route' => 'admin.leads.index'],
        'staff'                      => ['label' => 'Staff & Permissions',   'route' => 'admin.staff.index'],
        'mail_test'                  => ['label' => 'SMTP / Mail Test',      'route' => 'admin.mail-test.index'],
        'transfer_requests'          => ['label' => 'Transfer Requests',     'route' => 'admin.appointment-transfer-requests.index'],
        'specializations'            => ['label' => 'Specializations',       'route' => 'admin.specializations.index'],
        'banners'                    => ['label' => 'Hero Banners',          'route' => 'admin.banners.index'],
        'enquiries'                  => ['label' => 'Enquiries',             'route' => 'admin.enquiries.index'],
        'assessments'                => ['label' => 'Assessments',           'route' => 'admin.assessments.index'],
        'exercises'                  => ['label' => 'Exercise Library',      'route' => 'admin.exercises.index'],
        'parameters'                 => ['label' => 'Parameters',            'route' => 'admin.parameters.index'],
        'patient_plans'              => ['label' => 'Patient Plans',         'route' => 'admin.patient-plans.index'],
        'patient_plan_subscriptions' => ['label' => 'Patient Subscriptions', 'route' => 'admin.patient-plan-subscriptions.index'],
    ];

    public const ROLE_DEFAULTS = [
        'front_desk' => [
            'dashboard'         => ['view' => true, 'add' => false, 'edit' => false],
            'appointments'      => ['view' => true, 'add' => true,  'edit' => true],
            'doctor_slots'      => ['view' => true, 'add' => true,  'edit' => true],
            'patients'          => ['view' => true, 'add' => true,  'edit' => true],
            'patient_documents' => ['view' => true, 'add' => false, 'edit' => false],
            'doctors'           => ['view' => true, 'add' => false, 'edit' => false],
            'enquiries'         => ['view' => true, 'add' => false, 'edit' => true],
            'leads'             => ['view' => true, 'add' => true,  'edit' => true],
        ],
        'account' => [
            'dashboard'                  => ['view' => true, 'add' => false, 'edit' => false],
            'reports'                    => ['view' => true, 'add' => false, 'edit' => false],
            'invoices'                   => ['view' => true, 'add' => true,  'edit' => true],
            'appointments'               => ['view' => true, 'add' => false, 'edit' => false],
            'doctors'                    => ['view' => true, 'add' => false, 'edit' => true],
            'patient_plan_subscriptions' => ['view' => true, 'add' => false, 'edit' => false],
        ],
        'sales' => [
            'leads'     => ['view' => true, 'add' => true, 'edit' => true],
            'enquiries' => ['view' => true, 'add' => false, 'edit' => true],
        ],
        'telecaller' => [
            'leads'        => ['view' => true, 'add' => true, 'edit' => true],
            'appointments' => ['view' => true, 'add' => true, 'edit' => true],
            'enquiries'    => ['view' => true, 'add' => false, 'edit' => true],
        ],
    ];

    public static function ensureColumnExists(): void
    {
        LeadService::ensureTablesExist();

        if (!Schema::hasColumn('users', 'permissions')) {
            Schema::table('users', function ($table) {
                $table->longText('permissions')->nullable()->after('assigned_hospital');
            });
        }
    }

    public static function sanitizePermissions(?array $input): array
    {
        $clean = [];
        if (!is_array($input)) {
            return $clean;
        }

        foreach (array_keys(self::TABS) as $tabKey) {
            $tabInput = $input[$tabKey] ?? [];
            $add  = !empty($tabInput['add']);
            $edit = !empty($tabInput['edit']);
            $view = !empty($tabInput['view']) || $add || $edit;

            if ($view || $add || $edit) {
                $clean[$tabKey] = [
                    'view' => $view,
                    'add'  => $add,
                    'edit' => $edit,
                ];
            }
        }

        return $clean;
    }

    public static function firstAllowedUrl(User $user): string
    {
        if ($user->role === 'admin') {
            return route('admin.dashboard');
        }

        foreach (self::TABS as $tabKey => $meta) {
            if ($user->hasTabPermission($tabKey, 'view')) {
                return route($meta['route']);
            }
        }

        if ($user->role === 'sales') {
            return route('sales.dashboard');
        }

        if ($user->role === 'telecaller') {
            return route('telecaller.dashboard');
        }

        return route('admin.dashboard');
    }

    /**
     * Resolve an admin request to [tabKey, action] or null if utility route.
     */
    public static function resolveRouteTabAndAction(Request $request): ?array
    {
        $route = $request->route();
        $name  = $route ? (string) $route->getName() : '';

        if ($name === '' || !str_starts_with($name, 'admin.')) {
            return null;
        }

        // Utility routes allowed for all authenticated admin-panel staff
        if (in_array($name, ['admin.logout', 'admin.clear.cache', 'admin.pincode.lookup'], true)) {
            return null;
        }

        $tabKey = self::mapRouteNameToTab($name, $request);
        if ($tabKey === null) {
            return null;
        }

        $method = strtoupper($request->method());
        if (in_array($method, ['GET', 'HEAD'], true)) {
            if (str_ends_with($name, '.create')) {
                return [$tabKey, 'add'];
            }
            if (str_ends_with($name, '.edit')) {
                return [$tabKey, 'edit'];
            }
            return [$tabKey, 'view'];
        }

        if ($method === 'POST') {
            if (
                str_ends_with($name, '.store')
                || str_ends_with($name, '.storeSingle')
                || str_contains($name, '.bulk-generate')
                || str_contains($name, '.import')
            ) {
                return [$tabKey, 'add'];
            }
            return [$tabKey, 'edit'];
        }

        // PUT, PATCH, DELETE
        return [$tabKey, 'edit'];
    }

    private static function mapRouteNameToTab(string $name, Request $request): ?string
    {
        return match (true) {
            $name === 'admin.dashboard'                                   => 'dashboard',
            str_starts_with($name, 'admin.reports.')                      => 'reports',
            str_starts_with($name, 'admin.doctors.slots')
                || $name === 'admin.doctor.slots'                         => 'doctor_slots',
            str_starts_with($name, 'admin.doctors.')
                || $name === 'admin.users.doctorsindex'
                || str_starts_with($name, 'admin.fees.')                  => 'doctors',
            $name === 'admin.appointments.create'
                || str_starts_with($name, 'admin.appointments.')          => 'appointments',
            str_starts_with($name, 'admin.users.')                        => 'patients',
            str_starts_with($name, 'admin.patient-documents.')            => 'patient_documents',
            str_starts_with($name, 'admin.invoices.')                     => 'invoices',
            str_starts_with($name, 'admin.leads.')                        => 'leads',
            str_starts_with($name, 'admin.staff.')                        => 'staff',
            str_starts_with($name, 'admin.mail-test.')                    => 'mail_test',
            str_starts_with($name, 'admin.appointment-transfer-requests.') => 'transfer_requests',
            str_starts_with($name, 'admin.specializations.')              => 'specializations',
            str_starts_with($name, 'admin.banners.')                      => 'banners',
            str_starts_with($name, 'admin.enquiries.')                    => 'enquiries',
            str_starts_with($name, 'admin.assessments.')                  => 'assessments',
            str_starts_with($name, 'admin.exercises.')                    => 'exercises',
            str_starts_with($name, 'admin.parameters.')                   => 'parameters',
            str_starts_with($name, 'admin.patient-plans.')                => 'patient_plans',
            str_starts_with($name, 'admin.patient-plan-subscriptions.')   => 'patient_plan_subscriptions',
            str_starts_with($name, 'admin.notifications.')                => 'dashboard',
            $name === 'admin.run.migrations'                              => 'staff',
            default                                                       => null,
        };
    }
}
