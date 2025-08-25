<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Incident extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'company_id',
        'user_id',
        'beat_id',
        'type',
        'priority',
        'description',
        'lat',
        'lng',
        'status',
    ];

    /**
     * Get the user who reported the incident.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the beat where the incident occurred.
     */
    public function beat()
    {
        return $this->belongsTo(Beat::class);
    }

    /**
     * Accessor to get a nicely formatted type string.
     * e.g., 'tree_cutting' becomes 'Tree Cutting'.
     */
    public function getFormattedTypeAttribute()
    {
        return Str::title(str_replace('_', ' ', $this->type));
    }
}