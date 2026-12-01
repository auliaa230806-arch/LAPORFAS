<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::updateOrCreate(
            ['nama_kategori' => 'Infrastruktur'],
            ['deskripsi' => 'Pengaduan jalan dan fasilitas umum']
        );

        Category::updateOrCreate(
            ['nama_kategori' => 'Kebersihan'],
            ['deskripsi' => 'Pengaduan sampah dan lingkungan']
        );

        Category::updateOrCreate(
            ['nama_kategori' => 'Penerangan Jalan'],
            ['deskripsi' => 'Pengaduan lampu jalan dan penerangan']
        );

        Category::updateOrCreate(
            ['nama_kategori' => 'Drainase'],
            ['deskripsi' => 'Pengaduan saluran air dan drainase']
        );

        Category::updateOrCreate(
            ['nama_kategori' => 'Fasilitas Umum'],
            ['deskripsi' => 'Pengaduan fasilitas umum lainnya']
        );
    }
}
