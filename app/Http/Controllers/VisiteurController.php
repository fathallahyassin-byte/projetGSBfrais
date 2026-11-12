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
    public function recherche(Request $request ){
        $query = Visiteur::query()->with(['secteur','labo','region']);

        if ($request->filled('nom')) {
            $query->where(function ($q) use ($request) {
                $q->where('nom_visiteur', 'like', '%'.$request->nom.'%')
                    ->orWhere('prenom_visiteur', 'like', '%'.$request->nom.'%');
            });
        }

        if ($request->filled('secteur')) {
            $query->whereHas('secteur', function ($q) use ($request) {
                $q->where('lib_secteur', 'like', '%'.$request->secteur.'%');
            });
        }

        if ($request->filled('labo')) {
            $query->whereHas('labo', function ($q) use ($request) {
                $q->where('nom_laboratoire', 'like', '%'.$request->labo.'%');
            });
        }

        if ($request->filled('region')) {
            $query->whereHas('region', function ($q) use ($request) {
                $q->where('nom_region', 'like', '%'.$request->region.'%');
            });
        }

        $visiteurs = $query->orderBy('nom_visiteur')->paginate(15);

        return view('listVisiteurs', compact('visiteurs'));
    }

    public function index(Request $request)
    {
        return $this->recherche($request);
    }

    public function create()
    {
        return view('formVisiteurCreate');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_laboratoire'   => 'required|integer',
            'id_secteur'       => 'required|integer',
            'nom_visiteur'     => 'required|string|max:50',
            'prenom_visiteur'  => 'required|string|max:50',
            'adresse_visiteur' => 'nullable|string|max:255',
            'cp_visiteur'      => 'nullable|string|max:10',
            'ville_visiteur'   => 'nullable|string|max:50',
            'date_embauche'    => 'nullable|date',
            'login_visiteur'   => 'required|string|max:50|unique:visiteur,login_visiteur',
        ]);

        Visiteur::create($data);

        return redirect()->route('visiteurs.index')->with('success', 'Visiteur créé');
    }

    public function show($id) {
        $visiteur = Visiteur::with(['labo','secteur','region'])->findOrFail($id);
        return view('showVisiteur', compact('visiteur'));
    }

    public function edit($id)
    {
        $visiteur = Visiteur::findOrFail($id);
        return view('formVisiteurEdit', compact('visiteur'));
    }

    public function update(Request $request, $id)
    {
        $visiteur = Visiteur::findOrFail($id);

        $data = $request->validate([
            'id_laboratoire'   => 'required|integer',
            'id_secteur'       => 'required|integer',
            'nom_visiteur'     => 'required|string|max:50',
            'prenom_visiteur'  => 'required|string|max:50',
            'adresse_visiteur' => 'nullable|string|max:255',
            'cp_visiteur'      => 'nullable|string|max:10',
            'ville_visiteur'   => 'nullable|string|max:50',
            'date_embauche'    => 'nullable|date',
            'login_visiteur'   => 'required|string|max:50|unique:visiteur,login_visiteur,'.$visiteur->id_visiteur.',id_visiteur',
        ]);

        $visiteur->update($data);

        return redirect()->route('visiteurs.index')->with('success', 'Visiteur modifié');
    }

    public function destroy($id)
    {
        $visiteur = Visiteur::findOrFail($id);
        $visiteur->delete();

        return redirect()->route('visiteurs.index')->with('success', 'Visiteur supprimé');
    }

    // Affichage des visiteurs par région (liste dédiée)
    public function parRegion($idRegion)
    {
        $visiteurs = Visiteur::with(['secteur','labo','region'])
            ->where('id_region', $idRegion)
            ->paginate(15);

        return view('visiteurs.par_region', compact('visiteurs'));
    }

    public function authAPI(Request $request)
    {
        try {
            $request->validate([
                'login' => 'required',
                'pwd' => 'required',
            ]);
            $login = $request->json("login");
            $pwd = $request->json("pwd");
            $identifiants = ['login_visiteur' => $login, 'password' => $pwd];
            if (!Auth::attempt($identifiants)) {
                return response()->json(['error' => 'Identifiants incorrect'], 401);
            }
            $visiteur = $request->user();
            $token = $visiteur->createToken('authToken')->plainTextToken;
            return response()->json([
                'token' => $token,
                'token_type' => 'Bearer',
                'visiteur' => [
                    'id_visiteur' => $visiteur->id_visiteur,
                    'nom_visiteur' => $visiteur->nom_visiteur,
                    'prenom_visiteur' => $visiteur->prenom_visiteur,
                    'type_visiteur' => $visiteur->type_visiteur,
                ]
            ]);
        } catch (Exception $exception) {
            return response()->json(['error' => $exception->getMessage()], 500);
        }
    }

    public function logoutAPI(Request $request)
    {
        try {
            $request->user()->tokens()->delete();
            return response()->json(['status' => 'utilisateur déconnecté']);
        } catch (Exception $exception) {
            return response()->json(['error' => $exception->getMessage()], 500);
        }
    }

    public function unathorizedAPI()
    {
        return response()->json(['error' => 'accès non authorisé'], 401);
    }
    public function ListVisApi(){

    }
}

