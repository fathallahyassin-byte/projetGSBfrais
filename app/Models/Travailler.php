<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Travailler extends Model
{
    protected $table = 'travailler';
    public $timestamps = false;

    protected $fillable = [
        'id_visiteur',
        'jjmmaa',
        'id_region',
        'role_visiteur',
    ];

    public function visiteur()
    {
        return $this->belongsTo(Visiteur::class, 'id_visiteur', 'id_visiteur');
    }

    public function region()
    {
        return $this->belongsTo(Region::class, 'id_region', 'id_region');
    }
}
