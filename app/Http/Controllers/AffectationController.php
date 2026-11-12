<?php

namespace App\Http\Controllers;

use App\Models\Visiteur;
use App\Models\Region;
use App\Models\Secteur;
use App\Models\Travailler;
use Illuminate\Http\Request;
use Exception;

class AffectationController extends Controller
{
    /**
     * Affiche le formulaire d'affectation région/secteur pour un visiteur
     */
    public function show($id)
    {
        try {
            $visiteur  = Visiteur::with(['secteur', 'labo', 'travailler.region'])->findOrFail($id);
            $regions   = Region::orderBy('nom_region')->get();
            $secteurs  = Secteur::orderBy('lib_secteur')->get();
            return view('affectation.form', compact('visiteur', 'regions', 'secteurs'));
        } catch (Exception $e) {
            return view('error', ['exception' => $e]);
        }
    }

    /**
     * Affecte une région à un visiteur (crée une ligne dans TRAVAILLER)
     */
    public function affecter(Request $request, $id)
    {
        try {
            $request->validate([
                'id_region'     => 'required|integer|exists:region,id_region',
                'jjmmaa'        => 'required|date',
                'role_visiteur' => 'nullable|string|max:50',
            ]);

            $visiteur = Visiteur::findOrFail($id);

            // Éviter un doublon sur la même date
            $existe = Travailler::where('id_visiteur', $visiteur->id_visiteur)
                ->where('jjmmaa', $request->jjmmaa)
                ->exists();

            if ($existe) {
                $erreur = "Une affectation existe déjà pour cette date.";
                return back()->withInput()->with('erreur', $erreur);
            }

            Travailler::create([
                'id_visiteur'   => $visiteur->id_visiteur,
                'id_region'     => $request->id_region,
                'jjmmaa'        => $request->jjmmaa,
                'role_visiteur' => $request->role_visiteur,
            ]);

            return redirect()
                ->route('affectation.show', $id)
                ->with('success', 'Région affectée avec succès.');

        } catch (Exception $e) {
            return view('error', ['exception' => $e]);
        }
    }

    /**
     * Modifie le secteur d'un visiteur directement
     */
    public function modifierSecteur(Request $request, $id)
    {
        try {
            $request->validate([
                'id_secteur' => 'required|integer|exists:secteur,id_secteur',
            ]);

            $visiteur = Visiteur::findOrFail($id);
            $visiteur->update(['id_secteur' => $request->id_secteur]);

            return redirect()
                ->route('affectation.show', $id)
                ->with('success', 'Secteur modifié avec succès.');

        } catch (Exception $e) {
            return view('error', ['exception' => $e]);
        }
    }

    /**
     * Modifie une affectation région existante dans TRAVAILLER
     */
    public function modifierRegion(Request $request, $id, $date)
    {
        try {
            $request->validate([
                'id_region'     => 'required|integer|exists:region,id_region',
                'role_visiteur' => 'nullable|string|max:50',
            ]);

            $affectation = Travailler::where('id_visiteur', $id)
                ->where('jjmmaa', $date)
                ->firstOrFail();

            $affectation->update([
                'id_region'     => $request->id_region,
                'role_visiteur' => $request->role_visiteur,
            ]);

            return redirect()
                ->route('affectation.show', $id)
                ->with('success', 'Affectation modifiée.');

        } catch (Exception $e) {
            return view('error', ['exception' => $e]);
        }
    }

    /**
     * Supprime une affectation région dans TRAVAILLER
     */
    public function supprimerRegion($id, $date)
    {
        try {
            Travailler::where('id_visiteur', $id)
                ->where('jjmmaa', $date)
                ->delete();

            return redirect()
                ->route('affectation.show', $id)
                ->with('success', 'Affectation supprimée.');

        } catch (Exception $e) {
            return view('error', ['exception' => $e]);
        }
    }
}
