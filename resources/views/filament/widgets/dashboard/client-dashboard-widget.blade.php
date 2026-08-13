<x-filament-widgets::widget>
    <x-filament::section>
        @if(!$client)
            <div class="flex items-center justify-center p-6 text-gray-500">
                Data Klien belum terhubung dengan akun Anda.
            </div>
        @else
            <div class="space-y-6">
                <div>
                    <h2 class="text-2xl font-bold tracking-tight">{{ $client->name }}</h2>
                    <p class="text-gray-500">{{ $client->business_id }}</p>
                </div>
                
                @if($project)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="p-4 rounded-lg bg-gray-50 dark:bg-gray-800">
                            <h3 class="font-medium mb-2">Informasi Project</h3>
                            <dl class="space-y-1 text-sm">
                                <div class="flex justify-between">
                                    <dt class="text-gray-500">Nama</dt>
                                    <dd class="font-medium">{{ $project->project_name }}</dd>
                                </div>
                                <div class="flex justify-between">
                                    <dt class="text-gray-500">Status</dt>
                                    <dd class="font-medium">
                                        <x-filament::badge :color="\App\Support\StatusColor::for($project->status)">
                                            {{ $project->status->getLabel() }}
                                        </x-filament::badge>
                                    </dd>
                                </div>
                                <div class="flex justify-between">
                                    <dt class="text-gray-500">Pembaruan Terakhir</dt>
                                    <dd class="font-medium">{{ $project->updated_at?->diffForHumans() }}</dd>
                                </div>
                            </dl>
                        </div>
                        
                        <div class="p-4 rounded-lg bg-gray-50 dark:bg-gray-800">
                            <h3 class="font-medium mb-2">Dokumen Publik</h3>
                            <ul class="space-y-2 text-sm">
                                @forelse($project->documents->where('is_client_visible', true) as $doc)
                                    <li>
                                        <a href="{{ url('/storage/' . $doc->file_path) }}" target="_blank" class="text-primary-600 hover:underline">
                                            {{ $doc->title }}
                                        </a>
                                    </li>
                                @empty
                                    <li class="text-gray-500">Belum ada dokumen publik.</li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                @else
                    <div class="p-6 text-center text-gray-500 bg-gray-50 dark:bg-gray-800 rounded-lg">
                        Belum ada Project yang aktif.
                    </div>
                @endif
            </div>
        @endif
    </x-filament::section>
</x-filament-widgets::widget>

