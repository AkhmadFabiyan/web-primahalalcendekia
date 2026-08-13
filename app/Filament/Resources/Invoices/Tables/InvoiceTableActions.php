<?php

namespace App\Filament\Resources\Invoices\Tables;

use App\Domain\Invoices\Services\ConfigureLeadBillingService;
use App\Domain\Invoices\Services\PublishBillingGroupService;
use App\Domain\Invoices\Services\UpdateDraftBillingGroupService;
use App\Domain\Payments\Services\ApproveTermPaymentService;
use App\Domain\Payments\Services\RecordInvoicePaymentService;
use App\Domain\Payments\Services\RecordPartnerCashbackService;
use App\Domain\Payments\Services\RejectPaymentService;
use App\Enums\ClientType;
use App\Enums\InvoiceAudience;
use App\Enums\PaymentMethod;
use App\Enums\PaymentScheme;
use App\Models\Invoice;
use App\Models\Lead;
use App\Models\Payment;
use App\Support\StatusColor;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Actions as SchemaActions;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;

class InvoiceTableActions
{
    public static function make(): array
    {
        return [self::viewBilling()];
    }

    private static function viewBilling(): Action
    {
        return Action::make('view')
            ->label('Detail & Proses')
            ->icon('heroicon-o-eye')
            ->color('primary')
            ->slideOver()
            ->modalSubmitAction(false)
            ->modalCancelActionLabel('Tutup')
            ->schema(fn (Lead $record): array => [
                Section::make('Ringkasan Penagihan')
                    ->columns(3)
                    ->schema([
                        TextEntry::make('lead_number')->label('ID Lead'),
                        TextEntry::make('client_id_display')->label('ID Klien')
                            ->state(fn (Lead $record): string => $record->display_client_id ?? 'Belum menjadi Klien'),
                        TextEntry::make('project_display')->label('Project')
                            ->state(fn (Lead $record): string => $record->project?->project_number ?? 'Belum Terbentuk'),
                        TextEntry::make('company_name')->label('Nama'),
                        TextEntry::make('client_type')->label('Jenis Klien')->badge(),
                        TextEntry::make('finance_pic_display')->label('PIC Finance/Accounting')
                            ->state(fn (Lead $record): string => InvoiceTableState::financePicName($record) ?? 'Belum ditetapkan'),
                        TextEntry::make('payment_scheme_display')->label('Skema Pembayaran')
                            ->state(fn (Lead $record): string => InvoiceTableState::paymentSchemeLabel($record)),
                        TextEntry::make('current_term_display')->label('Termin Saat Ini')
                            ->state(fn (Lead $record): string => InvoiceTableState::currentTermLabel($record))
                            ->badge(),
                        TextEntry::make('client_nominal')->label('Nominal Klien')->money('IDR'),
                        TextEntry::make('partner_nominal_display')->label('Nominal Mitra')->money('IDR')
                            ->state(fn (Lead $record): float => (float) ($record->partner_nominal ?? 0)),
                        TextEntry::make('net_nominal_display')->label('Hasil Bersih')->money('IDR')
                            ->state(fn (Lead $record): float => (float) $record->client_nominal - (float) ($record->partner_nominal ?? 0)),
                        TextEntry::make('government_invoice_display')->label('Invoice LPH / Negara')->badge()
                            ->state(fn (Lead $record): string => InvoiceTableState::governmentInvoiceColumnState($record))
                            ->url(fn (Lead $record): ?string => InvoiceTableState::governmentInvoiceProcessUrl($record))
                            ->color(fn ($state): string => StatusColor::for($state)),
                    ]),
                ...self::processSections(),
                ...self::termDetailSections(),
            ]);
    }

