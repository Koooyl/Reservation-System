<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resource extends Model {
    protected $fillable = ['name','category','type','capacity','meta','description'];
    protected $casts = ['meta' => 'array'];

    public function reservations() {
        return $this->hasMany(Reservation::class);
    }
}
