<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatrolLog extends Model
{
    use HasFactory;

    // Automatically cast the 'payload' column from JSON to an array
    protected $casts = [
        'payload' => 'array',
    ];

    public function patrolSession()
    {
        return $this->belongsTo(PatrolSession::class);
    }
}