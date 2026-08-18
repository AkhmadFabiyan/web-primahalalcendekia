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
    $documentTypes = $documentTypes->sortBy(fn ($type) => [
        $activeDocuments->has($type->id) ? 1 : 0,
        $type->is_required ? 0 : 1,
        $type->sort_order,
        $type->name,
    ]);
    $requiredTypes = $documentTypes->where('is_required', true);
    $uploadedRequired = $requiredTypes->filter(fn ($type) => $activeDocuments->has($type->id))->count();
    $canManage = DocumentSihalalResource::canManageProjectDocuments($record);
@endphp

<div
    class="space-y-3 py-2"
    x-on:document-upload-saved.window="$wire.$refresh()"
>
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-2 text-xs font-medium text-gray-600 dark:text-gray-300">
            <span>{{ $uploadedRequired }}/{{ $requiredTypes->count() }} dokumen wajib lengkap</span>
            <x-filament::badge :color="$uploadedRequired === $requiredTypes->count() ? 'success' : 'warning'">
                {{ $uploadedRequired === $requiredTypes->count() ? 'Lengkap' : 'Belum Lengkap' }}
            </x-filament::badge>
        </div>
        <span class="text-xs text-gray-500 dark:text-gray-400">Dokumen yang belum tersedia ditampilkan lebih dulu.</span>
    </div>

    <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-white/10">
        <table class="w-full text-xs">
            <thead class="bg-gray-50 text-left text-gray-600 dark:bg-white/5 dark:text-gray-300">
                <tr>
                    <th class="px-3 py-2 font-medium">Jenis Dokumen</th>
                    <th class="px-3 py-2 font-medium">Status</th>
                    <th class="px-3 py-2 font-medium">Versi</th>
                    <th class="px-3 py-2 font-medium">File</th>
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
                            <div class="flex flex-wrap gap-1.5">
                                @forelse ($files as $file)
                                    <x-filament::button
                                        tag="a"
                                        size="xs"
                                        color="gray"
                                        icon="heroicon-o-eye"
                                        href="{{ $file->getUrl() }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        title="{{ $file->file_name }}"
                                    >
                                        Lihat File{{ $files->count() > 1 ? ' '.$loop->iteration : '' }}
                                    </x-filament::button>
                                @empty
                                    <span class="text-gray-400">—</span>
                                @endforelse
                            </div>
                        </td>
                        <td class="px-3 py-2 text-right align-top">
                            @if ($canManage)
                                <div
                                    x-data="{ uploading: false, progress: 0 }"
                                    x-on:livewire-upload-start="uploading = true; progress = 0"
                                    x-on:livewire-upload-progress="progress = $event.detail.progress"
                                    x-on:livewire-upload-finish="uploading = false; $wire.saveDocumentUpload('{{ $record->getKey() }}', '{{ $documentType->id }}')"
                                    x-on:livewire-upload-error="uploading = false"
                                    class="inline-flex min-w-32 flex-col items-end gap-1"
                                >
                                    <input
                                        x-ref="fileInput"
                                        type="file"
                                        multiple
                                        class="sr-only"
                                        wire:key="document-upload-{{ $record->getKey() }}-{{ $documentType->id }}-{{ $document?->version ?? 0 }}"
                                        wire:model="documentUploads.{{ $record->getKey() }}.{{ $documentType->id }}"
                                    >

                                    <x-filament::button
                                        type="button"
                                        size="xs"
                                        :color="$document ? 'gray' : 'primary'"
                                        icon="heroicon-o-arrow-up-tray"
                                        x-on:click="$refs.fileInput.click()"
                                        x-bind:disabled="uploading"
                                    >
                                        <span x-show="! uploading">{{ $document ? 'Unggah Revisi' : 'Unggah Dokumen' }}</span>
                                        <span x-cloak x-show="uploading">Mengunggah <span x-text="progress"></span>%</span>
                                    </x-filament::button>

                                    <div x-cloak x-show="uploading" class="h-1 w-full overflow-hidden rounded-full bg-gray-200 dark:bg-white/10">
                                        <div class="h-full rounded-full bg-primary-600 transition-all" x-bind:style="`width: ${progress}%`"></div>
                                    </div>
                                </div>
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
