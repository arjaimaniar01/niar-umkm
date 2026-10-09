<?php

namespace App\Filament\Admin\Resources\Categoryprojects;

use App\Filament\Admin\Resources\Categoryprojects\Pages\CreateCategoryproject;
use App\Filament\Admin\Resources\Categoryprojects\Pages\EditCategoryproject;
use App\Filament\Admin\Resources\Categoryprojects\Pages\ListCategoryprojects;
use App\Filament\Admin\Resources\Categoryprojects\Schemas\CategoryprojectForm;
use App\Filament\Admin\Resources\Categoryprojects\Tables\CategoryprojectsTable;
use App\Models\Categoryproject;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

use Filament\Tables\Columns\TextColumn;

class CategoryprojectResource extends Resource
{
    protected static ?string $model = Categoryproject::class;

    //setting navigation group
    protected static string|UnitEnum|null $navigationGroup = 'Project Management';
    protected static ?string $navigationLabel = 'Category Projects';
    protected static ?int $navigationSort = 2;
    //end setting navigation group

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return CategoryprojectForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return $table
        ->columns([
            TextColumn::make('name')
                ->limit(30)
                ->searchable(),
            TextColumn::make('slug')
                ->limit(30)
                ->searchable(),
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
            'index' => ListCategoryprojects::route('/'),
            'create' => CreateCategoryproject::route('/create'),
            'edit' => EditCategoryproject::route('/{record}/edit'),
        ];
    }
}
