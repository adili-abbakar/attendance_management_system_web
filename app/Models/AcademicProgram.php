<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AcademicProgram extends Model
{
    protected $fillable = [
        'department_id',
        'name',
        'duration',
        'qualification_level',
        'status',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }
    public function levels()
    {
        return $this->hasMany(Level::class);
    }

    public function students()
    {
        return $this->hasMany(Student::class);
    }
}
