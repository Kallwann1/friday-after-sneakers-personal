<?php

namespace Database\Seeders;

use App\Models\KategoriSepatu;
use App\Models\LaporanPenjualanBulanan;
use App\Models\Pesanan;
use App\Models\Sepatu;
use App\Models\Users;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $kategoriMap = [];
        foreach (['Running Shoes', 'Basketball Shoes', 'Casual Sneakers', 'Skateboarding'] as $namaKategori) {
            $kategoriMap[$namaKategori] = KategoriSepatu::firstOrCreate([
                'nama_kategori' => $namaKategori,
            ]);
        }

        Users::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'nama_lengkap' => 'Admin Friday',
                'password' => Hash::make('password'),
                'no_telepon' => '081200000001',
                'role' => 'admin',
            ]
        );

        Users::firstOrCreate(
            ['email' => 'pelanggan@example.com'],
            [
                'nama_lengkap' => 'Budi Santoso',
                'password' => Hash::make('password'),
                'no_telepon' => '081234567890',
                'role' => 'pelanggan',
            ]
        );

        Storage::disk('public')->makeDirectory('images');

        $daftarSepatu = [
            [
                'nama_sepatu' => "Nike Air Force 1 '07",
                'merk_sepatu' => 'Nike',
                'kategori' => 'Casual Sneakers',
                'ukuran_sepatu' => '39,40,41,42,43,44',
                'jumlah_stok' => 14,
                'harga_sepatu' => 1549000,
                'deskripsi_sepatu' => 'Siluet klasik berbahan kulit premium dengan bantalan Nike Air yang nyaman untuk pemakaian harian.',
                'file' => 'nike-air-force-1.jpg',
            ],
            [
                'nama_sepatu' => 'Adidas Yeezy Boost 350 V2',
                'merk_sepatu' => 'Adidas',
                'kategori' => 'Casual Sneakers',
                'ukuran_sepatu' => '40,41,42,43,44',
                'jumlah_stok' => 4,
                'harga_sepatu' => 3800000,
                'deskripsi_sepatu' => 'Upper Primeknit ringan dengan midsole Boost responsif untuk kenyamanan dan gaya streetwear.',
                'file' => 'adidas-yeezy-350.jpg',
            ],
            [
                'nama_sepatu' => 'Converse Chuck 70 High',
                'merk_sepatu' => 'Converse',
                'kategori' => 'Casual Sneakers',
                'ukuran_sepatu' => '37,38,39,40,41,42',
                'jumlah_stok' => 20,
                'harga_sepatu' => 899000,
                'deskripsi_sepatu' => 'Kanvas tebal bergaya vintage dengan insole empuk OrthoLite dan detail foxing glossy klasik.',
                'file' => 'converse-chuck-70.jpg',
            ],
            [
                'nama_sepatu' => 'New Balance 990v5 Core',
                'merk_sepatu' => 'New Balance',
                'kategori' => 'Running Shoes',
                'ukuran_sepatu' => '40,41,42,43,44,45',
                'jumlah_stok' => 8,
                'harga_sepatu' => 2999000,
                'deskripsi_sepatu' => 'Sepatu lari stabil dengan teknologi midsole ENCAP dan kombinasi suede serta mesh breathable.',
                'file' => 'nb-990v5.jpg',
            ],
            [
                'nama_sepatu' => 'ASICS Gel-Kayano 29',
                'merk_sepatu' => 'ASICS',
                'kategori' => 'Running Shoes',
                'ukuran_sepatu' => '40,41,42,43,44',
                'jumlah_stok' => 3,
                'harga_sepatu' => 2450000,
                'deskripsi_sepatu' => 'Bantalan GEL dan FF Blast Plus untuk dukungan maksimal pada lari jarak jauh dan pronasi.',
                'file' => 'asics-gel-kayano-29.jpg',
            ],
            [
                'nama_sepatu' => 'Hoka Clifton 9',
                'merk_sepatu' => 'Hoka',
                'kategori' => 'Running Shoes',
                'ukuran_sepatu' => '39,40,41,42,43',
                'jumlah_stok' => 11,
                'harga_sepatu' => 2199000,
                'deskripsi_sepatu' => 'Bobot ringan dengan stack foam responsif untuk lari harian yang halus dan minim benturan.',
                'file' => 'hoka-clifton-9.jpg',
            ],
            [
                'nama_sepatu' => 'Nike Air Jordan 1 Retro High',
                'merk_sepatu' => 'Nike',
                'kategori' => 'Basketball Shoes',
                'ukuran_sepatu' => '41,42,43,44',
                'jumlah_stok' => 0,
                'harga_sepatu' => 2650000,
                'deskripsi_sepatu' => 'Ikon basket klasik dengan potongan high-top kulit asli dan grip outsole karet tahan lama.',
                'file' => 'air-jordan-1-high.jpg',
            ],
            [
                'nama_sepatu' => 'Adidas Harden Vol. 7',
                'merk_sepatu' => 'Adidas',
                'kategori' => 'Basketball Shoes',
                'ukuran_sepatu' => '41,42,43,44,45',
                'jumlah_stok' => 5,
                'harga_sepatu' => 2850000,
                'deskripsi_sepatu' => 'Dirancang untuk akselerasi cepat di lapangan dengan gabungan Boost dan Lightstrike cushioning.',
                'file' => 'adidas-harden-vol-7.jpg',
            ],
            [
                'nama_sepatu' => 'Puma MB.03 LaMelo',
                'merk_sepatu' => 'Puma',
                'kategori' => 'Basketball Shoes',
                'ukuran_sepatu' => '40,41,42,43,44',
                'jumlah_stok' => 9,
                'harga_sepatu' => 1899000,
                'deskripsi_sepatu' => 'Signature shoe dengan traksi agresif dan busa NITRO yang mendukung manuver eksplosif.',
                'file' => 'puma-mb-03.jpg',
            ],
            [
                'nama_sepatu' => 'Vans Old Skool Classic',
                'merk_sepatu' => 'Vans',
                'kategori' => 'Skateboarding',
                'ukuran_sepatu' => '38,39,40,41,42,43',
                'jumlah_stok' => 18,
                'harga_sepatu' => 949000,
                'deskripsi_sepatu' => 'Sepatu skate legendaris dengan stripe samping khas Vans dan outsole waffle anti-slip.',
                'file' => 'vans-old-skool.jpg',
            ],
            [
                'nama_sepatu' => 'Nike SB Dunk Low Pro',
                'merk_sepatu' => 'Nike',
                'kategori' => 'Skateboarding',
                'ukuran_sepatu' => '40,41,42,43,44',
                'jumlah_stok' => 2,
                'harga_sepatu' => 1799000,
                'deskripsi_sepatu' => 'Lidah empuk dan unit Zoom Air di tumit untuk kontrol papan dan perlindungan benturan.',
                'file' => 'nike-sb-dunk-low.jpg',
            ],
            [
                'nama_sepatu' => 'Saucony Jazz Original',
                'merk_sepatu' => 'Saucony',
                'kategori' => 'Skateboarding',
                'ukuran_sepatu' => '39,40,41,42,43',
                'jumlah_stok' => 12,
                'harga_sepatu' => 1199000,
                'deskripsi_sepatu' => 'Perpaduan nilon dan suede retro dengan sol karet berpola segitiga untuk grip stabil.',
                'file' => 'saucony-jazz.jpg',
            ],
        ];

        $sepatuMap = [];
        foreach ($daftarSepatu as $item) {
            $sourcePath = database_path('seeders/images/'.$item['file']);
            $storagePath = 'images/'.$item['file'];

            if (File::exists($sourcePath)) {
                Storage::disk('public')->put($storagePath, File::get($sourcePath));
            }

            $sepatuMap[$item['nama_sepatu']] = Sepatu::updateOrCreate(
                ['nama_sepatu' => $item['nama_sepatu']],
                [
                    'merk_sepatu' => $item['merk_sepatu'],
                    'kategori_id' => $kategoriMap[$item['kategori']]->kategori_id,
                    'ukuran_sepatu' => $item['ukuran_sepatu'],
                    'jumlah_stok' => $item['jumlah_stok'],
                    'harga_sepatu' => $item['harga_sepatu'],
                    'deskripsi_sepatu' => $item['deskripsi_sepatu'],
                    'gambar_sepatu' => $storagePath,
                ]
            );
        }

        if (Pesanan::count() === 0) {
            $daftarPesanan = [
                ['nama' => "Nike Air Force 1 '07", 'jumlah' => 2, 'bulan' => 1, 'tahun' => 2026],
                ['nama' => 'Converse Chuck 70 High', 'jumlah' => 3, 'bulan' => 1, 'tahun' => 2026],
                ['nama' => 'New Balance 990v5 Core', 'jumlah' => 1, 'bulan' => 2, 'tahun' => 2026],
                ['nama' => 'Vans Old Skool Classic', 'jumlah' => 4, 'bulan' => 3, 'tahun' => 2026],
                ['nama' => 'Adidas Yeezy Boost 350 V2', 'jumlah' => 1, 'bulan' => 3, 'tahun' => 2026],
                ['nama' => 'ASICS Gel-Kayano 29', 'jumlah' => 2, 'bulan' => 4, 'tahun' => 2026],
                ['nama' => 'Puma MB.03 LaMelo', 'jumlah' => 2, 'bulan' => 5, 'tahun' => 2026],
                ['nama' => 'Nike SB Dunk Low Pro', 'jumlah' => 1, 'bulan' => 6, 'tahun' => 2026],
            ];

            foreach ($daftarPesanan as $order) {
                $sepatu = $sepatuMap[$order['nama']];
                Pesanan::create([
                    'sepatu_id' => $sepatu->sepatu_id,
                    'jumlah_pesanan' => $order['jumlah'],
                    'total_harga' => $sepatu->harga_sepatu * $order['jumlah'],
                    'bulan' => $order['bulan'],
                    'tahun' => $order['tahun'],
                ]);
            }
        }

        $rekap = Pesanan::selectRaw('bulan, tahun, SUM(jumlah_pesanan) as total_sepatu_terjual, SUM(total_harga) as total_omset')
            ->groupBy('bulan', 'tahun')
            ->get();

        foreach ($rekap as $row) {
            LaporanPenjualanBulanan::updateOrCreate(
                [
                    'bulan' => $row->bulan,
                    'tahun' => $row->tahun,
                ],
                [
                    'total_sepatu_terjual' => (int) $row->total_sepatu_terjual,
                    'total_omset' => $row->total_omset,
                ]
            );
        }
    }
}
