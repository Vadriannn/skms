<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ActivityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'faq_id',
        'aktivitas',
        'tipe',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function faq()
    {
        return $this->belongsTo(Faq::class, 'faq_id');
    }

    /**
     * Helper statis untuk merekam aktivitas secara cepat.
     */
    public static function log(string $aktivitas, string $tipe = 'umum', ?int $userId = null, ?int $faqId = null): self
    {
        return self::create([
            'user_id'   => $userId ?? auth()->id(),
            'faq_id'    => $faqId,
            'aktivitas' => Str::limit($aktivitas, 252, '...'),
            'tipe'      => Str::limit($tipe, 50, ''),
        ]);
    }

    /**
     * Scope filter kategori utama pemantauan: auth | validasi | crud.
     */
    public function scopeInCategory(Builder $query, string $category): Builder
    {
        if ($category === 'auth') {
            return $query->whereIn('tipe', ['autentikasi', 'auth']);
        }

        if ($category === 'validasi') {
            return $query->where(function (Builder $q) {
                $q->where('tipe', 'validasi')
                  ->orWhere(function (Builder $legacy) {
                      $legacy->where('tipe', 'faq')
                             ->where(function (Builder $text) {
                                 $text->where('aktivitas', 'like', '%menyetujui FAQ%')
                                      ->orWhere('aktivitas', 'like', '%mengajukan revisi%')
                                      ->orWhere('aktivitas', 'like', '%menolak FAQ%');
                             });
                  });
            });
        }

        if ($category === 'crud') {
            return $query->whereNotIn('tipe', ['autentikasi', 'auth', 'validasi'])
                         ->where(function (Builder $q) {
                             $q->where('tipe', '!=', 'faq')
                               ->orWhere(function (Builder $faq) {
                                   $faq->where('aktivitas', 'not like', '%menyetujui FAQ%')
                                       ->where('aktivitas', 'not like', '%mengajukan revisi%')
                                       ->where('aktivitas', 'not like', '%menolak FAQ%');
                               });
                         });
        }

        return $query;
    }

    /**
     * Normalisasi tipe aktivitas (mengakomodasi log validasi lama bertipe 'faq').
     */
    public function getNormalizedTypeAttribute(): string
    {
        if (
            $this->tipe === 'faq' &&
            Str::contains($this->aktivitas, ['menyetujui FAQ', 'mengajukan revisi', 'menolak FAQ'])
        ) {
            return 'validasi';
        }

        return match ($this->tipe) {
            'auth'    => 'autentikasi',
            'user'    => 'pengguna',
            'general' => 'umum',
            ''        => 'umum',
            null      => 'umum',
            default   => $this->tipe,
        };
    }
}
