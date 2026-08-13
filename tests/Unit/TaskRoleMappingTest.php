<?php

namespace Tests\Unit;

use App\Enums\TaskType;
use App\Filament\Resources\AuditFindings\AuditFindingResource;
use App\Filament\Resources\AuditSchedulings\AuditSchedulingResource;
use App\Filament\Resources\Certificates\CertificateResource;
use App\Filament\Resources\DocumentSihalals\DocumentSihalalResource;
use App\Filament\Resources\GovernmentInvoices\GovernmentInvoiceResource;
use App\Filament\Resources\Plottings\PlottingResource;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionMethod;

class TaskRoleMappingTest extends TestCase
{
    #[DataProvider('taskRoleProvider')]
    public function test_every_workflow_task_has_one_explicit_handler_role(TaskType $taskType, string $role): void
    {
        $this->assertSame($role, $taskType->getResponsibleRole());
    }

    public static function taskRoleProvider(): array
    {
        return [
            [TaskType::DOCUMENT_UPLOAD, 'Admin Perusahaan'],
            [TaskType::SIHALAL_CREDENTIAL_ENTRY, 'Admin Perusahaan'],
            [TaskType::SIHALAL_ENTRY, 'Entry'],
            [TaskType::SPV_ENTRY_REVIEW, 'SPV Entry'],
            [TaskType::AUDIT_SCHEDULING, 'Pendamping Auditor'],
            [TaskType::AUDIT_ASSISTANCE, 'Pendamping Auditor'],
            [TaskType::AUDITOR_REVIEW, 'Auditor'],
            [TaskType::GOVERNMENT_INVOICE, 'Admin Perusahaan'],
            [TaskType::CERTIFICATE_UPLOAD, 'Admin Perusahaan'],
            [TaskType::PAYMENT_FOLLOW_UP, 'Finance'],
        ];
    }

    #[DataProvider('operationalResourceProvider')]
    public function test_each_operational_resource_only_handles_its_declared_roles(string $resource): void
    {
        $taskTypesMethod = new ReflectionMethod($resource, 'taskTypes');
        $rolesMethod = new ReflectionMethod($resource, 'operationalRoles');
        $roles = $rolesMethod->invoke(null);

        foreach ($taskTypesMethod->invoke(null) as $taskType) {
            $this->assertContains(TaskType::from($taskType)->getResponsibleRole(), $roles);
        }
    }

    public static function operationalResourceProvider(): array
    {
        return [
            [DocumentSihalalResource::class],
            [PlottingResource::class],
            [AuditSchedulingResource::class],
            [AuditFindingResource::class],
            [GovernmentInvoiceResource::class],
            [CertificateResource::class],
        ];
    }
}
