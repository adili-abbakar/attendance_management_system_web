<?php

namespace App\Models;

use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AcademicSession extends Model
{
    use HasUuid;
    use SoftDeletes;
    protected $fillable = [
        'uuid',
        'institution_id',
        'name',
        'start_date',
        'end_date',
        'status',
    ];

    public function institution()
    {
        return $this->belongsTo(Institution::class);
    }

    public function semesters()
    {
        return $this->hasMany(Semester::class);
    }

    public function admittedStudents()
    {
        return $this->hasMany(Student::class, 'admission_session_id');
    }
}
