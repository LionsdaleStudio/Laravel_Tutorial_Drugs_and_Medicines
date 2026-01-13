<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    public function inventor()
    {
        return $this->hasOne(Inventor::class);
    }
}
