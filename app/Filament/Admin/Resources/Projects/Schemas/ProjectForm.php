<?php

namespace App\Filament\Admin\Resources\Projects\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use illuminate\Support\Str;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                FileUpload::make('image')
                    ->image()
                    ->required()
                    ->directory('public/projects')
                    ->disk('public')
                    ->visibility('public'),
                Textarea::make('description')
                    ->required()
                    ->columnSpanFull()
                    ->maxLength(65535),
                Select::make('category_project_id')
                    ->label('Category')
                    ->relationship('categoryproject', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('link')
                    ->required()
                    ->maxLength(255),
            ]);
    }
}
