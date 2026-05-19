<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuoteRoom extends Model
{
    protected $fillable = ['quote_id', 'room_type', 'quantity', 'supplement_id', 'price_per_night', 'supplement_per_night'];

    public function quote(): BelongsTo
    {
        return $this->belongsTo(Quote::class);
    }

    public function supplement(): BelongsTo
    {
        return $this->belongsTo(RoomSupplement::class, 'supplement_id');
    }

    public function totalPerNight(): int
    {
        return ($this->price_per_night + $this->supplement_per_night) * $this->quantity;
    }
}
