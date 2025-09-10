<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Saving extends Model {
    use HasFactory;
    protected $fillable = ['user_id','goal_name','target_amount','current_amount','deadline'];
    protected $dates = ['deadline'];

    public function user(){ return $this->belongsTo(User::class); }
    public function progressPercent(){
        if($this->target_amount == 0) return 0;
        return min(100, ($this->current_amount/$this->target_amount)*100);
    }
}
