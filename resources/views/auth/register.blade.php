<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Location Immobilière</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://unpkg.com/alpinejs" defer></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #4f46e5 0%, #8b5cf6 50%, #ec4899 100%);
        }
        .input-focus:focus {
            box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.3);
        }
        .shake {
            animation: shake 0.5s;
        }
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
            20%, 40%, 60%, 80% { transform: translateX(5px); }
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">

    @if (session('success'))
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show" x-transition
            class="fixed top-5 right-5 bg-green-600 text-white px-4 py-3 rounded shadow-lg z-50">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show" x-transition
            class="fixed top-5 right-5 bg-red-600 text-white px-4 py-3 rounded shadow-lg z-50">
            {{ session('error') }}
        </div>
    @endif

    <div class="max-w-4xl w-full bg-white rounded-2xl shadow-xl overflow-hidden flex flex-col md:flex-row">
        <!-- Left Side - Illustration -->
        <div class="gradient-bg text-white p-8 md:w-1/2 flex flex-col justify-center items-center">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold mb-2">Bienvenue chez <span class="text-yellow-300">ImmoLoc</span></h1>
                <p class="opacity-90">Rejoignez notre plateforme de location immobilière premium</p>
            </div>
            <img src="https://illustrations.popsy.co/amber/house-searching.svg" alt="House illustration" class="w-64 h-64">
            <div class="mt-8 text-center">
                <p class="mb-4">Déjà membre?</p>
                <a href="{{ route('login') }}" class="inline-block px-6 py-2 bg-white text-purple-600 rounded-full font-medium hover:bg-gray-100 transition">Se connecter</a>
            </div>
        </div>

        
        @if ($errors->any())
    <div
        x-data="{ show: true }"
        x-init="setTimeout(() => show = false, 5000)"
        x-show="show"
        x-transition
        class="fixed top-5 right-5 bg-red-600 text-white px-4 py-3 rounded shadow-lg z-50 max-w-sm w-full"
    >
        <ul class="list-disc pl-5 space-y-1 text-sm">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

        <!-- Right Side - Form -->
        <div class="p-8 md:w-1/2">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Créer un compte</h2>

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
               @csrf
                <!-- Nom et Prénom -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="nom" class="block text-sm font-medium text-gray-700 mb-1">Nom</label>
                        <div class="relative">
                            <input type="text" id="nom" name="nom" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none input-focus transition"
                                   placeholder="Votre nom">
                            <i class="fas fa-user absolute right-3 top-3 text-gray-400"></i>
                        </div>
                    </div>
                    <div>
                        <label for="prenom" class="block text-sm font-medium text-gray-700 mb-1">Prénom</label>
                        <div class="relative">
                            <input type="text" id="prenom" name="prenom" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none input-focus transition"
                                   placeholder="Votre prénom">
                            <i class="fas fa-user absolute right-3 top-3 text-gray-400"></i>
                        </div>
                    </div>
                </div>

                <!-- Téléphone -->
                <div>
                    <label for="telephone" class="block text-sm font-medium text-gray-700 mb-1">Téléphone</label>
                    <div class="relative">
                        <input type="tel" id="telephone" name="telephone" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none input-focus transition"
                               placeholder="+33 6 12 34 56 78"  pattern="^\+[0-9]{8,15}$">
                        <i class="fas fa-phone absolute right-3 top-3 text-gray-400"></i>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Entrez un numéro valide au format international, ex : +22997000000</p>
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <div class="relative">
                        <input type="email" id="email" name="email" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none input-focus transition"
                               placeholder="votre@email.com">
                        <i class="fas fa-envelope absolute right-3 top-3 text-gray-400"></i>
                    </div>
                </div>
                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Mot de passe</label>
                    <div class="relative">
                        <input type="password" id="password" name="password" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none input-focus transition"
                               placeholder="••••••••">
                        <i class="fas fa-lock absolute right-3 top-3 text-gray-400"></i>
                        <button type="button" class="absolute right-8 top-3 text-gray-400 hover:text-gray-600 toggle-password">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <div class="text-xs text-gray-500 mt-1">
                        Minimum 8 caractères avec chiffres et lettres
                    </div>
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="confirmPassword" class="block text-sm font-medium text-gray-700 mb-1">Confirmer le mot de passe</label>
                    <div class="relative">
                        <input type="password" id="confirmPassword" name="password_confirmation" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none input-focus transition"
                               placeholder="••••••••">
                        <i class="fas fa-lock absolute right-3 top-3 text-gray-400"></i>
                        <button type="button" class="absolute right-8 top-3 text-gray-400 hover:text-gray-600 toggle-password">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <!-- Terms -->
                <div class="flex items-start">
                    <div class="flex items-center h-5">
                        <input id="terms" name="terms" type="checkbox" required
                               class="w-4 h-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500">
                    </div>
                    <label for="terms" class="ml-2 block text-sm text-gray-700">
                        J'accepte les <a href="#" class="text-purple-600 hover:underline">conditions générales</a> et la <a href="#" class="text-purple-600 hover:underline">politique de confidentialité</a>
                    </label>
                </div>

                <!-- Submit Button -->
                <div>
                    <button type="submit"
                            class="w-full gradient-bg text-white py-3 px-4 rounded-lg font-medium hover:opacity-90 transition focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500">
                        S'inscrire maintenant
                    </button>
                </div>
            </form>

            <div class="mt-6 text-center text-sm text-gray-500">
                Vous avez déjà un compte? <a href="{{ route('login') }}" class="text-purple-600 font-medium hover:underline">Connectez-vous</a>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Toggle password visibility
            const toggleButtons = document.querySelectorAll('.toggle-password');
            toggleButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const input = this.parentElement.querySelector('input');
                    const icon = this.querySelector('i');

                    if (input.type === 'password') {
                        input.type = 'text';
                        icon.classList.replace('fa-eye', 'fa-eye-slash');
                    } else {
                        input.type = 'password';
                        icon.classList.replace('fa-eye-slash', 'fa-eye');
                    }
                });
            });

            // Form validation
            const form = document.getElementById('registerForm');
            form.addEventListener('submit', function(e) {
                e.preventDefault();

                // Get form values
                const password = document.getElementById('password').value;
                const confirmPassword = document.getElementById('confirmPassword').value;

                // Validate password match
                if (password !== confirmPassword) {
                    document.getElementById('confirmPassword').classList.add('border-red-500', 'shake');
                    setTimeout(() => {
                        document.getElementById('confirmPassword').classList.remove('shake');
                    }, 500);
                    return;
                }

                // Validate password strength
                if (password.length < 8 || !/\d/.test(password) || !/[a-zA-Z]/.test(password)) {
                    document.getElementById('password').classList.add('border-red-500', 'shake');
                    setTimeout(() => {
                        document.getElementById('password').classList.remove('shake');
                    }, 500);
                    return;
                }

                // If all validations pass
                alert('Inscription réussie! Bienvenue sur notre plateforme.');
                form.reset();
            });

            // Remove error styles on input
            const inputs = form.querySelectorAll('input');
            inputs.forEach(input => {
                input.addEventListener('input', function() {
                    this.classList.remove('border-red-500');
                });
            });
        });
    </script>
</body>
</html>
