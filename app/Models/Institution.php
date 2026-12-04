<?php

namespace App\Models;

use App\Enums\InstitutionStatus;
use Illuminate\Database\Eloquent\Model;

class Institution extends Model
{
    protected $fillable = [
        'name',
        'type',
        'email',
        'phone',
        'state',
        'country',
        'status',
        'address'
    ];

    protected function casts(): array
    {
        return [
            'status' => InstitutionStatus::class,
        ];
    }

    public function memberships()
    {
        return $this->hasMany(InstitutionMembership::class);
    }

    public function faculties()
    {
        return $this->hasMany(Faculty::class);
    }

    public function academicSessions()
    {
        return $this->hasMany(AcademicSession::class);
    }
}
