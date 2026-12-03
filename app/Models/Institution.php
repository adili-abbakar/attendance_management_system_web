<?php

namespace App\Models;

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

    public function memberships()
    {
        return $this->hasMany(InstitutionMembership::class);
    }
}
