<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $invoice->invoice_number }}</title>
    <style>
        body { font-family: sans-serif; font-size: 14px; color: #333; }
        .header { border-bottom: 2px solid #6D28D9; padding-bottom: 10px; margin-bottom: 20px; }
        .logo { font-size: 24px; font-weight: bold; color: #6D28D9; }
        .invoice-title { font-size: 20px; text-align: right; float: right; color: #555; }
        .details-table { width: 100%; margin-bottom: 30px; }
        .details-table td { vertical-align: top; width: 50%; }
        .billing-to { font-weight: bold; margin-bottom: 5px; }
        .items-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .items-table th, .items-table td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        .items-table th { background-color: #f9fafb; font-weight: bold; }
        .totals-table { width: 50%; float: right; border-collapse: collapse; }
        .totals-table th, .totals-table td { padding: 5px 10px; border-bottom: 1px solid #ddd; }
        .totals-table th { text-align: left; }
        .totals-table td { text-align: right; }
        .totals-table .grand-total th, .totals-table .grand-total td { font-weight: bold; font-size: 16px; border-bottom: 2px solid #6D28D9; border-top: 2px solid #6D28D9; }
        .footer { clear: both; margin-top: 50px; text-align: center; font-size: 12px; color: #777; }
    </style>
</head>
<body>

    <div class="header">
        <span class="logo">PHC SYSTEM</span>
        <span class="invoice-title">{{ $invoice->invoice_type->getLabel() }} — Invoice {{ $invoice->audience->getLabel() }}</span>
    </div>

    <table class="details-table">
        <tr>
            <td>
                <strong>Penerbit:</strong><br>
                PT Prima Halal Cendekia<br>
                Jakarta, Indonesia
            </td>
            <td>
                <strong>Ditagihkan Kepada:</strong><br>
                @if(in_array($invoice->audience, [\App\Enums\InvoiceAudience::CLIENT, \App\Enums\InvoiceAudience::PARTNER], true))
                    {{ $invoice->billing_snapshot['company_name'] ?? '-' }}<br>
                    {{ $invoice->billing_snapshot['address'] ?? '-' }}<br>
                    PIC: {{ $invoice->billing_snapshot['pic_name'] ?? '-' }} ({{ $invoice->billing_snapshot['pic_phone'] ?? '-' }})
                @elseif($invoice->audience === \App\Enums\InvoiceAudience::GOVERNMENT)
                    {{ $invoice->billing_snapshot['issuer_name'] ?? 'BPJPH' }}<br>
                    Instansi Pemerintah
                @endif
            </td>
        </tr>
    </table>

    <table class="details-table" style="margin-bottom: 20px;">
        <tr>
            <td>
                <strong>Nomor Invoice:</strong> {{ $invoice->invoice_number }}<br>
                <strong>Tanggal Terbit:</strong> {{ \App\Support\DateFormat::date($invoice->issued_at) }}<br>
                <strong>Jatuh Tempo:</strong> {{ \App\Support\DateFormat::date($invoice->due_date) }}<br>
                @if($invoice->project?->client)
                    <strong>ID Klien:</strong> {{ $invoice->project->client->business_id }}<br>
                    <strong>Project:</strong> {{ $invoice->project->project_name }}
                @else
                    <strong>ID Lead:</strong> {{ $invoice->lead?->lead_number ?? '-' }}<br>
                    <strong>Project:</strong> Belum terbentuk
                @endif
            </td>
            <td>
                <strong>Status:</strong> {{ $invoice->status->getLabel() }}
            </td>
        </tr>
    </table>

    <table class="items-table">
        <thead>
            <tr>
                <th>Deskripsi</th>
                <th style="text-align: right">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    {{ $invoice->invoice_type->getLabel() }} —
                    {{ $invoice->project?->project_name ?? $invoice->lead?->company_name ?? 'Lead' }}
                    (Termin {{ $invoice->sequence }})
                </td>
                <td style="text-align: right">Rp {{ number_format($invoice->subtotal, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <table class="totals-table">
        <tr>
            <th>Subtotal</th>
            <td>Rp {{ number_format($invoice->subtotal, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <th>Discount</th>
            <td>Rp {{ number_format($invoice->discount_total, 0, ',', '.') }}</td>
        </tr>
        <tr class="grand-total">
            <th>Total Tagihan</th>
            <td>Rp {{ number_format($invoice->total, 0, ',', '.') }}</td>
        </tr>
    </table>

    <div class="footer">
        * Dokumen ini diterbitkan secara otomatis dan sah.
    </div>

</body>
</html>
