<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InterestSurvey extends Model
{
    protected $fillable = [
        'teacher_id',
        'title',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'teacher_id' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    // Relasi guru pembuat angket
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    // Relasi pertanyaan angket
    public function questions(): HasMany
    {
        return $this->hasMany(SurveyQuestion::class, 'survey_id');
    }

    // Relasi jawaban siswa
    public function answers(): HasMany
    {
        return $this->hasMany(SurveyAnswer::class, 'survey_id');
    }

    // Relasi hasil analisis minat
    public function results(): HasMany
    {
        return $this->hasMany(InterestResult::class, 'survey_id');
    }
}
