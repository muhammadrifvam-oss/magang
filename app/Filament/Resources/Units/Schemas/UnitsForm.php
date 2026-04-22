<?php

namespace App\Filament\Resources\Units\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;

class UnitsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Satuan Barang')
                    ->description('Kilogram, Pcs, Liter, Dll...')
                    ->schema([
                        TextInput::make('unit_name')
                            ->label('Nama Satuan')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(50)
                            ->placeholder('.....')
                            ->live(onBlur: true),
                    ])
            ]);
    }
}
