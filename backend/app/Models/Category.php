<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    protected $fillable = ['name','slug','parent_id','image','sort_order','is_active'];
    protected $casts = ['is_active'=>'boolean'];
    protected static function boot() { parent::boot(); static::creating(fn($m)=>$m->slug=$m->slug?:Str::slug($m->name)); }
    public function parent()   { return $this->belongsTo(Category::class,'parent_id'); }
    public function children() { return $this->hasMany(Category::class,'parent_id')->where('is_active',true)->orderBy('sort_order'); }
    public function products() { return $this->hasMany(Product::class)->active(); }
}
