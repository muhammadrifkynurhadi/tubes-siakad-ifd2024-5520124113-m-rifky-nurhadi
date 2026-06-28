<?php

namespace Database\Seeders;

use App\Models\Dosen;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class DosenSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nidn' => '1001000001', 'nama' => 'Dr. Budi Santoso, M.Kom'],
            ['nidn' => '1001000002', 'nama' => 'Siti Aminah, M.T.'],
            ['nidn' => '1001000003', 'nama' => 'Ahmad Fauzi, M.Cs'],
            ['nidn' => '1001000004', 'nama' => 'Rina Wulandari, M.Kom'],
        ];

        foreach ($data as $item) {
            Dosen::firstOrCreate(['nidn' => $item['nidn']], $item);
        }

        $faker = Faker::create('id_ID');
        $gelarBelakang = ['M.Kom', 'M.T.', 'M.Cs', 'M.Sc', 'Ph.D'];
        $gelarDepan = ['Dr.', 'Prof.', 'Ir.', ''];

        for ($i = 0; $i < 10; $i++) {
            $nidn = $faker->unique()->numerify('1001######');
            $namaDepan = $faker->randomElement($gelarDepan);
            $namaBelakang = $faker->randomElement($gelarBelakang);
            
            $nama = $faker->name;
            if ($namaDepan) {
                $nama = $namaDepan . ' ' . $nama;
            }
            $nama = $nama . ', ' . $namaBelakang;

            $nama = substr($nama, 0, 50);

            Dosen::firstOrCreate(['nidn' => $nidn], ['nama' => $nama]);
        }
    }
}
