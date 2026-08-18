<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Collection;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $roles = [
            'Super Admin',
            'Direktur',
            'Manager Operasional',
            'Marketing',
            'Finance',
            'Entry',
            'SPV Entry',
            'Pendamping Auditor',
            'Auditor',
            'Admin Perusahaan',
            'Klien',
        ];

        foreach ($roles as $role) {
            Role::findOrCreate($role, 'web');
        }

        foreach ($this->customPermissions() as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $baseInternal = [
            'View:Dashboard',
            'View:Notification',
            'ViewAny:Client',
            'View:Client',
            'ViewAny:Project',
            'View:Project',
            'ViewAny:Activity',
            'View:Activity',
            'Create:BugReport',
            'View:BugReport',
            'Access:OperationalDashboard',
        ];

        $operationalWorklist = [
            'ViewAny:Task',
            'View:Task',
            'Update:Task',
        ];

        $monitoring = array_merge($baseInternal, [
            'View:Reports',
            'Monitor:Operations',
            'ViewAny:Lead',
            'View:Lead',
            'ViewAny:Payment',
            'View:Payment',
            'View:FinancialData',
        ]);

        $matrix = [
            'Direktur' => $monitoring,
            'Manager Operasional' => $monitoring,
            'Marketing' => array_merge($baseInternal, [
                'ViewAny:Lead', 'View:Lead', 'Create:Lead', 'Update:Lead',
                'Manage:Leads',
            ]),
            'Finance' => array_merge($baseInternal, $operationalWorklist, [
                'ViewAny:Payment', 'View:Payment', 'Create:Payment', 'Update:Payment',
                'Manage:Invoices', 'Verify:Payments', 'View:FinancialData',
            ]),
            'Entry' => array_merge($baseInternal, $operationalWorklist, [
                'Manage:Plotting',
            ]),
            'SPV Entry' => array_merge($baseInternal, $operationalWorklist, [
                'Manage:Plotting', 'Review:Entry',
            ]),
            'Pendamping Auditor' => array_merge($baseInternal, $operationalWorklist, [
                'Manage:AuditScheduling', 'Manage:AuditFindings',
                'Manage:ProjectDocuments',
            ]),
            'Auditor' => array_merge($baseInternal, $operationalWorklist, [
                'Review:Audit',
            ]),
            'Admin Perusahaan' => array_merge($baseInternal, $operationalWorklist, [
                'Update:Client',
                'ViewAny:DocumentType', 'View:DocumentType',
                'View:FileManager', 'View:FileSystem',
                'Manage:ProjectDocuments', 'Manage:SihalalCredentials',
                'Advance:PostAudit', 'Manage:GovernmentInvoice', 'Manage:Certificates',
            ]),
            'Klien' => [
                'View:Dashboard',
                'View:Notification',
                'Access:ClientPortal',
            ],
        ];

        foreach ($matrix as $roleName => $permissions) {
            Role::findByName($roleName, 'web')->syncPermissions($this->existingPermissions($permissions));
        }

        Role::findByName('Super Admin', 'web')
            ->syncPermissions(Permission::query()->where('guard_name', 'web')->get());

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }

    /** @return array<int, string> */
    private function customPermissions(): array
    {
        return [
            'View:Dashboard',
            'View:Notification',
            'ViewAny:Client',
            'View:Client',
            'Create:Client',
            'Update:Client',
            'ViewAny:Project',
            'View:Project',
            'ViewAny:Activity',
            'View:Activity',
            'Create:BugReport',
            'View:BugReport',
            'View:Reports',
            'ViewAny:Lead',
            'View:Lead',
            'Create:Lead',
            'Update:Lead',
            'ViewAny:Payment',
            'View:Payment',
            'Create:Payment',
            'Update:Payment',
            'ViewAny:Task',
            'View:Task',
            'Update:Task',
            'ViewAny:DocumentType',
            'View:DocumentType',
            'View:FileManager',
            'View:FileSystem',
            'ViewAny:User',
            'View:User',
            'Create:User',
            'Update:User',
            'Delete:User',
            'DeleteAny:User',
            'Restore:User',
            'RestoreAny:User',
            'ForceDelete:User',
            'ForceDeleteAny:User',
            'Replicate:User',
            'Reorder:User',
            'Access:OperationalDashboard',
            'Access:ClientPortal',
            'Monitor:Operations',
            'Override:Workflow',
            'Reassign:ProjectPic',
            'Manage:Leads',
            'Manage:Invoices',
            'Verify:Payments',
            'View:FinancialData',
            'Manage:ProjectDocuments',
            'Manage:SihalalCredentials',
            'Manage:Plotting',
            'Review:Entry',
            'Manage:AuditScheduling',
            'Manage:AuditFindings',
            'Review:Audit',
            'Advance:PostAudit',
            'Manage:GovernmentInvoice',
            'Manage:Certificates',
            'Create:ClientAccount',
            'Manage:SystemPreference',
        ];
    }

    /** @param array<int, string> $permissions
     * @return Collection<int, Permission>
     */
    private function existingPermissions(array $permissions): Collection
    {
        return Permission::query()
            ->where('guard_name', 'web')
            ->whereIn('name', $permissions)
            ->get();
    }
}
