<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quiz extends Model
{
    protected $fillable = [
        'teacher_id',
        'class_id',
        'class_name',
        'title',
        'description',
        'duration',
        'total_questions',
        'is_published',
        'material_pdf',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
        ];
    }

    // Relasi dengan Guru
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    // Relasi dengan Kelas
    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    // Relasi dengan Soal
    public function questions(): HasMany
    {
        return $this->hasMany(QuizQuestion::class);
    }

    // Relasi dengan Riwayat Pengerjaan
    public function attempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
    }
}
