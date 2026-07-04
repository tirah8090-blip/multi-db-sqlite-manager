<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'name',
        'credits',
        'program_study_id',
        'dosen_id',
    ];

    public function programStudy()
    {
        return $this->belongsTo(ProgramStudy::class);
    }

    public function dosen()
    {
        return $this->belongsTo(Dosen::class);
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function students()
    {
        return $this->belongsToMany(Student::class, 'enrollments')
            ->withPivot('grade', 'status')
            ->withTimestamps();
    }
}
