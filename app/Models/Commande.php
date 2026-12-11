<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    protected $fillable = [
        'id_commande',
        'prix_unitaire',
        'quantite',
    ];
}
