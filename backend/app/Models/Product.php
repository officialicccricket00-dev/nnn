<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name','slug','description','category_id','gender','age_min','age_max',
        'price','compare_at_price','sku','stock_quantity','is_active','is_featured',
        'tag','rating_avg','rating_count','primary_image','secondary_image',
        'primary_image_url','secondary_image_url','meta_title','meta_description',
    ];
    protected $casts = [
        'price'           =>'decimal:2',
        'compare_at_price'=>'decimal:2',
        'is_active'       =>'boolean',
        'is_featured'     =>'boolean',
        'rating_avg'      =>'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($m) {
            if (!$m->slug) {
                $base = Str::slug($m->name);
                $slug = $base; $n = 1;
                while (static::where('slug',$slug)->exists()) $slug = $base.'-'.++$n;
                $m->slug = $slug;
            }
        });
    }

    public function category()   { return $this->belongsTo(Category::class); }
    public function sizes()      { return $this->hasMany(ProductSize::class)->orderBy('sort_order'); }
    public function reviews()    { return $this->hasMany(Review::class)->where('is_approved',true); }

    public function getIsOnSaleAttribute(): bool   { return $this->compare_at_price && $this->compare_at_price > $this->price; }
    public function getDiscountPercentAttribute():int { if(!$this->is_on_sale) return 0; return (int)round((1-$this->price/$this->compare_at_price)*100); }

    public function getImageUrlAttribute(): string
    {
        if ($this->primary_image) return asset("storage/{$this->primary_image}");
        return $this->primary_image_url ?? '';
    }
    public function getImage2UrlAttribute(): string
    {
        if ($this->secondary_image) return asset("storage/{$this->secondary_image}");
        return $this->secondary_image_url ?? $this->getImageUrlAttribute();
    }

    public function scopeActive($q)   { return $q->where('is_active',true); }
    public function scopeFeatured($q) { return $q->where('is_featured',true); }
    public function scopeOnSale($q)   { return $q->whereNotNull('compare_at_price'); }
    public function scopeFilter($q, array $f)
    {
        if (!empty($f['category']))  $q->whereHas('category',fn($c)=>$c->where('slug',$f['category']));
        if (!empty($f['gender']))    $q->where('gender',$f['gender']);
        if (!empty($f['tag']))       $q->where('tag',$f['tag']);
        if (!empty($f['min_price'])) $q->where('price','>=',$f['min_price']);
        if (!empty($f['max_price'])) $q->where('price','<=',$f['max_price']);
        if (!empty($f['search']))    $q->where(fn($q2)=>$q2->where('name','like',"%{$f['search']}%")->orWhere('description','like',"%{$f['search']}%"));
        [$col,$dir] = ['newest'=>['created_at','desc'],'price_asc'=>['price','asc'],'price_desc'=>['price','desc'],'rating'=>['rating_avg','desc'],'popular'=>['rating_count','desc']][$f['sort']??'newest']??['created_at','desc'];
        return $q->orderBy($col,$dir);
    }
}
