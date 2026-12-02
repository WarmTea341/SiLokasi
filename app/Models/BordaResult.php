<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BordaResult extends Model
{
    protected $table = 'borda_results';

    public $timestamps = false;

    protected $fillable = [
        'alternative_id',
        'total_points',
        'rank',
    ];

    protected function casts(): array
    {
        return [
            'total_points' => 'integer',
            'rank' => 'integer',
        ];
    }

    public function alternative(): BelongsTo
    {
        return $this->belongsTo(Alternative::class, 'alternative_id');
    }
}