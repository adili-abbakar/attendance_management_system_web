<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttendanceRecord extends Model
{
    protected $fillable = [
        'course_student_id',
        'lecture_session_id',
    ];

    public function courseStudent()
    {
        return $this->belongsTo(CourseStudent::class);
    }

    public function lectureSession()
    {
        return $this->belongsTo(LectureSession::class);
    }
}
