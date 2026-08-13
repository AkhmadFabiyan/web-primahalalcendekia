<div class="space-y-4">
    @forelse ($documents->groupBy(fn ($document) => $document->documentType?->name ?? 'Dokumen') as $documentType => $versions)
        <section class="rounded-xl border border-gray-200 p-4 dark:border-white/10">
            <h3 class="mb-3 font-semibold text-gray-950 dark:text-white">{{ $documentType }}</h3>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-gray-200 text-left text-gray-500 dark:border-white/10 dark:text-gray-400">
                            <th class="px-2 py-2">Versi</th>
                            <th class="px-2 py-2">Status</th>
                            <th class="px-2 py-2">Tanggal Diunggah</th>
                            <th class="px-2 py-2">Sumber</th>
                            <th class="px-2 py-2">Diunggah Oleh</th>
                            <th class="px-2 py-2">File</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($versions as $document)
                            @php($mediaFiles = $document->getMedia('document-file'))
                            <tr class="border-b border-gray-100 last:border-0 dark:border-white/5">
                                <td class="px-2 py-2">{{ $document->version }}</td>
                                <td class="px-2 py-2">{{ $document->status->getLabel() }}</td>
                                <td class="px-2 py-2">{{ \App\Support\DateFormat::dateTime($document->uploaded_at) ?? '—' }}</td>
                                <td class="px-2 py-2">{{ $mediaFiles->first()?->getCustomProperty('source') === 'PUBLIC_FORM' ? 'Formulir Pendaftaran' : 'Diunggah Admin' }}</td>
                                <td class="px-2 py-2">{{ $document->uploader?->name ?? 'Sistem' }}</td>
                                <td class="px-2 py-2">
                                    @if ($mediaFiles->isNotEmpty())
                                        <div class="space-y-1">
                                            @foreach ($mediaFiles as $media)
                                                <a class="block font-medium text-primary-600 hover:underline dark:text-primary-400" href="{{ $media->getUrl() }}" target="_blank" rel="noopener noreferrer">
                                                    Unduh {{ $media->file_name }}
                                                </a>
                                            @endforeach
                                        </div>
                                    @else
                                        —
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @empty
        <p class="text-sm text-gray-500 dark:text-gray-400">Belum ada dokumen yang diunggah.</p>
    @endforelse
</div>
