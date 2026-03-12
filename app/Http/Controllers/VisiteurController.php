<?php

namespace App\Http\Controllers;
use App\Models\Visiteur;
use App\Services\VisiteurService;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\Auth;


class VisiteurController
{
    public function login(){
        try{
            return view('formLogin');
        }catch (Exception $exception){
            return view('error',compact('exception'));
        }
    }
    public function logout(){
        try{
        $visiteur  = new VisiteurService();
        $visiteur->signOut();
        return redirect(url('/'));
    }catch (Exception $exception){
    return view('error',compact('exception'));
}}

    public function auth(Request $request)
    {
        try{
        $login = $request->input('login');
        $pwd = $request->input('mdp');

        $service = new VisiteurService();

        if ($service->signIn($login, $pwd)) {
            return redirect(url('/'));
        } else {
            $erreur = "Identifiant ou mot de passe incorrect";
            return view('/formLogin', compact('erreur'));
        }
    }catch (Exception $exception){
return view('error',compact('exception'));
}

    }
    public function initPasswordAPI(Request $request)
    {
        try {
            $request->validate([
                'pwd_visiteur' => 'required|min:3'
            ]);

            $hash = bcrypt($request->json('pwd_visiteur'));

            Visiteur::query()->update(['pwd_visiteur' => $hash]);

            return response()->json([
                'status'        => 'ok',
                'status_message'=> 'mots de passe réinitialisés'
            ]);
        } catch (Exception $exception) {
            return response()->json([
                'error' => $exception->getMessage()
            ], 500);
        }
    }
//    public function authAPI(Request $request)
//    {
//        $request->validate([
//            'login' => 'required',
//            'pwd'=> 'required'
//        ]);
//        $login= $request->json('login');
//        $pwd= $request->json('pwd');
//        $identifiants= ['login_visteur' => $login, 'password' => $pwd];
//        if (!Auth::attempt($identifiants)) {
//            return response()->json(['error' => 'Identifiant ou mot de passe incorrect'], 401);
//        }
//        $visiteur  = $request->user();
//        $token = $visiteur->createToken('authToken')->plainTextToken;
//        return response()->json([
//            'token' => $token,
//            'token_type' => 'Bearer',
//            'visiteur' => ['id']
//        ])
//
//    }



}
