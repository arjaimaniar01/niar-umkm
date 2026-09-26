<?php

namespace App\Filament\Admin\Resources\Categoryprojects\Pages;

use App\Filament\Admin\Resources\Categoryprojects\CategoryprojectResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCategoryproject extends EditRecord
{
    protected static string $resource = CategoryprojectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
