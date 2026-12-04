<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AcademicSession extends Model
{
    protected $fillable = [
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
