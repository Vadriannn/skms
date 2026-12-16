<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuestionFollowup extends Model
{
    use HasFactory;

    protected $table = 'question_followups';

    protected $fillable = [
        'question_submission_id',
        'sender_type',
        'user_id',
        'faq_id',
        'message',
        'foto_lampiran',
        'foto_nama_asli',
        'link_video',
    ];

    public function submission()
    {
        return $this->belongsTo(QuestionSubmission::class, 'question_submission_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function faq()
    {
        return $this->belongsTo(Faq::class, 'faq_id');
    }
}

