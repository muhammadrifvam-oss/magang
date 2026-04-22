<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;

class UsersForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
        ->components([
            Section::make('Informasi Akun Pengguna')
                ->schema([
                    TextInput::make('name')
                        ->label('Nama Lengkap')
                        ->required()
                        ->placeholder('Masukkan nama'),

                    TextInput::make('email')
                        ->label('Alamat Email')
                        ->email()
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->live(onBlur: true), // Mengurangi lag: request dikirim saat pindah input

                    Select::make('role')
                        ->label('Hak Akses (Role)')
                        ->options([
                            'owner' => 'Owner',
                            'admin' => 'Admin',
                            'kasir' => 'Kasir',
                        ])
                        ->required()
                        ->native(false),

                    TextInput::make('password')
                        ->label('Password')
                        ->password()
                        ->revealable() // Fitur mata untuk intip password
                        ->required(fn ($context) => $context === 'create')
                        ->dehydrated(fn ($state) => filled($state)),
                ])->columns(2)
        ]);
    }
}
