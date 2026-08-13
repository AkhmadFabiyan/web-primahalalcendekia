<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum TaskType: string implements HasLabel
{
    case DOCUMENT_UPLOAD = 'DOCUMENT_UPLOAD';
    case SIHALAL_CREDENTIAL_ENTRY = 'SIHALAL_CREDENTIAL_ENTRY';
    case SIHALAL_ENTRY = 'SIHALAL_ENTRY';
    case SPV_ENTRY_REVIEW = 'SPV_ENTRY_REVIEW';
    case AUDIT_SCHEDULING = 'AUDIT_SCHEDULING';
    case AUDIT_ASSISTANCE = 'AUDIT_ASSISTANCE';
    case AUDITOR_REVIEW = 'AUDITOR_REVIEW';
    case GOVERNMENT_INVOICE = 'GOVERNMENT_INVOICE';
    case CERTIFICATE_UPLOAD = 'CERTIFICATE_UPLOAD';
    case PAYMENT_FOLLOW_UP = 'PAYMENT_FOLLOW_UP';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::DOCUMENT_UPLOAD => 'Lengkapi Dokumen & Akun SIHALAL',
            self::SIHALAL_CREDENTIAL_ENTRY => 'Isi Akun SIHALAL',
            self::SIHALAL_ENTRY => 'Entry SIHALAL',
            self::SPV_ENTRY_REVIEW => 'Pemeriksaan Entry',
            self::AUDIT_SCHEDULING => 'Atur Jadwal Audit',
            self::AUDIT_ASSISTANCE => 'Pendampingan Audit',
            self::AUDITOR_REVIEW => 'Pemeriksaan Auditor',
            self::GOVERNMENT_INVOICE => 'Invoice LPH / Negara',
            self::CERTIFICATE_UPLOAD => 'Unggah Sertifikat',
            self::PAYMENT_FOLLOW_UP => 'Tindak Lanjut Pembayaran',
        };
    }

    public function getResponsibleRole(): string
    {
        return match ($this) {
            self::DOCUMENT_UPLOAD,
            self::SIHALAL_CREDENTIAL_ENTRY,
            self::GOVERNMENT_INVOICE,
            self::CERTIFICATE_UPLOAD => 'Admin Perusahaan',
            self::SIHALAL_ENTRY => 'Entry',
            self::SPV_ENTRY_REVIEW => 'SPV Entry',
            self::AUDIT_SCHEDULING,
            self::AUDIT_ASSISTANCE => 'Pendamping Auditor',
            self::AUDITOR_REVIEW => 'Auditor',
            self::PAYMENT_FOLLOW_UP => 'Finance',
        };
    }

    public function getResponsiblePermission(): string
    {
        return match ($this) {
            self::DOCUMENT_UPLOAD => 'Manage:ProjectDocuments',
            self::SIHALAL_CREDENTIAL_ENTRY => 'Manage:SihalalCredentials',
            self::SIHALAL_ENTRY => 'Manage:Plotting',
            self::SPV_ENTRY_REVIEW => 'Review:Entry',
            self::AUDIT_SCHEDULING => 'Manage:AuditScheduling',
            self::AUDIT_ASSISTANCE => 'Manage:AuditFindings',
            self::AUDITOR_REVIEW => 'Review:Audit',
            self::GOVERNMENT_INVOICE => 'Manage:GovernmentInvoice',
            self::CERTIFICATE_UPLOAD => 'Manage:Certificates',
            self::PAYMENT_FOLLOW_UP => 'Manage:Invoices',
        };
    }
}
