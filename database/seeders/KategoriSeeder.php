<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategoris = [
            [
                'nama' => 'Kegiatan Sekolah',
                'deskripsi' => 'Dokumentasi kegiatan dan acara sekolah',
                'status' => 'aktif',
            ],
            [
                'nama' => 'Prestasi Siswa',
                'deskripsi' => 'Penghargaan dan prestasi siswa',
                'status' => 'aktif',
            ],
            [
                'nama' => 'Fasilitas',
                'deskripsi' => 'Gedung dan fasilitas sekolah',
                'status' => 'aktif',
            ],
            [
                'nama' => 'Ekstrakurikuler',
                'deskripsi' => 'Kegiatan di luar jam pelajaran',
                'status' => 'aktif',
            ],
            [
                'nama' => 'Olahraga',
                'deskripsi' => 'Kegiatan olahraga dan turnamen',
                'status' => 'aktif',
            ],
        ];

        foreach ($kategoris as $kategori) {
            Kategori::updateOrCreate(
                ['nama' => $kategori['nama']],
                [
                    'deskripsi' => $kategori['deskripsi'],
                    'status' => 'aktif', // Pastikan selalu 'aktif'
                ]
            );
        }
    }
}
