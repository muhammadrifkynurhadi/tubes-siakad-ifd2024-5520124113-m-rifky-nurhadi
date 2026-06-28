<?php

namespace Database\Seeders;

use App\Models\MataKuliah;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class MataKuliahSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['kode_matakuliah' => 'IF010101', 'nama_matakuliah' => 'Pemrograman Web II', 'sks' => 3],
            ['kode_matakuliah' => 'IF010102', 'nama_matakuliah' => 'Basis Data', 'sks' => 3],
            ['kode_matakuliah' => 'IF010103', 'nama_matakuliah' => 'Struktur Data', 'sks' => 3],
            ['kode_matakuliah' => 'IF010104', 'nama_matakuliah' => 'Jaringan Komputer', 'sks' => 2],
            ['kode_matakuliah' => 'IF010105', 'nama_matakuliah' => 'Rekayasa Perangkat Lunak', 'sks' => 3],
        ];

        foreach ($data as $item) {
            MataKuliah::firstOrCreate(['kode_matakuliah' => $item['kode_matakuliah']], $item);
        }

        $faker = Faker::create('id_ID');
        $topics = [
            'Kecerdasan Buatan', 'Keamanan Siber', 'Pemrograman Mobile',
            'Interaksi Manusia dan Komputer', 'Pembelajaran Mesin',
            'Grafika Komputer', 'Teori Komputasi', 'Sistem Informasi',
            'Kriptografi', 'Internet of Things', 'Sistem Tertanam',
            'Komputasi Awan', 'Pengolahan Citra Digital', 'Analisis Algoritma',
            'Sistem Operasi', 'Arsitektur Komputer', 'Kalkulus Lanjut'
        ];

        shuffle($topics);
        $count = min(count($topics), 10);

        for ($i = 0; $i < $count; $i++) {
            $kode = $faker->unique()->numerify('IF0201##');
            $nama = substr($topics[$i], 0, 50);
            $sks = $faker->randomElement([2, 3, 4]);

            MataKuliah::firstOrCreate(
                ['kode_matakuliah' => $kode],
                [
                    'nama_matakuliah' => $nama,
                    'sks' => $sks
                ]
            );
        }
    }
}
