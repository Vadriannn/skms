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
        Schema::table('faqs', function (Blueprint $table) {
            if (!Schema::hasColumn('faqs', 'parent_faq_id')) {
                $table->foreignId('parent_faq_id')
                    ->nullable()
                    ->after('user_id')
                    ->constrained('faqs')
                    ->nullOnDelete();
            }
            if (!Schema::hasColumn('faqs', 'version_number')) {
                $table->unsignedInteger('version_number')
                    ->default(1)
                    ->after('parent_faq_id');
            }
        });

        Schema::create('faq_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('faq_id')->constrained('faqs')->cascadeOnDelete();
            $table->unsignedInteger('version_number')->default(1);
            $table->text('pertanyaan');
            $table->longText('jawaban');
            $table->json('categories_snapshot')->nullable();
            $table->string('file_lampiran')->nullable();
            $table->string('file_nama_asli')->nullable();
            $table->string('link_video', 500)->nullable();
            $table->string('status', 30)->default('draft');
            $table->string('change_type', 40)->default('created');
            $table->text('change_note')->nullable();
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('changed_at')->useCurrent();
            $table->timestamps();

            $table->index(['faq_id', 'version_number']);
            $table->index(['faq_id', 'status']);
        });

        // Backfill versi awal (v1) untuk seluruh FAQ yang sudah ada di database
        $existingFaqs = DB::table('faqs')->orderBy('id')->get();
        if ($existingFaqs->isNotEmpty()) {
            $catMap = DB::table('category_faq')
                ->join('categories', 'categories.id', '=', 'category_faq.category_id')
                ->select('category_faq.faq_id', 'categories.nama')
                ->get()
                ->groupBy('faq_id');

            $now = now();
            foreach ($existingFaqs as $faq) {
                $catNames = isset($catMap[$faq->id])
                    ? $catMap[$faq->id]->pluck('nama')->values()->all()
                    : [];

                DB::table('faq_versions')->insert([
                    'faq_id'              => $faq->id,
                    'version_number'      => 1,
                    'pertanyaan'          => $faq->pertanyaan,
                    'jawaban'             => $faq->jawaban,
                    'categories_snapshot' => json_encode($catNames),
                    'file_lampiran'       => $faq->file_lampiran,
                    'file_nama_asli'      => $faq->file_nama_asli,
                    'link_video'          => $faq->link_video,
                    'status'              => $faq->status,
                    'change_type'         => 'created',
                    'change_note'         => 'Versi awal FAQ tersimpan di sistem',
                    'changed_by'          => $faq->user_id,
                    'changed_at'          => $faq->updated_at ?? $faq->created_at ?? $now,
                    'created_at'          => $faq->created_at ?? $now,
                    'updated_at'          => $faq->updated_at ?? $now,
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('faq_versions');

        Schema::table('faqs', function (Blueprint $table) {
            if (Schema::hasColumn('faqs', 'parent_faq_id')) {
                $table->dropForeign(['parent_faq_id']);
                $table->dropColumn('parent_faq_id');
            }
            if (Schema::hasColumn('faqs', 'version_number')) {
                $table->dropColumn('version_number');
            }
        });
    }
};
