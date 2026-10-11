<?php

namespace App\Filament\Admin\Resources\Users\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Forms;
use Filament\Forms\Components\Select;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                DateTimePicker::make('email_verified_at'),
                TextInput::make('password')
                    ->password()
                    ->required(),
                
                    // --- ROLE---
                Forms\Components\Select::make('roles')
                    ->relationship('roles', 'name') // Mengambil relasi 'roles' dan menampilkan kolom 'name'
                    ->multiple() // Mengizinkan user memiliki lebih dari 1 role (opsional)
                    ->preload() // Memuat data lebih cepat
                    ->searchable(), // Membuat pilihan bisa dicari
            ]);
    }
}
