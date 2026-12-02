<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Criterion extends Model
{
    protected $table = 'criteria';

    public $timestamps = false;

    protected $fillable = [
        'code',
        'name',
        'weight',
        'attribute',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'weight' => 'decimal:4',
        ];
    }

    public function assessments(): HasMany
    {
        return $this->hasMany(Assessment::class, 'criteria_id');
    }
}