    private static function processSections(): array
    {
        return [
            Section::make('Penerbitan & Pengaturan Invoice')
                ->description('Atur nominal dan skema, perbarui Draft, lalu terbitkan pasangan Invoice Klien dan Invoice Mitra.')
                ->schema([
                    SchemaActions::make([
                        self::configureBilling(),
                        self::editDraftInvoice(),
                        self::publishInvoice(),
                    ])->key('invoice_management_actions')->fullWidth(),
                ]),
            Section::make('Pembayaran & Konfirmasi')
                ->description('Pilih invoice yang dibayar, lalu catat pembayaran dan unggah bukti transfer dalam formulir yang sama.')
                ->schema([
                    SchemaActions::make([
                        self::recordPayment(),
                        ...self::paymentVerificationActions(),
                    ])->key('payment_actions')->fullWidth(),
                ]),
            Section::make('Unduh Invoice')
                ->schema([
                    SchemaActions::make(self::downloadActions())->key('download_actions')->fullWidth(),
                ]),
        ];
    }

    private static function configureBilling(): Action
    {
        return Action::make('configure_billing')
            ->label('Siapkan / Atur Invoice Draft')
            ->icon('heroicon-o-calculator')
            ->color('primary')
            ->slideOver()
            ->modalHeading('Atur Nominal & Skema Pembayaran')
            ->modalDescription('Perubahan hanya diperbolehkan sebelum Invoice diterbitkan. Draft Invoice akan diselaraskan otomatis.')
            ->modalSubmitActionLabel('Simpan Pengaturan')
            ->visible(fn (Lead $record): bool => InvoiceTableState::canConfigureBilling($record))
            ->fillForm(fn (Lead $record): array => [
                'client_nominal' => $record->client_nominal,
                'partner_nominal' => $record->partner_nominal,
                'payment_scheme' => $record->payment_scheme?->value,
                'installment_count' => $record->installment_count,
            ])
            ->schema([
                Section::make('Nilai Komersial')->columns(2)->schema([
                    TextInput::make('client_nominal')->label('Nominal Klien')->numeric()->prefix('Rp')->minValue(1)->required(),
                    TextInput::make('partner_nominal')->label('Nominal Mitra')->numeric()->prefix('Rp')->minValue(1)
                        ->visible(fn (Lead $record): bool => $record->client_type === ClientType::PARTNER)
                        ->required(fn (Lead $record): bool => $record->client_type === ClientType::PARTNER),
                ]),
                Section::make('Skema Pembayaran')->columns(2)->schema([
                    Select::make('payment_scheme')->label('Skema Pembayaran')->options(PaymentScheme::class)->required()->live(),
                    TextInput::make('installment_count')->label('Jumlah Termin')->numeric()->minValue(2)->maxValue(3)
                        ->visible(fn (Get $get): bool => $get('payment_scheme') === PaymentScheme::INSTALLMENT->value)
                        ->required(fn (Get $get): bool => $get('payment_scheme') === PaymentScheme::INSTALLMENT->value),
                ]),
            ])
            ->action(fn (Lead $record, array $data) => self::run(
                'Nominal dan skema tersimpan; Invoice Draft disiapkan otomatis',
                'Pengaturan penagihan gagal',
                fn () => app(ConfigureLeadBillingService::class)->execute(
                    $record,
                    auth()->user(),
                    (float) $data['client_nominal'],
                    isset($data['partner_nominal']) ? (float) $data['partner_nominal'] : null,
                    $data['payment_scheme'],
                    (int) ($data['installment_count'] ?? 1),
                ),
            ));
    }

