<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use PhpParser\Node\Expr\AssignOp\Mod;

class FraisHF extends Model
{
    protected $table='fraishorsforfait';
    protected $primaryKey='id_fraishorsforfait';
    public $timestamps=false;

}
