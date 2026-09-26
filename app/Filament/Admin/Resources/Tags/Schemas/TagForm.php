<?php

namespace App\Filament\Admin\Resources\Tags\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use illuminate\Database\Eloquent\Model;

class TagForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Textinput::make('name')
                    ->required()
                    ->maxLength(255),
                Textinput::make('slug')
                    ->required()
                    ->maxLength(255),
            ]);
    }
}
