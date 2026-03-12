<?php

namespace App\Services;

use App\Exceptions\UserException;
use App\Models\Frais;
use App\Models\FraisHF;
use Illuminate\Database\QueryException;

class FraisHFService
{
    public function getListFraisHF($id)
    {
        try {
            $liste = FraisHF::query()->where('id_frais', $id)
                ->orderBy('date_fraishorsforfait', 'desc')
                ->get();
            return $liste;
        } catch (QueryException $exception) {
            $userMessage = "Erreur d'accès à la base de données";
            throw new UserException(
                $userMessage,
                $exception->getMessage(),
                $exception->getCode()
            );
        }
    }
    public function getFraisHF($id){
        try{
            $frais = FraisHF::query()->find($id);
            return $frais;}catch(QueryException $exception) {
            $userMessage = "Erreur d'accès à la base de données";
            throw new UserException(
                $userMessage,
                $exception->getMessage(),
                $exception->getCode()
            );
        }
    }
    public function saveFraisHF(FraisHF $fraisHF){try{
        $fraisHF->save();}catch(QueryException $exception) {
        $userMessage = "Erreur d'accès à la base de données";
        throw new UserException(
            $userMessage,
            $exception->getMessage(),
            $exception->getCode()
        );
    }}
    public function deleteFraisHF($id){
        try{
            $frais = FraisHF::query()->find($id);
            $frais->delete();
        } catch(QueryException $exception) {
            if ($exception->getCode() == 23000){
                $userMessage="Impossible de supprimer une fiche avec des frais saisis";
            }else{
                $userMessage="Erreur de suppression dans la base de données ";
            }
            throw new UserException(
                $userMessage,
                $exception->getMessage(),
                $exception->getCode()
            );
        }
    }
    public function getTotalHF($id){
    $total =FraisHF::query()->where('id_frais','=',$id)->sum('montant_fraishorsforfait');
    return $total;
    }
}
