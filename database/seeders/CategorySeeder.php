<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder {
    public function run(){
        $defaults = [
            ['name'=>'Ăn uống','type'=>'expense'],
            ['name'=>'Di chuyển','type'=>'expense'],
            ['name'=>'Giải trí','type'=>'expense'],
            ['name'=>'Học tập','type'=>'expense'],
            ['name'=>'Lương','type'=>'income'],
            ['name'=>'Thưởng','type'=>'income'],
        ];
        foreach($defaults as $d){
            Category::firstOrCreate([
                'name' => $d['name'],
                'type' => $d['type'],
                'is_default' => true,
                'user_id' => null
            ]);
        }
    }
}
