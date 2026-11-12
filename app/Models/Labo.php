<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Labo extends Model
{
    protected $table = 'laboratoire';
    protected $primaryKey = 'id_laboratoire';
    public $timestamps = false;
}
