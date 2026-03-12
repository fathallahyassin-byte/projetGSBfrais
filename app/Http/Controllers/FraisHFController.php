<?php

namespace App\Http\Controllers;

use App\Models\FraisHF;
use App\Services\FraisHFService;
use App\Services\FraisService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class FraisHFController
{
public function listFraisHF($id){
    try{
        $service = new FraisService();
        $frais = $service->getFrais($id);
        $service = new FraisHFService();
        $listeHF = $service->getListFraisHF($id);
        $TotalHF = $service->getTotalHF($id);
        return view('listFraisHF', compact('frais', 'listeHF', 'TotalHF'));
    }catch (Exception $exception){
        return view('error',compact('exception'));
    }
}
public function addFraisHF($id){
    $fraisHF = new FraisHF();
    $id_frais=$fraisHF->id_fraishorsforfait;
    return view('formFraisHF',compact('id_frais','id','fraisHF'));
}
public function editFraisHF($idHF){
    $service = new FraisHFService();
    $fraisHF = $service->getFraisHF($idHF);
    $id = $fraisHF->id_frais;
    $id_frais= $fraisHF->id_fraishorsforfait ;
    return view('formFraisHF',compact('fraisHF','id','id_frais'));

}
public function validFraisHF(Request $request){
    try{
        $serviceHF= new FraisHFService();
        $id = request('id');
        $idHF = request('idHF');
        if ($idHF){
            $fraisHF = $serviceHF->getFraisHF($idHF);
        }else{
            $fraisHF = new FraisHF();
            $fraisHF->id_frais = $id;
        }
        $fraisHF->date_fraishorsforfait =$request->input('date');
        $fraisHF->montant_fraishorsforfait = $request->input('valide');
        $fraisHF->lib_fraishorsforfait = $request->input('titre');
        $serviceHF->saveFraisHF($fraisHF);
        return redirect(route('listFraisHF',$fraisHF->id_frais));



}catch (Exception $exception){
    return view('error',compact('exception'));}
}
public function removeFraisHF($id){
    try{
        $service = new FraisHFService();
        $service->deleteFraisHF($id);
        return back();

    }catch (Exception $exception){
        if($exception->getCode()==23000){
            Session::put('erreur', $exception->getUserMessage());
            return redirect(url('/editerFrais/'.$id));
        }else{
            return view('error',compact('exception'));}
    }
}
}
