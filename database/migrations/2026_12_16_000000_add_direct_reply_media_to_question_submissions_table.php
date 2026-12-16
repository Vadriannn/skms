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
        Schema::table('question_submissions', function (Blueprint $table) {
            if (!Schema::hasColumn('question_submissions', 'foto_lampiran')) {
                $table->string('foto_lampiran', 255)->nullable()->after('note');
            }
            if (!Schema::hasColumn('question_submissions', 'foto_nama_asli')) {
                $table->string('foto_nama_asli', 255)->nullable()->after('foto_lampiran');
            }
            if (!Schema::hasColumn('question_submissions', 'link_video')) {
                $table->string('link_video', 500)->nullable()->after('foto_nama_asli');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('question_submissions', function (Blueprint $table) {
            $columns = [];
            foreach (['foto_lampiran', 'foto_nama_asli', 'link_video'] as $col) {
                if (Schema::hasColumn('question_submissions', $col)) {
                    $columns[] = $col;
                }
            }
            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
