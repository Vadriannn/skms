<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuestionSubmission extends Model
{
    use HasFactory;

    protected $table = 'question_submissions';

    protected $fillable = [
        'nrp',
        'pertanyaan',
        'status',
        'note',
        'faq_id',
        'user_id',
    ];

    /**
     * Email kampus mahasiswa otomatis dari 9 digit NRP UBAYA: s{nrp}@student.ubaya.ac.id.
     */
    public function getStudentEmailAttribute(): ?string
    {
        return $this->nrp ? 's' . $this->nrp . '@student.ubaya.ac.id' : null;
    }

    /**
     * Batas waktu maksimal jawaban tiket: 3x24 jam hari kerja (Senin-Jumat) sejak pengajuan.
     */
    public function getDueAtAttribute(): Carbon
    {
        $cursor = ($this->created_at ?? now())->copy()->timezone('Asia/Jakarta');

        if ($cursor->isWeekend()) {
            $cursor = $cursor->nextWeekday()->startOfDay();
        }

        return $cursor->addWeekdays(3);
    }

    /**
     * Cek apakah tiket berstatus overdue (masih pending dan melewati batas 3x24 jam hari kerja).
     */
    public function getIsOverdueAttribute(): bool
    {
        if ($this->status !== 'menunggu') {
            return false;
        }

        return now('Asia/Jakarta')->greaterThan($this->due_at);
    }

    public function faq()
    {
        return $this->belongsTo(Faq::class, 'faq_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
