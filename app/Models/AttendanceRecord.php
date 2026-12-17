<?php

namespace App\Models;

use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AttendanceRecord extends Model
{
    use HasUuid;
    use SoftDeletes;
    const UPDATED_AT = null;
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
