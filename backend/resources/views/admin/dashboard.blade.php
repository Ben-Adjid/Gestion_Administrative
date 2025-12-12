<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord - Service Administratif de l'État</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .animate-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            background-size: 200% 200%;
            animation: gradient 3s ease infinite;
        }
        @keyframes gradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .glass-effect {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .card-hover {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .card-hover:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }
        .pulse-dot {
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        .shimmer {
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            background-size: 200% 100%;
            animation: shimmer 2s infinite;
        }
        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-indigo-50 via-white to-purple-50 min-h-screen">
    <!-- Navigation améliorée -->
    <nav class="animate-gradient text-white shadow-2xl sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-4">
                    <div class="relative">
                        <i class="fas fa-landmark text-3xl"></i>
                        <span class="absolute -top-1 -right-1 w-3 h-3 bg-green-400 rounded-full pulse-dot"></span>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold tracking-wide">République du Tchad</h1>
                        <p class="text-xs text-purple-200">Service Administratif National</p>
                    </div>
                </div>
                <div class="flex items-center space-x-6">
                    <div class="hidden md:flex items-center space-x-4">
                        <div class="relative">
                            <input type="search" placeholder="Recherche globale..." 
                                   class="bg-white/20 backdrop-blur-sm text-white placeholder-purple-200 px-4 py-2 rounded-full text-sm focus:outline-none focus:ring-2 focus:ring-white/50 w-64">
                            <i class="fas fa-search absolute right-3 top-2.5 text-purple-200"></i>
                        </div>
                    </div>
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-purple-200 transition-colors">
                        <i class="fas fa-home mr-1"></i> Tableau de bord
                    </a>
                    <div class="flex items-center space-x-3">
                        <div class="relative">
                            <span class="text-sm font-medium">{{ Auth::user()->name }}</span>
                            <span class="absolute -top-2 -right-4 w-2 h-2 bg-green-400 rounded-full"></span>
                        </div>
                        <span class="bg-white/20 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-medium">Administrateur</span>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="bg-red-500/80 hover:bg-red-600 px-3 py-1 rounded-full text-sm transition-all duration-200 backdrop-blur-sm">
                            <i class="fas fa-sign-out-alt mr-1"></i> Déconnexion
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-8">
        <!-- Header avec animation -->
        <div class="glass-effect rounded-2xl shadow-xl p-8 mb-8 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-64 h-64 bg-gradient-to-br from-purple-400/20 to-pink-400/20 rounded-full blur-3xl"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-3xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
                            Tableau de bord de gestion
                        </h2>
                        <p class="text-gray-600 mt-2">Bienvenue dans votre système administratif moderne</p>
                    </div>
                    <div class="text-center">
                        <div class="text-sm text-gray-500 mb-1">Date et heure</div>
                        <div class="text-lg font-semibold text-indigo-600">
                            <i class="fas fa-calendar-alt mr-2"></i>{{ now()->format('d/m/Y H:i') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistiques avec design moderne -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="card-hover glass-effect rounded-2xl p-6 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-blue-400/20 to-cyan-400/20 rounded-full blur-2xl"></div>
                <div class="relative">
                    <div class="flex items-center justify-between mb-4">
                        <div class="bg-gradient-to-r from-blue-500 to-cyan-500 text-white p-3 rounded-xl">
                            <i class="fas fa-folder text-xl"></i>
                        </div>
                        <span class="text-xs bg-blue-100 text-blue-600 px-2 py-1 rounded-full font-medium">+12%</span>
                    </div>
                    <h3 class="text-gray-600 text-sm font-medium mb-1">Total Dossiers</h3>
                    <p class="text-3xl font-bold text-gray-800">{{ $stats['total_dossiers'] }}</p>
                    <div class="mt-3 h-1 bg-gray-200 rounded-full overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-blue-500 to-cyan-500 rounded-full shimmer" style="width: 75%"></div>
                    </div>
                </div>
            </div>
            
            <div class="card-hover glass-effect rounded-2xl p-6 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-yellow-400/20 to-orange-400/20 rounded-full blur-2xl"></div>
                <div class="relative">
                    <div class="flex items-center justify-between mb-4">
                        <div class="bg-gradient-to-r from-yellow-500 to-orange-500 text-white p-3 rounded-xl">
                            <i class="fas fa-clock text-xl"></i>
                        </div>
                        <span class="text-xs bg-yellow-100 text-yellow-600 px-2 py-1 rounded-full font-medium">En attente</span>
                    </div>
                    <h3 class="text-gray-600 text-sm font-medium mb-1">En Attente</h3>
                    <p class="text-3xl font-bold text-gray-800">{{ $stats['dossiers_en_attente'] }}</p>
                    <div class="mt-3 h-1 bg-gray-200 rounded-full overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-yellow-500 to-orange-500 rounded-full shimmer" style="width: 45%"></div>
                    </div>
                </div>
            </div>
            
            <div class="card-hover glass-effect rounded-2xl p-6 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-green-400/20 to-emerald-400/20 rounded-full blur-2xl"></div>
                <div class="relative">
                    <div class="flex items-center justify-between mb-4">
                        <div class="bg-gradient-to-r from-green-500 to-emerald-500 text-white p-3 rounded-xl">
                            <i class="fas fa-check-circle text-xl"></i>
                        </div>
                        <span class="text-xs bg-green-100 text-green-600 px-2 py-1 rounded-full font-medium">+8%</span>
                    </div>
                    <h3 class="text-gray-600 text-sm font-medium mb-1">Approuvés</h3>
                    <p class="text-3xl font-bold text-gray-800">{{ $stats['dossiers_approuves'] }}</p>
                    <div class="mt-3 h-1 bg-gray-200 rounded-full overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-green-500 to-emerald-500 rounded-full shimmer" style="width: 85%"></div>
                    </div>
                </div>
            </div>
            
            <div class="card-hover glass-effect rounded-2xl p-6 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-red-400/20 to-pink-400/20 rounded-full blur-2xl"></div>
                <div class="relative">
                    <div class="flex items-center justify-between mb-4">
                        <div class="bg-gradient-to-r from-red-500 to-pink-500 text-white p-3 rounded-xl">
                            <i class="fas fa-times-circle text-xl"></i>
                        </div>
                        <span class="text-xs bg-red-100 text-red-600 px-2 py-1 rounded-full font-medium">-3%</span>
                    </div>
                    <h3 class="text-gray-600 text-sm font-medium mb-1">Rejetés</h3>
                    <p class="text-3xl font-bold text-gray-800">{{ $stats['dossiers_rejetes'] }}</p>
                    <div class="mt-3 h-1 bg-gray-200 rounded-full overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-red-500 to-pink-500 rounded-full shimmer" style="width: 15%"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions rapides avec design moderne -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <div class="glass-effect rounded-2xl p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                    <div class="bg-gradient-to-r from-indigo-500 to-purple-500 text-white p-2 rounded-lg mr-3">
                        <i class="fas fa-rocket"></i>
                    </div>
                    Actions Rapides
                </h3>
                <div class="grid grid-cols-2 gap-4">
                    <a href="{{ route('admin.dossiers') }}" class="group bg-gradient-to-r from-blue-500 to-blue-600 text-white p-4 rounded-xl hover:from-blue-600 hover:to-blue-700 transition-all duration-300 transform hover:scale-105 shadow-lg">
                        <i class="fas fa-list text-2xl mb-2 group-hover:animate-bounce"></i>
                        <div class="font-semibold">Tous les Dossiers</div>
                        <div class="text-xs opacity-80">Gérer les dossiers</div>
                    </a>
                    <a href="{{ route('admin.dossiers.create') }}" class="group bg-gradient-to-r from-green-500 to-green-600 text-white p-4 rounded-xl hover:from-green-600 hover:to-green-700 transition-all duration-300 transform hover:scale-105 shadow-lg">
                        <i class="fas fa-plus text-2xl mb-2 group-hover:animate-bounce"></i>
                        <div class="font-semibold">Nouveau Dossier</div>
                        <div class="text-xs opacity-80">Créer un dossier</div>
                    </a>
                    <a href="{{ route('admin.reports') }}" class="group bg-gradient-to-r from-purple-500 to-purple-600 text-white p-4 rounded-xl hover:from-purple-600 hover:to-purple-700 transition-all duration-300 transform hover:scale-105 shadow-lg">
                        <i class="fas fa-chart-bar text-2xl mb-2 group-hover:animate-bounce"></i>
                        <div class="font-semibold">Rapports</div>
                        <div class="text-xs opacity-80">Statistiques</div>
                    </a>
                    <a href="{{ route('admin.users') }}" class="group bg-gradient-to-r from-orange-500 to-orange-600 text-white p-4 rounded-xl hover:from-orange-600 hover:to-orange-700 transition-all duration-300 transform hover:scale-105 shadow-lg">
                        <i class="fas fa-users text-2xl mb-2 group-hover:animate-bounce"></i>
                        <div class="font-semibold">Utilisateurs</div>
                        <div class="text-xs opacity-80">Gérer les accès</div>
                    </a>
                    <a href="{{ route('admin.settings') }}" class="group bg-gradient-to-r from-gray-500 to-gray-600 text-white p-4 rounded-xl hover:from-gray-600 hover:to-gray-700 transition-all duration-300 transform hover:scale-105 shadow-lg">
                        <i class="fas fa-cog text-2xl mb-2 group-hover:animate-spin"></i>
                        <div class="font-semibold">Paramètres</div>
                        <div class="text-xs opacity-80">Configuration</div>
                    </a>
                    <a href="{{ route('admin.logs') }}" class="group bg-gradient-to-r from-red-500 to-red-600 text-white p-4 rounded-xl hover:from-red-600 hover:to-red-700 transition-all duration-300 transform hover:scale-105 shadow-lg">
                        <i class="fas fa-list-alt text-2xl mb-2 group-hover:animate-bounce"></i>
                        <div class="font-semibold">Logs</div>
                        <div class="text-xs opacity-80">Historique</div>
                    </a>
                </div>
            </div>

            <div class="glass-effect rounded-2xl p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                    <div class="bg-gradient-to-r from-indigo-500 to-purple-500 text-white p-2 rounded-lg mr-3">
                        <i class="fas fa-info-circle"></i>
                    </div>
                    Informations Service
                </h3>
                <div class="space-y-4">
                    <div class="flex items-center space-x-4 p-3 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-lg">
                        <div class="bg-blue-500 text-white p-2 rounded-lg">
                            <i class="fas fa-building"></i>
                        </div>
                        <div>
                            <div class="font-semibold text-gray-800">Ministère</div>
                            <div class="text-sm text-gray-600">Administration Territoriale</div>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4 p-3 bg-gradient-to-r from-green-50 to-emerald-50 rounded-lg">
                        <div class="bg-green-500 text-white p-2 rounded-lg">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div>
                            <div class="font-semibold text-gray-800">Localisation</div>
                            <div class="text-sm text-gray-600">N'Djaména, Tchad</div>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4 p-3 bg-gradient-to-r from-purple-50 to-pink-50 rounded-lg">
                        <div class="bg-purple-500 text-white p-2 rounded-lg">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div>
                            <div class="font-semibold text-gray-800">Contact</div>
                            <div class="text-sm text-gray-600">+235 22 51 23 45</div>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4 p-3 bg-gradient-to-r from-orange-50 to-yellow-50 rounded-lg">
                        <div class="bg-orange-500 text-white p-2 rounded-lg">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div>
                            <div class="font-semibold text-gray-800">Email</div>
                            <div class="text-sm text-gray-600">contact@administration.gouv.td</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section Unifiée : Accès Rapides et Avis -->
        <div class="glass-effect rounded-2xl p-6 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-64 h-64 bg-gradient-to-br from-indigo-400/20 to-purple-400/20 rounded-full blur-3xl"></div>
            <div class="relative z-10">
                <!-- Accès Rapides -->
                <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                    <div class="bg-gradient-to-r from-blue-500 to-purple-500 text-white p-2 rounded-lg mr-3">
                        <i class="fas fa-rocket"></i>
                    </div>
                    Actions et Accès Rapide
                </h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                    <button onclick="location.href='{{ route('admin.dossiers.create') }}'" class="bg-green-600 text-white px-4 py-3 rounded-lg hover:bg-green-700 transition-colors text-center">
                        <i class="fas fa-plus mr-2"></i>Nouveau Dossier
                    </button>
                    <button onclick="window.print()" class="bg-yellow-600 text-white px-4 py-3 rounded-lg hover:bg-yellow-700 transition-colors text-center">
                        <i class="fas fa-print mr-2"></i>Imprimer Page
                    </button>
                    <button onclick="location.reload()" class="bg-blue-600 text-white px-4 py-3 rounded-lg hover:bg-blue-700 transition-colors text-center">
                        <i class="fas fa-sync mr-2"></i>Actualiser
                    </button>
                    <button onclick="window.open('{{ route('admin.reports') }}', '_blank')" class="bg-purple-600 text-white px-4 py-3 rounded-lg hover:bg-purple-700 transition-colors text-center">
                        <i class="fas fa-chart-bar mr-2"></i>Rapports
                    </button>
                    <a href="{{ route('admin.users') }}" class="bg-orange-600 text-white px-4 py-3 rounded-lg hover:bg-orange-700 transition-colors text-center">
                        <i class="fas fa-users mr-2"></i>Utilisateurs
                    </a>
                    <a href="{{ route('admin.settings') }}" class="bg-gray-600 text-white px-4 py-3 rounded-lg hover:bg-gray-700 transition-colors text-center">
                        <i class="fas fa-cog mr-2"></i>Paramètres
                    </a>
                    <a href="{{ route('admin.document-list') }}" class="bg-indigo-600 text-white px-4 py-3 rounded-lg hover:bg-indigo-700 transition-colors text-center">
                        <i class="fas fa-file-alt mr-2"></i>Liste Documents
                    </a>
                    <a href="{{ route('admin.documents.generator') }}" class="bg-teal-600 text-white px-4 py-3 rounded-lg hover:bg-teal-700 transition-colors text-center">
                        <i class="fas fa-file-alt mr-2"></i>Générateur Docs
                    </a>
                    <a href="{{ route('admin.logs') }}" class="bg-red-600 text-white px-4 py-3 rounded-lg hover:bg-red-700 transition-colors text-center">
                        <i class="fas fa-list-alt mr-2"></i>Logs
                    </a>
                    <button onclick="alert('Export Excel en cours...')" class="bg-emerald-600 text-white px-4 py-3 rounded-lg hover:bg-emerald-700 transition-colors text-center">
                        <i class="fas fa-file-excel mr-2"></i>Export Excel
                    </button>
                    <button onclick="alert('Backup en cours...')" class="bg-pink-600 text-white px-4 py-3 rounded-lg hover:bg-pink-700 transition-colors text-center">
                        <i class="fas fa-database mr-2"></i>Backup
                    </button>
                    <button onclick="location.href='/logout'" class="bg-red-700 text-white px-4 py-3 rounded-lg hover:bg-red-800 transition-colors text-center">
                        <i class="fas fa-sign-out-alt mr-2"></i>Déconnexion
                    </button>
                </div>

                <!-- Avis Important -->
                <div class="border-t border-gray-200 pt-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                        <div class="bg-gradient-to-r from-indigo-500 to-purple-500 text-white p-2 rounded-lg mr-3">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        Avis Important
                    </h3>
                    <div class="bg-gradient-to-r from-indigo-50 to-purple-50 border border-indigo-200 rounded-xl p-6">
                        <p class="text-gray-700 leading-relaxed">
                            Ce système est réservé aux agents autorisés du service administratif de l'État. 
                            Toute utilisation non autorisée est passible de poursuites judiciaires conformément 
                            à la loi n°001/PR/2018 relative à la protection des données administratives.
                        </p>
                        <div class="mt-4 flex items-center space-x-4">
                            <span class="bg-indigo-100 text-indigo-600 px-3 py-1 rounded-full text-xs font-medium">
                                <i class="fas fa-lock mr-1"></i>Sécurisé
                            </span>
                            <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-xs font-medium">
                                <i class="fas fa-check-circle mr-1"></i>Certifié
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer moderne -->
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
</body>
</html>