    private static function downloadActions(): array
    {
        $actions = [];

        foreach ([1, 2, 3] as $sequence) {
            $actions[] = Action::make("download_client_{$sequence}")
                ->label("Unduh Invoice Klien T{$sequence}")
                ->icon('heroicon-o-document-arrow-down')
                ->url(fn (Lead $record): ?string => ($invoice = InvoiceTableState::clientInvoice($record, $sequence)) ? route('invoice.print', $invoice) : null)
                ->visible(fn (Lead $record): bool => InvoiceTableState::isDownloadable(InvoiceTableState::clientInvoice($record, $sequence)))
                ->openUrlInNewTab();
        }

        foreach ([1, 2, 3] as $sequence) {
            $actions[] = Action::make("download_partner_{$sequence}")
                ->label("Unduh Invoice Mitra T{$sequence}")
                ->icon('heroicon-o-gift')
                ->url(fn (Lead $record): ?string => ($invoice = InvoiceTableState::partnerInvoice($record, $sequence)) ? route('invoice.print', $invoice) : null)
                ->visible(fn (Lead $record): bool => InvoiceTableState::isDownloadable(InvoiceTableState::partnerInvoice($record, $sequence)))
                ->openUrlInNewTab();
        }

        return $actions;
    }

    private static function editDraftInvoice(): Action
    {
        return Action::make('edit_draft_invoice')
            ->label('Atur Tenggat & Ubah Draft')
            ->icon('heroicon-o-pencil-square')
            ->slideOver()
            ->modalHeading('Atur Tenggat & Ubah Draft Invoice')
            ->modalDescription('Pilih termin lalu tentukan tenggat secara manual. Nominal tetap berasal dari konfigurasi komersial.')
            ->modalSubmitActionLabel('Simpan Draft')
            ->visible(fn (Lead $record): bool => InvoiceTableState::canManageFinance($record) && InvoiceTableState::draftTerms($record) !== [])
            ->fillForm(fn (Lead $record): array => self::draftInvoiceData($record))
            ->schema(fn (Lead $record): array => self::draftInvoiceSchema($record))
            ->action(fn (Lead $record, array $data) => self::run(
                'Invoice Draft berhasil diperbarui',
                'Invoice Draft gagal diperbarui',
                fn () => app(UpdateDraftBillingGroupService::class)->execute(
                    InvoiceTableState::clientInvoice($record, (int) $data['sequence']),
                    auth()->user(),
                    $data['due_date'],
                    $data['notes'] ?? null,
                ),
            ));
    }

    private static function publishInvoice(): Action
    {
        return Action::make('publish_invoice')
            ->label('Terbitkan Invoice')
            ->icon('heroicon-o-paper-airplane')
            ->color('info')
            ->slideOver()
            ->modalHeading('Periksa & Terbitkan Invoice')
            ->modalDescription('Nomor, nominal, dan penerima akan menjadi snapshot penagihan setelah diterbitkan dan tidak dapat diedit lagi.')
            ->modalSubmitActionLabel('Terbitkan Sekarang')
            ->requiresConfirmation()
            ->visible(fn (Lead $record): bool => InvoiceTableState::canManageFinance($record) && InvoiceTableState::draftTerms($record) !== [])
            ->fillForm(fn (Lead $record): array => self::draftInvoiceData($record))
            ->schema(fn (Lead $record): array => self::draftInvoiceSchema($record))
            ->action(fn (Lead $record, array $data) => self::run(
                'Invoice berhasil diterbitkan',
                'Invoice gagal diterbitkan',
                fn () => app(PublishBillingGroupService::class)->execute(
                    InvoiceTableState::clientInvoice($record, (int) $data['sequence']),
                    auth()->user(),
                    $data['due_date'],
                    $data['notes'] ?? '',
                ),
            ));
    }

