{{-- resources/views/welcome.blade.php --}}
    <!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Situations</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animated-text {
            animation: slideIn 1s ease-out;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-500 to-purple-600 min-h-screen">
<div class="flex items-center justify-center min-h-screen px-4">
    <div class="text-center">
        <div class="animated-text">
            <h1 class="text-4xl md:text-6xl font-bold text-white mb-4">
                Bienvenue sur la plateforme de gestion
            </h1>
            <div class="h-1 w-24 bg-white mx-auto mb-8"></div>
            <p class="text-xl text-white mb-8">
                Gérez vos dépenses mensuelles facilement et efficacement
            </p>
            <a href="{{ route('login') }}"
               class="inline-block bg-white text-blue-600 px-8 py-4 rounded-lg font-semibold text-lg hover:bg-gray-100 transition transform hover:scale-105">
                Commencer
            </a>
        </div>
    </div>
</div>
</body>
</html>
