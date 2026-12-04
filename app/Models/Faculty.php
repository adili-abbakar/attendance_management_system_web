<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faculty extends Model
{
    protected $fillable = [
        'institution_id',
        'name',
        'status',
    ];

    public function departments()
    {
        return $this->hasMany(Department::class);
    }
    
    public function institution()
    {
        return $this->belongsTo(Institution::class);
    }
}
