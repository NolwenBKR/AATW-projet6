<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Apparence d'un QR code (une personnalisation par QR code).
 * Table "personnalisation", clé primaire "id_perso".
 */
class Personnalisation extends Model
{
    protected $table = 'personnalisation';

    protected $primaryKey = 'id_perso';

    public $timestamps = false;

    protected $fillable = ['forme', 'couleur_fond', 'couleur_points', 'logo', 'cadre'];
}
