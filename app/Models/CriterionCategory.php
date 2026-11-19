<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CriterionCategory extends Model
{
    protected $fillable = ['name', 'code'];

    public function criteria()
    {
        return $this->hasMany(Criterion::class);
    }
}