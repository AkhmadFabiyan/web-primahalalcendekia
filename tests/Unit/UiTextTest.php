<?php

namespace Tests\Unit;

use App\Enums\AuditFindingStatus;
use App\Enums\DocumentStatus;
use App\Enums\TaskPriority;
use App\Support\UiText;
use PHPUnit\Framework\TestCase;

class UiTextTest extends TestCase
{
    public function test_it_turns_system_values_into_human_facing_labels(): void
    {
        $this->assertSame('Menunggu Dokumen Klien', UiText::label('WAITING_CLIENT_DOCUMENTS'));
        $this->assertSame('Sedang Diproses', UiText::label('IN_PROGRESS'));
        $this->assertSame('Diperbarui', UiText::activityDescription('This project has been updated', 'updated'));
        $this->assertSame('Project diperbarui', UiText::activity('App\\Models\\Project', 'updated'));
        $this->assertSame('Dokumen ditambahkan', UiText::activity('App\\Models\\Document', 'created'));
        $this->assertSame('Project', UiText::model('App\\Models\\Project'));
    }

    public function test_enum_storage_values_stay_unchanged_while_labels_are_human_facing(): void
    {
        $this->assertSame('UPLOADED', DocumentStatus::UPLOADED->value);
        $this->assertSame('Diunggah', DocumentStatus::UPLOADED->getLabel());
        $this->assertSame('OPEN', AuditFindingStatus::OPEN->value);
        $this->assertSame('Terbuka', AuditFindingStatus::OPEN->getLabel());
        $this->assertSame('LOW', TaskPriority::LOW->value);
        $this->assertSame('Rendah', TaskPriority::LOW->getLabel());
    }
}
