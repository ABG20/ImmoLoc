<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter Annonce</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css">
</head>

<body>

            <div class="max-w-6xl mx-auto bg-white rounded-lg shadow-md p-8 mb-12">
                <h2 class="text-2xl font-bold text-blue-800 mb-6">Ajouter une nouvelle annonce</h2>
                <form  action="{{ route('Annonces.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Left Column -->
                        <div class="space-y-4">
                            <div>
                                <label for="titre" class="block text-gray-700 font-medium mb-2">Titre*</label>
                                <input type="text" id="titre" name="titre" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>



                            <div>
                                <label for="prix" class="block text-gray-700 font-medium mb-2">Prix (FCFA)*</label>
                                <input type="number" id="prix" name="prix" step="0.01" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>

                            <div>
                                <label for="ville" class="block text-gray-700 font-medium mb-2">Ville*</label>
                                <select id="ville" required name="ville"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            onchange="updateQuartiers()">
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

                            <div>
                                <label for="quartier" class="block text-gray-700 font-medium mb-2">Quartier*</label>

                        <select id="quartier"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                             placeholder="Quartier" name="quartier" required>
                            <option value="">-- Sélectionner un quartier --</option>
                        </select>
                                </div>

                            <div>
                                <label for="photoprincipale" class="block text-gray-700 font-medium mb-2">Photo principale*</label>
                                <input type="file" id="photoprincipale" name="photoprincipale" accept="image/*" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>

                        <!-- Right Column                                  <input type="text" id="quartier" name="quartier" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">-->
                        <div class="space-y-4">
                            <div>
                                <label for="typede_bien_id" class="block text-gray-700 font-medium mb-2">Type de bien *</label>

                                <select id="typede_bien_id" name="typede_bien_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    @foreach ($types as $type)
                                        <option value="{{ $type->id }}">{{ $type->nom }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="nombreChambres" class="block text-gray-700 font-medium mb-2">Nombre de chambres*</label>
                                <input type="number" id="nombreChambres" name="nombreChambres" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>

                            <div>
                                <label for="nombreSallesDeBain" class="block text-gray-700 font-medium mb-2">Nombre de salles de
                                    bain*</label>
                                <input type="number" id="nombreSallesDeBain" name="nombreSallesDeBain" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>

                            <div>
                                <label for="nombrePieces" class="block text-gray-700 font-medium mb-2">Nombre de pièces</label>
                                <input type="number" id="nombrePieces" name="nombrePieces"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>

                            <div>
                                <label for="surface" class="block text-gray-700 font-medium mb-2">Surface (m²)</label>
                                <input type="text" id="surface" name="surface"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>
                    </div>

                    <!-- Checkboxes -->
                    <div class="mt-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div class="flex items-center">
                            <input type="checkbox" id="meublee" name="meublee"
                                class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <label for="meublee" class="ml-2 block text-gray-700">Meublé</label>
                        </div>
                        <div class="flex items-center">
                            <input type="checkbox" id="climatisation" name="climatisation"
                                class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <label for="climatisation" class="ml-2 block text-gray-700">Climatisation</label>
                        </div>
                        <div class="flex items-center">
                            <input type="checkbox" id="sanitaire" name="sanitaire"
                                class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <label for="sanitaire" class="ml-2 block text-gray-700">Sanitaire</label>
                        </div>
                        <div class="flex items-center">
                            <input type="checkbox" id="nouvelleConstruction" name="nouvelleConstruction"
                                class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <label for="nouvelleConstruction" class="ml-2 block text-gray-700">Nouvelle construction</label>
                        </div>
                    </div>

                    <!-- Additional Fields -->
                    <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="photoprincipale" class="block text-gray-700 font-medium mb-2">Photos supplémentaires</label>
                            <input type="file" id="photoprincipale" name="photos[]" multiple accept="image/*" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label for="visiteVideo" class="block text-gray-700 font-medium mb-2">Visite vidéo</label>
                            <input type="file" id="visiteVideo" name="visiteVideo"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label for="latitude" class="block text-gray-700 font-medium mb-2">Latitude</label>
                            <input type="number" id="latitude" name="latitude" step="0.00000001"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label for="longitude" class="block text-gray-700 font-medium mb-2">Longitude</label>
                            <input type="number" id="longitude" name="longitude" step="0.00000001"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>


                    </div>

                    <div>
                        <label for="description" class="block text-gray-700 font-medium mb-2">Description*</label>
                        <textarea id="description" name="description" rows="4" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>
                     <!-- #region -->
                    <div class="mt-8">
                        <button type="submit"
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition duration-300">
                            Enregistrer l'annonce
                        </button>
                    </div>
                </form>
            </div>

<script>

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
