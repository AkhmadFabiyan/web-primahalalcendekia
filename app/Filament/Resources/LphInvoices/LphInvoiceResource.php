<?php

namespace App\Filament\Resources\LphInvoices;

use App\Domain\Projects\Actions\ClaimProjectRoleAction;
use App\Domain\Projects\Actions\SaveLphInvoiceAction;
use App\Enums\LphInstitute;
use App\Enums\ProjectStatus;
use App\Filament\Forms\Components\RupiahInput;
use App\Filament\Resources\LphInvoices\Pages\ListLphInvoices;
use App\Models\Project;
use App\Support\StatusColor;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class LphInvoiceResource extends Resource
{
    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $model = Project::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedReceiptPercent;

    protected static string|\UnitEnum|null $navigationGroup = 'Operasional';

    protected static ?string $navigationLabel = 'Invoice LPH';

    protected static ?string $slug = 'legacy-lph-invoice';

    protected static ?int $navigationSort = 8;

    public static function canAccess(): bool
    {
        return false;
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

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('row_number')->label('No')->rowIndex(),
                TextColumn::make('created_at')->label('Tanggal Masuk')->date(),
                TextColumn::make('client.business_id')->label('ID Klien')->searchable(),
                TextColumn::make('project_number')->label('Nomor Project')->searchable(),
                TextColumn::make('client.company_name')->label('Nama Usaha')->searchable(),
                TextColumn::make('service_type')->label('Layanan')->badge(),
                TextColumn::make('admin_pic')->label('Penanggung Jawab')->getStateUsing(fn (Project $record) => $record->assignments->firstWhere('assignment_role', 'Admin Perusahaan')?->user?->name ?? 'Belum ditentukan'),
                TextColumn::make('lph_invoice_number')->label('Proses / Nomor Invoice')->placeholder('Belum ada Invoice LPH'),
                TextColumn::make('lph_invoice_issuer')->label('Penerbit')->placeholder('-'),
                TextColumn::make('lph_invoice_amount')->label('Nominal')->money('IDR')->placeholder('-'),
                TextColumn::make('lph_invoice_due_date')->label('Tenggat')->date()->placeholder('-'),
                TextColumn::make('lph_invoice_status')->label('Status')->badge()
                    ->color(fn (string $state): string => StatusColor::for($state)),
            ])
            ->recordActions([
                ActionGroup::make([
                    Action::make('claim')->label('Kerjakan')->icon('heroicon-o-play')
                        ->visible(fn (Project $record): bool => (auth()->user()->can('Manage:GovernmentInvoice')
                            || auth()->user()->can('Override:Workflow')) && ! static::hasActiveAdmin($record))
                        ->action(fn (Project $record) => static::run('Project berhasil diambil', fn () => app(ClaimProjectRoleAction::class)->execute($record, auth()->user(), 'Admin Perusahaan', 'Manage:GovernmentInvoice'))),
                    Action::make('save_invoice')->label('Unggah Invoice LPH')->icon('heroicon-o-arrow-up-tray')
                        ->visible(fn (Project $record): bool => static::canMutate($record))
                        ->form([
                            Select::make('issuer')->label('Penerbit LPH')->options(array_combine(LphInstitute::values(), LphInstitute::values()))->required(),
                            TextInput::make('invoice_number')->label('Nomor Invoice')->required(),
                            RupiahInput::make('amount')->label('Nominal')->minValue(1)->required(),
                            DatePicker::make('due_date')->label('Tenggat')->required(),
                            FileUpload::make('document')->label('Dokumen Invoice')->storeFiles(false)->required(),
                        ])
                        ->action(fn (Project $record, array $data) => static::run('Invoice LPH tersimpan', fn () => app(SaveLphInvoiceAction::class)->execute(
                            $record, auth()->user(), LphInstitute::from($data['issuer']), $data['invoice_number'], (float) $data['amount'], $data['due_date'], $data['document'],
                        ))),
                    Action::make('record_payment')->label('Unggah Bukti Pembayaran')->icon('heroicon-o-banknotes')->color('success')
                        ->visible(fn (Project $record): bool => static::canMutate($record) && filled($record->lph_invoice_number))
                        ->form([
                            DatePicker::make('paid_at')->label('Tanggal Bayar')->required()->default(now()),
                            FileUpload::make('proof')->label('Bukti Pembayaran')->storeFiles(false)->required(),
                        ])
                        ->action(fn (Project $record, array $data) => static::run('Pembayaran LPH tersimpan', fn () => app(SaveLphInvoiceAction::class)->recordPayment(
                            $record, auth()->user(), $data['paid_at'], $data['proof'],
                        ))),
                ])->tooltip('Aksi Invoice LPH'),
            ])
            ->bulkActions([]);
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery()
            ->with(['client', 'assignments' => fn ($query) => $query->whereNull('ended_at')->with('user')])
            ->whereNotIn('status', [ProjectStatus::WAITING_ACTIVATION->value, ProjectStatus::CANCELLED->value]);

        $user = auth()->user();
        if ($user && ! $user->can('Monitor:Operations') && ! $user->can('Override:Workflow')) {
            $query->where(function (Builder $query) use ($user): void {
                $query->whereDoesntHave('assignments', fn (Builder $query) => $query->where('assignment_role', 'Admin Perusahaan')->whereNull('ended_at'))
                    ->orWhereHas('assignments', fn (Builder $query) => $query->where('assignment_role', 'Admin Perusahaan')->where('user_id', $user->id)->whereNull('ended_at'));
            });
        }

        return $query;
    }

    private static function hasActiveAdmin(Project $project): bool
    {
        return $project->assignments()->where('assignment_role', 'Admin Perusahaan')->whereNull('ended_at')->exists();
    }

    private static function canMutate(Project $project): bool
    {
        $user = auth()->user();

        return $user->can('Override:Workflow')
            || ($user->can('Manage:GovernmentInvoice')
                && $project->assignments()->where('assignment_role', 'Admin Perusahaan')->where('user_id', $user->id)->whereNull('ended_at')->exists());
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

    public static function getPages(): array
    {
        return ['index' => ListLphInvoices::route('/')];
    }
}
