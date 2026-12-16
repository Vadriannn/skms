<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Konversi nilai ENUM status, keputusan review, tipe vote, riwayat versi,
     * dan tipe log aktivitas ke Bahasa Indonesia secara konsisten, sekaligus
     * menambahkan status 'revisi' pada tabel faqs.
     */
    public function up(): void
    {
        // 1. Tabel faqs: status -> ENUM('draf', 'menunggu', 'revisi', 'terbit', 'ditolak', 'nonaktif')
        DB::statement("ALTER TABLE `faqs` MODIFY COLUMN `status` ENUM('draft', 'pending', 'published', 'rejected', 'inactive', 'draf', 'menunggu', 'revisi', 'terbit', 'ditolak', 'nonaktif') NOT NULL DEFAULT 'draf'");

        DB::statement("
            UPDATE `faqs`
            SET `status` = CASE `status`
                WHEN 'draft'     THEN 'draf'
                WHEN 'pending'   THEN 'menunggu'
                WHEN 'published' THEN 'terbit'
                WHEN 'rejected'  THEN 'ditolak'
                WHEN 'inactive'  THEN 'nonaktif'
                ELSE `status`
            END
        ");

        // Jika ada FAQ berstatus 'menunggu' yang review terakhirnya adalah permintaan revisi, ubah menjadi 'revisi'
        DB::statement("
            UPDATE `faqs` f
            INNER JOIN (
                SELECT r1.faq_id, r1.keputusan
                FROM `reviews` r1
                INNER JOIN (
                    SELECT faq_id, MAX(id) AS max_id
                    FROM `reviews`
                    GROUP BY faq_id
                ) r2 ON r1.id = r2.max_id
            ) lr ON lr.faq_id = f.id
            SET f.`status` = 'revisi'
            WHERE f.`status` = 'menunggu' AND lr.keputusan IN ('revision', 'revisi')
        ");

        DB::statement("ALTER TABLE `faqs` MODIFY COLUMN `status` ENUM('draf', 'menunggu', 'revisi', 'terbit', 'ditolak', 'nonaktif') NOT NULL DEFAULT 'draf'");

        // 2. Tabel reviews: keputusan -> ENUM('disetujui', 'revisi', 'ditolak')
        DB::statement("ALTER TABLE `reviews` MODIFY COLUMN `keputusan` ENUM('approved', 'rejected', 'revision', 'disetujui', 'revisi', 'ditolak') NOT NULL");

        DB::statement("
            UPDATE `reviews`
            SET `keputusan` = CASE `keputusan`
                WHEN 'approved' THEN 'disetujui'
                WHEN 'revision' THEN 'revisi'
                WHEN 'rejected' THEN 'ditolak'
                ELSE `keputusan`
            END
        ");

        DB::statement("ALTER TABLE `reviews` MODIFY COLUMN `keputusan` ENUM('disetujui', 'revisi', 'ditolak') NOT NULL");

        // 3. Tabel question_submissions: status -> ENUM('menunggu', 'terjawab')
        DB::statement("ALTER TABLE `question_submissions` MODIFY COLUMN `status` ENUM('pending', 'answered', 'menunggu', 'terjawab') NOT NULL DEFAULT 'menunggu'");

        DB::statement("
            UPDATE `question_submissions`
            SET `status` = CASE `status`
                WHEN 'pending'  THEN 'menunggu'
                WHEN 'answered' THEN 'terjawab'
                ELSE `status`
            END
        ");

        DB::statement("ALTER TABLE `question_submissions` MODIFY COLUMN `status` ENUM('menunggu', 'terjawab') NOT NULL DEFAULT 'menunggu'");

        // 4. Tabel faq_helpful_votes: vote_type -> ENUM('membantu', 'tidak_membantu')
        DB::statement("
            UPDATE `faq_helpful_votes`
            SET `vote_type` = CASE `vote_type`
                WHEN 'helpful'        THEN 'membantu'
                WHEN 'not_helpful'    THEN 'tidak_membantu'
                WHEN 'membantu'       THEN 'membantu'
                WHEN 'tidak_membantu' THEN 'tidak_membantu'
                ELSE 'membantu'
            END
        ");

        DB::statement("ALTER TABLE `faq_helpful_votes` MODIFY COLUMN `vote_type` ENUM('membantu', 'tidak_membantu') NOT NULL DEFAULT 'membantu'");

        // 5. Tabel faq_versions: status & change_type ke Bahasa Indonesia
        DB::statement("
            UPDATE `faq_versions`
            SET `status` = CASE `status`
                WHEN 'draft'     THEN 'draf'
                WHEN 'pending'   THEN 'menunggu'
                WHEN 'published' THEN 'terbit'
                WHEN 'rejected'  THEN 'ditolak'
                WHEN 'inactive'  THEN 'nonaktif'
                ELSE `status`
            END,
            `change_type` = CASE `change_type`
                WHEN 'created'     THEN 'dibuat'
                WHEN 'submitted'   THEN 'diajukan'
                WHEN 'revised'     THEN 'direvisi'
                WHEN 'approved'    THEN 'disetujui'
                WHEN 'rejected'    THEN 'ditolak'
                WHEN 'deactivated' THEN 'dinonaktifkan'
                WHEN 'replaced'    THEN 'digantikan'
                WHEN 'updated'     THEN 'diperbarui'
                ELSE `change_type`
            END
        ");

        DB::statement("ALTER TABLE `faq_versions` MODIFY COLUMN `status` ENUM('draf', 'menunggu', 'revisi', 'terbit', 'ditolak', 'nonaktif') NOT NULL DEFAULT 'draf'");
        DB::statement("ALTER TABLE `faq_versions` MODIFY COLUMN `change_type` ENUM('dibuat', 'diajukan', 'direvisi', 'disetujui', 'ditolak', 'dinonaktifkan', 'digantikan', 'diperbarui') NOT NULL DEFAULT 'dibuat'");

        // 6. Tabel activity_logs: konsistensikan nilai tipe ke Bahasa Indonesia
        DB::statement("
            UPDATE `activity_logs`
            SET `tipe` = CASE `tipe`
                WHEN 'general' THEN 'umum'
                WHEN 'auth'    THEN 'autentikasi'
                WHEN 'user'    THEN 'pengguna'
                ELSE `tipe`
            END
        ");
    }

    /**
     * Kembalikan nilai ENUM ke bahasa Inggris jika rollback.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE `faqs` MODIFY COLUMN `status` ENUM('draf', 'menunggu', 'revisi', 'terbit', 'ditolak', 'nonaktif', 'draft', 'pending', 'published', 'rejected', 'inactive') NOT NULL DEFAULT 'draft'");
        DB::statement("
            UPDATE `faqs`
            SET `status` = CASE `status`
                WHEN 'draf'     THEN 'draft'
                WHEN 'menunggu' THEN 'pending'
                WHEN 'revisi'   THEN 'pending'
                WHEN 'terbit'   THEN 'published'
                WHEN 'ditolak'  THEN 'rejected'
                WHEN 'nonaktif' THEN 'inactive'
                ELSE `status`
            END
        ");
        DB::statement("ALTER TABLE `faqs` MODIFY COLUMN `status` ENUM('draft', 'pending', 'published', 'rejected', 'inactive') NOT NULL DEFAULT 'draft'");

        DB::statement("ALTER TABLE `reviews` MODIFY COLUMN `keputusan` ENUM('disetujui', 'revisi', 'ditolak', 'approved', 'revision', 'rejected') NOT NULL");
        DB::statement("
            UPDATE `reviews`
            SET `keputusan` = CASE `keputusan`
                WHEN 'disetujui' THEN 'approved'
                WHEN 'revisi'    THEN 'revision'
                WHEN 'ditolak'   THEN 'rejected'
                ELSE `keputusan`
            END
        ");
        DB::statement("ALTER TABLE `reviews` MODIFY COLUMN `keputusan` ENUM('approved', 'rejected', 'revision') NOT NULL");

        DB::statement("ALTER TABLE `question_submissions` MODIFY COLUMN `status` ENUM('menunggu', 'terjawab', 'pending', 'answered') NOT NULL DEFAULT 'pending'");
        DB::statement("
            UPDATE `question_submissions`
            SET `status` = CASE `status`
                WHEN 'menunggu' THEN 'pending'
                WHEN 'terjawab' THEN 'answered'
                ELSE `status`
            END
        ");
        DB::statement("ALTER TABLE `question_submissions` MODIFY COLUMN `status` ENUM('pending', 'answered') NOT NULL DEFAULT 'pending'");

        DB::statement("ALTER TABLE `faq_helpful_votes` MODIFY COLUMN `vote_type` VARCHAR(20) NOT NULL DEFAULT 'helpful'");
        DB::statement("
            UPDATE `faq_helpful_votes`
            SET `vote_type` = CASE `vote_type`
                WHEN 'membantu'       THEN 'helpful'
                WHEN 'tidak_membantu' THEN 'not_helpful'
                ELSE `vote_type`
            END
        ");

        DB::statement("ALTER TABLE `faq_versions` MODIFY COLUMN `status` VARCHAR(30) NOT NULL DEFAULT 'draft'");
        DB::statement("ALTER TABLE `faq_versions` MODIFY COLUMN `change_type` VARCHAR(40) NOT NULL DEFAULT 'created'");
        DB::statement("
            UPDATE `faq_versions`
            SET `status` = CASE `status`
                WHEN 'draf'     THEN 'draft'
                WHEN 'menunggu' THEN 'pending'
                WHEN 'revisi'   THEN 'pending'
                WHEN 'terbit'   THEN 'published'
                WHEN 'ditolak'  THEN 'rejected'
                WHEN 'nonaktif' THEN 'inactive'
                ELSE `status`
            END,
            `change_type` = CASE `change_type`
                WHEN 'dibuat'        THEN 'created'
                WHEN 'diajukan'      THEN 'submitted'
                WHEN 'direvisi'      THEN 'revised'
                WHEN 'disetujui'     THEN 'approved'
                WHEN 'ditolak'       THEN 'rejected'
                WHEN 'dinonaktifkan' THEN 'deactivated'
                WHEN 'digantikan'    THEN 'replaced'
                WHEN 'diperbarui'    THEN 'updated'
                ELSE `change_type`
            END
        ");

        DB::statement("
            UPDATE `activity_logs`
            SET `tipe` = CASE `tipe`
                WHEN 'umum'        THEN 'general'
                WHEN 'autentikasi' THEN 'auth'
                WHEN 'pengguna'    THEN 'user'
                ELSE `tipe`
            END
        ");
    }
};
