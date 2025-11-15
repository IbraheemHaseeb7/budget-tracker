<?php

namespace App\Filament\Resources\Budgets;

use App\Filament\Resources\Budgets\Pages\CreateBudget;
use App\Filament\Resources\Budgets\Pages\EditBudget;
use App\Filament\Resources\Budgets\Pages\ListBudgets;
use App\Filament\Resources\Budgets\Tables\BudgetsTable;
use App\Models\Budget;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class BudgetResource extends Resource
{
    protected static ?string $model = Budget::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Budget';

    public array $data = [];

    public static function form(Schema $schema): Schema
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
                ->relationship('spendings')
                ->columns(3)
                ->schema([
                    TextInput::make('name'),
                    TextInput::make('amount')
                        ->numeric()
                        ->required(),
                    DatePicker::make('date')
                        ->required(),
                ])
                ->columnSpanFull(),
        ])
            ->statePath('data')
            ->columns(2);
    }

    public static function table(Table $table): Table
    {
        return BudgetsTable::configure($table)->recordActions([
            EditAction::make('edit'),
            DeleteAction::make('delete'),
        ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBudgets::route('/'),
            'create' => CreateBudget::route('/create'),
            'edit' => EditBudget::route('/{record}/edit'),
        ];
    }
}
