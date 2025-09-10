<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller {
    public function __construct(){
        $this->middleware(['auth','role:admin']);
    }

    public function index(Request $r) {
        $q = $r->get('q');
        $users = User::when($q, fn($qf) => $qf->where('name','like','%'.$q.'%')->orWhere('email','like','%'.$q.'%'))
                ->paginate(20);
        return view('admin.users.index', compact('users'));
    }

    public function edit(User $user) {
        $roles = Role::all();
        return view('admin.users.edit', compact('user','roles'));
    }

    public function update(Request $r, User $user) {
        $r->validate([
            'name'=>'required',
            'role'=>'nullable|string',
            'status'=>'nullable|in:active,blocked'
        ]);
        $user->name = $r->name;
        $user->status = $r->status ?? 'active';
        $user->save();
        if ($r->filled('role')) {
            $user->syncRoles([$r->role]);
        }
        return redirect()->route('admin.users.index')->with('success','Cập nhật user thành công.');
    }

    public function block(User $user) {
        $user->status='blocked';
        $user->save();
        return back()->with('success','Đã khóa user.');
    }

    public function resetPassword(User $user){
        $user->password = Hash::make('password123'); // or generate random & send email
        $user->save();
        return back()->with('success','Đã reset mật khẩu (temporary).');
    }
}