    private static function recordPayment(): Action
    {
        return Action::make('record_payment')->label('Catat Pembayaran')->icon('heroicon-o-banknotes')
            ->slideOver()
            ->modalHeading('Catat Pembayaran')
            ->modalDescription('Pilih Invoice Klien atau Invoice Mitra. Nominal otomatis mengikuti sisa Invoice yang dipilih.')
            ->modalSubmitActionLabel('Simpan Pembayaran')
            ->visible(fn (Lead $record): bool => InvoiceTableState::canManageFinance($record) && InvoiceTableState::payableInvoices($record) !== [])
            ->fillForm(fn (Lead $record): array => self::paymentData($record))
            ->schema(fn (Lead $record): array => [
                Select::make('invoice_id')->label('Invoice yang Dibayar')->options(InvoiceTableState::payableInvoices($record))->required()->live()
                    ->afterStateUpdated(fn ($state, Set $set) => self::setPaymentSummary($record, (string) $state, $set)),
                Section::make('Ringkasan Invoice')->columns(3)->schema([
                    TextInput::make('invoice_number')->label('Nomor Invoice')->disabled()->dehydrated(false),
                    TextInput::make('invoice_audience')->label('Jenis Invoice')->disabled()->dehydrated(false),
                    TextInput::make('invoice_sequence')->label('Termin')->disabled()->dehydrated(false),
                    TextInput::make('invoice_total')->label('Total Invoice')->prefix('Rp')->disabled()->dehydrated(false),
                    TextInput::make('verified_total')->label('Terverifikasi')->prefix('Rp')->disabled()->dehydrated(false),
                    TextInput::make('remaining_amount')->label('Sisa / Nominal Pembayaran')->prefix('Rp')->disabled()->dehydrated(false),
                ]),
                ...self::paymentFields('Bukti Pembayaran', true),
            ])
            ->action(fn (Lead $record, array $data) => self::run(
                'Pembayaran berhasil dicatat',
                'Pembayaran gagal dicatat',
                fn () => self::recordSelectedInvoicePayment($record, $data),
            ));
    }

