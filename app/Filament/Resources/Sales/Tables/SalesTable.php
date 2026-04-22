<?php

namespace App\Filament\Resources\Sales\Tables;

use Filament\Actions\ViewAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class SalesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('sale_date')
                    ->label('Tanggal')
                    ->dateTime()
                    ->sortable(),

                TextColumn::make('total_amount')
                    ->label('Total Belanja')
                    ->money('IDR') // Akan tampil Rp 50.000,00
                    ->sortable()
                    ->weight('bold')
                    ->color('success'), // Opsional: Beri warna hijau agar menonjol

                TextColumn::make('user.name')
                    ->label('Kasir')
                    ->searchable(), // Tambahkan ini agar bisa cari nama kasir
            ])
            ->defaultSort('sale_date', 'desc')
            ->recordActions([
                ViewAction::make(),
            ]);
    }
}
