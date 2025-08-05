<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Location Immobilière</title>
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

            0%,
            100% {
                transform: translateX(0);
            }

            10%,
            30%,
            50%,
            70%,
            90% {
                transform: translateX(-5px);
            }

            20%,
            40%,
            60%,
            80% {
                transform: translateX(5px);
            }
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
                <h1 class="text-3xl font-bold mb-2">Content de vous revoir sur <span
                        class="text-yellow-300">ImmoLoc</span></h1>
                <p class="opacity-90">Accédez à votre espace personnel</p>
            </div>
            <img src="https://illustrations.popsy.co/amber/login.svg" alt="Login illustration" class="w-64 h-64">
            <div class="mt-8 text-center">
                <p class="mb-4">Déjà membre?</p>
                <a href="{{ route('register') }}"
                    class="inline-block px-6 py-2 bg-white text-purple-600 rounded-full font-medium hover:bg-gray-100 transition">S'inscrire</a>
            </div>
        </div>


        <!-- Right Side - Form -->
        <div class="p-8 md:w-1/2">
            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />
            <!-- Error Messages -->
        @if ($errors->any())
            <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 5000)" x-show="show" x-transition
                class="fixed top-5 right-5 bg-red-600 text-white px-4 py-3 rounded shadow-lg z-50 max-w-sm w-full">
                <ul class="list-disc pl-5 space-y-1 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Connectez-vous</h2>


            <form method="POST" action="{{ route('login') }}" class="space-y-4">

                @csrf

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
                        <button type="button"
                            class="absolute right-8 top-3 text-gray-400 hover:text-gray-600 toggle-password">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <div class="text-right mt-1">
                        <a href="{{ route('password.request') }}" class="text-sm text-purple-600 hover:underline">Mot de passe oublié?</a>
                    </div>
                </div>

                <!-- Remember me -->
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input id="remember" name="remember" type="checkbox"
                            class="w-4 h-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500">
                        <label for="remember" class="ml-2 block text-sm text-gray-700">
                            Se souvenir de moi
                        </label>
                    </div>
                </div>

                <!-- Submit Button -->
                <div>
                    <button type="submit"
                        class="w-full gradient-bg text-white py-3 px-4 rounded-lg font-medium hover:opacity-90 transition focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500">
                        Se connecter
                    </button>
                </div>
            </form>

            <div class="mt-6 text-center text-sm text-gray-500">
                Vous n'avez pas de compte? <a href="{{ route('register') }}"
                    class="text-purple-600 font-medium hover:underline">Inscrivez-vous</a>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Toggle password visibility
            const toggleButtons = document.querySelectorAll('.toggle-password');
            toggleButtons.forEach(button => {
                button.addEventListener('click', function () {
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
            const form = document.getElementById('loginForm');
            form.addEventListener('submit', function (e) {
                e.preventDefault();

                // Get form values
                const email = document.getElementById('email').value;
                const password = document.getElementById('password').value;

                // Basic validation
                if (!email || !password) {
                    if (!email) {
                        document.getElementById('email').classList.add('border-red-500', 'shake');
                    }
                    if (!password) {
                        document.getElementById('password').classList.add('border-red-500', 'shake');
                    }
                    setTimeout(() => {
                        document.getElementById('email').classList.remove('shake');
                        document.getElementById('password').classList.remove('shake');
                    }, 500);
                    return;
                }

                // If all validations pass
                alert('Connexion réussie! Redirection en cours...');
                // form.reset();
            });

            // Remove error styles on input
            const inputs = form.querySelectorAll('input');
            inputs.forEach(input => {
                input.addEventListener('input', function () {
                    this.classList.remove('border-red-500');
                });
            });
        });
    </script>
</body>

</html>
