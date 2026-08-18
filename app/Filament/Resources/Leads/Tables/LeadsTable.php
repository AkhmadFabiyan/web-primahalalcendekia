<?php

namespace App\Filament\Resources\Leads\Tables;

use App\Domain\Leads\Actions\CancelLeadAction;
use App\Enums\ClientType;
use App\Enums\InvoiceStatus;
use App\Enums\LeadStatus;
use App\Filament\Resources\Leads\Schemas\LeadForm;
use App\Models\Lead;
use App\Support\DateFormat;
use App\Support\StatusColor;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Js;

class LeadsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('row_number')
                    ->label('No.')
                    ->rowIndex(),
                TextColumn::make('created_at')
                    ->label('Tanggal Masuk')
                    ->formatStateUsing(fn ($state): ?string => DateFormat::date($state))
                    ->sortable(),
                TextColumn::make('client.business_id')
                    ->label('ID Klien')
                    ->getStateUsing(fn (Lead $record): ?string => $record->display_client_id)
                    ->searchable()
                    ->sortable()
                    ->placeholder('Belum menjadi Klien'),
                TextColumn::make('company_name')
                    ->label('Nama Perusahaan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('service_type')
                    ->label('Layanan')
                    ->badge()
                    ->sortable(),
                TextColumn::make('client_type')
                    ->label('Tipe Klien')
                    ->badge()
                    ->sortable(),
                TextColumn::make('marketing.name')
                    ->label('Tim Marketing')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('form_status')
                    ->label('Formulir Pendaftaran')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'SUBMITTED' => 'Sudah lengkap',
                        default => 'Belum lengkap',
                    })
                    ->color(fn ($state): string => StatusColor::for($state))
                    ->sortable(),
                TextColumn::make('client_nominal')
                    ->label('Nominal Klien')
                    ->money('IDR')
                    ->sortable(),
                TextColumn::make('activationInvoice.status')
                    ->label('Invoice Aktivasi')
                    ->badge()
                    ->placeholder('Draf — belum disiapkan tim Keuangan')
                    ->color(fn ($state): string => StatusColor::for($state ?? 'DRAFT'))
                    ->url(fn (Lead $record): ?string => $record->activationInvoice
                        && in_array($record->activationInvoice->status, [InvoiceStatus::PUBLISHED, InvoiceStatus::PARTIAL, InvoiceStatus::PAID], true)
                            ? route('invoice.print', $record->activationInvoice)
                            : null)
                    ->openUrlInNewTab()
                    ->sortable(),
                TextColumn::make('activationInvoice.paid_at')
                    ->label('Tanggal Pembayaran')
                    ->formatStateUsing(fn ($state): ?string => DateFormat::date($state))
                    ->placeholder('—')
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status Lead')
                    ->badge()
                    ->color(fn ($state): string => StatusColor::for($state))
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(LeadStatus::class),
                SelectFilter::make('marketing_id')
                    ->label('Tim Marketing')
                    ->relationship('marketing', 'name', fn ($query) => $query->whereHas('roles', fn ($roleQuery) => $roleQuery->where('name', 'Marketing'))),
                SelectFilter::make('client_type')
                    ->label('Tipe Klien')
                    ->options(ClientType::class),
                Filter::make('created_at')
                    ->label('Tanggal Dibuat')
                    ->form([
                        DatePicker::make('created_from')->label('Dari Tanggal'),
                        DatePicker::make('created_until')->label('Sampai Tanggal'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['created_from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                            )
                            ->when(
                                $data['created_until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                            );
                    }),
            ])
            ->recordActions([
                ActionGroup::make([
                    Action::make('copy_form_link')
                        ->label('Salin Tautan Formulir')
                        ->icon('heroicon-o-clipboard-document-list')
                        ->color('info')
                        ->visible(fn (Lead $record) => ! empty($record->form_token))
                        ->alpineClickHandler(function (Lead $record): string {
                            $url = Js::from(route('public.lead.form', ['token' => $record->form_token]));

                            return str_replace('URL_PLACEHOLDER', (string) $url, <<<'JS'
                                (async () => {
                                    const url = URL_PLACEHOLDER;

                                    try {
                                        if (window.isSecureContext && navigator.clipboard) {
                                            await navigator.clipboard.writeText(url);
                                        } else {
                                            const input = document.createElement('textarea');
                                            input.value = url;
                                            input.style.position = 'fixed';
                                            input.style.opacity = '0';
                                            document.body.appendChild(input);
                                            input.select();

                                            if (! document.execCommand('copy')) {
                                                throw new Error('Clipboard unavailable');
                                            }

                                            input.remove();
                                        }

                                        new FilamentNotification()
                                            .title('Tautan formulir berhasil disalin')
                                            .success()
                                            .send();
                                    } catch (error) {
                                        window.prompt('Salin tautan formulir berikut:', url);
                                    }
                                })()
                                JS);
                        }),
                    ViewAction::make()
                        ->label('Lihat Semua Data')
                        ->schema(fn (Schema $schema): Schema => LeadForm::configure($schema))
                        ->slideOver(),
                    EditAction::make()
                        ->label('Ubah Semua Data')
                        ->schema(fn (Schema $schema): Schema => LeadForm::configure($schema))
                        ->slideOver()
                        ->visible(fn (Lead $record) => $record->status === LeadStatus::DRAFT
                            && (auth()->user()->can('Override:Workflow')
                                || (auth()->user()->can('Manage:Leads') && $record->marketing_id === auth()->id()))),
                    Action::make('batal')
                        ->label('Batalkan Calon Klien')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->modalHeading('Batalkan seluruh proses calon klien?')
                        ->modalDescription('Calon klien serta seluruh Invoice Klien/Mitra yang belum lunas akan dibatalkan. Bukti pembayaran yang masih menunggu akan ditolak dan seluruh riwayat tetap disimpan.')
                        ->form([
                            Textarea::make('reason')
                                ->label('Alasan Pembatalan')
                                ->required()
                                ->rows(3),
                        ])
                        ->visible(fn (Lead $record) => $record->status === LeadStatus::DRAFT
                            && (auth()->user()->can('Override:Workflow')
                                || (auth()->user()->can('Manage:Leads') && $record->marketing_id === auth()->id())))
                        ->action(function (Lead $record, array $data): void {
                            try {
                                app(CancelLeadAction::class)->execute($record, auth()->user(), $data['reason']);

                                Notification::make()
                                    ->title('Calon klien dan seluruh prosesnya berhasil dibatalkan')
                                    ->success()
                                    ->send();
                            } catch (\Throwable $exception) {
                                Notification::make()
                                    ->title('Calon klien belum berhasil dibatalkan')
                                    ->body($exception->getMessage())
                                    ->danger()
                                    ->send();
                            }
                        }),
                ])->tooltip('Aksi Calon Klien'),
            ])
            ->bulkActions([
                // Ditiadakan sesuai UI guideline "Bulk Action dinonaktifkan pada halaman operasional."
            ])
            ->emptyStateHeading('Belum ada calon klien.')
            ->emptyStateDescription('Tambahkan calon klien pertama Anda.');
    }
}
