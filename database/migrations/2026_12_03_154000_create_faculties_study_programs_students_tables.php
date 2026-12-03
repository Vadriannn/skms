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
        if (!Schema::hasTable('faculties')) {
            Schema::create('faculties', function (Blueprint $table) {
                $table->id();
                $table->string('kode', 2)->unique();
                $table->string('nama', 150);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('study_programs')) {
            Schema::create('study_programs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('faculty_id')->constrained('faculties')->cascadeOnDelete();
                $table->string('kode', 2);
                $table->string('nama', 150);
                $table->timestamps();

                $table->unique(['faculty_id', 'kode']);
            });
        }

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

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
        Schema::dropIfExists('study_programs');
        Schema::dropIfExists('faculties');
    }
};
