<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CriterionCfRule extends Model
{
    protected $fillable = ['criterion_id', 'recommendation_id', 'mb', 'md', 'reasoning'];

    public function criterion()
    {
        return $this->belongsTo(Criterion::class);
    }

    public function recommendation()
    {
        return $this->belongsTo(Recommendation::class);
    }
}