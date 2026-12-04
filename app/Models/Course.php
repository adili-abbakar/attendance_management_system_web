<?php

namespace App\Models;

use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model
{
    use HasUuid;
    use SoftDeletes;
    protected $fillable = [
        'uuid',
        'level_id',
        'title',
        'code',
        'units',
        'status',
    ];

    public function level()
    {
        return $this->belongsTo(Level::class);
    }

    public function courseStudents()
    {
        return $this->hasMany(CourseStudent::class);
    }

    public function students()
    {
        return $this->belongsToMany(Student::class, 'course_students')
            ->withPivot('semester_id', 'status')
            ->withTimestamps();
    }

    public function lectureSessions()
    {
        return $this->hasMany(LectureSession::class);
    }
}
