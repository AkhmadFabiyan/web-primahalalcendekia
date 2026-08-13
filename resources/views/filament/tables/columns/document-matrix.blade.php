@php
    use App\Enums\DocumentStatus;
    use App\Filament\Resources\DocumentSihalals\DocumentSihalalResource;
    use App\Models\DocumentType;

    $project = $record->project;
    $documentTypes = once(fn () => DocumentType::query()
        ->where('category', 'CLIENT_REQUIREMENT')
        ->where('is_active', true)
        ->orderBy('sort_order')
        ->orderBy('name')
        ->get());
    $activeDocuments = $project->documents
        ->filter(fn ($document) => $document->status === DocumentStatus::UPLOADED && $document->audit_finding_id === null)
        ->keyBy('document_type_id');
    $requiredTypes = $documentTypes->where('is_required', true);
    $uploadedRequired = $requiredTypes->filter(fn ($type) => $activeDocuments->has($type->id))->count();
    $canManage = DocumentSihalalResource::canManageProjectDocuments($record);
@endphp

<div class="min-w-[44rem] space-y-2 py-2">
    <div class="flex items-center justify-between gap-3">
        <div class="text-xs font-medium text-gray-600 dark:text-gray-300">
            {{ $uploadedRequired }}/{{ $requiredTypes->count() }} dokumen wajib lengkap
        </div>

        <x-filament::badge :color="$uploadedRequired === $requiredTypes->count() ? 'success' : 'warning'">
            {{ $uploadedRequired === $requiredTypes->count() ? 'Lengkap' : 'Belum Lengkap' }}
        </x-filament::badge>
    </div>

    <div class="overflow-hidden rounded-lg border border-gray-200 dark:border-white/10">
        <table class="w-full text-xs">
            <thead class="bg-gray-50 text-left text-gray-600 dark:bg-white/5 dark:text-gray-300">
                <tr>
                    <th class="px-3 py-2 font-medium">Jenis Dokumen</th>
                    <th class="px-3 py-2 font-medium">Status</th>
                    <th class="px-3 py-2 font-medium">Versi</th>
                    <th class="px-3 py-2 font-medium">File Terakhir</th>
                    <th class="px-3 py-2 text-right font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-white/5">
                @foreach ($documentTypes as $documentType)
                    @php
                        $document = $activeDocuments->get($documentType->id);
                        $files = $document?->getMedia('document-file') ?? collect();
                    @endphp

                    <tr>
                        <td class="px-3 py-2 align-top">
                            <div class="font-medium text-gray-950 dark:text-white">{{ $documentType->name }}</div>
                            <div class="text-gray-500 dark:text-gray-400">
                                {{ $documentType->code }} · {{ $documentType->is_required ? 'Wajib' : 'Opsional' }}
                            </div>
                        </td>
                        <td class="px-3 py-2 align-top">
                            <x-filament::badge :color="$document ? 'success' : 'gray'">
                                {{ $document ? 'Tersedia' : 'Belum Ada' }}
                            </x-filament::badge>
                        </td>
                        <td class="px-3 py-2 align-top text-gray-700 dark:text-gray-200">
                            {{ $document ? 'v'.$document->version : '—' }}
                        </td>
                        <td class="px-3 py-2 align-top">
                            @forelse ($files as $file)
                                <a
                                    class="block max-w-52 truncate font-medium text-primary-600 hover:underline dark:text-primary-400"
                                    href="{{ $file->getUrl() }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    title="{{ $file->file_name }}"
                                >
                                    {{ $file->file_name }}
                                </a>
                            @empty
                                <span class="text-gray-400">—</span>
                            @endforelse
                        </td>
                        <td class="px-3 py-2 text-right align-top">
                            @if ($canManage)
                                <x-filament::button
                                    size="xs"
                                    :color="$document ? 'gray' : 'primary'"
                                    icon="heroicon-o-arrow-up-tray"
                                    wire:click='mountTableAction("upload_document_type", "{{ $record->getKey() }}", @json(["document_type_id" => $documentType->id]))'
                                >
                                    {{ $document ? 'Unggah Revisi' : 'Unggah Dokumen' }}
                                </x-filament::button>
                            @else
                                <span class="text-gray-400">Lihat saja</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
