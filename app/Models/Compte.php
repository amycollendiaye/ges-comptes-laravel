<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Compte extends Model
{
    use HasFactory;
    protected $tables='comptes';
    protected $fillable=[
        'clcient_id',
        'type',
        "devise",
        'statut',
        'solde',
        'numcompte',


    ];
     /**
     * Relation : un compte appartient à un client
     */
    public function client()
    {
        return $this->belongsTo(Client::class);
    }
    public function setNumeroAttribute($value)
    {
        // Si vide, génère un numéro aléatoire
        if (empty($value)) {
            $this->attributes['numcompte'] = 'odc' . mt_rand(1000000000, 9999999999);
        } else {
            // Supprime les espaces et ajoute le préfixe SN
            $this->attributes['numcompte'] = 'odc' . str_replace(' ', '', $value);
        }
    }
}
