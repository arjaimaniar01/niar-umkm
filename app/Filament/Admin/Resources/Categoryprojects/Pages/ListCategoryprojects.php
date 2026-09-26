<?php

namespace App\Filament\Admin\Resources\Categoryprojects\Pages;

use App\Filament\Admin\Resources\Categoryprojects\CategoryprojectResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCategoryprojects extends ListRecords
{
    protected static string $resource = CategoryprojectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
