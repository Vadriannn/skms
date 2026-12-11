<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Faculty extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode',
        'nama',
    ];

    public function studyPrograms()
    {
        return $this->hasMany(StudyProgram::class, 'faculty_id')->orderBy('kode');
    }
}
