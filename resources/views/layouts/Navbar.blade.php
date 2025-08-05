<!-- Navbar -->
<nav class="bg-white shadow-lg fixed w-full z-10">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between h-16 items-center">
            <!-- Logo -->
        <i class="fas fa-home text-blue-500 text-2xl mr-2"></i><a href="/" class="text-xl font-bold text-blue-600">ImmobilierPlus</a>

            <!-- Liens de navigation -->
            <div class="hidden md:flex space-x-6">
                <a href="{{ url('/') }}"
                    class="{{ request()->is('/') ? 'text-blue-600 font-semibold' : 'hover:text-blue-600' }}">
                    Accueil
                </a>
                <a href="{{ url('/Annonces') }}"
                    class="{{ request()->is('Annonces') ? 'text-blue-600 font-semibold' : 'hover:text-blue-600' }}">
                    Annonces
                </a>
                <a href="{{ url('/a-propos') }}"
                    class="{{ request()->is('a-propos') ? 'text-blue-600 font-semibold' : 'hover:text-blue-600' }}">
                    À propos
                </a>
                <a href="{{ url('/contact') }}"
                    class="{{ request()->is('contact') ? 'text-blue-600 font-semibold' : 'hover:text-blue-600' }}">
                    Contact
                </a>
            </div>

            <!-- Boutons Connexion / Déconnexion -->
            <div class="hidden md:flex items-center space-x-4">
                @auth
                    <!-- Affiche le nom de l'utilisateur connecté
                    <span class="text-gray-700 font-medium">Bonjour, {{ Auth::user()->name }}</span> -->

                        <a href=" {{ route('Annonces.create') }}" class=" bg-gradient-to-r px-4 py-2 rounded from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 hover:scale-105 transition-all duration-300">Publier une annonce</a>

                    <!-- Si l'utilisateur est connecté, affiche le bouton de déconnexion -->

                    <!-- Déconnexion -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                            Déconnexion
                        </button>
                    </form>
                @else
                    <!-- Non connecté -->
                    <a href="{{ route('login') }}" class="px-4 py-2 text-blue-600 border border-blue-600 rounded-lg hover:bg-blue-600 hover:text-white transition">Connexion</a>
                    <a href="{{ route('register') }}"
                        class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">S'inscrire</a>
                @endauth
            </div>

            <!-- Mobile menu button -->
            <button id="menu-btn" class="md:hidden text-gray-800 focus:outline-none">
                <i class="fas fa-bars text-2xl"></i>
            </button>

        </div>

    </div>


    <!-- Mobile Menu -->
    <div id="mobile-menu" class="hidden md:hidden bg-white py-4 px-4 shadow-lg">
        <div class="flex flex-col space-y-4">
            <a href="/" class="text-gray-800 hover:text-blue-600">Accueil</a>
            <a href="{{route('Annonces.index') }} " class="text-gray-800 hover:text-blue-600">Annonces</a>
            <a href="#about" class="text-gray-800 hover:text-blue-600">À propos</a>
            <a href="#contact" class="text-gray-800 hover:text-blue-600">Contact</a>
            <div class="pt-4 border-t border-gray-200 flex flex-col space-y-3">

                 @auth
                    <!-- Affiche le nom de l'utilisateur connecté
                    <span class="text-gray-700 font-medium">Bonjour, {{ Auth::user()->name }}</span> -->
                        <a href=" {{ route('Annonces.create') }}"
                            class=" bg-gradient-to-r px-4 py-2 rounded from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 hover:scale-105 transition-all duration-300">Publier
                            une annonce</a>

                    <!-- Déconnexion -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                            Déconnexion
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                        class="w-full py-2 text-blue-600 border border-blue-600 rounded-lg hover:bg-blue-600 hover:text-white transition">Connexion</a>
                    <a href="{{ route('register') }}"
                        class="w-full py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">S'inscrire</a>

                @endauth
                </div>
        </div>
    </div>

</nav>




<!-- Espace pour éviter que le contenu soit caché sous la navbar

**Page d'accueil** avec hero section et propriétés en vedette

- **Recherche avancée** avec filtres (prix, surface, localisation, type)

- **Liste des propriétés** avec cards détaillées

- **Pages de détail** pour chaque bien

- **Formulaire de contact** pour les demandes de visite

- **Design responsive** et moderne

 -->
<div class="h-16"></div>
