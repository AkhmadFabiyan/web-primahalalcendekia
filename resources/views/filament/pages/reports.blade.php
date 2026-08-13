<x-filament-panels::page>
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([
            'Total Lead' => number_format($metrics['total_leads']),
            'Total Klien' => number_format($metrics['total_clients']),
            'Total Project' => number_format($metrics['total_projects']),
            'Project Aktif' => number_format($metrics['active_projects']),
            'Project Selesai' => number_format($metrics['completed_projects']),
            'Invoice Lunas' => number_format($metrics['paid_invoices']),
            'Tagihan Belum Lunas' => 'Rp '.number_format($metrics['outstanding_amount'], 0, ',', '.'),
            'Konversi Lead' => number_format($metrics['conversion_rate'], 1, ',', '.').'%',
        ] as $label => $value)
            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ $label }}</p>
                <p class="mt-2 text-2xl font-semibold text-gray-950 dark:text-white">{{ $value }}</p>
            </div>
        @endforeach
    </div>

    <section class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
        <h2 class="text-base font-semibold text-gray-950 dark:text-white">Distribusi Status Project</h2>

        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-gray-200 text-gray-500 dark:border-white/10 dark:text-gray-400">
                    <tr>
                        <th class="px-3 py-2 font-medium">Status</th>
                        <th class="px-3 py-2 text-right font-medium">Jumlah</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-white/5">
                    @forelse ($projectStatuses as $status => $count)
                        <tr>
                            <td class="px-3 py-3 text-gray-950 dark:text-white">
                                <x-filament::badge :color="\App\Support\StatusColor::for($status)">
                                    {{ \App\Enums\ProjectStatus::tryFrom($status)?->getLabel() ?? $status }}
                                </x-filament::badge>
                            </td>
                            <td class="px-3 py-3 text-right font-semibold text-gray-950 dark:text-white">{{ number_format($count) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="px-3 py-8 text-center text-gray-500">Belum ada data Project.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-filament-panels::page>
