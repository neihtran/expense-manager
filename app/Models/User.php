<?php
namespace App\Models;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name','email','password','role','status','budget'];

    protected $hidden = ['password','remember_token'];

    protected $casts = [
        'status' => 'boolean',
        'budget' => 'decimal:2'
    ];

    public function expenses() {
        return $this->hasMany(Expense::class);
    }
    public function categories() {
        return $this->hasMany(Category::class);
    }
    public function savings() {
        return $this->hasMany(Saving::class);
    }
    public function notificationsItems() {
        return $this->hasMany(NotificationItem::class);
    }
}
