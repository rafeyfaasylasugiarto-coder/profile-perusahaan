<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('produks')->insert([
            [
                'nama' => 'Bakso Sapi Super',
                'deskripsi' => 'Daging sapi pilihan dengan tekstur kenyal dan rasa gurih alami.',
                'harga' => 45000,
                'kategori' => 'Frozen Food',
                'stok' => 50,
                'gambar' => 'images/bakso sapi.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Otak-Otak Ikan Tenggiri',
                'deskripsi' => 'Dibuat dari ikan tenggiri segar dengan racikan bumbu rempah tradisional.',
                'harga' => 25000,
                'kategori' => 'Siap Saji',
                'stok' => 40,
                'gambar' => 'images/otak otak ikan .jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Rolade Spesial',
                'deskripsi' => 'Olahan daging pilihan berbalut telur lembut, praktis untuk lauk harian.',
                'harga' => 30000,
                'kategori' => 'Frozen Food',
                'stok' => 30,
                'gambar' => 'images/rolade1.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Nugget Ayam Premier',
                'deskripsi' => 'Nugget ayam renyah berkualitas tinggi, favorit seluruh keluarga.',
                'harga' => 35000,
                'kategori' => 'Frozen Food',
                'stok' => 45,
                'gambar' => 'images/nuget.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Dimsum & Siomay Dual Pack',
                'deskripsi' => 'Dimsum lembut kaya rasa dengan isian ayam dan udang pilihan.',
                'harga' => 38000,
                'kategori' => 'Olahan Daging',
                'stok' => 35,
                'gambar' => 'images/dimsum.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Sosis Sapi Premium Original',
                'deskripsi' => 'Sosis sapi dengan cita rasa gurih yang lezat untuk dibakar atau digoreng.',
                'harga' => 40000,
                'kategori' => 'Olahan Daging',
                'stok' => 50,
                'gambar' => 'images/sosis.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Chicken Wing Krispi',
                'deskripsi' => 'Sayap ayam dengan balutan tepung bumbu renyah dan gurih.',
                'harga' => 37000,
                'kategori' => 'Frozen Food',
                'stok' => 30,
                'gambar' => 'images/chikenwing.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Cireng Crispy Bumbu Rujak',
                'deskripsi' => 'Cireng renyah di luar kenyal di dalam lengkap dengan sambal rujak.',
                'harga' => 18000,
                'kategori' => 'Camilan',
                'stok' => 60,
                'gambar' => 'images/cireng.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Dumpling Ayam Udang',
                'deskripsi' => 'Dumpling lembut dengan isi paduan daging ayam dan udang segar.',
                'harga' => 34000,
                'kategori' => 'Frozen Food',
                'stok' => 25,
                'gambar' => 'images/dumpling.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Smoke Beef Premium',
                'deskripsi' => 'Daging sapi asap pilihan, cocok untuk sandwich atau sarapan pagi.',
                'harga' => 45000,
                'kategori' => 'Olahan Daging',
                'stok' => 20,
                'gambar' => 'images/smokebeef.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}