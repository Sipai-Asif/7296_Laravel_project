<?php

namespace Database\Seeders;

use App\Models\BonafideCertificate;
use Illuminate\Database\Seeder;

class BonafideSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['Asif Sipai',   'MU240123456', 'B.Tech. (Computer Engineering)'],
            ['Priya Patel',  'MU240123457', 'B.Tech. (Computer Engineering)'],
            ['Amit Joshi',   'MU240123458', 'B.Tech. (Information Technology)'],
        ];

        foreach ($rows as [$name, $enr, $course]) {
            BonafideCertificate::create([
                'student_name'  => $name,
                'enrollment_no' => $enr,
                'course'        => $course,
                'academic_year' => BonafideCertificate::defaultSession(),
                'issue_date'    => now()->toDateString(),
            ]);
        }
    }
}
