<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
class HotelChain extends Model {
    protected $fillable = ['name', 'logo_url'];
    public function hotels(): HasMany { return $this->hasMany(Hotel::class, 'chain_id'); }
}
