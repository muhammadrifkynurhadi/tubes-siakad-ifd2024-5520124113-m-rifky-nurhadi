<?php

namespace Database\Seeders;

use App\Models\Jadwal;
use App\Models\MataKuliah;
use App\Models\Dosen;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class JadwalSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['kode_matakuliah' => 'IF010101', 'nidn' => '1001000001', 'kelas' => 'A', 'hari' => 'Senin', 'jam' => '08:00'],
            ['kode_matakuliah' => 'IF010102', 'nidn' => '1001000002', 'kelas' => 'A', 'hari' => 'Selasa', 'jam' => '10:00'],
            ['kode_matakuliah' => 'IF010103', 'nidn' => '1001000003', 'kelas' => 'B', 'hari' => 'Rabu', 'jam' => '13:00'],
            ['kode_matakuliah' => 'IF010104', 'nidn' => '1001000004', 'kelas' => 'A', 'hari' => 'Kamis', 'jam' => '08:00'],
        ];

        foreach ($data as $item) {
            Jadwal::firstOrCreate($item);
        }

        $faker = Faker::create('id_ID');
        $courses = MataKuliah::pluck('kode_matakuliah')->toArray();
        $dosens = Dosen::pluck('nidn')->toArray();

        if (!empty($courses) && !empty($dosens)) {
            $hariOptions = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            $jamOptions = ['08:00', '09:00', '10:00', '13:00', '14:00', '15:30'];
            $kelasOptions = ['A', 'B', 'C', 'D'];

            for ($i = 0; $i < 15; $i++) {
                $kodeMatakuliah = $faker->randomElement($courses);
                $nidn = $faker->randomElement($dosens);
                $kelas = $faker->randomElement($kelasOptions);
                $hari = $faker->randomElement($hariOptions);
                $jam = $faker->randomElement($jamOptions);

                Jadwal::firstOrCreate([
                    'kode_matakuliah' => $kodeMatakuliah,
                    'nidn' => $nidn,
                    'kelas' => $kelas,
                    'hari' => $hari,
                    'jam' => $jam
                ]);
            }
        }
    }
}
