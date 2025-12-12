<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paramètres - Service Administratif de l'État</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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
                        <i class="fas fa-home mr-1"></i> Tableau de bord
                    </a>
                    <span class="text-sm">{{ Auth::user()->name }}</span>
                    <span class="text-xs bg-blue-700 px-2 py-1 rounded">Administrateur</span>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="bg-red-600 hover:bg-red-700 px-3 py-1 rounded text-sm transition-colors">
                            <i class="fas fa-sign-out-alt mr-1"></i> Déconnexion
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-6">
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h2 class="text-2xl font-bold text-gray-800">
                <i class="fas fa-cog mr-2 text-blue-600"></i>
                Paramètres du Système
            </h2>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Menu Paramètres</h3>
                    <nav class="space-y-2">
                        <a href="#general" class="block px-4 py-2 text-sm font-medium rounded-lg bg-blue-50 text-blue-700">
                            <i class="fas fa-cog mr-2"></i>Général
                        </a>
                        <a href="#security" class="block px-4 py-2 text-sm font-medium rounded-lg hover:bg-gray-50">
                            <i class="fas fa-shield-alt mr-2"></i>Sécurité
                        </a>
                        <a href="#notifications" class="block px-4 py-2 text-sm font-medium rounded-lg hover:bg-gray-50">
                            <i class="fas fa-bell mr-2"></i>Notifications
                        </a>
                        <a href="#backup" class="block px-4 py-2 text-sm font-medium rounded-lg hover:bg-gray-50">
                            <i class="fas fa-database mr-2"></i>Sauvegarde
                        </a>
                        <a href="#logs" class="block px-4 py-2 text-sm font-medium rounded-lg hover:bg-gray-50">
                            <i class="fas fa-file-alt mr-2"></i>Logs
                        </a>
                    </nav>
                </div>
            </div>

            <div class="lg:col-span-2 space-y-6">
                <div id="general" class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">
                        <i class="fas fa-cog mr-2 text-blue-600"></i>Paramètres Généraux
                    </h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nom de l'organisation</label>
                            <input type="text" value="Service Administratif National" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Adresse email</label>
                            <input type="email" value="contact@administration.gouv.td" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Téléphone</label>
                            <input type="tel" value="+235 22 51 23 45" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Fuseau horaire</label>
                            <select class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option>Africa/N'Djamena</option>
                                <option>UTC</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div id="security" class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">
                        <i class="fas fa-shield-alt mr-2 text-blue-600"></i>Sécurité
                    </h3>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <h4 class="text-sm font-medium text-gray-900">Authentification à deux facteurs</h4>
                                <p class="text-sm text-gray-500">Renforcez la sécurité des comptes</p>
                            </div>
                            <button class="relative inline-flex h-6 w-11 items-center rounded-full bg-gray-200">
                                <span class="inline-block h-4 w-4 transform rounded-full bg-white transition"></span>
                            </button>
                        </div>
                        <div class="flex items-center justify-between">
                            <div>
                                <h4 class="text-sm font-medium text-gray-900">Session timeout</h4>
                                <p class="text-sm text-gray-500">Déconnexion automatique après inactivité</p>
                            </div>
                            <select class="px-3 py-1 border border-gray-300 rounded-lg text-sm">
                                <option>30 minutes</option>
                                <option>1 heure</option>
                                <option>2 heures</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div id="backup" class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">
                        <i class="fas fa-database mr-2 text-blue-600"></i>Sauvegarde
                    </h3>
                    <div class="space-y-4">
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <h4 class="text-sm font-medium text-blue-900 mb-2">Dernière sauvegarde</h4>
                            <p class="text-sm text-blue-700">12 janvier 2025 à 14:30</p>
                        </div>
                        <div class="flex space-x-4">
                            <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                                <i class="fas fa-download mr-2"></i>Sauvegarder maintenant
                            </button>
                            <button class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors">
                                <i class="fas fa-clock mr-2"></i>Planifier
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-gray-800 text-white py-4 mt-8">
        <div class="container mx-auto px-4 text-center">
            <p class="text-sm">© 2025 République du Tchad - Service Administratif National - Tous droits réservés</p>
        </div>
    </footer>
</body>
</html>
