<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Contact - ImmobilierPlus</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-gray-50 text-gray-800">

@include('layouts.navbar')


    <!-- Contact Section -->
    <section id="contact" class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-800 mb-4">Contactez-Nous</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Notre équipe est à votre disposition pour répondre à toutes vos questions et vous accompagner dans votre recherche.</p>
            </div>

            <div class="flex flex-col md:flex-row">
                <div class="md:w-1/2 mb-8 md:mb-0 md:pr-8">
                    <div class="bg-gray-100 p-8 rounded-xl">
                        <h3 class="text-xl font-bold text-gray-800 mb-6">Informations de Contact</h3>

                        <div class="flex items-start mb-6">
                            <div class="bg-blue-100 p-3 rounded-full mr-4">
                                <i class="fas fa-map-marker-alt text-blue-600"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800 mb-1">Adresse</h4>
                                <p class="text-gray-600">123 Avenue des Champs-Élysées, 75008 Paris</p>
                            </div>
                        </div>

                        <div class="flex items-start mb-6">
                            <div class="bg-blue-100 p-3 rounded-full mr-4">
                                <i class="fas fa-phone-alt text-blue-600"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800 mb-1">Téléphone</h4>
                                <p class="text-gray-600">+33 1 23 45 67 89</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="bg-blue-100 p-3 rounded-full mr-4">
                                <i class="fas fa-envelope text-blue-600"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800 mb-1">Email</h4>
                                <p class="text-gray-600">contact@luxuryhome.fr</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="md:w-1/2">
                    <form class="bg-gray-100 p-8 rounded-xl">
                        <div class="mb-6">
                            <label for="name" class="block text-gray-800 font-medium mb-2">Nom complet</label>
                            <input type="text" id="name"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>

                        <div class="mb-6">
                            <label for="email" class="block text-gray-800 font-medium mb-2">Email</label>
                            <input type="email" id="email"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>

                        <div class="mb-6">
                            <label for="subject" class="block text-gray-800 font-medium mb-2">Sujet</label>
                            <input type="text" id="subject"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>

                        <div class="mb-6">
                            <label for="message" class="block text-gray-800 font-medium mb-2">Message</label>
                            <textarea id="message" rows="5"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                        </div>

                        <button type="submit"
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-6 rounded-lg transition">
                            Envoyer le message <i class="fas fa-paper-plane ml-2"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-blue-900 text-white">
        <div class="max-w-7xl mx-auto px-4 py-8 grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <h3 class="text-lg font-semibold mb-2">ImmobilierPlus</h3>
                <p>Votre partenaire pour louer ou acheter des biens en toute confiance.</p>
            </div>
            <div>
                <h3 class="text-lg font-semibold mb-2">Liens rapides</h3>
                <ul>
                    <li><a href="/" class="hover:underline">Accueil</a></li>
                    <li><a href="/biens.html" class="hover:underline">Biens</a></li>
                    <li><a href="/contact.html" class="hover:underline">Contact</a></li>
                </ul>
            </div>
            <div>
                <h3 class="text-lg font-semibold mb-2">Nous contacter</h3>
                <p>+229 97 00 00 00</p>
                <p>contact@immobilierplus.com</p>
            </div>
        </div>
        <div class="bg-blue-800 text-center py-4 text-sm">
            © 2025 ImmobilierPlus - Tous droits réservés.
        </div>
    </footer>

</body>

</html>
