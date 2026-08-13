<?php

namespace App\Filament\Resources\Leads\Tables;

use App\Enums\ClientType;
use App\Enums\InvoiceStatus;
use App\Enums\LeadStatus;
use App\Filament\Resources\Leads\Schemas\LeadForm;
use App\Models\Lead;
use App\Support\StatusColor;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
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
                    ->label('No')
                    ->rowIndex(),
                TextColumn::make('created_at')
                    ->label('Tanggal Masuk')->date()
                    ->sortable(),
                TextColumn::make('lead_number')
                    ->label('ID Lead')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->weight('bold')
                    ->color('primary'),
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
                TextColumn::make('pic_name')
                    ->label('PIC')
                    ->searchable(),
                TextColumn::make('pic_phone')
                    ->label('Nomor HP PIC')
                    ->searchable(),
                TextColumn::make('client_type')
                    ->label('Tipe Klien')
                    ->badge()
                    ->sortable(),
                TextColumn::make('service_type')
                    ->label('Layanan')
                    ->badge()
                    ->sortable(),
                TextColumn::make('client_nominal')
                    ->label('Nominal Klien')
                    ->money('IDR')
                    ->sortable(),
                TextColumn::make('marketing.name')
                    ->label('Marketing')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn ($state): string => StatusColor::for($state))
                    ->sortable(),
                TextColumn::make('form_status')
                    ->label('Formulir Publik')
                    ->badge()
                    ->color(fn ($state): string => StatusColor::for($state))
                    ->sortable(),
                TextColumn::make('activationInvoice.status')
                    ->label('Invoice Aktivasi')
                    ->badge()
                    ->placeholder('Draft — belum dibuat Finance')
                    ->color(fn ($state): string => StatusColor::for($state ?? 'DRAFT'))
                    ->url(fn (Lead $record): ?string => $record->activationInvoice
                        && in_array($record->activationInvoice->status, [InvoiceStatus::PUBLISHED, InvoiceStatus::PARTIAL, InvoiceStatus::PAID], true)
                            ? route('invoice.print', $record->activationInvoice)
                            : null)
                    ->openUrlInNewTab()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(LeadStatus::class),
                SelectFilter::make('marketing_id')
                    ->label('Marketing')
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
                                        window.prompt('Salin link formulir berikut:', url);
                                    }
                                })()
                                JS);
                        }),
                    ViewAction::make()
                        ->label('Lihat Semua Data')
                        ->schema(fn (Schema $schema): Schema => LeadForm::configure($schema))
                        ->slideOver(),
                    EditAction::make()
                        ->label('Edit Semua Data')
                        ->schema(fn (Schema $schema): Schema => LeadForm::configure($schema))
                        ->slideOver()
                        ->visible(fn (Lead $record) => $record->status === LeadStatus::DRAFT
                            && (auth()->user()->can('Override:Workflow')
                                || (auth()->user()->can('Manage:Leads') && $record->marketing_id === auth()->id()))),
                    Action::make('batal')
                        ->label('Batal')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->visible(fn (Lead $record) => $record->status === LeadStatus::DRAFT
                            && (auth()->user()->can('Override:Workflow')
                                || (auth()->user()->can('Manage:Leads') && $record->marketing_id === auth()->id())))
                        ->action(function (Lead $record) {
                            $record->update(['status' => LeadStatus::CANCELLED->value]);
                        }),
                ])->tooltip('Aksi Lead'),
            ])
            ->bulkActions([
                // Ditiadakan sesuai UI guideline "Bulk Action dinonaktifkan pada halaman operasional."
            ])
            ->emptyStateHeading('Belum ada Lead.')
            ->emptyStateDescription('Tambahkan Lead pertama Anda.');
    }
}

