<?php

namespace App\Models;

use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeviceSyncState extends Model
{
    use HasFactory, HasUuid;

    protected $fillable = [
        'scope_key',
        'last_downloaded_at',
        'last_uploaded_at',
        'last_full_sync_at',
    ];

    protected function casts(): array
    {
        return [
            'last_downloaded_at' => 'datetime',
            'last_uploaded_at' => 'datetime',
            'last_full_sync_at' => 'datetime',
        ];
    }

    public function device()
    {
        return $this->belongsTo(Device::class);
    }

    public function institution()
    {
        return $this->belongsTo(Institution::class);
    }

    public function academicSession()
    {
        return $this->belongsTo(AcademicSession::class);
    }
}
