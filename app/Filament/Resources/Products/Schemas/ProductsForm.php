<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use App\Models\Categories;
use App\Models\Units;

class ProductsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Produk')
                    ->schema([
                        TextInput::make('product_name')
                            ->label('Nama Barang')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('price')
                            ->label('Harga Jual')
                            ->numeric()
                            ->prefix('Rp')
                            ->required(),

                        TextInput::make('stock_quantity')
                            ->label('Stok Awal')
                            ->numeric()
                            ->default(0)
                            ->required(),

                        Select::make('categories_id')
                            ->label('Kategori')
                            ->options(Categories::pluck('category_name', 'id'))
                            ->searchable()
                            ->required(),

                        Select::make('units_id')
                            ->label('Satuan')
                            ->options(Units::pluck('unit_name', 'id'))
                            ->searchable()
                            ->required(),

                        Textarea::make('description')
                            ->label('Keterangan')
                            ->columnSpanFull(),
                    ])->columns(2)
            ]);
    }
}
