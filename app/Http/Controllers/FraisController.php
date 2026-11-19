<?php

namespace App\Http\Controllers;

use App\Models\Etat;
use App\Models\Frais;
use App\Models\FraisHF;
use App\Services\FraisHFService;
use App\Services\FraisService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class FraisController
{
    public function listFrais(){
        try{

        $service = new FraisService();
        $id_visiteur = session('id_visiteur');
        $fiches = $service->getListFrais($id_visiteur);
        $serviceHF = new FraisHFService();
        return view('listFrais', compact('fiches', 'serviceHF'));
    }catch (Exception $exception){
return view('error',compact('exception'));
}
}
    public function addFrais(){
        try{
            $etats =[new Etat()];
            $etats[0]->lib_etat="Création en cours";
            $frais = new Frais();
            $frais->anneemois=date("Y-m");
            return view ('formFrais', compact('frais','etats'));
        }catch (Exception $exception){
            return view('error',compact('exception'));
        }
    }
    public function validFrais(Request $request)
    {
        try{
        $id = request('id');
        if ($id) {
            $service = new FraisService();
            $frais = $service->getFrais($id);
            $frais->id_etat =$request->input('etat');
        } else{
            $frais = new Frais();
            $service = new FraisService();
            $frais->id_etat =2 ;

        }


        $frais->id_visiteur       = session('id_visiteur');
        $frais->titre             =$request->input('titre');
        $frais->anneemois         = $request->input('mois');
        $frais->nbjustificatifs   = $request->input('nbjustif');
        $frais->montantvalide     = $request->input('valide');
        $frais->datemodification  = date("Y-m-d");

        $service->saveFrais($frais);

        return redirect(url('/listerFrais'));

        }catch (Exception $exception){
            return view('error',compact('exception'));
        }
    }
    public function editFrais($id){
        try{$service=new FraisService();
            $etats =$service->getListEtats();
        $service = new FraisService();
        $frais = $service->getFrais($id);
            $montantSaisi = (new FraisHFService())->getTotalHF($id);
            $erreur=Session::get('erreur');
            Session::remove('erreur');
        return view('formFrais', compact('frais','etats','erreur','montantSaisi'));
        }catch (Exception $exception){

            return view('error',compact('exception'));
        }
    }
    public function removeFrais($id){
        try{
            if (!session('id_visiteur')) {
                return redirect(url('/connecter'));
            }
            $service = new FraisService();
            $service->deleteFrais($id, session('id_visiteur'));
            return redirect(url('/listerFrais'));

        }catch (Exception $exception){
            if($exception->getCode()==23000){
                Session::put('erreur', $exception->getUserMessage());
                return redirect(url('/editerFrais/'.$id));
            }elseif($exception->getCode()==404){
                return redirect(url('/listerFrais'));
            }else{
return view('error',compact('exception'));}
}
}}
