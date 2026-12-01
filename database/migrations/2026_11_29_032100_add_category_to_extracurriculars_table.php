<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('extracurriculars', function (Blueprint $table): void {
            $table->string('category')->nullable()->after('name');
        });

        DB::table('extracurriculars')
            ->whereNull('category')
            ->whereIn('name', ['Basket', 'Volly', 'Badminton'])
            ->update(['category' => 'Olahraga']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('extracurriculars', function (Blueprint $table): void {
            $table->dropColumn('category');
        });
    }
};
