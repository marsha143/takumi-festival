<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
 public function up(): void
{
    Schema::table('registrations', function (Blueprint $table) {
        if (!Schema::hasColumn('registrations', 'verification_status')) {
            $table->enum('verification_status', ['waiting', 'verified', 'rejected'])
                  ->default('waiting')
                  ->after('status');
        }
        if (!Schema::hasColumn('registrations', 'rejection_reason')) {
            $table->text('rejection_reason')->nullable()->after('verification_status');
        }
        if (!Schema::hasColumn('registrations', 'verified_at')) {
            $table->timestamp('verified_at')->nullable()->after('rejection_reason');
        }
        if (!Schema::hasColumn('registrations', 'verified_by')) {
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete()->after('verified_at');
        }
    });
}

    public function down(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->dropForeign(['verified_by']);
            $table->dropColumn(['verification_status', 'rejection_reason', 'verified_at', 'verified_by']);
        });
    }
};