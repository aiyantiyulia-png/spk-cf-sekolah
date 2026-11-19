<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssessmentAnswer extends Model
{
    protected $fillable = ['assessment_id', 'criterion_id', 'criterion_value_id'];

    public function assessment()
    {
        return $this->belongsTo(Assessment::class);
    }

    public function criterion()
    {
        return $this->belongsTo(Criterion::class);
    }

    public function criterionValue()
    {
        return $this->belongsTo(CriterionValue::class);
    }
}