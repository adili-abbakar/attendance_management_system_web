<?php

namespace App\Models;

use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Faculty extends Model
{
    use HasUuid;
    use SoftDeletes;
    protected $fillable = [
        'uuid',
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
