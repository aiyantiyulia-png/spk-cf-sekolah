<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recommendation extends Model
{
    protected $fillable = ['name', 'code', 'description'];

    public function cfRules()
    {
        return $this->hasMany(CfRule::class);
    }

    public function stages()
    {
        return $this->belongsToMany(Stage::class, 'stage_recommendations');
    }
}