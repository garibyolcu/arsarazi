<?php

namespace App\Filament\Resources\OfficeExpenses\Pages;

use App\Filament\Resources\OfficeExpenses\OfficeExpenseResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditOfficeExpense extends EditRecord
{
    protected static string $resource = OfficeExpenseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
