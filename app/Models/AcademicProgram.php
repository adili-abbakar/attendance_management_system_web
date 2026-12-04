<?php

namespace App\Models;

use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AcademicProgram extends Model
{
    use HasUuid;
    use SoftDeletes;
    protected $fillable = [
        'uuid',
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
