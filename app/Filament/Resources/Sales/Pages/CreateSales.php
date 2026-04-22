<?php

namespace App\Filament\Resources\Sales\Pages;

use App\Filament\Resources\Sales\SalesResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;
use App\Models\Products;

class CreateSales extends CreateRecord
{
    protected static string $resource = SalesResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // 1. Set User ID (Kasir)
        $data['user_id'] = Auth::id();

        // 2. CARA MANUAL: Ambil data langsung dari Request Global Laravel
        // Kita cari array 'sale_details' di dalam request mentah
        $allInput = request()->all();

        // Filament biasanya membungkus data di dalam key 'components' atau langsung di root
        $items = $allInput['sale_details']
            ?? $allInput['components'][0]['updates']['data']['sale_details']
            ?? [];

        $totalAkhir = 0;

        if (!empty($items)) {
            foreach ($items as $item) {
                // Kita hitung berdasarkan Harga Produk asli di DB x Qty
                $product = \App\Models\Products::find($item['product_id'] ?? null);
                if ($product) {
                    $qty = (int)($item['quantity'] ?? 1);
                    $totalAkhir += ($product->price * $qty);
                }
            }
        }

        // 3. Paksa masukkan ke data yang akan di-save
        $data['total_amount'] = $totalAkhir;

        // Tes debug lagi, kalau masih 0, kita lihat isi request mentahnya
        // dd($items);

        return $data;
    }

    protected function afterCreate(): void
    {
        // LOGIKA POTONG STOK
        $record = $this->record;

        // Pastikan relasi di Model Sales namanya 'sale_details'
        foreach ($record->sale_details as $detail) {
            Products::find($detail->product_id)?->decrement('stock_quantity', $detail->quantity);
        }
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
