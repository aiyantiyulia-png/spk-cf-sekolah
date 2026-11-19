<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stage extends Model
{
    protected $fillable = ['name', 'description', 'is_active', 'order', 'parent_recommendation_id', 'jurusan', 'phase'];

    public function criteria()
    {
        return $this->hasMany(Criterion::class);
    }

    public function assessments()
    {
        return $this->hasMany(Assessment::class);
    }

    public function parentRecommendation()
    {
        return $this->belongsTo(Recommendation::class, 'parent_recommendation_id');
    }

    // Daftar rekomendasi yang berlaku khusus untuk Level/Stage ini
    public function recommendations()
    {
        return $this->belongsToMany(Recommendation::class, 'stage_recommendations');
    }

    // Helper: apakah ini Level dasar (tidak punya induk)?
    public function isBaseLevel(): bool
    {
        return is_null($this->parent_recommendation_id);
    }
}