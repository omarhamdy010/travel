<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChildrenPolicy extends Model
{
    protected $fillable = ['hotel_id', 'child_number', 'age_limit', 'policy_type', 'value'];

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }

    public function calculatePrice(int $adultRoomPrice): int
    {
        return match($this->policy_type) {
            'free'       => 0,
            'percentage' => (int) round($adultRoomPrice * $this->value / 100),
            'fixed'      => $this->value,
            default      => 0,
        };
    }
}
