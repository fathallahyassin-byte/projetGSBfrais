@csrf

<div class="mb-3">
    <label class="form-label">Nom</label>
    <input type="text" name="nom_visiteur" class="form-control"
           value="{{ old('nom_visiteur', $visiteur->nom_visiteur ?? '') }}">
    @error('nom_visiteur') <div class="text-danger">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Prénom</label>
    <input type="text" name="prenom_visiteur" class="form-control"
           value="{{ old('prenom_visiteur', $visiteur->prenom_visiteur ?? '') }}">
    @error('prenom_visiteur') <div class="text-danger">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Adresse</label>
    <input type="text" name="adresse_visiteur" class="form-control"
           value="{{ old('adresse_visiteur', $visiteur->adresse_visiteur ?? '') }}">
</div>

<div class="mb-3">
    <label class="form-label">Code postal</label>
    <input type="text" name="cp_visiteur" class="form-control"
           value="{{ old('cp_visiteur', $visiteur->cp_visiteur ?? '') }}">
</div>

<div class="mb-3">
    <label class="form-label">Ville</label>
    <input type="text" name="ville_visiteur" class="form-control"
           value="{{ old('ville_visiteur', $visiteur->ville_visiteur ?? '') }}">
</div>

<div class="mb-3">
    <label class="form-label">Date d’embauche</label>
    <input type="date" name="date_embauche" class="form-control"
           value="{{ old('date_embauche', $visiteur->date_embauche ?? '') }}">
</div>

<div class="mb-3">
    <label class="form-label">Login</label>
    <input type="text" name="login_visiteur" class="form-control"
           value="{{ old('login_visiteur', $visiteur->login_visiteur ?? '') }}">
    @error('login_visiteur') <div class="text-danger">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Laboratoire (id)</label>
    <input type="number" name="id_laboratoire" class="form-control"
           value="{{ old('id_laboratoire', $visiteur->id_laboratoire ?? '') }}">
</div>

<div class="mb-3">
    <label class="form-label">Secteur (id)</label>
    <input type="number" name="id_secteur" class="form-control"
           value="{{ old('id_secteur', $visiteur->id_secteur ?? '') }}">
</div>

<button type="submit" class="btn btn-primary">Enregistrer</button>
<a href="{{ route('visiteurs.index') }}" class="btn btn-secondary">Annuler</a>
