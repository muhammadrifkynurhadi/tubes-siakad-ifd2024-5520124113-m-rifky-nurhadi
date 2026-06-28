<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use App\Models\Dosen;
use App\Models\User;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use Illuminate\Support\Facades\Hash;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['npm' => '2201000001', 'nidn' => '1001000001', 'nama' => 'M Rifky Nurhadi'],
            ['npm' => '2201000002', 'nidn' => '1001000001', 'nama' => 'Dewi Lestari'],
            ['npm' => '2201000003', 'nidn' => '1001000002', 'nama' => 'Fajar Nugroho'],
            ['npm' => '2201000004', 'nidn' => '1001000003', 'nama' => 'Maya Sari'],
        ];

        foreach ($data as $item) {
            Mahasiswa::firstOrCreate(['npm' => $item['npm']], $item);
        }

        $faker = Faker::create('id_ID');
        $dosens = Dosen::pluck('nidn')->toArray();

        for ($i = 0; $i < 20; $i++) {
            $npm = $faker->unique()->numerify('2201######');
            $nama = substr($faker->name, 0, 50);
            $nidn = !empty($dosens) ? $faker->randomElement($dosens) : null;

            Mahasiswa::firstOrCreate(
                ['npm' => $npm],
                [
                    'nidn' => $nidn,
                    'nama' => $nama
                ]
            );
        }

        // Seeding user login accounts for each student
        $students = Mahasiswa::all();
        foreach ($students as $student) {
            if ($student->npm === '2201000001') {
                User::firstOrCreate(
                    ['npm' => '2201000001'],
                    [
                        'name'     => 'M Rifky Nurhadi',
                        'email'    => 'rifky@unsur.ac.id',
                        'password' => Hash::make('123'),
                        'role'     => 'mahasiswa',
                    ]
                );
                continue;
            }

            $cleanName = str_replace([' ', "'", '"', '.', ','], '', strtolower($student->nama));
            $email = $cleanName . $student->npm . '@unsur.ac.id';

            User::firstOrCreate(
                ['npm' => $student->npm],
                [
                    'name'     => $student->nama,
                    'email'    => $email,
                    'password' => Hash::make('123'),
                    'role'     => 'mahasiswa',
                ]
            );
        }
    }
}
