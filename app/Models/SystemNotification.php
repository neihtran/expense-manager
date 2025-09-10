<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SystemNotification extends Model {
    protected $fillable = ['title','message','created_by'];

    public function creator() {
        return $this->belongsTo(User::class, 'created_by');
    }
}
