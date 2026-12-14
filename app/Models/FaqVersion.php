<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FaqVersion extends Model
{
    use HasFactory;

    protected $fillable = [
        'faq_id',
        'version_number',
        'pertanyaan',
        'jawaban',
        'categories_snapshot',
        'file_lampiran',
        'file_nama_asli',
        'link_video',
        'status',
        'change_type',
        'change_note',
        'changed_by',
        'changed_at',
    ];

    protected $casts = [
        'version_number'      => 'integer',
        'categories_snapshot' => 'array',
        'changed_at'          => 'datetime',
    ];

    public function faq()
    {
        return $this->belongsTo(Faq::class, 'faq_id');
    }

    public function changedByUser()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