    private static function paymentVerificationActions(): array
    {
        $actions = [];

        foreach ([1, 2, 3] as $sequence) {
            $actions[] = Action::make("view_payment_proof_{$sequence}")
                ->label("Lihat Bukti Termin {$sequence}")
                ->icon('heroicon-o-photo')
                ->url(fn (Lead $record): ?string => InvoiceTableState::pendingPayment($record, $sequence)?->getFirstMediaUrl('payment-proofs') ?: null)
                ->visible(fn (Lead $record): bool => InvoiceTableState::pendingPayment($record, $sequence) !== null)
                ->openUrlInNewTab();

            $actions[] = Action::make("verify_payment_{$sequence}")
                ->label("Verifikasi Pembayaran Termin {$sequence}")
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->slideOver()
                ->modalHeading("Verifikasi Pembayaran Termin {$sequence}")
                ->modalDescription('Periksa bukti dan ringkasan pembayaran sebelum menyetujui. Status Invoice dihitung ulang oleh sistem.')
                ->modalSubmitActionLabel('Verifikasi Diterima')
                ->visible(fn (Lead $record): bool => InvoiceTableState::canVerifyPayments($record)
                    && InvoiceTableState::pendingPayment($record, $sequence) !== null)
                ->fillForm(fn (Lead $record): array => self::verificationData($record, $sequence))
                ->schema(self::verificationSchema(false))
                ->action(fn (Lead $record, array $data) => self::run(
                    "Pembayaran Termin {$sequence} berhasil diverifikasi",
                    'Verifikasi pembayaran gagal',
                    fn () => app(ApproveTermPaymentService::class)->execute(
                        InvoiceTableState::pendingPayment($record, $sequence),
                        auth()->user(),
                        $data['notes'] ?? null,
                    ),
                ));

            $actions[] = Action::make("reject_payment_{$sequence}")
                ->label("Tolak Pembayaran Termin {$sequence}")
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->slideOver()
                ->modalHeading("Tolak Pembayaran Termin {$sequence}")
                ->modalDescription('Pembayaran yang ditolak tidak dihitung sebagai nilai terverifikasi. Alasan penolakan wajib disimpan.')
                ->modalSubmitActionLabel('Tolak Pembayaran')
                ->visible(fn (Lead $record): bool => InvoiceTableState::canVerifyPayments($record)
                    && InvoiceTableState::pendingPayment($record, $sequence) !== null)
                ->fillForm(fn (Lead $record): array => self::verificationData($record, $sequence))
                ->schema(self::verificationSchema(true))
                ->action(fn (Lead $record, array $data) => self::run(
                    "Pembayaran Termin {$sequence} ditolak",
                    'Penolakan pembayaran gagal',
                    fn () => app(RejectPaymentService::class)->execute(
                        InvoiceTableState::pendingPayment($record, $sequence),
                        (string) auth()->id(),
                        $data['notes'],
                    ),
                ));
        }

        $actions[] = Action::make('view_government_payment_proof')
            ->label('Lihat Bukti Invoice Negara')
            ->icon('heroicon-o-photo')
            ->url(fn (Lead $record): ?string => InvoiceTableState::pendingGovernmentPayment($record)?->getFirstMediaUrl('payment-proofs') ?: null)
            ->visible(fn (Lead $record): bool => InvoiceTableState::pendingGovernmentPayment($record) !== null)
            ->openUrlInNewTab();

        $actions[] = Action::make('verify_government_payment')
            ->label('Verifikasi Pembayaran Invoice Negara')
            ->icon('heroicon-o-check-circle')
            ->color('success')
            ->slideOver()
            ->modalHeading('Verifikasi Pembayaran Invoice Negara')
            ->modalDescription('Setelah pembayaran diterima, Invoice Negara menjadi Lunas dan pengunggahan Sertifikat otomatis tersedia.')
            ->modalSubmitActionLabel('Verifikasi Diterima')
            ->visible(fn (Lead $record): bool => InvoiceTableState::canVerifyPayments($record)
                && InvoiceTableState::pendingGovernmentPayment($record) !== null)
            ->fillForm(fn (Lead $record): array => self::paymentVerificationData(InvoiceTableState::pendingGovernmentPayment($record)))
            ->schema(self::verificationSchema(false))
            ->action(fn (Lead $record, array $data) => self::run(
                'Pembayaran Invoice Negara berhasil diverifikasi. Sertifikat kini dapat diunggah.',
                'Verifikasi pembayaran Invoice Negara gagal',
                fn () => app(ApproveTermPaymentService::class)->execute(
                    InvoiceTableState::pendingGovernmentPayment($record),
                    auth()->user(),
                    $data['notes'] ?? null,
                ),
            ));

        $actions[] = Action::make('reject_government_payment')
            ->label('Tolak Pembayaran Invoice Negara')
            ->icon('heroicon-o-x-circle')
            ->color('danger')
            ->slideOver()
            ->modalHeading('Tolak Pembayaran Invoice Negara')
            ->modalSubmitActionLabel('Tolak Pembayaran')
            ->visible(fn (Lead $record): bool => InvoiceTableState::canVerifyPayments($record)
                && InvoiceTableState::pendingGovernmentPayment($record) !== null)
            ->fillForm(fn (Lead $record): array => self::paymentVerificationData(InvoiceTableState::pendingGovernmentPayment($record)))
            ->schema(self::verificationSchema(true))
            ->action(fn (Lead $record, array $data) => self::run(
                'Pembayaran Invoice Negara ditolak',
                'Penolakan pembayaran Invoice Negara gagal',
                fn () => app(RejectPaymentService::class)->execute(
                    InvoiceTableState::pendingGovernmentPayment($record),
                    (string) auth()->id(),
                    $data['notes'],
                ),
            ));

        return $actions;
    }

