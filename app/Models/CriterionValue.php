<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CriterionValue extends Model
{
    protected $fillable = ['criterion_id', 'label', 'min_value', 'max_value', 'order', 'user_cf_value'];

    public function criterion()
    {
        return $this->belongsTo(Criterion::class);
    }

    public function cfRules()
    {
        return $this->hasMany(CfRule::class);
    }
}