<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Liste des Annonces</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    .property-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .search-box {
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    }

    .filter-section {
        transition: all 0.3s ease;
    }

    .active-filter {
        background-color: #3b82f6;
        color: white;
    }

    .no-results {
        min-height: 300px;
    }
</style>
</head>

<body class="bg-gray-100">
@include('layouts.navbar')
  <!-- Hero Section -->
    <section class="bg-blue-500 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="max-w-3xl mx-auto text-center">
                <h2 class="text-4xl font-bold mb-4">Trouvez votre logement idéal</h2>
                <p class="text-xl mb-8">Parcourez notre sélection de biens immobiliers à louer dans tout le Bénin</p>
            </div>
        </div>
    </section>

    <!-- 🔍 Barre de recherche -->
    <form method="GET" action="{{ route('Annonces.index') }}">
    <div class="container mx-auto px-4 -mt-8 mb-12">
        <div class="search-box bg-white rounded-lg p-6 shadow-lg">
            <div class="flex flex-col md:flex-row md:items-end gap-4">

                <div class="flex-1">
                    <label for="type" class="block text-gray-700 font-medium mb-2">Type de bien</label>
                    <select name="type" id="type" onchange="this.form.submit()"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Tous --</option>
                        @foreach($types as $type)
                            <option value="{{ $type->id }}" {{ request('type') == $type->id ? 'selected' : '' }}>
                                {{ $type->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex-1">
                    <label for="ville" class="block text-gray-700 font-medium mb-2">Ville</label>
                    <div class="relative">
                        <select id="ville" value="{{ request('ville') }}" name="ville"  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" onchange="updateQuartiers()">
                            <option value="">-- Sélectionner une ville --</option>
                            <option value="Cotonou">Cotonou</option>
                            <option value="Porto-Novo">Porto-Novo</option>
                            <option value="Abomey-Calavi">Abomey-Calavi</option>
                            <option value="Parakou">Parakou</option>
                            <option value="Djougou">Djougou</option>
                            <option value="Bohicon">Bohicon</option>
                            <option value="Abomey">Abomey</option>
                            <option value="Lokossa">Lokossa</option>
                            <option value="Natitingou">Natitingou</option>
                            <option value="Ouidah">Ouidah</option>
                            <option value="Kandi">Kandi</option>
                            <option value="Malanville">Malanville</option>
                            <option value="Comè">Comè</option>
                            <option value="Dogbo">Dogbo</option>
                            <option value="Pobè">Pobè</option>
                            <option value="Kétou">Kétou</option>
                            <option value="Savè">Savè</option>
                            <option value="Nikki">Nikki</option>
                            <option value="Tchaourou">Tchaourou</option>
                            <option value="Savalou">Savalou</option>
                            <option value="Allada">Allada</option>
                            <option value="Bembèrèkè">Bembèrèkè</option>
                            <option value="Banikoara">Banikoara</option>
                            <option value="Bassila">Bassila</option>
                            <option value="Dassa-Zoumè">Dassa-Zoumè</option>
                            <option value="Zogbodomey">Zogbodomey</option>
                            <option value="Tanguiéta">Tanguiéta</option>
                            <option value="Covè">Covè</option>
                            <option value="Aplahoué">Aplahoué</option>
                            <option value="Ouassa-Péhunco">Ouassa-Péhunco</option>
                            <!-- Ajoute d'autres villes si tu veux -->
                        </select>
                    </div>
                </div>


                <div class="flex-1">
                    <label for="quartier" class="block text-gray-700 font-medium mb-2">Quartier</label>
                    <div class="relative">
                        <select id="quartier" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ request('quartier') }}" placeholder="Quartier" name="quartier">
                            <option value="">-- Sélectionner un quartier --</option>
                        </select>

                    </div>
                </div>





                <div class="flex-1">
                    <label for="prix_min" class="block text-gray-700 font-medium mb-2">Prix nim</label>
                    <div class="relative">
                        <input type="number" id="prix_min" value="{{ request('prix_min') }}" placeholder="Prix minimum" name="prix_min"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <button class="absolute right-3 top-3 text-gray-400">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>

                <div class="flex-1">
                    <label for="prix_max" class="block text-gray-700 font-medium mb-2">Prix max</label>
                    <div class="relative">
                        <input type="number" id="prix_max"  value="{{ request('prix_max') }}"  placeholder="Prix maximum" name="prix_max"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <button class="absolute right-3 top-3 text-gray-400">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>

                <div class="flex-1">
                    <label for="date" class="block text-gray-700 font-medium mb-2">Date</label>
                    <div class="relative">
                        <input type="date" id="date" value="{{ request('date') }}" placeholder="Date" name="date"
                            class="w-full px-4 py-3  border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <button class="absolute right-3 top-3 text-gray-400">
                        </button>
                    </div>
                </div>

                <button id="search-btn" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition duration-300">
                    Rechercher
                </button>
            </div>

            <div class="mt-6">
                <h3 class="text-gray-700 font-medium mb-3">Filtres rapides</h3>
                <div class="flex flex-wrap gap-2">
                    <label class="filter-btn px-4 py-2 border border-gray-300 rounded-full hover:bg-blue-100 transition"><input  type="checkbox" name="meublee" {{ request('meublee') ? 'checked' : '' }}><i class="fas fa-couch mr-2"></i> Meublé</label>

             <label class="filter-btn px-4 py-2 border border-gray-300 rounded-full hover:bg-blue-100 transition"><input type="checkbox" name="climatisation" {{ request('climatisation') ? 'checked' : '' }}>
    Climatisation</label>


               <label class="filter-btn px-4 py-2 border border-gray-300 rounded-full hover:bg-blue-100 transition"><input type="checkbox" class="filter-btn px-4 py-2 border border-gray-300 rounded-full hover:bg-blue-100 transition" name="nouvelleConstruction" {{ request('nouvelleConstruction') ? 'checked' : '' }}>
                <i class="fas fa-home mr-2"></i> Nouvelle Construction</label>

                <label class="filter-btn px-4 py-2 border border-gray-300 rounded-full hover:bg-blue-100 transition"><input
                        type="checkbox" class="filter-btn px-4 py-2 border border-gray-300 rounded-full hover:bg-blue-100 transition"
                        name="sanitaire" {{ request('sanitaire') ? 'checked' : '' }}>
      <i class="fas fa-home mr-2"></i>sanitaire</label>
    </div>
    </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <main class="container mx-auto px-4 mb-16">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-2xl font-bold text-gray-800">Nos locations disponibles</h2>
            <div class="flex items-center">
                <span class="text-gray-600 mr-2">Trier par :</span>
                <select name="tri" onchange="this.form.submit()"
                    class="border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="recent" {{ request('tri') == 'recent' ? 'selected' : '' }}>Récent</option>
                    <option value="semaine" {{ request('tri') == 'semaine' ? 'selected' : '' }}>Il y a une semaine</option>
                    <option value="mois" {{ request('tri') == 'mois' ? 'selected' : '' }}>Ce mois</option>
                    <option value="mois_dernier" {{ request('tri') == 'mois_dernier' ? 'selected' : '' }}>Le mois dernier</option>
                </select>
            </div>
        </div>

