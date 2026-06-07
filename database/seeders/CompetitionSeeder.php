<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Competition;

class CompetitionSeeder extends Seeder
{
    public function run(): void
    {
        $competitions = [
            [
                'id_competition'        => 'C2505',
                'name'                  => 'Coswalk',
                'description'           => 'Kompetisi cosplay berjalan dengan kostum terbaik.',
                'start_date'            => '2026-06-10',
                'registration_deadline' => '2026-06-03',
                'location'              => 'Living',
                'quota'                 => 100,
                'registration_fee'      => 150000,
                'status'                => 'active',
            ],
            [
                'id_competition'        => 'N2505',
                'name'                  => 'Nihonggo Shiken',
                'description'           => 'Ujian kemampuan bahasa Jepang tingkat mahasiswa.',
                'start_date'            => '2026-06-10',
                'registration_deadline' => '2026-06-02',
                'location'              => 'Gedung Takumi',
                'quota'                 => 70,
                'registration_fee'      => 150000,
                'status'                => 'active',
            ],
            [
                'id_competition'        => 'K2505',
                'name'                  => 'Karauke',
                'description'           => 'Kompetisi karaoke berhadiah untuk mahasiswa.',
                'start_date'            => '2026-06-10',
                'registration_deadline' => '2026-06-04',
                'location'              => 'Living',
                'quota'                 => 80,
                'registration_fee'      => 150000,
                'status'                => 'active',
            ],
        ];

        foreach ($competitions as $comp) {
            Competition::updateOrCreate(
                [
                    'id_competition' => $comp['id_competition']
                ],
                $comp
            );
        }
    }
}