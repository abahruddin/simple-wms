<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Barang;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama_barang' => 'BRASSICA 30ML',
                'sku' => 'BR30A1',
                'stok' => 0,
                'lokasi_rak' => 'A1',
            ],
            [
                'nama_barang' => 'SALVIA 40ML',
                'sku' => 'SA40A1',
                'stok' => 0,
                'lokasi_rak' => 'A1',
            ],
            [
                'nama_barang' => 'SALTED HONEY 100ML',
                'sku' => 'SH100A2',
                'stok' => 0,
                'lokasi_rak' => 'A2',
            ],
            [
                'nama_barang' => 'GOATS DON\'T LIE ORIGINAL 300ML',
                'sku' => 'GDLO300B1',
                'stok' => 0,
                'lokasi_rak' => 'B1',
            ],
            [
                'nama_barang' => 'EYE ESSENTIAL 10ML',
                'sku' => 'EE10A1',
                'stok' => 0,
                'lokasi_rak' => 'A1',
            ],
            [
                'nama_barang' => 'AQUABLOOM 30GR',
                'sku' => 'AB30C1',
                'stok' => 0,
                'lokasi_rak' => 'C1',
            ],
            [
                'nama_barang' => 'BARRIER FIT 30ML',
                'sku' => 'BF30C1',
                'stok' => 0,
                'lokasi_rak' => 'C1',
            ],
            [
                'nama_barang' => 'BARRIER FIT TONER 100ML',
                'sku' => 'BFT100C1',
                'stok' => 0,
                'lokasi_rak' => 'C1',
            ],
            [
                'nama_barang' => 'CLAY COMFORT 100ML',
                'sku' => 'CC100C2',
                'stok' => 0,
                'lokasi_rak' => 'C2',
            ],
            [
                'nama_barang' => 'GOATS DON\'T LIE GERANIUM 100ML',
                'sku' => 'GDLG100B2',
                'stok' => 0,
                'lokasi_rak' => 'B2',
            ],
        ];

        foreach ($data as $barang) {
            Barang::create($barang);
        }
    }
}
