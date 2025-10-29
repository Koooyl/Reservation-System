<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Resource;

class ResourceSeeder extends Seeder {
    public function run() {
        // Cars
        Resource::create([
            'name'=>'Toyota Fortuner (PH-001)',
            'category'=>'car',
            'type'=>'SUV',
            'capacity'=>6,
            'meta'=>['plate'=>'PH-001','driver'=>'Juan Dela Cruz']
        ]);
        Resource::create([
            'name'=>'Mitsubishi L300 (PH-002)',
            'category'=>'car',
            'type'=>'Van',
            'capacity'=>12,
            'meta'=>['plate'=>'PH-002','driver'=>'Maria Santos']
        ]);

        // LRMDS meeting rooms
        Resource::create([
            'name'=>'Meeting Room A',
            'category'=>'lrm',
            'type'=>'meeting_room',
            'capacity'=>12,
            'meta'=>['features'=>['Smart TV','HDMI']]
        ]);
        Resource::create([
            'name'=>'Huddle Room 1',
            'category'=>'lrm',
            'capacity'=>4
        ]);

        // Conference hall
        Resource::create([
            'name'=>'Main Conference Hall',
            'category'=>'conference',
            'capacity'=>200,
            'meta'=>['stage'=>true,'audio_system'=>true]
        ]);
    }
}
