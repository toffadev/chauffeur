<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Chauffeur Pro Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .auth-bg {
            background-image: linear-gradient(135deg, rgba(26, 26, 46, 0.95) 0%, rgba(26, 26, 46, 0.85) 100%),
                              url('https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?w=1200&q=80');
            background-size: cover;
            background-position: center;
        }
    </style>
</head>
<body class="bg-gray-100 font-sans">

<div class="min-h-screen flex">

    {{-- ===== LEFT - Branding ===== --}}
    <div class="auth-bg hidden lg:flex lg:w-1/2 flex-col items-center justify-center p-12 text-white">
        <div class="max-w-md text-center">
            <div class="w-20 h-20 rounded-2xl bg-[#e8b84b] flex items-center justify-center mx-auto mb-8 shadow-2xl">
                <i class="fas fa-car text-[#1a1a2e] text-4xl"></i>
            </div>
            <h1 class="text-4xl font-bold mb-3">Chauffeur Pro</h1>
            <p class="text-white/60 text-lg mb-10">Interface d'administration</p>

            <div class="space-y-4 text-left">
                <div class="flex items-center space-x-3 bg-white/10 rounded-xl p-4">
                    <div class="w-10 h-10 rounded-lg bg-[#e8b84b]/20 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-calendar-check text-[#e8b84b]"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-sm">Gestion des disponibilités</p>
                        <p class="text-white/50 text-xs">Créez et gérez vos créneaux horaires</p>
                    </div>
                </div>
                <div class="flex items-center space-x-3 bg-white/10 rounded-xl p-4">
                    <div class="w-10 h-10 rounded-lg bg-[#e8b84b]/20 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-credit-card text-[#e8b84b]"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-sm">Suivi des paiements</p>
                        <p class="text-white/50 text-xs">Consultez l'état de vos transactions</p>
                    </div>
                </div>
                <div class="flex items-center space-x-3 bg-white/10 rounded-xl p-4">
                    <div class="w-10 h-10 rounded-lg bg-[#e8b84b]/20 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-chart-line text-[#e8b84b]"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-sm">Statistiques en temps réel</p>
                        <p class="text-white/50 text-xs">Visualisez vos performances</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== RIGHT - Form ===== --}}
    <div class="w-full lg:w-1/2 flex items-center justify-center p-6 sm:p-12 bg-gray-50">
        <div class="w-full max-w-md">

            {{-- Mobile logo --}}
            <div class="lg:hidden text-center mb-8">
                <div class="w-16 h-16 rounded-2xl bg-[#1a1a2e] flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-car text-[#e8b84b] text-2xl"></i>
                </div>
                <h1 class="text-2xl font-bold text-gray-900">Chauffeur Pro</h1>
            </div>

            <div class="bg-white rounded-2xl shadow-xl p-8 sm:p-10">
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900">Connexion</h2>
                    <p class="text-gray-500 mt-1 text-sm">Accédez à votre espace d'administration</p>
                </div>

                @if($errors->any())
                    <div class="mb-6 px-4 py-3 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.login.post') }}" class="space-y-5">
                    @csrf

                    {{-- Email --}}
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Adresse email
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <i class="fas fa-envelope text-gray-400 text-sm"></i>
                            </span>
                            <input id="email" name="email" type="email"
                                   value="{{ old('email') }}"
                                   autocomplete="email"
                                   placeholder="admin@exemple.com"
                                   class="pl-10 block w-full px-4 py-3 border border-gray-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#e8b84b] focus:border-transparent transition">
                        </div>
                    </div>

                    {{-- Password --}}
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="block text-sm font-medium text-gray-700">
                                Mot de passe
                            </label>
                            <a href="#" class="text-sm text-[#1a1a2e] hover:text-[#e8b84b] font-medium transition">
                                Mot de passe oublié ?
                            </a>
                        </div>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-gray-400 text-sm"></i>
                            </span>
                            <input id="password" name="password" type="password"
                                   autocomplete="current-password"
                                   placeholder="••••••••"
                                   class="pl-10 pr-10 block w-full px-4 py-3 border border-gray-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#e8b84b] focus:border-transparent transition">
                            <button type="button" id="togglePassword"
                                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-gray-600">
                                <i class="fas fa-eye text-sm"></i>
                            </button>
                        </div>
                    </div>

                    {{-- Remember me --}}
                    <div class="flex items-center">
                        <input id="remember" name="remember" type="checkbox"
                               class="h-4 w-4 text-[#e8b84b] border-gray-300 rounded focus:ring-[#e8b84b]">
                        <label for="remember" class="ml-2 text-sm text-gray-600">
                            Se souvenir de moi
                        </label>
                    </div>

                    {{-- Submit --}}
                    <button type="submit"
                            class="w-full flex items-center justify-center py-3 px-4 bg-[#1a1a2e] hover:bg-[#2d2d4e] text-white font-semibold rounded-xl transition duration-150 shadow-sm">
                        <i class="fas fa-sign-in-alt mr-2"></i>
                        Se connecter
                    </button>
                </form>

                {{-- Security badges --}}
                <div class="mt-6 pt-6 border-t border-gray-100 flex items-center justify-center space-x-6">
                    <div class="flex items-center text-xs text-gray-400">
                        <i class="fas fa-shield-alt text-green-500 mr-1.5"></i>
                        Connexion sécurisée SSL
                    </div>
                    <div class="flex items-center text-xs text-gray-400">
                        <i class="fas fa-lock text-green-500 mr-1.5"></i>
                        Données chiffrées
                    </div>
                </div>
            </div>

            <p class="text-center text-xs text-gray-400 mt-6">
                © {{ date('Y') }} Chauffeur Pro. Tous droits réservés.
            </p>
        </div>
    </div>
</div>

<script>
    document.getElementById('togglePassword').addEventListener('click', function () {
        const input = document.getElementById('password');
        const icon = this.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    });
</script>
</body>
</html>