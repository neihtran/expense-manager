<?php
namespace App\Http\Controllers;
use App\Models\NotificationItem;
use Illuminate\Http\Request;

class NotificationController extends Controller {
    public function index(){
        $notes = NotificationItem::where('user_id', auth()->id())->orderBy('created_at','desc')->paginate(20);
        return view('notifications.index', compact('notes'));
    }

    public function markRead(NotificationItem $note){
        if($note->user_id != auth()->id()) abort(403);
        $note->is_read = true;
        $note->save();
        return back();
    }
}
