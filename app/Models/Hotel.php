<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Hotel extends Model {
    protected $fillable = ['destination_id', 'name', 'stars', 'meal_plan', 'notes', 'chain_id', 'image_url', 'area'];

    public function destination(): BelongsTo { return $this->belongsTo(Destination::class); }
    public function chain(): BelongsTo { return $this->belongsTo(HotelChain::class, 'chain_id'); }
    public function pricingPeriods(): HasMany { return $this->hasMany(PricingPeriod::class); }
    public function roomSupplements(): HasMany { return $this->hasMany(RoomSupplement::class); }
    public function childrenPolicies(): HasMany { return $this->hasMany(ChildrenPolicy::class)->orderBy('child_number'); }

    public function getPriceForDate(string $date, string $roomType, ?int $supplierId = null): ?int {
        $q = $this->pricingPeriods()
            ->whereDate('from_date', '<=', $date)
            ->whereDate('to_date', '>=', $date);
        if ($supplierId) $q->where('supplier_id', $supplierId);
        $period = $q->first();
        if (!$period) return null;
        return match($roomType) {
            'sgl' => $period->sgl_price,
            'dbl' => $period->dbl_price,
            'tpl' => $period->tpl_price,
            default => null,
        };
    }

    public function getImageAttribute(): string {
        return $this->image_url ?: "https://placehold.co/400x250/1a1a2e/white?text=" . urlencode($this->name);
    }
}
