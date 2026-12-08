<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\DyesthaItem>
 */
class DyesthaItemFactory extends Factory
{
    public function definition(): array
    {
        $aksi = fake()->randomElement([
            'Perancangan', 'Implementasi', 'Pengujian', 'Perbaikan',
            'Optimasi', 'Integrasi', 'Dokumentasi', 'Pembaruan'
        ]);

        $modul = fake()->randomElement([
            'Halaman Dashboard Utama', 'Fitur Pencarian Data', 'Validasi Form Input',
            'Sistem Autentikasi Pengguna', 'Struktur Tabel Database', 'Tampilan Responsif Mobile',
            'Fitur Ekspor Laporan', 'Middleware Hak Akses', 'Notifikasi Aksi CRUD'
        ]);

        $keteranganList = [
            'Menyesuaikan alur kerja fitur agar lebih mudah digunakan oleh pengguna.',
            'Memastikan seluruh data tersimpan dengan validasi yang sesuai di sisi server.',
            'Melakukan pengecekan ulang terhadap tampilan antarmuka pada berbagai ukuran layar.',
            'Menyelesaikan bug minor yang ditemukan saat pengujian bersama tim.',
            'Menyusun struktur kode agar lebih rapi dan mudah dikelola ke depannya.',
        ];

        return [
            'judul' => "{$aksi} {$modul}",
            'keterangan' => fake()->optional(0.8)->randomElement($keteranganList),
        ];
    }
}