    private static function verificationSchema(bool $isRejection): array
    {
        return [
            Section::make('Ringkasan Pembayaran')->columns(3)->schema([
                TextInput::make('payment_number')->label('Nomor Pembayaran')->disabled()->dehydrated(false),
                TextInput::make('invoice_number')->label('Nomor Invoice')->disabled()->dehydrated(false),
                TextInput::make('amount')->label('Nominal')->prefix('Rp')->disabled()->dehydrated(false),
                DatePicker::make('payment_date')->label('Tanggal Pembayaran')->disabled()->dehydrated(false),
                TextInput::make('payment_method')->label('Metode')->disabled()->dehydrated(false),
                TextInput::make('reference_number')->label('Nomor Referensi')->disabled()->dehydrated(false),
            ]),
            Textarea::make('notes')
                ->label($isRejection ? 'Alasan Penolakan' : 'Catatan Verifikasi')
                ->required($isRejection)
                ->rows(4),
        ];
    }

    private static function verificationData(Lead $record, int $sequence): array
    {
        return self::paymentVerificationData(InvoiceTableState::pendingPayment($record, $sequence));
    }

    private static function paymentVerificationData(?Payment $payment): array
    {
        return [
            'payment_number' => $payment?->payment_number,
            'invoice_number' => $payment?->invoice?->invoice_number,
            'amount' => $payment?->amount,
            'payment_date' => $payment?->payment_date?->toDateString(),
            'payment_method' => $payment?->payment_method?->getLabel(),
            'reference_number' => $payment?->reference_number,
        ];
    }

    private static function termDetailSections(): array
    {
        $sections = [];

        foreach ([1, 2, 3] as $sequence) {
            $sections[] = Section::make("Termin {$sequence}")
                ->visible(fn (Lead $record): bool => $sequence <= (int) $record->installment_count)
                ->schema([
                    RepeatableEntry::make("term_{$sequence}_invoices")
                        ->label('Invoice Klien & Mitra')
                        ->state(fn (Lead $record) => collect([
                            InvoiceTableState::clientInvoice($record, $sequence),
                            InvoiceTableState::partnerInvoice($record, $sequence),
                        ])->filter()->values())
                        ->schema([
                            TextEntry::make('invoice_number')->label('Nomor Invoice'),
                            TextEntry::make('billing_group_id')->label('ID Grup Penagihan'),
                            TextEntry::make('sequence')->label('Urutan Termin'),
                            TextEntry::make('audience')->label('Jenis Invoice')->badge(),
                            TextEntry::make('financial_direction')->label('Arah Finansial')->badge(),
                            TextEntry::make('invoice_type')->label('Tipe')->badge(),
                            TextEntry::make('billing_snapshot.company_name')->label('Nama Penerima')->placeholder('-'),
                            TextEntry::make('billing_snapshot.address')->label('Alamat Penerima')->placeholder('-'),
                            TextEntry::make('billing_snapshot.pic_name')->label('PIC Penerima')->placeholder('-'),
                            TextEntry::make('billing_snapshot.pic_phone')->label('Nomor PIC Penerima')->placeholder('-'),
                            TextEntry::make('subtotal')->label('Subtotal')->money('IDR'),
                            TextEntry::make('discount_total')->label('Diskon')->money('IDR'),
                            TextEntry::make('total')->label('Total')->money('IDR'),
                            TextEntry::make('status')->label('Status Invoice')->badge()
                                ->color(fn ($state): string => StatusColor::for($state)),
                            TextEntry::make('issued_at')->label('Tanggal Dibuat')->dateTime(),
                            TextEntry::make('due_date')->label('Jatuh Tempo')->date()->placeholder('-'),
                            TextEntry::make('published_at')->label('Diterbitkan')->dateTime()->placeholder('-'),
                            TextEntry::make('paid_at')->label('Lunas')->dateTime()->placeholder('-'),
                            TextEntry::make('cancelled_at')->label('Dibatalkan')->dateTime()->placeholder('-'),
                            TextEntry::make('notes')->label('Catatan Invoice')->placeholder('-'),
                            TextEntry::make('download_pdf')->label('Dokumen Invoice')
                                ->state(fn (Invoice $record): string => InvoiceTableState::isDownloadable($record)
                                    ? 'Unduh PDF'
                                    : 'Tersedia setelah diterbitkan')
                                ->url(fn (Invoice $record): ?string => InvoiceTableState::isDownloadable($record)
                                    ? route('invoice.print', $record)
                                    : null)
                                ->openUrlInNewTab()
                                ->icon('heroicon-o-document-arrow-down'),
                            RepeatableEntry::make('payments')
                                ->label('Riwayat Pembayaran & Konfirmasi')
                                ->schema([
                                    TextEntry::make('payment_number')->label('Nomor Pembayaran'),
                                    TextEntry::make('payment_date')->label('Tanggal Transfer')->date(),
                                    TextEntry::make('amount')->label('Nominal')->money('IDR'),
                                    TextEntry::make('payment_method')->label('Metode')->badge(),
                                    TextEntry::make('reference_number')->label('Nomor Referensi')->placeholder('-'),
                                    TextEntry::make('notes')->label('Catatan Pembayaran')->placeholder('-'),
                                    TextEntry::make('status')->label('Status Konfirmasi')->badge()
                                        ->color(fn ($state): string => StatusColor::for($state)),
                                    TextEntry::make('verifier.name')->label('Diverifikasi Oleh')->placeholder('-'),
                                    TextEntry::make('verified_at')->label('Waktu Verifikasi')->dateTime()->placeholder('-'),
                                    TextEntry::make('verification_notes')->label('Catatan Verifikasi')->placeholder('-'),
                                    TextEntry::make('payment_proof')->label('Bukti Transfer')
                                        ->state(fn (Payment $record): string => $record->getFirstMediaUrl('payment-proofs')
                                            ? 'Lihat Bukti Transfer'
                                            : 'Belum diunggah')
                                        ->url(fn (Payment $record): ?string => $record->getFirstMediaUrl('payment-proofs') ?: null)
                                        ->openUrlInNewTab()
                                        ->icon('heroicon-o-photo'),
                                ])
                                ->columns(3)
                                ->columnSpanFull()
                                ->placeholder('Belum ada pembayaran.'),
                        ])
                        ->columns(4)
                        ->placeholder('Invoice termin ini belum dibentuk.'),
                ]);
        }

        return $sections;
    }

