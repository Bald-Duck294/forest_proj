<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatrolSession extends Model
{
    use HasFactory;

    // Define relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function beat()
    {
        return $this->belongsTo(Beat::class);
    }

    public function logs()
    {
        return $this->hasMany(PatrolLog::class);
    }

    // Accessor to get the patrol type from the JSON payload
    public function getPatrolTypeAttribute()
    {
        // Find the log entry with the 'patrol_meta' type
        $metaLog = $this->logs->firstWhere('type', 'patrol_meta');
        
        // Return the type from the payload, or 'N/A' if not found
        return $metaLog->payload['patrol_type'] ?? 'N/A';
    }

    // Accessor to determine the status based on the end time
    public function getStatusAttribute()
    {
        return is_null($this->ended_at) ? 'Ongoing' : 'Completed';
    }
}