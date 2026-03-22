{{-- resources/views/layouts/app.blade.php --}}
    <!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Gestion des Situations</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Header avec effet glassmorphism */
        .mobile-header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 50;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0,0,0,0.08);
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }

        .main-content {
            padding-top: 70px;
            padding-bottom: 80px;
        }

        .mobile-navbar {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 50;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 -2px 20px rgba(0,0,0,0.08);
            border-top: 1px solid rgba(0,0,0,0.05);
        }

        @media (min-width: 768px) {
            .mobile-header {
                position: sticky;
            }
            .main-content {
                padding-top: 20px;
                padding-bottom: 20px;
            }
            .mobile-navbar {
                position: static;
                backdrop-filter: none;
                box-shadow: none;
            }
        }

        .header-title {
            font-size: 1.25rem;
            font-weight: 700;
            background: linear-gradient(135deg, #3B82F6, #8B5CF6, #EC489A);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Animation d'entrée */
        @keyframes slideDown {
            from {
                transform: translateY(-100%);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .mobile-header {
            animation: slideDown 0.3s ease-out;
        }

        @media (max-width: 640px) {
            .main-content {
                padding-top: 65px;
                padding-bottom: 70px;
            }
        }
    </style>
    @stack('styles')
</head>
<body class="bg-gray-100">
<div class="min-h-screen flex flex-col">
    <!-- Header fixe en haut avec effet moderne -->
    <header class="mobile-header">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex items-center justify-between h-14 md:h-16">
                <!-- Logo / Titre -->
                <a href="{{ route('situations.index') }}" class="flex items-center space-x-2 md:space-x-3 group">
                    <div class="w-8 h-8 md:w-9 md:h-9 bg-gradient-to-r from-blue-500 to-purple-600 rounded-xl flex items-center justify-center shadow-md group-hover:shadow-lg transition">
                        <i class="fas fa-chart-line text-white text-sm md:text-base"></i>
                    </div>
                    <div>
                        <!-- Version complète visible sur tous les écrans -->
                        <h1 class="header-title text-sm md:text-base lg:text-xl whitespace-nowrap">
                            Gestion des Situations
                        </h1>
                        <!-- Sous-titre visible uniquement sur desktop -->
                        <p class="text-xs text-gray-500 hidden md:block">Suivez vos dépenses mensuelles</p>
                    </div>
                </a>

                <!-- Info utilisateur -->
                @auth
                    <div class="flex items-center space-x-2 md:space-x-3">
                        <div class="hidden sm:flex items-center space-x-2 bg-gray-50 px-3 py-1.5 rounded-full">
                            <i class="fas fa-user-circle text-blue-600 text-sm"></i>
                            <span class="text-sm text-gray-700">{{ Auth::user()->name }}</span>
                        </div>
                        <div class="block sm:hidden">
                            <div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-user-circle text-gray-600 text-lg"></i>
                            </div>
                        </div>
                    </div>
                @endauth
            </div>
        </div>
    </header>

    <!-- Contenu principal -->
    <main class="flex-1 main-content">
        @yield('content')
    </main>

    <!-- Navigation en bas -->
    @auth
        <nav class="mobile-navbar">
            <div class="max-w-7xl mx-auto px-4">
                <div class="flex justify-around items-center h-14 md:h-16">
                    <a href="{{ route('situations.index') }}"
                       class="flex flex-col items-center {{ request()->routeIs('situations.index') ? 'text-blue-600' : 'text-gray-500' }} transition hover:text-blue-600">
                        <i class="fas fa-chart-line text-lg md:text-xl"></i>
                        <span class="text-xs mt-0.5 md:mt-1">Situations</span>
                    </a>
                    <a href="#"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                       class="flex flex-col items-center text-gray-500 transition hover:text-red-600">
                        <i class="fas fa-sign-out-alt text-lg md:text-xl"></i>
                        <span class="text-xs mt-0.5 md:mt-1">Déconnexion</span>
                    </a>
                </div>
            </div>
        </nav>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
            @csrf
        </form>
    @endauth
</div>

@stack('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</body>
</html>
