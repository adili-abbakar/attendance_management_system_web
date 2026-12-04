<?php

namespace App\Models;

use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Department extends Model
{
    use HasUuid;
    use SoftDeletes;
    protected $fillable = [
        'uuid',
        'faculty_id',
        'name',
        'status',
    ];

    public function faculty()
    {
        return $this->belongsTo(Faculty::class);
    }

    public function academicPrograms()
    {
        return $this->hasMany(AcademicProgram::class);
    }
}
