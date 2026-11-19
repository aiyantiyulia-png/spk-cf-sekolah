<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssessmentResult extends Model
{
    protected $fillable = ['assessment_id', 'recommendation_id', 'cf_value', 'narrative'];

    public function assessment()
    {
        return $this->belongsTo(Assessment::class);
    }

    public function recommendation()
    {
        return $this->belongsTo(Recommendation::class);
    }
}