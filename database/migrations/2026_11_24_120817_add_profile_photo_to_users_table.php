<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'profile_photo',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    // Relasi kelas yang diajar oleh Guru
    public function teachingClasses(): BelongsToMany
    {
        return $this->belongsToMany(
            SchoolClass::class,
            'teacher_classes',
            'teacher_id',
            'class_id'
        )->withTimestamps();
    }

    // Relasi kelas yang diikuti oleh Siswa
    public function enrolledClasses(): BelongsToMany
    {
        return $this->belongsToMany(
            SchoolClass::class,
            'student_classes',
            'student_id',
            'class_id'
        )->withPivot('academic_year')->withTimestamps();
    }
}
