<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
{
    Schema::create('registrations', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->foreignId('competition_id')->constrained()->onDelete('cascade');
        $table->string('team_name')->nullable();
        $table->integer('member_count')->default(1);
        $table->json('member_names')->nullable();
        $table->string('competition_number')->nullable()->unique();
        $table->enum('status', ['pending', 'confirmed', 'rejected'])->default('pending');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
