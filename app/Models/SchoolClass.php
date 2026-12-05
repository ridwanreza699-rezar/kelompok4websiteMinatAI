<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class SchoolClass extends Model
{
    protected $table = 'classes';

    protected $fillable = [
        'name',
        'grade_level',
        'academic_year',
        'description',
    ];

    public function teachers(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'teacher_classes',
            'class_id',
            'teacher_id'
        )->withTimestamps();
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'student_classes',
            'class_id',
            'student_id'
        )->withPivot('academic_year')->withTimestamps();
    }
}