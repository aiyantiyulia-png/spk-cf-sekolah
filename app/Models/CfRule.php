<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CfRule extends Model
{
    protected $fillable = ['criterion_value_id', 'recommendation_id', 'mb', 'md', 'reasoning'];

    public function criterionValue()
    {
        return $this->belongsTo(CriterionValue::class);
    }

    public function recommendation()
    {
        return $this->belongsTo(Recommendation::class);
    }
}