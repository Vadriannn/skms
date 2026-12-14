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
        Schema::dropIfExists('students');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('students')) {
            Schema::create('students', function (Blueprint $table) {
                $table->id();
                $table->string('nrp', 9)->unique();
                $table->string('nama', 150)->nullable();
                $table->foreignId('faculty_id')->constrained('faculties')->restrictOnDelete();
                $table->foreignId('study_program_id')->constrained('study_programs')->restrictOnDelete();
                $table->unsignedSmallInteger('angkatan');
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }
    }
};
