<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Participant;
use App\Models\Registration;
use App\Models\Payment;
use App\Models\Competition;

class UserParticipantSeeder extends Seeder
{
    public function run(): void
    {
        $participantRoleId = DB::table('roles')->where('name', 'participant')->value('id');

        $competitions = Competition::all()->keyBy('name');

        $data = [
            'Coswalk'         => 100,
            'Nihonggo Shiken' => 70,
            'Karauke'         => 80,
        ];

        $userNumber = 1;

        foreach ($data as $compName => $quota) {
            $competition = $competitions->get($compName);

            if (!$competition) {
                $this->command->warn("Kompetisi '{$compName}' tidak ditemukan, skip.");
                continue;
            }

            $this->command->info("Seeding {$quota} peserta untuk {$compName}...");

            for ($i = 1; $i <= $quota; $i++) {
                $paddedNo  = str_pad($userNumber, 4, '0', STR_PAD_LEFT);
                $fullName  = $this->randomFirstName() . ' ' . $this->randomLastName();
                $email     = "peserta{$paddedNo}@takumi.test";
                $nim       = "NIM{$paddedNo}";
                $phone     = '08' . rand(100000000, 999999999);
                $compNum   = $competition->id_competition . '-' . str_pad($i, 3, '0', STR_PAD_LEFT);
                $institution = $this->randomInstitution();

                $user = User::create([
                    'role_id'     => $participantRoleId,
                    'name'        => $fullName,
                    'email'       => $email,
                    'phone'       => $phone,
                    'institution' => $institution,
                    'password'    => Hash::make('password'),
                ]);

                Participant::create([
                    'user_id'     => $user->id,
                    'full_name'   => $fullName,
                    'nim'         => $nim,
                    'phone'       => $phone,
                    'institution' => $institution,
                    'address'     => 'Jl. Contoh No. ' . rand(1, 100),
                ]);

                $registration = Registration::create([
                    'user_id'             => $user->id,
                    'competition_id'      => $competition->id,
                    'competition_number'  => $compNum,
                    'status'              => 'pending',
                    'verification_status' => 'waiting',
                ]);

                // 50% peserta sudah kirim bukti bayar
                if ($i % 2 === 0) {
                    Payment::create([
                        'registration_id' => $registration->id,
                        'amount'          => $competition->registration_fee,
                        'sender_name'     => $fullName,
                        'bank_name'       => $this->randomBank(),
                        'account_no'      => '1234' . rand(100000, 999999),
                        'transfer_date'   => now()->subDays(rand(1, 10))->toDateString(),
                        'transfer_time'   => now()->format('H:i'),
                        'submitted_at'    => now()->subDays(rand(1, 10)),
                        'status'          => 'pending',
                    ]);
                }

                $userNumber++;
            }
        }

        $this->command->info('Selesai! Total ' . ($userNumber - 1) . ' peserta dibuat.');
    }

    private function randomFirstName(): string
    {
        $names = [
            'Andi', 'Budi', 'Citra', 'Dewi', 'Eko', 'Fitri', 'Galih', 'Hana',
            'Irfan', 'Joko', 'Kartika', 'Lina', 'Muhamad', 'Nisa', 'Omar',
            'Putri', 'Qori', 'Rizky', 'Siti', 'Taufik', 'Ulfa', 'Vina',
            'Wahyu', 'Yoga', 'Zahra', 'Agus', 'Bagas', 'Cindy', 'Dian',
        ];
        return $names[array_rand($names)];
    }

    private function randomLastName(): string
    {
        $names = [
            'Pratama', 'Santoso', 'Wijaya', 'Kusuma', 'Rahayu', 'Hidayat',
            'Saputra', 'Nugroho', 'Wibowo', 'Setiawan', 'Permata', 'Lestari',
            'Kurniawan', 'Firmansyah', 'Maulana', 'Pramudita', 'Suryadi',
            'Gunawan', 'Hartono', 'Indrawati', 'Jatmiko', 'Kristianto',
        ];
        return $names[array_rand($names)];
    }

    private function randomInstitution(): string
    {
        $list = [
            'Universitas Indonesia',
            'Universitas Gadjah Mada',
            'Institut Teknologi Bandung',
            'Universitas Brawijaya',
            'Universitas Airlangga',
            'Politeknik Negeri Jakarta',
            'SMAN 1 Jakarta',
            'SMAN 3 Karawang',
            'SMK Telkom Bandung',
            'Universitas Padjadjaran',
        ];
        return $list[array_rand($list)];
    }

    private function randomBank(): string
    {
        $banks = ['BCA', 'BNI', 'BRI', 'Mandiri', 'BSI', 'CIMB Niaga'];
        return $banks[array_rand($banks)];
    }
}