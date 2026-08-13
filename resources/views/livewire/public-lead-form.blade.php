<div>
    <div class="max-w-3xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-xl shadow-lg overflow-hidden ring-1 ring-gray-900/5">
            <div class="px-8 py-6 bg-primary-600">
                <h2 class="text-2xl font-bold text-white">Formulir Pendaftaran Sertifikasi Halal</h2>
                <p class="mt-2 text-primary-100">Silakan lengkapi data berikut dengan benar.</p>
            </div>
            
            <div class="px-8 py-6">
                @if (session()->has('message'))
                    <div class="p-4 mb-6 text-sm text-green-800 rounded-lg bg-green-50" role="alert">
                        <span class="font-medium">Berhasil!</span> {{ session('message') }}
                    </div>
                @else
                    <form wire:submit="submit">
                        {{ $this->form }}
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
