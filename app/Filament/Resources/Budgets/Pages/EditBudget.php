<?php

namespace App\Filament\Resources\Budgets\Pages;

use App\Filament\Resources\Budgets\BudgetResource;
use App\Filament\Widgets\CanSpendToday;
use App\Filament\Widgets\SpentSoFar;
use App\Filament\Widgets\TotalAmount;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditBudget extends EditRecord
{
    protected static string $resource = BudgetResource::class;

    public function getHeaderWidgetsColumns(): int|array
    {
        return 3;
    }

    public function mount(int|string $record): void
    {
        parent::mount($record);

        $this->data['spent_so_far'] = $this->calculateSpendings();
        $this->data['can_spend_today'] = CanSpendToday::getWhatWeCanSpendToday($this->data);
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        $record->fill($data);

        $this->updateWidgets();

        return tap($record)->save();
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
            CanSpendToday::make([
                'can_spend_today' => $this->data['can_spend_today'] ?? 0,
            ]),
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    public function updateWidgets()
    {
        $can_spend_today_data = $this->data;
        $can_spend_today_data['spent_so_far'] = $this->calculateSpendings();

        $this->dispatch('update-total-amount', $this->data['total_amount'] ?? "0");
        $this->dispatch('update-spent-so-far', $this->calculateSpendings() ?? "0");
        $this->dispatch('update-can-spend-today', $this->data);
    }

    public function calculateSpendings()
    {
        return collect($this->data['spendings'])->sum(function(array $spending) {
            return (int) $spending['amount'];
        });
    }
}
