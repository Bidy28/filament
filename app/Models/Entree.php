<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Entree extends Model
{
    protected $table = 'entree';

    protected $fillable = [
        'nom',
        'quantite',
    ];
}
