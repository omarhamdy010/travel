<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quote extends Model
{
    protected $fillable = [
        'client_name', 'hotel_id', 'check_in', 'nights',
        'children_count', 'markup_percentage', 'markup_type', 'base_total', 'grand_total', 'notes',
    ];

    public static array $markupTypes = [
        'percentage'          => 'نسبة مئوية %',
        'fixed'               => 'مبلغ ثابت (إجمالي)',
        'per_person_per_night'=> 'مبلغ/فرد/ليلة',
        'per_room_per_night'  => 'مبلغ/غرفة/ليلة',
    ];

    protected $casts = ['check_in' => 'date'];

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }

    public function rooms(): HasMany
    {
        return $this->hasMany(QuoteRoom::class);
    }
}
