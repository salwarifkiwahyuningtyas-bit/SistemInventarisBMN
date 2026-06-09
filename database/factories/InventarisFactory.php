<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class InventarisFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kode_aset' => fake()->unique()->numerify('A####'),

            'nama_barang' => fake()->randomElement([
                'Laptop Lenovo',
                'Proyektor Epson',
                'Kursi Dosen',
                'Meja Kerja',
                'Printer Canon',
                'Mobil Operasional'
            ]),

            'kategori' => fake()->randomElement([
                'Mebel',
                'Elektronik',
                'Kendaraan'
            ]),

            'lokasi' => fake()->randomElement([
                'Ruang Dosen TI',
                'Ruang Dosen SI',
                'Laboratorium Komputer',
                'Ruang Akademik',
                'Ruang TU'
            ]),

            'tanggal_diterima' => fake()->date(),

            'kondisi' => fake()->randomElement([
                'Baik',
                'Rusak ringan',
                'Rusak berat'
            ]),
        ];
    }
}