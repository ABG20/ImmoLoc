<?php

namespace App\Http\Controllers;
use App\Models\Annonce;
use App\Models\TypeDeBien;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

use Illuminate\Http\Request;

class AnnonceController extends Controller
{
       /**
     * Affiche toutes les annonces
     */
   public function index(Request $request)
{
    $query = Annonce::query();

    if ($request->filled('ville')) {
        $query->where('ville', 'LIKE', '%' . $request->ville . '%');
    }

    if ($request->filled('quartier')) {
        $query->where('quartier', 'LIKE', '%' . $request->quartier . '%');
    }

    if ($request->filled('type')) {
        $query->where('typede_bien_id', $request->type);
    }

    if ($request->filled('prix_min')) {
        $query->where('prix', '>=', $request->prix_min);
    }

    if ($request->filled('prix_max')) {
        $query->where('prix', '<=', $request->prix_max);
    }

    if ($request->filled('date')) {
        $query->whereDate('created_at', '=', $request->date);
    }

    // Filtres rapides
    if ($request->filled('meublee')) {
        $query->where('meublee', true);
    }

    if ($request->filled('climatisation')) {
        $query->where('climatisation', true);
    }

    if ($request->filled('nouvelleConstruction')) {
        $query->where('nouvelleConstruction', true);
    }

     if ($request->filled('sanitaire')) {
        $query->where('sanitaire', true);
    }

    // Tri
    if ($request->filled('tri')) {
        switch ($request->tri) {
            case 'recent':
                $query->orderByDesc('created_at');
                break;
            case 'semaine':
                $query->where('created_at', '>=', now()->subWeek());
                break;
            case 'mois':
                $query->whereMonth('created_at', now()->month)
                      ->whereYear('created_at', now()->year);
                break;
            case 'mois_dernier':
                $query->whereMonth('created_at', now()->subMonth()->month)
                      ->whereYear('created_at', now()->subMonth()->year);
                break;
        }
    }

    // Récupérer les types pour le filtre
    $types = TypeDeBien::all();

    // Paginer les résultats (10 par page)
    $annonces = $query->paginate(6);

    return view('Annonces.index', compact('annonces', 'types'));
}

    /**
     * Affiche le formulaire de création
     */
    public function create()
    {
        $types = TypeDeBien::all();
        return view('Annonces.create', compact('types'));
    }

    /**
     * Enregistre une nouvelle annonce
     */
    public function store(Request $request)
{
    $request->validate([
        'titre' => 'required|string|max:255',
        'description' => 'required|string',
        'prix' => 'required|numeric',
        'ville' => 'required|string|max:100',
        'quartier' => 'required|string|max:100',
        'nombreChambres' => 'required|integer|min:0',
        'nombreSallesDeBain' => 'required|integer|min:0',
        'nombrePieces' => 'nullable|integer|min:0',
        'surface' => 'nullable|numeric',
        'typede_bien_id' => 'required',
        'photoprincipale' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        'photos.*' => 'image|mimes:jpeg,png,jpg|max:2048',
        'visiteVideo' => 'nullable|file|mimes:mp4,mov,avi,webm|max:100000',
        'latitude' => 'nullable|numeric',
        'longitude' => 'nullable|numeric',
        ]);

    // 📷 Enregistrement de la photo principale
    $photoPrincipalePath = $request->file('photoprincipale')->store('annonces', 'public');

    // 📁 Création de l'annonce
    $annonce = Annonce::create([
        'reference' => 'REF-' . strtoupper(uniqid()),
        'titre' => $request->titre,
        'description' => $request->description,
        'prix' => $request->prix,
        'ville' => $request->ville,
        'quartier' => $request->quartier,
        'nombreChambres' => $request->nombreChambres,
        'nombreSallesDeBain' => $request->nombreSallesDeBain,
        'nombrePieces' => $request->nombrePieces,
        'surface' => $request->surface,
        'typede_bien_id' => $request->typede_bien_id,
        'photoprincipale' => $photoPrincipalePath,
        'latitude' => $request->latitude,
        'longitude' => $request->longitude,
        'meublee' => $request->has('meublee'),
        'climatisation' => $request->has('climatisation'),
        'sanitaire' => $request->has('sanitaire'),
        'nouvelleConstruction' => $request->has('nouvelleConstruction'),
        'user_id' => auth()->id(),
        'etat' => 'disponible',
        'datePublication' => now(),
    ]);

    // 📸 Sauvegarde des photos supplémentaires si fournies
    if ($request->hasFile('photos')) {
        foreach ($request->file('photos') as $photo) {
            $photoPath = $photo->store('annonces/photos', 'public');
            $annonce->photos()->create([
                'chemin' => $photoPath,
            ]);
        }
    }

    // 🎥 Enregistrement de la vidéo de visite (si fournie)
    if ($request->hasFile('visiteVideo')) {
        $videoPath = $request->file('visiteVideo')->store('annonces/videos', 'public');
        $annonce->visiteVideo = $videoPath;
        $annonce->save();
    }

    return redirect()->route('Annonces.index')->with('success', 'Annonce créée avec succès.');
}

    /**
     * Affiche une annonce en particulier
     */
    public function show($id)
{
    $annonce = Annonce::findOrFail($id);
    return view('Annonces.show', compact('annonce'));
}

    /**
     * Formulaire de modification
     */
    public function edit(Annonce $annonce)
    {
        $types = TypeDeBien::all();
        return view('Annonces.edit', compact('annonce', 'types'));
    }

    /**
     * Met à jour une annonce
     */
    public function update(Request $request, Annonce $annonce)
    {
        $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            'prix' => 'required|numeric',
            'ville' => 'required|string|max:100',
            'typede_bien_id' => 'required|exists:type_de_biens,id',
            'photoprincipale' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Si une nouvelle photo est envoyée
        if ($request->hasFile('photoprincipale')) {
            // Supprimer l'ancienne
            if ($annonce->photoprincipale) {
                Storage::disk('public')->delete($annonce->photoprincipale);
            }
            $photoPath = $request->file('photoprincipale')->store('annonces', 'public');
            $annonce->photoprincipale = $photoPath;
        }

        $annonce->update([
            'titre' => $request->titre,
            'description' => $request->description,
            'prix' => $request->prix,
            'ville' => $request->ville,
            'quartier' => $request->quartier,
            'nombreChambres' => $request->nombreChambres,
            'nombreSallesDeBain' => $request->nombreSallesDeBain,
            'surface' => $request->surface,
            'typede_bien_id' => $request->typede_bien_id,
        ]);

        return redirect()->route('annonces.index')->with('success', 'Annonce mise à jour.');
    }

    /**
     * Supprime une annonce
     */
    public function destroy(Annonce $annonce)
    {
        if ($annonce->photoprincipale) {
            Storage::disk('public')->delete($annonce->photoprincipale);
        }

        $annonce->delete();

        return redirect()->route('Annonces.index')->with('success', 'Annonce supprimée.');
    }


    /**
     * Affiche la page d'accueil
     */
    public function accueil()
    {
        $annonces = Annonce::latest()->take(3)->get();
        $types = TypeDeBien::all();
        return view('Accueil', compact('annonces','types'));
    }
}
