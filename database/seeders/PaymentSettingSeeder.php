<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaymentSettingSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('payment_settings')->insert([
            [
                'bank_name' => 'Bank Central Asia (BCA)',
                'account_number' => '8830192833',
                'account_name' => 'Politeknik Takumi Indonesia',
                'qris' => null,
                'description' => 'Transfer ke rekening resmi Takumi Festival',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}