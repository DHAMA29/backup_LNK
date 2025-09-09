<?php

namespace Database\Seeders;

use App\Models\Barang;
use Illuminate\Database\Seeder;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        Barang::create([
            'jenis_barang_id' => 1,
            'nama' => 'Canon EOS R6',
            'deskripsi' => 'Kamera mirrorless full-frame dengan kualitas gambar profesional dan fitur video 4K.',
            'stok' => 5,
            'harga_hari' => 150000,
            'gambar' => null,
        ]);

        Barang::create([
            'jenis_barang_id' => 2,
            'nama' => 'Mic Rode Wireless Go',
            'deskripsi' => 'Mikropon wireless compact yang cocok untuk content creator dan videografi.',
            'stok' => 10,
            'harga_hari' => 50000,
            'gambar' => null,
        ]);

        Barang::create([
            'jenis_barang_id' => 3,
            'nama' => 'Godox SL-60W Lighting',
            'deskripsi' => 'Lampu LED profesional 60W dengan kontrol intensitas untuk studio lighting.',
            'stok' => 3,
            'harga_hari' => 75000,
            'gambar' => null,
        ]);

        Barang::create([
            'jenis_barang_id' => 1,
            'nama' => 'Sony A7 III',
            'deskripsi' => 'Kamera full-frame dengan performa tinggi untuk fotografi dan videografi.',
            'stok' => 8,
            'harga_hari' => 120000,
            'gambar' => null,
        ]);

        Barang::create([
            'jenis_barang_id' => 4,
            'nama' => 'DJI Mavic Air 2',
            'deskripsi' => 'Drone compact dengan kamera 4K dan stabilisasi gimbal 3-axis.',
            'stok' => 2,
            'harga_hari' => 200000,
            'gambar' => null,
        ]);

        Barang::create([
            'jenis_barang_id' => 2,
            'nama' => 'Audio Technica AT2020',
            'deskripsi' => 'Mikropon kondenser studio dengan kualitas audio profesional.',
            'stok' => 7,
            'harga_hari' => 45000,
            'gambar' => null,
        ]);

        Barang::create([
            'jenis_barang_id' => 5,
            'nama' => 'MacBook Pro 16" M2',
            'deskripsi' => 'Laptop profesional untuk editing video dan desain grafis.',
            'stok' => 4,
            'harga_hari' => 300000,
            'gambar' => null,
        ]);

        Barang::create([
            'jenis_barang_id' => 3,
            'nama' => 'Aputure AL-M9',
            'deskripsi' => 'LED panel mini portable dengan battery internal.',
            'stok' => 15,
            'harga_hari' => 25000,
            'gambar' => null,
        ]);

        Barang::create([
            'jenis_barang_id' => 1,
            'nama' => 'Nikon Z6 II',
            'deskripsi' => 'Kamera hybrid dengan dual memory card dan video recording 4K.',
            'stok' => 6,
            'harga_hari' => 140000,
            'gambar' => null,
        ]);

        Barang::create([
            'jenis_barang_id' => 4,
            'nama' => 'DJI Mini 3 Pro',
            'deskripsi' => 'Drone ringan dengan kamera 4K dan obstacle avoidance.',
            'stok' => 3,
            'harga_hari' => 180000,
            'gambar' => null,
        ]);

        Barang::create([
            'jenis_barang_id' => 5,
            'nama' => 'iMac 24" M1',
            'deskripsi' => 'Desktop all-in-one dengan layar Retina 4.5K untuk creative work.',
            'stok' => 2,
            'harga_hari' => 250000,
            'gambar' => null,
        ]);

        Barang::create([
            'jenis_barang_id' => 2,
            'nama' => 'Shure SM7B',
            'deskripsi' => 'Mikropon dinamis legendaris untuk podcast dan broadcasting.',
            'stok' => 5,
            'harga_hari' => 65000,
            'gambar' => null,
        ]);

        Barang::create([
            'jenis_barang_id' => 3,
            'nama' => 'Neewer 660 LED Panel',
            'deskripsi' => 'LED panel besar dengan dimmer dan color temperature control.',
            'stok' => 4,
            'harga_hari' => 85000,
            'gambar' => null,
        ]);

        Barang::create([
            'jenis_barang_id' => 1,
            'nama' => 'Fujifilm X-T4',
            'deskripsi' => 'Kamera APS-C dengan stabilisasi in-body dan dual card slot.',
            'stok' => 7,
            'harga_hari' => 130000,
            'gambar' => null,
        ]);

        Barang::create([
            'jenis_barang_id' => 5,
            'nama' => 'iPad Pro 12.9" M2',
            'deskripsi' => 'Tablet pro dengan Apple Pencil support untuk digital creative work.',
            'stok' => 6,
            'harga_hari' => 200000,
            'gambar' => null,
        ]);
    }
}
