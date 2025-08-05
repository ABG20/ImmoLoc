<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>ImmobilierPlus - Accueil</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    .property-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }

    .hero-bg {
        background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('https://images.unsplash.com/photo-1564013799919-ab600027ffc6?ixlib=rb-4.0.3');
        background-size: cover;
        background-position: center;
    }

    .testimonial-card {
        transition: all 0.3s ease;
    }

    .testimonial-card:hover {
        transform: scale(1.03);
    }

    #mobile-menu {
        transition: all 0.3s ease;
    }
</style>
</head>

<body class="bg-gray-50 text-gray-800">

@include('layouts.Navbar')

<!-- Hero Section https://279049d6-d11d-433a-b263-b9c7b44f8227.preview.emergentagent.com/  -->
<section class="hero-bg text-white py-20 md:py-32">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-4xl md:text-6xl font-bold mb-6">Trouvez Votre Maison de Rêve</h1>
        <p class="text-xl md:text-2xl mb-10 max-w-3xl mx-auto">Découvrez des propriétés exceptionnelles à louer dans les
            meilleurs quartiers.</p>


        <!-- Search Form   -->
        <form method="GET" action="{{ route('Annonces.index') }}">
        <div class="bg-white rounded-lg shadow-xl p-6 max-w-5xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="relative">
                    <select name="type" id="type"
                        class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-800">
                        <option value="" disabled selected>Type de bien</option>
                        @foreach($types as $type)
                            <option value="{{ $type->id }}" {{ request('type') == $type->id ? 'selected' : '' }}>{{ $type->nom }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="relative">
                    <select id="ville" onchange="updateQuartiers()" value="{{ request('ville') }}" name="ville"
                        class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-800">
                        <option value="" disabled selected>Ville</option>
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
                    </select>
                </div>
                <div class="relative">
                    <select id="quartier" value="{{ request('quartier') }}" name="quartier"
                        class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-800">
                        <option value="" disabled selected>Quartier</option>
                        <option value="">-- Sélectionner un quartier --</option>
                        <!-- Les options seront ajoutées dynamiquement en fonction de la ville choisie -->
                    </select>
                </div>
                <div class="relative">
                    <input type="number" name="prix_max" id="prix_max" placeholder="Budget" value="{{ request('prix_max') }} "
                        class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-800">
                    </input>
                </div>
                <button class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition">
                    Rechercher <i class="fas fa-search ml-2"></i>
                </button>
            </div>
        </div>
        </form>
    </div>
</section>


    <!-- Featured Properties -->
    <section id="properties" class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-800 mb-4">Nos Propriétés en Vedette</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Découvrez notre sélection de biens immobiliers premium
                    disponibles à la location.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

                    @foreach ($annonces as $annonce)
                        <div class="property-card bg-white rounded-xl overflow-hidden shadow-lg transition duration-300">
                            <div class="relative">
                                <img src="{{ asset('storage/' . $annonce->photoprincipale) }}" alt="{{ $annonce->titre }}"
                                    class="w-full h-64 object-cover">
                                <div class="absolute bottom-4 left-4 bg-white text-gray-800 px-3 py-1 rounded-full text-sm font-medium">
                                    {{ $annonce->prix }} FCFA/mois
                                </div>
                            </div>
                            <div class="p-6">
                                <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $annonce->titre }}</h3>
                                <div class="flex items-center text-gray-600 mb-4">
                                    <i class="fas fa-map-marker-alt mr-2"></i>
                                    <span>{{ $annonce->localisation }}</span>
                                </div>
                                <div class="flex justify-between text-gray-600 mb-4">
                                    <div class="flex items-center">
                                        <i class="fas fa-bed mr-2"></i>
                                        <span>{{ $annonce->nombreChambres }} chambres</span>
                                    </div>
                                    <div class="flex items-center">
                                        <i class="fas fa-bath mr-2"></i>
                                        <span>{{ $annonce->nombreSallesDeBain }} sdb</span>
                                    </div>
                                    <div class="flex items-center">
                                        <i class="fas fa-ruler-combined mr-2"></i>
                                        <span>{{ $annonce->surface }}m²</span>
                                    </div>
                                </div>
                                <a href="{{ route('Annonces.show', $annonce->id) }}"
                                    class="w-full block text-center bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition">
                                    Voir les détails <i class="fas fa-arrow-right ml-2"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            </div>

            <div class="text-center mt-12">
                <a href="{{ url('/Annonces') }}"
                    class="px-6 py-3 bg-white border border-blue-600 text-blue-600 rounded-lg hover:bg-blue-600 hover:text-white transition font-medium">
                    Voir plus de biens <i class="fas fa-chevron-down ml-2"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Services -->
    <section id="services" class="py-16 bg-gray-100">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-800 mb-4">Nos Services</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Nous offrons une gamme complète de services pour faciliter votre
                    recherche immobilière.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-xl shadow-md text-center hover:shadow-xl transition">
                    <div class="bg-blue-100 w-16 h-16 mx-auto rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-home text-blue-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Location de Biens</h3>
                    <p class="text-gray-600">Large sélection de propriétés à louer dans les meilleurs quartiers des grandes
                        villes françaises.</p>
                </div>

                <div class="bg-white p-8 rounded-xl shadow-md text-center hover:shadow-xl transition">
                    <div class="bg-blue-100 w-16 h-16 mx-auto rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-user-tie text-blue-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Conseil Personnalisé</h3>
                    <p class="text-gray-600">Nos experts vous accompagnent pour trouver le bien qui correspond parfaitement
                        à vos besoins.</p>
                </div>

                <div class="bg-white p-8 rounded-xl shadow-md text-center hover:shadow-xl transition">
                    <div class="bg-blue-100 w-16 h-16 mx-auto rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-file-signature text-blue-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Gestion Administrative</h3>
                    <p class="text-gray-600">Nous prenons en charge toutes les formalités administratives pour une location
                        en toute sérénité.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer   https://vscode-7e163c47-032e-4379-b146-0aabd137c49e.preview.emergentagent.com/ -->
    <footer class="bg-blue-900 text-white">
        <div class="max-w-7xl mx-auto px-4 py-8 grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <h3 class="text-lg font-semibold mb-2">ImmobilierPlus</h3>
                <p>Location et vente de biens immobiliers de confiance.</p>
            </div>
            <div>
                <h3 class="text-lg font-semibold mb-2">Liens utiles</h3>
                <ul>
                    <li><a href="#" class="hover:underline">Accueil</a></li>
                    <li><a href="#" class="hover:underline">Biens</a></li>
                    <li><a href="#" class="hover:underline">À propos</a></li>
                    <li><a href="#" class="hover:underline">Contact</a></li>
                </ul>
            </div>
            <div>
                <h3 class="text-lg font-semibold mb-2">Contact</h3>
                <p>+229 97 00 00 00</p>
                <p>contact@immobilierplus.com</p>
                <p>Cotonou, Bénin</p>
            </div>
        </div>
        <div class="bg-blue-800 text-center py-4 text-sm">
            © 2025 ImmobilierPlus - Tous droits réservés.
        </div>
    </footer>


    <script>
        // Mobile menu toggle
        const menuBtn = document.getElementById('menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');

        menuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();

                const targetId = this.getAttribute('href');
                if (targetId === '#') return;

                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    targetElement.scrollIntoView({
                        behavior: 'smooth'
                    });

                    // Close mobile menu if open
                    if (!mobileMenu.classList.contains('hidden')) {
                        mobileMenu.classList.add('hidden');
                    }
                }
            });
        });

        // Property card hover effect
        const propertyCards = document.querySelectorAll('.property-card');
        propertyCards.forEach(card => {
            card.style.transition = 'all 0.3s ease';
        });



                const quartiersParVille = {
                    "Cotonou": ["Zogbo","Zongo", "Godomey", "Ganhi", "Fidjrossè", "Jéricho", "Ste Cécile", "Ladji", "Akpakpa", "Agla", "Tokpa", "Wologuèdè", "Cadjehoun", "Gbegamey", "Hèvié",  "Glo-Djigbé","Adjarra",],
                "Porto-Novo": ["Ouando", "Akonaboè", "Adjégounlè", "Tokpota", "Ahouangbo", "Avassa", "Adjarra", "Adjarra-Centre", "Adjarra-Kpota", "Adjarra-Tokpa"],
                "Parakou": ["Albarika", "Gbira", "Guèma", "Camp Adagbè"],
                "Abomey-Calavi": ["Calavi Kpota", "Zopah", "ZOCA", "Tankpè", "Gbodjo",],
                "Bohicon": ["Sodohomè", "Agbanlin", "Zongo", "Lissèzoun"],
                "Djougou": ["Hèzoumè", "Bouro",  "Madina", "Sohon", "Kolokondé", "Onklou", "Barienou"],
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
