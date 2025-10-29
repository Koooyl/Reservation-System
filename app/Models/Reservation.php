<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model {
    protected $fillable = [
        'user_id','resource_id','category','start_time','end_time',
        'title','notes','destination','purpose','driver_assigned','passenger_count','status'
    ];

    protected $dates = ['start_time','end_time'];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function resource() {
        return $this->belongsTo(Resource::class);
    }
}
