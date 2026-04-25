<?php

namespace App\Filament\Resources\OfficeExpenses\Pages;

use App\Filament\Resources\OfficeExpenses\OfficeExpenseResource;
use Filament\Resources\Pages\CreateRecord;

class CreateOfficeExpense extends CreateRecord
{
    protected static string $resource = OfficeExpenseResource::class;
}
