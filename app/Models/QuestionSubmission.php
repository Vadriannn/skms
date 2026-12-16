<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\URL;

class QuestionSubmission extends Model
{
    use HasFactory;

    public const MAX_STUDENT_FOLLOWUPS = 2;

    protected $table = 'question_submissions';

    protected $fillable = [
        'nrp',
        'pertanyaan',
        'status',
        'is_followup',
        'last_followup_at',
        'note',
        'foto_lampiran',
        'foto_nama_asli',
        'link_video',
        'faq_id',
        'user_id',
    ];

    protected $casts = [
        'is_followup'      => 'boolean',
        'last_followup_at' => 'datetime',
    ];

    /**
     * Email kampus mahasiswa otomatis dari 9 digit NRP UBAYA: s{nrp}@student.ubaya.ac.id.
     */
    public function getStudentEmailAttribute(): ?string
    {
        return $this->nrp ? 's' . $this->nrp . '@student.ubaya.ac.id' : null;
    }

    /**
     * Hitung jumlah pertanyaan lanjutan yang sudah diajukan mahasiswa pada tiket ini.
     */
    public function getStudentFollowupCountAttribute(): int
    {
        if ($this->relationLoaded('followups')) {
            return $this->followups->where('sender_type', 'student')->count();
        }

        return $this->exists
            ? $this->followups()->where('sender_type', 'student')->count()
            : 0;
    }

    /**
     * Cek apakah mahasiswa masih boleh mengajukan pertanyaan lanjutan (status terjawab & maksimal 2 kali).
     */
    public function getCanSubmitFollowupAttribute(): bool
    {
        return $this->status === 'terjawab'
            && $this->student_followup_count < self::MAX_STUDENT_FOLLOWUPS;
    }

    /**
     * Signed URL khusus agar mahasiswa dapat mengajukan pertanyaan lanjutan dari email.
     */
    public function getFollowupUrlAttribute(): ?string
    {
        if (empty($this->nrp) || empty($this->id)) {
            return null;
        }

        return URL::signedRoute('skms.tiket.followup', ['questionSubmission' => $this->id]);
    }

    /**
     * Batas waktu maksimal jawaban tiket: 3x24 jam hari kerja (Senin-Jumat)
     * dihitung dari waktu pertanyaan lanjutan terakhir (jika ada) atau created_at.
     */
    public function getDueAtAttribute(): Carbon
    {
        $baseTime = $this->last_followup_at ?? $this->created_at ?? now();
        $cursor   = $baseTime->copy()->timezone('Asia/Jakarta');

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

    public function followups()
    {
        return $this->hasMany(QuestionFollowup::class, 'question_submission_id')->oldest();
    }
}