</form>
        <!-- Property List -->
            <!-- Properties will be loaded here by JavaScript -->

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($annonces as $annonce)
                <div class="property-card bg-white rounded-xl overflow-hidden shadow-lg transition duration-300">
                    <div class="relative">
                        <img src="{{ asset('storage/' . $annonce->photoprincipale) }}" alt="Photo principale"
                            class="w-full h-64 object-cover">

                        <div class="absolute top-4 right-4 bg-blue-600 text-white px-3 py-1 rounded-full text-sm font-medium">
                        {{ $annonce->etat ? 'Disponible' : 'Indisponible' }}
                        </div>

                        <div class="absolute bottom-4 left-4 bg-white text-gray-800 px-3 py-1 rounded-full text-sm font-medium">
                            {{ number_format($annonce->prix, 0, ',', ' ') }} FCFA/Mois
                        </div>
                    </div>

                    <div class="p-6">
                        <h3 class="text-xl font-bold text-bleu-800 mb-2">{{ $annonce->titre }}</h3>

                        <div class="flex items-center text-black-600 mb-4">
                            <i class="fas fa-map-marker-alt mr-2"></i>
                            <span>{{ $annonce->quartier }}, {{ $annonce->ville }}</span>
                        </div>

                        <div class="flex justify-between text-black-600 mb-4">
                            <div class="flex items-center">
                                <i class="fas fa-bed mr-2"></i>
                                <span>{{ $annonce->nombreChambres }} chambres</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-bath mr-2"></i>
                                <span>{{ $annonce->nombreSallesDeBain }}Toillete</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-ruler-combined mr-2"></i>
                                <span>{{ $annonce->nombrePieces }} Pièces</span>
                            </div>
                        </div>

                        <a   href="{{ route('Annonces.show', $annonce->id) }}"
                            class="w-full block text-center bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition">
                            Voir les détails <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                </div>

            @empty
                    <!-- No Results -->
                    <div class="no-results flex flex-col items-center justify-center py-16 text-center col-span-3">
                        <i class="fas fa-search text-5xl text-gray-400 mb-4"></i>
                        <h3 class="text-2xl font-bold text-gray-700 mb-2">Aucun résultat trouvé</h3>
                        <p class="text-gray-500 max-w-md">Essayez de modifier vos critères de recherche ou supprimez certains filtres.</p>
                    </div>

                @endforelse
        </div>

        <!-- Pagination -->


        <div class="mt-6 flex justify-center">
            {{ $annonces->appends(request()->query())->links() }}
        </div>
    </div>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4">ImmoLoc</h3>
                    <p class="text-gray-400">Trouvez votre logement idéal parmi notre sélection de biens immobiliers à louer dans toute la France.</p>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Liens utiles</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white">Accueil</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">Locations</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">Ventes</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Contact</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li class="flex items-center"><i class="fas fa-phone mr-2"></i> 01 23 45 67 89</li>
                        <li class="flex items-center"><i class="fas fa-envelope mr-2"></i> contact@immoloc.fr</li>
                        <li class="flex items-center"><i class="fas fa-map-marker-alt mr-2"></i> 123 Rue de Paris, 75000</li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Newsletter</h4>
                    <p class="text-gray-400 mb-4">Abonnez-vous pour recevoir nos dernières offres.</p>
                    <div class="flex">
                        <input type="email" placeholder="Votre email" class="px-4 py-2 rounded-l-lg w-full text-gray-800">
                        <button class="bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded-r-lg">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2023 ImmoLoc. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <script>
        // Sample property data

        document.querySelectorAll('.filter-btn input[type="checkbox"]').forEach(checkbox => {
                checkbox.addEventListener('change', function () {
                    this.closest('form').submit();
                });
            });


            // Sample property data




          const quartiersParVille = {
              "Cotonou": ["Zogbo", "Zongo", "Godomey", "Ganhi", "Fidjrossè", "Jéricho", "Ste Cécile", "Ladji", "Akpakpa", "Agla", "Tokpa", "Wologuèdè", "Cadjehoun", "Gbegamey", "Hèvié", "Glo-Djigbé", "Adjarra",],
              "Porto-Novo": ["Ouando", "Akonaboè", "Adjégounlè", "Tokpota", "Ahouangbo", "Avassa", "Adjarra", "Adjarra-Centre", "Adjarra-Kpota", "Adjarra-Tokpa"],
              "Parakou": ["Albarika", "Gbira", "Guèma", "Camp Adagbè"],
              "Abomey-Calavi": ["Calavi Kpota", "Zopah", "ZOCA", "Tankpè", "Gbodjo",],
              "Bohicon": ["Sodohomè", "Agbanlin", "Zongo", "Lissèzoun"],
              "Djougou": ["Hèzoumè", "Bouro", "Madina", "Sohon", "Kolokondé", "Onklou", "Barienou"],
              "Natitingou": ["Tchanhoun-Cossi", "Sokabé", "Tata"],
              "Lokossa": ["Houéyogbé", "Agamè", "Adjintimey"],
                // Ajoute d'autres quartiers pour chaque ville si besoin
            };

            function updateQuartiers() {
                const villeSelect = document.getElementById("ville");
                const quartierSelect = document.getElementById("quartier");
                const villeChoisie = villeSelect.value;

                // Vider le select des quartiers
                quartierSelect.innerHTML = '<option value="">-- Sélectionner un quartier --</option>';

                // Ajouter les quartiers de la ville choisie
                if (quartiersParVille[villeChoisie]) {
                    quartiersParVille[villeChoisie].forEach(q => {
                        const option = document.createElement("option");
                        option.value = q;
                        option.text = q;
                        quartierSelect.add(option);
                    });
                }
            }
    </script>
</body>

</html>
