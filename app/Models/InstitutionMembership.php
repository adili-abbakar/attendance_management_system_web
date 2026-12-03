<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InstitutionMembership extends Model
{
    protected $fillable = [
        'user_id',
        'institution_id',
        'role',
        'status',
        'joined_at'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function institution()
    {
        return $this->belongsTo(Institution::class);
    }
}
