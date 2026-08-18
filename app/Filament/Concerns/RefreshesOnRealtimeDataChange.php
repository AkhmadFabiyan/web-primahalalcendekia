<?php

namespace App\Filament\Concerns;

use Livewire\Attributes\On;

trait RefreshesOnRealtimeDataChange
{
    #[On('phc-realtime-data-changed')]
    public function refreshRealtimeData(): void
    {
        // Livewire merender ulang komponen setelah listener selesai dijalankan.
    }
}
