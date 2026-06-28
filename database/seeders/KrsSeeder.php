<?php

namespace Database\Seeders;

use App\Models\Krs;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use Illuminate\Database\Seeder;

class KrsSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['npm' => '2201000001', 'kode_matakuliah' => 'IF010101'],
            ['npm' => '2201000001', 'kode_matakuliah' => 'IF010102'],
            ['npm' => '2201000002', 'kode_matakuliah' => 'IF010101'],
            ['npm' => '2201000003', 'kode_matakuliah' => 'IF010103'],
        ];

        foreach ($data as $item) {
            Krs::firstOrCreate($item);
        }

        $students = Mahasiswa::all();
        $courses = MataKuliah::pluck('kode_matakuliah')->toArray();

        if ($students->isNotEmpty() && !empty($courses)) {
            foreach ($students as $student) {
                $numCourses = rand(2, 5);
                
                $studentCourses = $courses;
                shuffle($studentCourses);
                $selectedCourses = array_slice($studentCourses, 0, $numCourses);

                foreach ($selectedCourses as $courseCode) {
                    Krs::firstOrCreate([
                        'npm' => $student->npm,
                        'kode_matakuliah' => $courseCode
                    ]);
                }
            }
        }
    }
}
