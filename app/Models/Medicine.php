<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Medicine extends Model
{
    /** @use HasFactory<\Database\Factories\MedicineFactory> */
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        "name",
        "prescription",
        "effect",
        "year"
    ];

    //Relations
    public function inventor() { //Egy medicine modell, egy darab feltalálóhoz tartozik
        return $this->belongsTo(Inventor::class);
    }

    public function users() { //Lekéri egy gyógyszer összes használóját
        return $this->belongsToMany(User::class);
    }
}
