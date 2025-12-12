<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Service Administratif de l\'État') - République du Tchad</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .glass-effect {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }
        .animate-pulse-slow {
            animation: pulse 3s infinite;
        }
    </style>
</head>
<body class="bg-gray-50">
    <nav class="bg-gradient-to-r from-blue-800 to-blue-900 text-white shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-4">
                    <i class="fas fa-landmark text-2xl"></i>
                    <div>
                        <h1 class="text-xl font-bold">République du Tchad</h1>
                        <p class="text-sm text-blue-200">Service Administratif National</p>
                    </div>
                </div>
                <div class="flex items-center space-x-6">
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-blue-200 transition-colors">
                        <i class="fas fa-home mr-2"></i>Accueil
                    </a>
                    <a href="{{ route('admin.dossiers') }}" class="hover:text-blue-200 transition-colors">
                        <i class="fas fa-folder mr-2"></i>Dossiers
                    </a>
                    <a href="{{ route('admin.reports') }}" class="hover:text-blue-200 transition-colors">
                        <i class="fas fa-chart-bar mr-2"></i>Rapports
                    </a>
                    <a href="{{ route('admin.users') }}" class="hover:text-blue-200 transition-colors">
                        <i class="fas fa-users mr-2"></i>Utilisateurs
                    </a>
                    <a href="{{ route('admin.settings') }}" class="hover:text-blue-200 transition-colors">
                        <i class="fas fa-cog mr-2"></i>Paramètres
                    </a>
                    <a href="{{ route('admin.logs') }}" class="hover:text-blue-200 transition-colors">
                        <i class="fas fa-list-alt mr-2"></i>Logs
                    </a>
                    <a href="{{ route('admin.documents.generator') }}" class="hover:text-blue-200 transition-colors">
                        <i class="fas fa-file-alt mr-2"></i>Générateur Docs
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="hover:text-blue-200 transition-colors">
                            <i class="fas fa-sign-out-alt mr-2"></i>Déconnexion
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    @yield('content')

    <footer class="bg-gradient-to-r from-gray-800 to-gray-900 text-white py-6 mt-12">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="text-center md:text-left mb-4 md:mb-0">
                    <p class="text-sm">© 2025 République du Tchad - Service Administratif National</p>
                    <p class="text-xs text-gray-400 mt-1">Tous droits réservés | Version 2.0</p>
                    <p class="text-xs text-gray-400 mt-1">Ministère de l'Administration Territoriale</p>
                </div>
                <div class="flex space-x-4">
                    <a href="#" class="text-gray-400 hover:text-white transition-colors">
                        <i class="fab fa-facebook"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-white transition-colors">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-white transition-colors">
                        <i class="fab fa-linkedin"></i>
                    </a>
                </div>
            </div>
            <div class="mt-4 pt-4 border-t border-gray-700 text-center">
                <p class="text-xs text-gray-400">
                    <i class="fas fa-map-marker-alt mr-1"></i> N'Djaména, Tchad | 
                    <i class="fas fa-phone mr-1"></i> +235 22 51 23 45 | 
                    <i class="fas fa-envelope mr-1"></i> contact@administration.gouv.td
                </p>
            </div>
        </div>
    </footer>
    
    <!-- Messages Flash -->
    @if(session('success'))
        <div class="fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 success-message">
            <div class="flex items-center">
                <i class="fas fa-check-circle mr-2"></i>
                {{ session('success') }}
            </div>
        </div>
    @endif
    
    @if(session('error'))
        <div class="fixed top-4 right-4 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 error-message">
            <div class="flex items-center">
                <i class="fas fa-exclamation-circle mr-2"></i>
                {{ session('error') }}
            </div>
        </div>
    @endif
    
    <script>
        // Auto-hide flash messages after 5 seconds
        setTimeout(() => {
            const successMsg = document.querySelector('.success-message');
            const errorMsg = document.querySelector('.error-message');
            if (successMsg) successMsg.style.display = 'none';
            if (errorMsg) errorMsg.style.display = 'none';
        }, 5000);
    </script>
</body>
</html>
