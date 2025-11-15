<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Carbon;
use Livewire\Attributes\On;

class CanSpendToday extends StatsOverviewWidget
{
    public string $can_spend_today = "0";

    public function getColumnSpan(): int|string|array
    {
        return 1;
    }

    #[On('update-can-spend-today')]
    public function updateCanSpendToday(array $data)
    {
        $this->can_spend_today = self::getWhatWeCanSpendToday($data);

        $this->dispatch('$refresh');
    }

    protected function getStats(): array
    {
        return [
            Stat::make(label: 'Can Spend Today', value: $this->can_spend_today),
        ];
    }

    public static function getDaysToSpendOn(array $data): array
    {
        $starting_date = Carbon::make($data['starting_date']);
        $ending_date = Carbon::make($data['ending_date']);

        return [$starting_date->diff($ending_date)->days + 1, $starting_date];
    }

    public static function getWhatWeCanSpendToday(array $data): int
    {
        [ $days_to_spend_on, $starting_date ] = self::getDaysToSpendOn($data);

        $total_amount = $data['total_amount'];
        $spent_so_far = $data['spent_so_far'];
        $amount_per_day = (int) ($total_amount / $days_to_spend_on);

        $today = Carbon::today();

        return (($starting_date->diff($today)->days + 1) * $amount_per_day) - $spent_so_far;
    }
}
