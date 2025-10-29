<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder {
    public function run() {
        User::create(['name'=>'Super Admin','email'=>'super@admin.test','password'=>bcrypt('password'),'role'=>'super_admin']);
        User::create(['name'=>'Car Admin','email'=>'car@admin.test','password'=>bcrypt('password'),'role'=>'car_admin']);
        User::create(['name'=>'LRMDS Admin','email'=>'lrm@admin.test','password'=>bcrypt('password'),'role'=>'lrm_admin']);
        User::create(['name'=>'Conference Admin','email'=>'conf@admin.test','password'=>bcrypt('password'),'role'=>'conference_admin']);
        User::factory()->create(['email'=>'user@example.com','password'=>bcrypt('password'),'role'=>'user','name'=>'Regular User']);
    }
}
