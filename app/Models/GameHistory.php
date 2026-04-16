<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GameHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'game_type',
        'result',
        'points',
        'earned_amount',
        'is_earning',
        'meta',
    ];

    protected function casts(): array
    {
        return [
            'earned_amount' => 'decimal:2',
            'is_earning' => 'boolean',
            'meta' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}