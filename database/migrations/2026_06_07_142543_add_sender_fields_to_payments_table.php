<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('sender_name')->nullable()->after('registration_id');
            $table->string('bank_name', 100)->nullable()->after('sender_name');
            $table->string('account_no', 50)->nullable()->after('bank_name');
            $table->date('transfer_date')->nullable()->after('account_no');
            $table->time('transfer_time')->nullable()->after('transfer_date');
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn([
                'sender_name',
                'bank_name',
                'account_no',
                'transfer_date',
                'transfer_time',
            ]);
        });
    }
};