<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SurveyQuestion extends Model
{
    protected $fillable = [
        'survey_id',
        'question',
        'category',
        'question_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'question_order' => 'integer',
        ];
    }

    // Relasi ke angket
    public function survey(): BelongsTo
    {
        return $this->belongsTo(InterestSurvey::class, 'survey_id');
    }

    // Relasi ke jawaban siswa
    public function answers(): HasMany
    {
        return $this->hasMany(SurveyAnswer::class, 'question_id');
    }
}
