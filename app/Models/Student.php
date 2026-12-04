<?php

namespace App\Models;

use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use HasUuid;
    use SoftDeletes;
    protected $fillable = [
        'uuid',
        'academic_program_id',
        'admission_session_id',
        'admission_number',
        'name',
        'email',
        'phone',
        'status',
    ];

    public function academicProgram()
    {
        return $this->belongsTo(AcademicProgram::class);
    }

    public function admissionSession()
    {
        return $this->belongsTo(AcademicSession::class, 'admission_session_id', 'id');
    }

    public function courses()
    {
        return $this->belongsToMany(Course::class, 'course_students')
            ->withPivot('semester_id', 'status')
            ->withTimestamps();
    }

    public function courseStudents()
    {
        return $this->hasMany(CourseStudent::class);
    }
}
