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
            'Optimasi', 'Integrasi', 'Dokumentasi', 'Pembaruan',
            'Validasi', 'Konfigurasi', 'Refaktorisasi', 'Penyesuaian',
        ]);

        $modul = fake()->randomElement([
            'Halaman Dashboard Utama', 'Fitur Pencarian Data', 'Validasi Form Input',
            'Sistem Autentikasi Pengguna', 'Struktur Tabel Database', 'Tampilan Responsif Mobile',
            'Fitur Ekspor Laporan', 'Middleware Hak Akses', 'Notifikasi Aksi CRUD',
            'Pagination Daftar Data', 'Filter Kategori dan Tanggal', 'Halaman Detail Data',
            'Manajemen Session Pengguna', 'Query Eloquent dan Relasi',
        ]);

        $keteranganList = [
            'Menyesuaikan alur kerja fitur agar lebih mudah digunakan oleh pengguna.',
            'Memastikan seluruh data tersimpan dengan validasi yang sesuai di sisi server.',
            'Melakukan pengecekan ulang terhadap tampilan antarmuka pada berbagai ukuran layar.',
            'Menyelesaikan bug minor yang ditemukan saat pengujian bersama tim.',
            'Menyusun struktur kode agar lebih rapi dan mudah dikelola ke depannya.',
            'Mempercepat waktu muat halaman dengan merapikan pemanggilan data dari database.',
            'Menambahkan pesan peringatan yang informatif ketika input pengguna tidak valid.',
            'Menyelaraskan gaya komponen tombol dan tabel dengan panduan desain aplikasi.',
            'Memastikan hak akses setiap pengguna berjalan sesuai peran masing-masing.',
            'Melengkapi catatan teknis penggunaan fitur untuk kebutuhan presentasi proyek.',
        ];

        return [
            'judul' => "{$aksi} {$modul}",
            'keterangan' => fake()->optional(0.85)->randomElement($keteranganList),
        ];
    }
}