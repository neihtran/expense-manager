<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class NotificationItem extends Model {
    use HasFactory;
    protected $table = 'notification_items';
    protected $fillable = ['user_id','title','message','is_read'];
    public function user(){ return $this->belongsTo(User::class); }
}
