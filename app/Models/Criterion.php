<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Criterion extends Model
{
    protected $fillable = [
        'stage_id', 'criterion_category_id', 'name', 'input_type', 'order', 'is_active'
    ];

    public function stage()
    {
        return $this->belongsTo(Stage::class);
    }

    public function category()
    {
        return $this->belongsTo(CriterionCategory::class, 'criterion_category_id');
    }

    public function values()
    {
        return $this->hasMany(CriterionValue::class);
    }

    public function cfRules()
    {
        return $this->hasMany(CriterionCfRule::class);
    }
}