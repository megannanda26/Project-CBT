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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('nis', 20)->unique();
            $table->string('full_name');
            $table->string('grade_class'); // Contoh: "XI RPL 1"
            $table->enum('gender', ['L', 'P']);
            $table->string('phone_number')->nullable();
            $table->foreignId('extracurricular_id')->nullable()->constrained('extracurriculars')->nullOnDelete();
            $table->enum('registration_status', ['pending', 'accepted', 'rejected'])->default('pending');
            $table->dateTime('registered_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
