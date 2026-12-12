<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProyekBersamaSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // 1. Data tabel dyestha_items (5 data)
        DB::table('dyestha_items')->insert([
            [
                'judul' => 'Perancangan Wireframe Aplikasi',
                'keterangan' => 'Membuat sketsa antarmuka halaman utama dan alur navigasi pengguna.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'judul' => 'Integrasi Autentikasi Pengguna',
                'keterangan' => 'Menambahkan fitur login, register, dan pembatasan akses halaman.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'judul' => 'Pengujian Validasi Form',
                'keterangan' => 'Memastikan seluruh input wajib tervalidasi sebelum disimpan ke database.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'judul' => 'Optimasi Tampilan Responsif',
                'keterangan' => 'Menyesuaikan tata letak tabel dan tombol agar rapi di layar ponsel.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'judul' => 'Dokumentasi API & Panduan Pengguna',
                'keterangan' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // 2. Data tabel eka_skincares (5 data)
        DB::table('eka_skincares')->insert([
            [
                'nama_produk' => 'Low pH Good Morning Gel Cleanser',
                'merek' => 'COSRX',
                'kategori' => 'Facial Wash',
                'harga' => 145000,
                'stok' => 25,
                'deskripsi' => 'Pembersih wajah lembut dengan pH rendah untuk menjaga kelembapan alami kulit.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama_produk' => '5X Ceramide Barrier Repair Moisture Gel',
                'merek' => 'Skintific',
                'kategori' => 'Moisturizer',
                'harga' => 139000,
                'stok' => 40,
                'deskripsi' => 'Pelembap ringan untuk membantu memperbaiki dan memperkuat skin barrier.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama_produk' => '10% Niacinamide + Moisture Beet Serum',
                'merek' => 'Somethinc',
                'kategori' => 'Serum',
                'harga' => 115000,
                'stok' => 30,
                'deskripsi' => 'Serum pencerah wajah untuk menyamarkan noda hitam dan mengontrol minyak berlebih.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama_produk' => 'Hydrasoothe Sunscreen Gel SPF45 PA++++',
                'merek' => 'Azarine',
                'kategori' => 'Sunscreen',
                'harga' => 65000,
                'stok' => 50,
                'deskripsi' => 'Tabir surya bertekstur gel dingin yang cepat meresap tanpa whitecast.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama_produk' => 'Miraculous Refining Toner',
                'merek' => 'Avoskin',
                'kategori' => 'Toner',
                'harga' => 189000,
                'stok' => 15,
                'deskripsi' => 'Toner eksfoliasi dengan kandungan AHA, BHA, dan PHA untuk mengangkat sel kulit mati.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // 3. Data tabel keuangan_gede (5 data)
        DB::table('keuangan_gede')->insert([
            [
                'tanggal' => '2026-12-01',
                'jenis' => 'pemasukan',
                'kategori' => 'Gaji & Honor',
                'keterangan' => 'Pembayaran proyek pengembangan web tahap pertama',
                'nominal' => 2500000,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'tanggal' => '2026-12-03',
                'jenis' => 'pengeluaran',
                'kategori' => 'Konsumsi',
                'keterangan' => 'Belanja kebutuhan makan dan minum mingguan',
                'nominal' => 275000,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'tanggal' => '2026-12-05',
                'jenis' => 'pengeluaran',
                'kategori' => 'Tagihan & Internet',
                'keterangan' => 'Pembayaran paket internet bulanan',
                'nominal' => 350000,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'tanggal' => '2026-12-08',
                'jenis' => 'pemasukan',
                'kategori' => 'Freelance Desain',
                'keterangan' => 'Jasa pembuatan desain antarmuka landing page',
                'nominal' => 850000,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'tanggal' => '2026-12-10',
                'jenis' => 'pengeluaran',
                'kategori' => 'Transportasi',
                'keterangan' => 'Pengisian bahan bakar dan biaya parkir kampus',
                'nominal' => 120000,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}