<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TopsisResult extends Model
{
    protected $table = 'topsis_results';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'alternative_id',
        'preference_value',
        'rank',
    ];

    protected function casts(): array
    {
        return [
            'preference_value' => 'decimal:8',
            'rank' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function alternative(): BelongsTo
    {
        return $this->belongsTo(Alternative::class, 'alternative_id');
    }
}