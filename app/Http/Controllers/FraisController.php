<?php

namespace App\Http\Controllers;

use App\Models\Frais;
use App\Services\FraisService;
use Illuminate\Http\Request;
class FraisController
{
    public function listFrais(){
        $service = new FraisService();
        $id_visiteur = session('id_visiteur');
        $fiches = $service->getListFrais($id_visiteur);
        return view('listFrais', compact('fiches'));
    }
    public function addFrais(){
        return view ('formFrais');
    }
    public function validFrais(Request $request)
    {
        $id = request('id');
        if ($id) {
            $service = new FraisService();
            $frais = $service->getFrais($id);
        } else{
            $frais = new Frais();
            $service = new FraisService();

        }


        $frais->id_visiteur       = session('id_visiteur');
        $frais->anneemois         = $request->input('mois');
        $frais->nbjustificatifs   = $request->input('nbjustif');
        $frais->montantvalide     = $request->input('valide');
        $frais->id_etat           = $request->input('etat');
        $frais->datemodification  = date("Y-m-d");

        $service->saveFrais($frais);

        return redirect(url('/listerFrais'));

    }
    public function editFrais($id){
        $service = new FraisService();
        $frais = $service->getFrais($id);
        return view('formFrais', compact('frais'));
    }
}
