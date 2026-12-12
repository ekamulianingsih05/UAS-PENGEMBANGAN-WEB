<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\KeuanganGede>
 */
class KeuanganGedeFactory extends Factory
{
    public function definition(): array
    {
        $jenis = fake()->randomElement(['pemasukan', 'pengeluaran']);

        if ($jenis === 'pemasukan') {
            $kategori = fake()->randomElement([
                'Gaji', 'Proyek Freelance', 'Jasa Desain', 'Bonus',
                'Uang Saku', 'Komisi Penjualan', 'Honor Kegiatan', 'Pengembalian Dana',
            ]);
            $keterangan = fake()->randomElement([
                'Pembayaran termin proyek pembuatan aplikasi web',
                'Pemasukan rutin bulanan',
                'Pelunasan jasa desain antarmuka dan aset grafis',
                'Transfer dana tambahan untuk kebutuhan operasional',
                'Bonus penyelesaian target proyek tepat waktu',
                'Honor pembuatan prototipe UI/UX aplikasi mobile',
                'Pembayaran jasa pemeliharaan dan perbaikan bug website',
                'Penerimaan dana bantuan kegiatan mahasiswa',
                'Pelunasan pembuatan landing page promosi produk',
                'Transfer uang saku bulanan dari keluarga',
            ]);
            $nominal = fake()->numberBetween(500, 5000) * 1000;
        } else {
            $kategori = fake()->randomElement([
                'Konsumsi', 'Transportasi', 'Operasional', 'Tagihan',
                'Belanja Harian', 'Perlengkapan', 'Kesehatan', 'Pendidikan',
            ]);
            $keterangan = fake()->randomElement([
                'Pembelian makan siang dan minuman harian',
                'Pengisian bahan bakar dan biaya transportasi',
                'Pembayaran tagihan internet dan listrik bulanan',
                'Perpanjangan layanan domain dan hosting proyek',
                'Pembelian kebutuhan pokok dan perlengkapan kerja',
                'Biaya cetak dokumen dan kebutuhan tugas kuliah',
                'Pembelian kopi dan konsumsi saat kerja kelompok',
                'Biaya servis rutin dan penggantian oli kendaraan',
                'Langganan layanan cloud storage dan perangkat lunak',
                'Pembelian obat-obatan dan vitamin harian',
            ]);
            $nominal = fake()->numberBetween(15, 500) * 1000;
        }

        return [
            'tanggal' => fake()->dateTimeBetween('-6 months', 'now')->format('Y-m-d'),
            'jenis' => $jenis,
            'kategori' => $kategori,
            'keterangan' => $keterangan,
            'nominal' => $nominal,
        ];
    }
}