<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Livewire\Attributes\On;

class SpentSoFar extends StatsOverviewWidget
{
    public string $spent_so_far;

    public function getColumnSpan(): int|string|array
    {
        return 1;
    }

    #[On('update-spent-so-far')]
    public function updateTotalAmount(string $data)
    {
        $this->spent_so_far = $data;

        $this->dispatch('$refresh');
    }

    protected function getStats(): array
    {
        return [
            Stat::make(label: 'Spent so far', value: $this->spent_so_far),
        ];
    }
}
