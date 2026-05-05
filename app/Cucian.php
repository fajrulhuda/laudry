<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Cucian extends Model
{
    public function user()
    {
        return $this->belongsTo('App\User', 'id_pelanggan', 'id');
    }
}
