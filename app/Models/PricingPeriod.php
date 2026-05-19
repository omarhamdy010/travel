<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class PricingPeriod extends Model {
    protected $fillable = ['hotel_id', 'supplier_id', 'period_name', 'from_date', 'to_date', 'sgl_price', 'dbl_price', 'tpl_price'];
    protected $casts = ['from_date' => 'date', 'to_date' => 'date'];
    public function hotel(): BelongsTo { return $this->belongsTo(Hotel::class); }
    public function supplier(): BelongsTo { return $this->belongsTo(Supplier::class); }
}
