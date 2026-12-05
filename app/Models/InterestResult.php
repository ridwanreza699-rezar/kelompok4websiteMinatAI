<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InterestResult extends Model
{
    protected $fillable = [
        'student_id',
        'survey_id',
        'total_score',
        'percentage',
        'category',
        'analysis',
    ];

    protected function casts(): array
    {
        return [
            'student_id' => 'integer',
            'survey_id' => 'integer',
            'total_score' => 'integer',
            'percentage' => 'decimal:2',
        ];
    }

    // Relasi siswa
    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    // Relasi angket
    public function survey(): BelongsTo
    {
        return $this->belongsTo(InterestSurvey::class, 'survey_id');
    }
}
