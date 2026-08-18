<?php

namespace Tests\Feature;

use App\Filament\Forms\Components\RupiahInput;
use Filament\Support\RawJs;
use Tests\TestCase;

class RupiahInputTest extends TestCase
{
    public function test_it_formats_rupiah_visually_and_keeps_numeric_state(): void
    {
        $input = RupiahInput::make('amount');

        $this->assertSame('Rp', $input->getPrefixLabel());
        $this->assertSame('numeric', $input->getInputMode());
        $this->assertInstanceOf(RawJs::class, $input->getMask());
        $this->assertStringContainsString('$money', $input->getMask()->toHtml());
        $this->assertSame(15_000_000.0, $input->mutateStateForValidation('15.000.000'));
        $this->assertSame(5_000_000.0, $input->mutateStateForValidation('5000000.00'));
    }
}
