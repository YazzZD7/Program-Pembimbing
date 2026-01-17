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
        Schema::table('students', function (Blueprint $table) {
            $table->decimal('ipk', 3, 2)->nullable()->after('semester'); // IPK 0.00 - 4.00
            $table->enum('konsentrasi', [
                'Applied Networking',
                'Applied Database',
                'Interfacing System',
                'Game & Multimedia',
                'Information Technology'
            ])->nullable()->after('ipk');
            $table->year('tahun_angkatan')->nullable()->after('konsentrasi');
            $table->enum('gender', ['Laki-laki', 'Perempuan'])->nullable()->after('tahun_angkatan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn(['ipk', 'konsentrasi', 'tahun_angkatan', 'gender']);
        });
    }
};
