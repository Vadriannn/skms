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
        if (!Schema::hasTable('question_followups')) {
            Schema::create('question_followups', function (Blueprint $table) {
                $table->id();
                $table->foreignId('question_submission_id')->constrained('question_submissions')->cascadeOnDelete();
                $table->enum('sender_type', ['student', 'staff'])->index();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('faq_id')->nullable()->constrained('faqs')->nullOnDelete();
                $table->text('message')->nullable();
                $table->string('foto_lampiran', 255)->nullable();
                $table->string('foto_nama_asli', 255)->nullable();
                $table->string('link_video', 500)->nullable();
                $table->timestamps();
            });
        }

        Schema::table('question_submissions', function (Blueprint $table) {
            if (!Schema::hasColumn('question_submissions', 'is_followup')) {
                $table->boolean('is_followup')->default(false)->after('status');
            }
            if (!Schema::hasColumn('question_submissions', 'last_followup_at')) {
                $table->timestamp('last_followup_at')->nullable()->after('is_followup');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('question_followups');

        Schema::table('question_submissions', function (Blueprint $table) {
            $cols = [];
            foreach (['is_followup', 'last_followup_at'] as $col) {
                if (Schema::hasColumn('question_submissions', $col)) {
                    $cols[] = $col;
                }
            }
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};

