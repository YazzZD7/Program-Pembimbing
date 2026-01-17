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
        Schema::table('lecturers', function (Blueprint $table) {
            // Add new fields
            $table->string('nidn')->unique()->nullable()->after('nip');
            $table->text('lectures')->nullable()->after('nidn'); // Bidang keahlian
            
            // Remove old fields
            $table->dropColumn(['expertise', 'specialization', 'bio']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lecturers', function (Blueprint $table) {
            // Restore old fields
            $table->text('expertise')->nullable();
            $table->string('specialization')->nullable();
            $table->text('bio')->nullable();
            
            // Remove new fields
            $table->dropColumn(['nidn', 'lectures']);
        });
    }
};
