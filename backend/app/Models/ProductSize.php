<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ProductSize extends Model
{
    protected $fillable = ['product_id','size_label','price_adjustment','stock_quantity','sort_order'];
    protected $casts = ['price_adjustment'=>'decimal:2'];
    public function product() { return $this->belongsTo(Product::class); }
    public function getEffectivePriceAttribute(): float { return floatval($this->product->price)+floatval($this->price_adjustment??0); }
}
