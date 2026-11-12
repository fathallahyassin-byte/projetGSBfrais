<?php

namespace App\Services;
use App\Exceptions\UserException;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Session;
use App\Models\Visiteur;
class VisiteurService
{
public function signIn($login, $pwd){
    try{
$visiteur =Visiteur::query()->where('login_visiteur',"=", $login)->first();
if($visiteur && //password_verify(
$pwd){//,$visiteur->pwd_visiteur)){
    Session::put('id_visiteur', $visiteur->id_visiteur);
    Session::put('visiteur', "$visiteur->prenom_visiteur $visiteur->nom_visiteur");
    return true;
}
return false;
}catch(QueryException $exception) {
$userMessage = "Erreur d'accès à la base de données";
throw new UserException(
$userMessage,
$exception->getMessage(),
$exception->getCode()
);}}

public function signOut(){
    try{
    Session::forget('id_visiteur');}catch(QueryException $exception) {
        $userMessage = "Erreur d'accès à la base de données";
        throw new UserException(
            $userMessage,
            $exception->getMessage(),
            $exception->getCode()
        );
    }
}}
