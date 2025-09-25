<?php

namespace App\Services;
use Illuminate\Support\Facades\Session;
use App\Models\Frais;

class  FraisService{
    public function getListFrais($id_visiteur){
        $liste = Frais::query()->where('id_visiteur','=',$id_visiteur)->get();
        return $liste;
    }
    public function saveFrais($frais){
        $frais->save();
    }

    public function getFrais($id)
    {
        $frais = Frais::query()->find($id);
        return $frais;
    }
}
