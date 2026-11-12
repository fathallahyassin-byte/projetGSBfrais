<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Region extends Model
{
    protected $table = 'region';
    protected $primaryKey = 'id_region';
    public $timestamps = false;

    public function secteur()
    {
        return $this->belongsTo(Secteur::class, 'id_secteur', 'id_secteur');
    }
}
