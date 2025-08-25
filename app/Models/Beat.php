<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Beat extends Model
{
    public function range()
    {
        return $this->belongsTo(Range::class);
    }
}