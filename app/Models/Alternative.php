<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Alternative extends Model
{
    protected $table = 'alternatives';

    public $timestamps = false;

    protected $fillable = [
        'code',
        'name',
        'description',
    ];

    public function assessments(): HasMany
    {
        return $this->hasMany(Assessment::class, 'alternative_id');
    }

    public function topsisResults(): HasMany
    {
        return $this->hasMany(TopsisResult::class, 'alternative_id');
    }

    public function votes(): HasMany
    {
        return $this->hasMany(Vote::class, 'alternative_id');
    }

    public function bordaResult(): HasOne
    {
        return $this->hasOne(BordaResult::class, 'alternative_id');
    }

    public function finalDecisions(): HasMany
    {
        return $this->hasMany(FinalDecision::class, 'alternative_id');
    }
}