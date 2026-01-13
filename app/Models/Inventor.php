<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventor extends Model
{
    /** @use HasFactory<\Database\Factories\InventorFactory> */
    use HasFactory;

    public function medicines() { /* Minden idegenkulcsot megkeres és lekérdez */
        return $this->hasMany(Medicine::class);
    }

    public function city() { 
        return $this->belongsTo(City::class);
    }
}
