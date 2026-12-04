<?php

namespace App\Models;

use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Model;

class AttendanceRecord extends Model
{
    use HasUuid;
    use SoftDeletes;
    protected $fillable = [
        'uuid',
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