    private static function draftInvoiceSchema(Lead $record): array
    {
        return [
            Select::make('sequence')
                ->label('Termin')
                ->options(InvoiceTableState::draftTerms($record))
                ->required()
                ->live()
                ->afterStateUpdated(fn ($state, Set $set) => self::setDraftInvoiceSummary($record, (int) $state, $set)),
            Section::make('Invoice yang Dipilih')->columns(3)->schema([
                TextInput::make('invoice_number')->label('Nomor Invoice Klien')->disabled()->dehydrated(false),
                TextInput::make('client_subtotal')->label('Nominal Klien')->prefix('Rp')->disabled()->dehydrated(false),
                TextInput::make('partner_subtotal')->label('Nominal Invoice Mitra')->prefix('Rp')->disabled()->dehydrated(false)
                    ->visible(fn (Lead $record): bool => $record->client_type === ClientType::PARTNER),
            ]),
            Section::make('Penerbitan')->schema([
                DatePicker::make('due_date')->label('Tenggat Waktu')->native(false)->required()
                    ->helperText('Tanggal ini diterapkan pada pasangan Invoice Klien dan Invoice Mitra untuk termin yang dipilih.'),
                Textarea::make('notes')->label('Catatan Invoice')->rows(4),
            ]),
        ];
    }

    private static function draftInvoiceData(Lead $record): array
    {
        $sequence = (int) array_key_first(InvoiceTableState::draftTerms($record));
        $invoice = InvoiceTableState::clientInvoice($record, $sequence);

        return [
            'sequence' => $sequence,
            'invoice_number' => $invoice?->invoice_number,
            'client_subtotal' => $invoice?->subtotal,
            'partner_subtotal' => InvoiceTableState::partnerInvoice($record, $sequence)?->subtotal,
            'due_date' => $invoice?->due_date?->toDateString(),
            'notes' => $invoice?->notes,
        ];
    }

