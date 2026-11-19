<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NarrativeTemplate extends Model
{
    protected $fillable = ['recommendation_id', 'type', 'content', 'is_active'];

    public function recommendation()
    {
        return $this->belongsTo(Recommendation::class);
    }
}