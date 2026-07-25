<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = ['code','discount_type','discount_value','min_subtotal','usage_limit','usage_count','is_active','expires_at','description'];
    protected $casts = ['discount_value'=>'decimal:2','min_subtotal'=>'decimal:2','is_active'=>'boolean','expires_at'=>'datetime'];

    public function isValid(float $subtotal): array
    {
        if (!$this->is_active)                            return [false,'Coupon is not active.'];
        if ($this->expires_at?->isPast())                 return [false,'Coupon has expired.'];
        if ($this->usage_limit&&$this->usage_count>=$this->usage_limit) return [false,'Usage limit reached.'];
        if ($subtotal < floatval($this->min_subtotal))    return [false,'Min order Rs '.number_format($this->min_subtotal).' required.'];
        return [true,'Valid'];
    }
    public function computeDiscount(float $subtotal): float
    {
        return $this->discount_type==='percent' ? round($subtotal*floatval($this->discount_value)/100,2) : min(floatval($this->discount_value),$subtotal);
    }
}