    private static function setDraftInvoiceSummary(Lead $record, int $sequence, Set $set): void
    {
        $invoice = InvoiceTableState::clientInvoice($record, $sequence);

        $set('invoice_number', $invoice?->invoice_number);
        $set('client_subtotal', $invoice?->subtotal);
        $set('partner_subtotal', InvoiceTableState::partnerInvoice($record, $sequence)?->subtotal);
        $set('due_date', $invoice?->due_date?->toDateString());
        $set('notes', $invoice?->notes);
    }

    private static function paymentData(Lead $record): array
    {
        $invoiceId = (string) array_key_first(InvoiceTableState::payableInvoices($record));
        $invoice = InvoiceTableState::payableInvoice($record, $invoiceId);

        return [
            'invoice_id' => $invoiceId,
            'invoice_number' => $invoice?->invoice_number,
            'invoice_audience' => $invoice?->audience?->getLabel(),
            'invoice_sequence' => $invoice?->sequence,
            'invoice_total' => $invoice?->total,
            'verified_total' => $invoice?->verifiedTotal() ?? 0,
            'remaining_amount' => $invoice?->remainingAmount() ?? 0,
            'payment_method' => PaymentMethod::BANK_TRANSFER->value,
            'payment_date' => now()->toDateString(),
        ];
    }

    private static function setPaymentSummary(Lead $record, string $invoiceId, Set $set): void
    {
        $invoice = InvoiceTableState::payableInvoice($record, $invoiceId);

        $set('invoice_number', $invoice?->invoice_number);
        $set('invoice_audience', $invoice?->audience?->getLabel());
        $set('invoice_sequence', $invoice?->sequence);
        $set('invoice_total', $invoice?->total);
        $set('verified_total', $invoice?->verifiedTotal() ?? 0);
        $set('remaining_amount', $invoice?->remainingAmount() ?? 0);
    }

    private static function recordSelectedInvoicePayment(Lead $record, array $data): void
    {
        $invoice = InvoiceTableState::payableInvoice($record, (string) $data['invoice_id']);

        if (! $invoice) {
            throw new \InvalidArgumentException('Invoice yang dipilih tidak tersedia untuk pembayaran.');
        }

        if ($invoice->audience === InvoiceAudience::PARTNER) {
            app(RecordPartnerCashbackService::class)->execute(
                $invoice,
                auth()->user(),
                $data['payment_date'],
                $data['payment_method'],
                $data['proof'],
                $data['reference_number'] ?? null,
                $data['notes'] ?? null,
            );

            return;
        }

        app(RecordInvoicePaymentService::class)->execute(
            $invoice,
            auth()->user(),
            $data['payment_date'],
            $data['payment_method'],
            $data['proof'],
            $data['reference_number'] ?? null,
            $data['notes'] ?? null,
        );
    }

    private static function paymentFields(string $proofLabel, bool $withNotes = false): array
    {
        return array_values(array_filter([
            Select::make('payment_method')->label('Metode')->options(PaymentMethod::class)->default(PaymentMethod::BANK_TRANSFER->value)->required(),
            DatePicker::make('payment_date')->label('Tanggal Transfer')->default(now())->required(),
            TextInput::make('reference_number')->label('Nomor Referensi'),
            $withNotes ? Textarea::make('notes')->label('Catatan') : null,
            FileUpload::make('proof')->label($proofLabel)->storeFiles(false)->required(),
        ]));
    }

    private static function run(string $success, string $failure, callable $callback): void
    {
        try {
            $callback();
            Notification::make()->title($success)->success()->send();
        } catch (\Throwable $exception) {
            Notification::make()->title($failure)->body($exception->getMessage())->danger()->send();
        }
    }
}
