<?php

namespace App\Models;

use App\Enums\InstitutionRole;
use App\Enums\MembershipStatus;
use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InstitutionMembership extends Model
{
    use HasUuid;
    use SoftDeletes;

    protected $fillable = [
        'uuid',
        'user_id',
        'institution_id',
        'role',
        'status',
        'joined_at'
    ];

    protected function casts(): array
    {
        return [
            'joined_at' => 'datetime',
            'status' => MembershipStatus::class,
            'role' => InstitutionRole::class,
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function institution()
    {
        return $this->belongsTo(Institution::class);
    }

    public function lectureSessions()
    {
        return $this->hasMany(LectureSession::class);
    }
}
