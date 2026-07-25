<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = ['order_id','product_id','size_id','size_label','quantity','unit_price'];
    protected $casts = ['unit_price'=>'decimal:2'];
    public function product() { return $this->belongsTo(Product::class); }
    public function size()    { return $this->belongsTo(ProductSize::class,'size_id'); }
    public function getLineTotalAttribute(): float { return $this->unit_price * $this->quantity; }
}
