<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails du bien immobilier</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Custom CSS for image gallery */
        .gallery-container {
            height: 500px;
        }
        .main-image {
            height: 100%;
            background-size: cover;
            background-position: center;
            transition: all 0.3s ease;
        }
        .thumbnail {
            height: 80px;
            cursor: pointer;
            opacity: 0.7;
            transition: all 0.3s ease;
        }
        .thumbnail:hover, .thumbnail.active {
            opacity: 1;
            border: 2px solid #3b82f6;
        }

        /* Custom animation for price */
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        .price-pulse {
            animation: pulse 2s infinite;
        }

        /* Custom scrollbar for amenities */
        .amenities-scroll::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        .amenities-scroll::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        .amenities-scroll::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 3px;
        }
        .amenities-scroll::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
    </style>
</head>
<body class="bg-gray-50 font-sans">
    <!-- Header -->

    <!-- Property Details Section -->
    <main class="container mx-auto px-4 py-8">
        <!-- Breadcrumbs -->
        <div class="flex items-center text-sm text-gray-500 mb-6">
            <a href="/" class="hover:text-blue-500">Accueil</a>
            <span class="mx-2">/</span>
            <a class="hover:text-blue-500">{{ $annonce->typeDeBien->nom }}</a>
            <span class="mx-2">/</span>
            <a href="{{ route('Annonces.index') }}" class="inline-block  text-blue-600 hover:underline">
                ← Retour à la liste
            </a>
        </div>

        <!-- Title and Price -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800 mb-2 md:mb-0">{{ $annonce->titre }}</h1>
            <div class="bg-blue-500 text-white px-6 py-3 rounded-lg shadow-lg price-pulse">
                <span class="text-xl font-bold">{{ number_format($annonce->prix, 0, ',', ' ') }} F CFA</span>
            </div>
        </div>

        <!-- Location and Actions -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8">
            <div class="flex items-center mb-4 md:mb-0">
                <i class="fas fa-map-marker-alt text-blue-500 mr-2"></i>
                <span class="text-gray-600">{{ $annonce->ville }}- {{ $annonce->quartier }}</span>
            </div>
            <div class="flex space-x-4">
                <a href="tel:{{ $annonce->user->telephone }}"
                    class="flex items-center bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg">
                    <i class="fas fa-phone mr-2"></i>
                    <span>Appeler</span>
                </a>
            @php
