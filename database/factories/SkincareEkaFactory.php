<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SkincareEka>
 */
class SkincareEkaFactory extends Factory
{
    public function definition(): array
    {
        $merek = fake()->randomElement([
            'COSRX', 'Skintific', 'Wardah', 'Azarine', 'Somethinc',
            'SKIN1004', 'The Ordinary', 'Some By Mi', 'Hada Labo', 'Garnier',
            'Avoskin', 'Cetaphil', 'Emina', 'Whitelab',
        ]);

        $kategori = fake()->randomElement([
            'Facial Wash', 'Toner', 'Serum', 'Moisturizer',
            'Sunscreen', 'Essence', 'Masker', 'Micellar Water',
            'Exfoliating Gel', 'Eye Cream',
        ]);

        $varian = fake()->randomElement([
            'Hydrating', 'Brightening', 'Acne Care', 'Barrier Repair',
            'Soothing', 'Daily Glow', 'Deep Clean', 'Gentle',
            'Calming', 'Pore Minimizing', 'Niacinamide', 'Centella',
        ]);

        $deskripsiList = [
            'Membantu menjaga kelembapan alami kulit serta memperkuat skin barrier sepanjang hari.',
            'Diformulasikan dengan tekstur ringan yang cepat meresap tanpa meninggalkan rasa lengket.',
            'Membantu mencerahkan kulit kusam, menyamarkan noda hitam, dan meratakan warna kulit.',
            'Menenangkan kulit kemerahan serta merawat kulit berjerawat agar tetap sehat dan bersih.',
            'Cocok digunakan untuk semua jenis kulit, termasuk kulit sensitif, pada pagi dan malam hari.',
            'Membersihkan sisa kotoran dan minyak berlebih tanpa membuat kulit terasa kering tertarik.',
            'Memberikan perlindungan optimal dari paparan sinar UVA dan UVB tanpa efek whitecast.',
            'Membantu mengangkat sel kulit mati secara lembut sehingga tekstur wajah terasa lebih halus.',
            'Menutrisi area kulit wajah agar tampak lebih segar, kenyal, dan terhidrasi optimal.',
            'Diperkaya bahan aktif penenang kulit untuk meredakan iritasi ringan akibat polusi.',
        ];

        return [
            'nama_produk' => "{$merek} {$varian} {$kategori}",
            'merek' => $merek,
            'kategori' => $kategori,
            'harga' => fake()->numberBetween(35, 350) * 1000,
            'stok' => fake()->numberBetween(0, 60),
            'deskripsi' => fake()->optional(0.9)->randomElement($deskripsiList),
        ];
    }
}