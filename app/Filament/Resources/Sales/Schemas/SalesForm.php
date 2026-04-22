<?php

namespace App\Filament\Resources\Sales\Schemas;

use Filament\Schemas\Schema;
use App\Models\Products;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Repeater;
use Filament\Actions\Action;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\Utilities\Get;

class SalesForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Wizard::make([
                    // STEP 1: ORDER
                    Step::make('Order')
                        ->icon('heroicon-o-shopping-cart')
                        ->schema([
                            Repeater::make('sale_details')
                                // ->relationship()
                                ->live()
                                ->schema([
                                    Select::make('product_id')
                                        ->label('Produk')
                                        ->options(Products::where('stock_quantity', '>', 0)->pluck('product_name', 'id'))
                                        ->required()
                                        ->searchable()
                                        ->live()
                                        ->afterStateUpdated(function (Get $get, Set $set, $state) {
                                            $product = Products::find($state);
                                            // Hitung subtotal otomatis saat produk dipilih
                                            $set('subtotal', ($product->price ?? 0) * ($get('quantity') ?? 1));
                                        }),

                                    TextInput::make('quantity')
                                        ->label('Qty')
                                        ->numeric()
                                        ->default(1)
                                        ->required()
                                        ->live(onBlur: false)
                                        ->afterStateUpdated(function (Get $get, Set $set, $state) {
                                            $product = Products::find($get('product_id'));
                                            // Hitung subtotal otomatis saat qty diubah
                                            $set('subtotal', ($product->price ?? 0) * (int)$state);
                                        }),

                                    TextInput::make('subtotal')
                                        ->prefix('Rp')
                                        ->readOnly()
                                        ->numeric(),
                                ])->columns(3)
                        ]),

                    // STEP 2: BILLING
                    Step::make('Billing')
                        ->icon('heroicon-o-credit-card')
                        ->schema([
                            DateTimePicker::make('sale_date')->default(now())->required(),

                            TextInput::make('total_amount')
                                ->label('Total Belanja')
                                ->prefix('Rp')
                                ->numeric()
                                ->readOnly()
                                ->dehydrated(true) // Memastikan nilai dikirim ke database
                                ->required(),

                            // TOMBOL KALKULASI
                            Actions::make([
                                Action::make('hitung')
                                    ->label('Klik untuk Kalkulasi Total')
                                    ->icon('heroicon-m-calculator')
                                    ->color('success')
                                    ->action(function (Get $get, Set $set) {
                                        // Mengambil semua data dari repeater sale_details
                                        $items = $get('sale_details') ?? [];

                                        // Menjumlahkan seluruh subtotal
                                        $total = collect($items)->sum('subtotal');

                                        // Set nilai ke input total_amount
                                        $set('total_amount', $total);
                                    }),
                            ]),
                        ]),
                ])->columnSpanFull()
            ]);
    }
}
