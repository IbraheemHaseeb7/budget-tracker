<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\CanSpendToday;
use App\Filament\Widgets\SpentSoFar;
use App\Filament\Widgets\TotalAmount;
use BackedEnum;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Arr;

class Tracker extends Page implements HasForms
{
    use InteractsWithForms;

    protected string $view = 'filament.pages.tracker';

    protected static string | BackedEnum | null $navigationIcon = Heroicon::DocumentText;

    public array $data = [];

    public function mount()
    {
        $this->form->fill();
    }

    public function getHeaderWidgetsColumns(): int|array
    {
        return 3;
    }

    protected function getHeaderWidgets(): array
    {
        return [
            TotalAmount::make([
                'total_amount' => $this->data['total_amount'] ?? 0,
            ]),
            SpentSoFar::make([
                'spent_so_far' => $this->data['spent_so_far'] ?? 0,
            ]),
            CanSpendToday::class,
        ];
    }

    public function form(Schema $schema): Schema
    {
        return $schema->schema([
            DatePicker::make('starting_date')
                ->required(),
            DatePicker::make('ending_date')
                ->required(),
            TextInput::make('total_amount')
                ->numeric(),
            TextInput::make('spent_so_far')
                ->disabled()
                ->numeric(),
            Repeater::make('spendings')
                ->columns(3)
                ->schema([
                    TextInput::make('name'),
                    TextInput::make('amount')
                        ->numeric()
                        ->required(),
                    DatePicker::make('date'),
                ])
                ->columnSpanFull(),
        ])
            ->statePath('data')
            ->columns(2);
    }

    public function create()
    {
        $this->form->fill(array_merge($this->form->getState(), ['spent_so_far' => $this->calculateSpendings()]));

        $this->updateWidgets();
    }

    public function clear()
    {
        $this->form->fill();

        $this->updateWidgets();
    }

    public function updateWidgets()
    {
        $this->dispatch('update-total-amount', $this->data['total_amount'] ?? "0");
        $this->dispatch('update-spent-so-far', $this->data['spent_so_far'] ?? "0");
        $this->dispatch('update-can-spend-today', Arr::except($this->data, 'spendings'));
    }

    public function calculateSpendings()
    {
        return collect($this->data['spendings'])->sum(function(array $spending) {
            return (int) $spending['amount'];
        });
    }
}
