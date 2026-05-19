<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Supplier extends Model {
    protected $fillable = ['name', 'slug', 'color'];
    public function pricingPeriods(): HasMany { return $this->hasMany(PricingPeriod::class); }
}
