<?php

namespace App\Filament\Resources\PaymentVerifications;

use App\Domain\Invoices\Support\FinanceAuthorization;
use App\Domain\Payments\Services\ApproveTermPaymentService;
use App\Domain\Payments\Services\RejectPaymentService;
use App\Enums\InvoiceAudience;
use App\Enums\PaymentStatus;
use App\Filament\Resources\PaymentVerifications\Pages\ListPaymentVerifications;
use App\Models\Payment;
use App\Support\StatusColor;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class PaymentVerificationResource extends Resource
{
    protected static ?string $model = Payment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCheckBadge;

    protected static string|\UnitEnum|null $navigationGroup = 'Operasional';

    protected static ?string $navigationLabel = 'Verifikasi Pembayaran';

    protected static ?string $modelLabel = 'Verifikasi Pembayaran';

    protected static ?string $pluralModelLabel = 'Verifikasi Pembayaran';

    protected static ?string $slug = 'payment-verifications';

    protected static ?int $navigationSort = 3;

    /**
     * Verifikasi Payment kini merupakan aksi kontekstual pada billing schedule.
     * Route ini dipertahankan sementara untuk kompatibilitas URL lama, tetapi
     * tidak lagi menjadi menu operasional tersendiri.
     */
    protected static bool $shouldRegisterNavigation = false;

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user?->can('Verify:Payments') || $user?->can('View:FinancialData');
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function getNavigationBadge(): ?string
    {
        return auth()->check() ? (string) static::getEloquentQuery()->count() : null;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('row_number')->label('No')->rowIndex(),
                TextColumn::make('created_at')->label('Tanggal Masuk')->date()->sortable(),
                TextColumn::make('client_id')->label('ID Klien')->getStateUsing(fn (Payment $record) => $record->invoice->project?->client?->business_id ?? $record->invoice->lead?->reserved_client_id),
                TextColumn::make('project_number')->label('Nomor Project')->getStateUsing(fn (Payment $record) => $record->invoice->project?->project_number ?? 'Belum Menjadi Klien'),
                TextColumn::make('company_name')->label('Nama Usaha')->getStateUsing(fn (Payment $record) => $record->invoice->project?->client?->company_name ?? $record->invoice->lead?->company_name),
                TextColumn::make('service_type')->label('Layanan')->badge()->getStateUsing(fn (Payment $record) => $record->invoice->project?->service_type ?? $record->invoice->lead?->service_type),
                TextColumn::make('pic_role')->label('Penanggung Jawab')->default(FinanceAuthorization::assignmentRole()),
                TextColumn::make('invoice.sequence')->label('Proses')->formatStateUsing(fn ($state) => "Verifikasi Termin {$state}"),
                TextColumn::make('amount')->label('Nominal')->money('IDR'),
                TextColumn::make('payment_date')->label('Tanggal Bayar')->date(),
                TextColumn::make('status')->label('Status')->badge()->color(fn ($state): string => StatusColor::for($state)),
            ])
            ->recordActions([
                ActionGroup::make([
                    Action::make('proof')->label('Lihat Bukti')->icon('heroicon-o-photo')
                        ->url(fn (Payment $record): ?string => $record->getFirstMediaUrl('payment-proofs') ?: null)
                        ->openUrlInNewTab(),
                    Action::make('verify')->label('Verifikasi Diterima')->icon('heroicon-o-check-circle')->color('success')
                        ->visible(fn (Payment $record): bool => static::canManage($record))
                        ->form([Textarea::make('notes')->label('Catatan Verifikasi')])
                        ->action(fn (Payment $record, array $data) => static::run('Pembayaran berhasil diverifikasi', fn () => app(ApproveTermPaymentService::class)->execute($record, auth()->user(), $data['notes'] ?? null))),
                    Action::make('reject')->label('Tolak Pembayaran')->icon('heroicon-o-x-circle')->color('danger')
                        ->visible(fn (Payment $record): bool => static::canManage($record))
                        ->form([Textarea::make('notes')->label('Alasan Penolakan')->required()])
                        ->action(fn (Payment $record, array $data) => static::run('Pembayaran ditolak', fn () => app(RejectPaymentService::class)->execute($record, auth()->id(), $data['notes']))),
                ])->tooltip('Aksi Pembayaran'),
            ])
            ->bulkActions([]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['invoice.project.client', 'invoice.lead'])
            ->where('status', PaymentStatus::PENDING->value)
            ->whereHas('invoice', fn (Builder $query) => $query->whereIn('audience', [
                InvoiceAudience::CLIENT->value,
                InvoiceAudience::GOVERNMENT->value,
            ]));
    }

    private static function run(string $title, callable $callback): void
    {
        try {
            $callback();
            Notification::make()->title($title)->success()->send();
        } catch (\Throwable $exception) {
            Notification::make()->title('Proses gagal')->body($exception->getMessage())->danger()->send();
        }
    }

    private static function canManage(Payment $payment): bool
    {
        $user = auth()->user();

        return FinanceAuthorization::canManageProject($user, $payment->invoice->project, 'Verify:Payments');
    }

    public static function getPages(): array
    {
        return ['index' => ListPaymentVerifications::route('/')];
    }
}
