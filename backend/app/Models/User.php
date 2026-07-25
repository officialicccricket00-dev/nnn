<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected $fillable = ['full_name','email','phone','password','is_verified','avatar'];
    protected $hidden   = ['password','remember_token'];
    protected $casts    = ['email_verified_at'=>'datetime','password'=>'hashed','is_verified'=>'boolean'];

    public function orders()        { return $this->hasMany(Order::class); }
    public function wishlistItems() { return $this->hasMany(Wishlist::class); }
    public function reviews()       { return $this->hasMany(Review::class); }
    public function addresses()     { return $this->hasMany(Address::class); }

    public function getAvatarUrlAttribute(): string
    {
        return $this->avatar
            ? asset("storage/{$this->avatar}")
            : "https://ui-avatars.com/api/?name=".urlencode($this->full_name)."&background=7c3aed&color=fff";
    }
}
