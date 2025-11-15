<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Livewire\Attributes\On;

class TotalAmount extends StatsOverviewWidget
{
    public string $total_amount = "0";

    public function getColumnSpan(): int|string|array
    {
        return 1;
    }

    #[On('update-total-amount')]
    public function updateTotalAmount(string $data)
    {
        $this->total_amount = $data;

        $this->dispatch('$refresh');
    }

    protected function getStats(): array
    {
        return [
            Stat::make(label: 'Total Amount', value: $this->total_amount),
        ];
    }
}
