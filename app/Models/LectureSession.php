<?php

namespace App\Models;

use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LectureSession extends Model
{
    use HasUuid;
    use SoftDeletes;
    protected $fillable = [
        'uuid',
        'course_id',
        'semester_id',
        'institution_membership_id',
        'session_number',
        'start_at',
        'end_at',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function semester()
    {
        return $this->belongsTo(Semester::class);
    }

    public function institutionMembership()
    {
        return $this->belongsTo(InstitutionMembership::class);
    }

    public function attendanceRecords()
    {
        return $this->hasMany(AttendanceRecord::class);
    }
}
