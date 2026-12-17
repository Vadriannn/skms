<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan foreign key nullable faq_id pada tabel activity_logs
     * agar log aktivitas terkait FAQ dapat merujuk langsung ke tabel faqs
     * tanpa merusak log non-FAQ (login/logout, kategori, user, fakultas, dll.).
     */
    public function up(): void
    {
        Schema::table('activity_logs', function (Blueprint $table) {
            if (!Schema::hasColumn('activity_logs', 'faq_id')) {
                $table->foreignId('faq_id')
                    ->nullable()
                    ->after('user_id')
                    ->constrained('faqs')
                    ->nullOnDelete();
            }
        });
    }

    /**
     * Menghapus foreign key dan kolom faq_id jika rollback.
     */
    public function down(): void
    {
        Schema::table('activity_logs', function (Blueprint $table) {
            if (Schema::hasColumn('activity_logs', 'faq_id')) {
                $table->dropConstrainedForeignId('faq_id');
            }
        });
    }
};
