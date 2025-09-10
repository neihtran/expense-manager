<?php
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;
use App\Models\Category;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder {
    public function run() {
        Role::firstOrCreate(['name'=>'admin']);
        Role::firstOrCreate(['name'=>'user']);

        $admin = User::firstOrCreate(['email'=>'admin@example.com'],[
            'name'=>'Admin',
            'password'=>Hash::make('admin123'),
            'email_verified_at'=>now()
        ]);
        $admin->assignRole('admin');

        $u = User::firstOrCreate(['email'=>'user@example.com'],[
            'name'=>'User Demo',
            'password'=>Hash::make('user123'),
            'email_verified_at'=>now()
        ]);
        $u->assignRole('user');

        $cats = ['Ăn uống','Di chuyển','Giải trí','Học tập','Hoá đơn','Sức khoẻ'];
        foreach($cats as $c) {
            Category::firstOrCreate(['name'=>$c]);
        }
    }
}
