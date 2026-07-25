<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number','user_id','status','payment_method','payment_status',
        'subtotal','shipping_fee','discount_amount','total','coupon_id',
        'guest_name','guest_email','guest_phone',
        'shipping_full_name','shipping_phone','shipping_street',
        'shipping_city','shipping_province','shipping_postal_code',
        'notes','gateway_txn_ref','payment_proof','whatsapp_sent',
    ];
    protected $casts = [
        'subtotal'=>'decimal:2','shipping_fee'=>'decimal:2',
        'discount_amount'=>'decimal:2','total'=>'decimal:2','whatsapp_sent'=>'boolean',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($m) {
            if (!$m->order_number) {
                do { $n = 'LB-'.rand(10000,99999); } while(static::where('order_number',$n)->exists());
                $m->order_number = $n;
            }
        });
    }

    public function user()   { return $this->belongsTo(User::class); }
    public function items()  { return $this->hasMany(OrderItem::class); }
    public function coupon() { return $this->belongsTo(Coupon::class); }

    public function getStatusStepAttribute(): int
    {
        return match($this->status) { 'pending'=>0,'confirmed'=>1,'packed'=>2,'shipped'=>3,'delivered'=>4,default=>-1 };
    }

    public function getWhatsappUrlAttribute(): string
    {
        $items = $this->items->map(fn($i)=>"• {$i->product->name} (Size {$i->size_label}) x{$i->quantity} = Rs ".number_format($i->line_total))->join("\n");
        $msg = "New Order - Lamlibaas Kids\nOrder: {$this->order_number}\n\n{$items}\n\nTotal: Rs ".number_format($this->total)."\n\nShip to: {$this->shipping_full_name}\n{$this->shipping_street}, {$this->shipping_city}\n{$this->shipping_phone}";
        return "https://wa.me/".config('app.whatsapp_number')."?text=".urlencode($msg);
    }
}
