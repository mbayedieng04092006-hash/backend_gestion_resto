<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paiement extends Model
{
    protected $filiable = [
        'id_paiement',
        'id_utilisateur',
        'id_commande',
        'montant'
    ];
}
