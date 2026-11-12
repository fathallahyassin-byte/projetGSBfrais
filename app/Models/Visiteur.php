<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Visiteur extends Authenticatable
{
    use HasApiTokens;
    protected $table = 'visiteur';
    protected $primaryKey = 'id_visiteur';
    public $timestamps = false;

    protected $hidden = [
        'pwd_visiteur',
        'remember_token'
    ];

    public function getAuthPassword()
    {
        return $this->pwd_visiteur;
    }

    protected $fillable = [
        'id_laboratoire','id_secteur',
        'nom_visiteur','prenom_visiteur',
        'adresse_visiteur','cp_visiteur',
        'ville_visiteur','date_embauche',
        'login_visiteur'
    ];

    public function labo()
    {
        return $this->belongsTo(Labo::class, 'id_laboratoire', 'id_laboratoire');
    }

    public function secteur()
    {
        return $this->belongsTo(Secteur::class, 'id_secteur', 'id_secteur');
    }

    public function region()
    {
        // Pas de colonne id_region dans VISITEUR : on prend la région de la dernière affectation (TRAVAILLER)
        return $this->hasOneThrough(Region::class, Travailler::class, 'id_visiteur', 'id_region', 'id_visiteur', 'id_region')
            ->orderByDesc('travailler.jjmmaa');
    }

    /**
     * Relation vers la table TRAVAILLER (historique des affectations région)
     */
    public function travailler()
    {
        return $this->hasMany(Travailler::class, 'id_visiteur', 'id_visiteur');
    }
}