$numero = $annonce->user->telephone; // doit être au format international : ex. 22997000000
$message = urlencode("Bonjour, je suis intéressé par votre annonce concernant le bien situé à $annonce->ville, $annonce->quartier.");
            @endphp

            <a href="https://wa.me/{{ $numero }}?text={{ $message }}" target="_blank"
                class="flex items-center bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg">
                <i class="fab fa-whatsapp mr-2"></i>
                <span>WhatsApp</span>
            </a>

            </div>
        </div>

        <!-- Image Gallery -->
        <div class="gallery-container mb-8 rounded-xl overflow-hidden shadow-lg relative">
            <!-- Main Image -->
            <div class="main-image w-full" style="">

                <!-- Add your main image here -->
                @if ($annonce->photoprincipale)
                    <img src="{{ asset('storage/' . $annonce->photoprincipale) }}"alt="Main Image" class="w-full h-full object-cover">
                @else
                    <img src="{{ asset('images/no-image.jpg') }}" alt="Main Image" class="w-full h-full object-cover">
                @endif
            </div>

            <!-- Navigation Arrows -->
            <button class="absolute left-4 top-1/2 transform -translate-y-1/2 bg-black bg-opacity-50 text-white p-2 rounded-full hover:bg-opacity-70">
                <i class="fas fa-chevron-left"></i>
            </button>
            <button class="absolute right-4 top-1/2 transform -translate-y-1/2 bg-black bg-opacity-50 text-white p-2 rounded-full hover:bg-opacity-70">
                <i class="fas fa-chevron-right"></i>
            </button>

            <!-- Image Counter -->
            <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 bg-black bg-opacity-50 text-white px-3 py-1 rounded-full">
                <span>1</span>/<span>8</span>
            </div>

        </div>

        <!-- Thumbnails -->
        <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 lg:grid-cols-8 gap-2 mb-8">
            <div class="thumbnail rounded-lg overflow-hidden active" style="background-image: url('https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80')"></div>
            <div class="thumbnail rounded-lg overflow-hidden" style="background-image: url('https://images.unsplash.com/photo-1580587771525-78b9dba3b914?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80')"></div>
            <div class="thumbnail rounded-lg overflow-hidden" style="background-image: url('https://images.unsplash.com/photo-1493809842364-78817add7ffb?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80')"></div>
            <div class="thumbnail rounded-lg overflow-hidden" style="background-image: url('https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1440&q=80')"></div>
            <div class="thumbnail rounded-lg overflow-hidden" style="background-image: url('https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80')"></div>
            <div class="thumbnail rounded-lg overflow-hidden" style="background-image: url('https://images.unsplash.com/photo-1484154218962-a197022b5858?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1474&q=80')"></div>
            <div class="thumbnail rounded-lg overflow-hidden" style="background-image: url('https://images.unsplash.com/photo-1513694203232-719a280e022f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1469&q=80')"></div>
            <div class="thumbnail rounded-lg overflow-hidden" style="background-image: url('https://images.unsplash.com/photo-1523357585085-c046a570d310?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80')"></div>
        </div>

        <!-- Main Content -->
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Left Column -->
            <div class="lg:w-2/3">
                <!-- Key Features -->
                <div class="bg-white rounded-xl shadow-md p-6 mb-8">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">Caractéristiques principales</h2>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div class="text-center">
                            <div class="bg-blue-100 text-blue-500 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-2">
                                <i class="fas fa-ruler-combined text-2xl"></i>
                            </div>
                            <p class="text-gray-600">Surface</p>
                            <p class="font-bold">
                                {{ $annonce->surface ? $annonce->surface . 'm²' : 'Non renseignée' }}
                            </p>
                        </div>
                        <div class="text-center">
                            <div class="bg-blue-100 text-blue-500 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-2">
                                <i class="fas fa-bed text-2xl"></i>
                            </div>
                            <p class="text-gray-600">Chambres</p>
                            <p class="font-bold">{{ $annonce->nombreChambres }}</p>
                        </div>
                        <div class="text-center">
                            <div class="bg-blue-100 text-blue-500 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-2">
                                <i class="fas fa-bath text-2xl"></i>
                            </div>
                            <p class="text-gray-600">Salles de bain</p>
                            <p class="font-bold">{{ $annonce->nombreSallesDeBain }}</p>
                        </div>
                        <div class="text-center">
                            <div class="bg-blue-100 text-blue-500 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-2">
                                <i class="fas fa-building text-2xl"></i>
                            </div>
                            <p class="text-gray-600">Étage</p>
                            <p class="font-bold">{{ $annonce->nombreEtages ?? 'Non renseignée' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <div class="bg-white rounded-xl shadow-md p-6 mb-8">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">Description</h2>
                    <div class="text-gray-700 space-y-4">
                    <p>{{$annonce->description}}</p>

                </div>
                </div>

                <!-- Amenities -->
                <div class="bg-white rounded-xl shadow-md p-6 mb-8">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">Équipements</h2>
                    <div class="amenities-scroll overflow-y-auto max-h-64 pr-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="flex items-center">
                                <i class="fas fa-wifi text-blue-500 mr-3"></i>
                                <span>Wi-Fi haut débit</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-thermometer-three-quarters text-blue-500 mr-3"></i>
                                <span>Climatisation</span> : {{ $annonce->climatisation ? 'Oui' : 'Non' }}
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-parking text-blue-500 mr-3"></i>
                                <span>Sanitaire </span> : {{ $annonce->sanitaire ? 'Oui' : 'Non' }}
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-tshirt text-blue-500 mr-3"></i>
                                <span>Nouvelle construction :</span> {{ $annonce->nouvelleConstruction ? 'Oui' : 'Non' }}
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-tv text-blue-500 mr-3"></i>
                                <span>Meublée</span> : {{ $annonce->meublee ? 'Oui' : 'Non' }}
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-utensils text-blue-500 mr-3"></i>
                                <span>Cuisine équipée</span> : Non disponible
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-lock text-blue-500 mr-3"></i>
                                <span>Système de sécurité</span> : Non disponible
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-dumbbell text-blue-500 mr-3"></i>
                                <span>Salle de sport</span> : Non disponible
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-swimming-pool text-blue-500 mr-3"></i>
                                <span>Piscine</span> : Non disponible
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-elevator text-blue-500 mr-3"></i>
                                <span>Ascenseur</span> : Non disponible
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-hot-tub text-blue-500 mr-3"></i>
                                <span>Jacuzzi</span> : Non disponible
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-concierge-bell text-blue-500 mr-3"></i>
                                <span>Concierge</span> : Non disponible
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Map -->
                <div class="bg-white rounded-xl shadow-md p-6 mb-8">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">Localisation</h2>
                    <div class="h-80 bg-gray-200 rounded-lg overflow-hidden relative">
                    <div id="map" class="w-full h-full rounded-lg"></div>
                        <div class="absolute inset-0 flex items-center justify-center bg-gray-300">
                            <div class="text-center">
                                <i class="fas fa-map-marked-alt text-4xl text-blue-500 mb-2"></i>
                                <p class="text-gray-700">{{ $annonce->ville }}, {{ $annonce->quartier }}</p>
                            </div>
                        </div>
                    </div>
                </div>

 @if ($annonce->visiteVideo)
                <div class="bg-white rounded-xl shadow-md p-6 mb-8">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">Video</h2>
                    <div class="h-80 bg-gray-200 rounded-lg overflow-hidden relative">
                        <div class="absolute inset-0 flex items-center justify-center bg-gray-300">

                            <video width="100%" height="auto" controls>
                                <source src="{{ asset('storage/' . $annonce->visiteVideo) }}" type="video/mp4">
                                Votre navigateur ne supporte pas la lecture vidéo.
                            </video>

                        </div>
                    </div>
                    <a href="{{ asset('storage/' . $annonce->visiteVideo) }}" download
                        class="inline-block mt-2 text-blue-600 underline hover:text-blue-800">
                        Télécharger la vidéo de visite
                    </a>
                </div>
            @endif
            </div>



            <!-- Right Column -->
            <div class="lg:w-1/3">


                <!-- Agent Info

                        <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Agent" class="w-16 h-16 rounded-full object-cover mr-4">
                <h2 class="text-2xl font-bold text-gray-800 mb-4">Contactez l'agent</h2>
                <p class="text-gray-600 mb-2">Pour plus d'informations ou pour organiser une visite, contactez notre agent immobilier :</p>
                <p class="text-gray-800 font-bold mb-2">{{ $annonce->user->nom }} {{ $annonce->user->prenom }}</p>
                <p class="text-gray-600 mb-4">{{ $annonce->user->email }}</p>
                <p class="text-gray-600 mb-4">{{ $annonce->user->telephone }}</p>
                <button class="w-full bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded-lg transition duration-200">
                    <i class="fas fa-envelope mr-2"></i> Envoyer un message
                </button>
                <button class="w-full bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold py-2 px-4 rounded-lg transition duration-200 mt-2">
                    <i class="fas fa-phone-alt mr-2"></i> Appeler l'agent
                </button>
                -->
                <div class="bg-white rounded-xl shadow-md p-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">Agent immobilier</h2>
                    <div class="flex items-center mb-4">
                        <div>
                            <h3 class="font-bold text-lg">{{ $annonce->user->nom }} {{ $annonce->user->prenom }}</h3>
                        </div>
                    </div>
                    <div class="space-y-2 mb-4">
                        <p class="flex items-center">
                            <i class="fas fa-phone text-blue-500 mr-3"></i>
                            <span>{{ $annonce->user->telephone}}</span>
                        </p>
                        <p class="flex items-center">
                            <i class="fas fa-envelope text-blue-500 mr-3"></i>
                            <span>{{ $annonce->user->email}}</span>
                        </p>
                    </div>
                    <button
                        class="w-full bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded-lg transition duration-200 mb-2">
                        <i class="fas fa-envelope mr-2"></i> Envoyer un message
                    </button>

                    <a href="tel:{{ $annonce->user->telephone }}"
                        class="w-full block text-center bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold py-2 px-4 rounded-lg transition duration-200 mt-2">
                        <i class="fas fa-phone-alt mr-2"></i> Appeler l'agent
                    </a>
                </div>
            </div>
        </div>
    </main>



    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4">ImmoPremium</h3>
                    <p class="text-gray-400">L'agence immobilière haut de gamme pour trouver votre bien idéal à Paris et en Île-de-France.</p>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Liens rapides</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white">Accueil</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">Recherche</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">Nos agences</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Contact</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li class="flex items-center"><i class="fas fa-map-marker-alt mr-2"></i> 123 Avenue des Champs, 75008 Paris</li>
                        <li class="flex items-center"><i class="fas fa-phone mr-2"></i> 01 23 45 67 89</li>
                        <li class="flex items-center"><i class="fas fa-envelope mr-2"></i> contact@immopremium.fr</li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Newsletter</h4>
                    <p class="text-gray-400 mb-4">Abonnez-vous pour recevoir nos dernières offres.</p>
                    <div class="flex">
                        <input type="email" placeholder="Votre email" class="px-4 py-2 rounded-l-lg text-gray-800 w-full">
                        <button class="bg-blue-500 hover:bg-blue-600 px-4 py-2 rounded-r-lg">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2023 ImmoPremium. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <!-- Floating Action Button -->
    <div class="fixed bottom-6 right-6">
        <a   href="tel:{{ $annonce->user->telephone }}" class="bg-blue-500 hover:bg-blue-600 text-white w-14 h-14 rounded-full shadow-lg flex items-center justify-center">
            <i class="fas fa-phone text-xl"></i>
        </a>
    </div>

    <script>

          document.addEventListener('DOMContentLoaded', function () {
                const lat = {{ $annonce->latitude ?? 0 }};
                const lng = {{ $annonce->longitude ?? 0 }};

                const map = L.map('map').setView([lat, lng], 15);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors'
                }).addTo(map);

                L.marker([lat, lng])
                    .addTo(map)
                    .bindPopup("{{ $annonce->titre }}<br>{{ $annonce->ville }}, {{ $annonce->quartier }}")
                    .openPopup();
            });


        // Image Gallery Functionality
        document.addEventListener('DOMContentLoaded', function() {
            const mainImage = document.querySelector('.main-image');
            const thumbnails = document.querySelectorAll('.thumbnail');
            const prevBtn = document.querySelector('.absolute.left-4');
            const nextBtn = document.querySelector('.absolute.right-4');
            const currentImg = document.querySelector('.absolute.bottom-4 span:first-child');
            const totalImgs = document.querySelector('.absolute.bottom-4 span:last-child');

            const images = [
                'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80',
                'https://images.unsplash.com/photo-1580587771525-78b9dba3b914?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80',
                'https://images.unsplash.com/photo-1493809842364-78817add7ffb?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80',
                'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1440&q=80',
                'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80',
                'https://images.unsplash.com/photo-1484154218962-a197022b5858?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1474&q=80',
                'https://images.unsplash.com/photo-1513694203232-719a280e022f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1469&q=80',
                'https://images.unsplash.com/photo-1523357585085-c046a570d310?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80'
            ];

            let currentIndex = 0;
            totalImgs.textContent = images.length;

            // Update main image and active thumbnail
            function updateImage(index) {
                mainImage.style.backgroundImage = `url('${images[index]}')`;
                currentImg.textContent = index + 1;

                thumbnails.forEach((thumb, i) => {
                    thumb.classList.toggle('active', i === index);
                });
            }

            // Thumbnail click event
            thumbnails.forEach((thumb, index) => {
                thumb.addEventListener('click', () => {
                    currentIndex = index;
                    updateImage(currentIndex);
                });
            });

            // Previous button
            prevBtn.addEventListener('click', () => {
                currentIndex = (currentIndex - 1 + images.length) % images.length;
                updateImage(currentIndex);
            });

            // Next button
            nextBtn.addEventListener('click', () => {
                currentIndex = (currentIndex + 1) % images.length;
                updateImage(currentIndex);
            });

            // Initialize
            updateImage(0);

            // Favorite button functionality
            const favButtons = document.querySelectorAll('.far.fa-heart');
            favButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    this.classList.toggle('far');
                    this.classList.toggle('fas');
                    this.classList.toggle('text-red-500');
                });
            });
        });
    </script>

    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
</body>
</html>
