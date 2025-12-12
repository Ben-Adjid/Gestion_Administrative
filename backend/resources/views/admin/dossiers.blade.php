<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Dossiers - Service Administratif de l'État</title>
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
            transform: translateY(-4px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }
        @media print {
            .no-print { display: none !important; }
            .print-only { display: block !important; }
            body { background: white !important; }
            .glass-effect { background: white !important; }
        }
        .print-only { display: none; }
    </style>
</head>
<body class="bg-gradient-to-br from-indigo-50 via-white to-purple-50 min-h-screen">
    <!-- Navigation améliorée -->
    <nav class="animate-gradient text-white shadow-2xl sticky top-0 z-50 no-print">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-4">
                    <div class="relative">
                        <i class="fas fa-landmark text-3xl"></i>
                        <span class="absolute -top-1 -right-1 w-3 h-3 bg-green-400 rounded-full"></span>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold tracking-wide">République du Tchad</h1>
                        <p class="text-xs text-purple-200">Service Administratif National</p>
                    </div>
                </div>
                <div class="flex items-center space-x-6">
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-purple-200 transition-colors">
                        <i class="fas fa-home mr-1"></i> Tableau de bord
                    </a>
                    <span class="text-sm font-medium">{{ Auth::user()->name }}</span>
                    <span class="bg-white/20 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-medium">Administrateur</span>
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
        <!-- Header -->
        <div class="glass-effect rounded-2xl shadow-xl p-8 mb-8 no-print">
            <div class="flex justify-between items-center">
                <div>
                    <h2 class="text-3xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
                        Gestion des Dossiers Administratifs
                    </h2>
                    <p class="text-gray-600 mt-2">Créez, modifiez et imprimez les dossiers administratifs</p>
                </div>
                <a href="{{ route('admin.dossiers.create') }}" class="bg-gradient-to-r from-green-500 to-green-600 text-white px-6 py-3 rounded-xl hover:from-green-600 hover:to-green-700 transition-all duration-300 transform hover:scale-105 shadow-lg">
                    <i class="fas fa-plus mr-2"></i>Nouveau Dossier
                </a>
            </div>
        </div>

        <!-- Filtres et recherche -->
        <div class="glass-effect rounded-2xl p-6 mb-8 no-print">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">
                <i class="fas fa-filter mr-2 text-indigo-600"></i>Filtres et Recherche
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Recherche</label>
                    <div class="relative">
                        <input type="text" id="searchInput" placeholder="Rechercher un dossier..." 
                               class="w-full px-3 py-2 pr-10 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <button class="absolute right-2 top-2 text-gray-400 hover:text-gray-600">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Type</label>
                    <select id="typeFilter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="">Tous les types</option>
                        <option value="naissance">Naissance</option>
                        <option value="deces">Décès</option>
                        <option value="mariage">Mariage</option>
                        <option value="autre">Autre</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Statut</label>
                    <select id="statusFilter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="">Tous les statuts</option>
                        <option value="en_attente">En attente</option>
                        <option value="en_cours">En cours</option>
                        <option value="approuve">Approuvé</option>
                        <option value="rejete">Rejeté</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Date</label>
                    <input type="date" id="dateFilter" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>
            <div class="mt-6 flex justify-between items-center">
                <div class="text-sm text-gray-600">
                    <i class="fas fa-info-circle mr-1"></i>
                    <span id="filterCount">Affichage de tous les dossiers</span>
                </div>
                <div class="flex space-x-2">
                    <button onclick="exportToExcel()" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors">
                        <i class="fas fa-file-excel mr-2"></i>Excel
                    </button>
                    <button onclick="exportToPDF()" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors">
                        <i class="fas fa-file-pdf mr-2"></i>PDF
                    </button>
                    <button onclick="printTable()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                        <i class="fas fa-print mr-2"></i>Imprimer
                    </button>
                    <button onclick="resetFilters()" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition-colors">
                        <i class="fas fa-redo mr-2"></i>Réinitialiser
                    </button>
                </div>
            </div>
        </div>

        <!-- Message de succès -->
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6 flex items-center no-print">
                <i class="fas fa-check-circle mr-2"></i>
                {{ session('success') }}
            </div>
        @endif

        <!-- Tableau des dossiers -->
        <div class="glass-effect rounded-2xl shadow-xl overflow-hidden">
            <!-- En-tête du tableau -->
            <div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-6 py-4 no-print">
                <div class="flex justify-between items-center">
                    <h3 class="text-lg font-semibold">
                        <i class="fas fa-folder-open mr-2"></i>Liste des Dossiers
                    </h3>
                    <div class="text-sm">
                        <span id="dossierCount">Total: 0 dossiers</span>
                    </div>
                </div>
            </div>
            
            <!-- En-tête d'impression -->
            <div class="print-only bg-gray-100 px-6 py-4 border-b">
                <h3 class="text-lg font-semibold text-gray-800">Liste des Dossiers Administratifs</h3>
                <p class="text-sm text-gray-600">République du Tchad - Service Administratif National</p>
                <p class="text-sm text-gray-600">Date d'impression: {{ now()->format('d/m/Y H:i') }}</p>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full" id="dossiersTable">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <i class="fas fa-hashtag mr-1"></i>Référence
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <i class="fas fa-tag mr-1"></i>Type
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <i class="fas fa-info-circle mr-1"></i>Statut
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <i class="fas fa-calendar mr-1"></i>Date
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <i class="fas fa-map-marker-alt mr-1"></i>Lieu
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider no-print">
                                <i class="fas fa-cogs mr-1"></i>Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($dossiers as $dossier)
                            <tr class="hover:bg-gray-50 transition-colors dossier-row">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    {{ $dossier->reference_number }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        <i class="fas fa-file-alt mr-1"></i>{{ ucfirst($dossier->type) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        @if($dossier->status == 'en_attente') bg-yellow-100 text-yellow-800
                                        @elseif($dossier->status == 'approuve') bg-green-100 text-green-800
                                        @elseif($dossier->status == 'rejete') bg-red-100 text-red-800
                                        @else bg-blue-100 text-blue-800 @endif">
                                        @if($dossier->status == 'en_attente')
                                            <i class="fas fa-clock mr-1"></i>
                                        @elseif($dossier->status == 'approuve')
                                            <i class="fas fa-check mr-1"></i>
                                        @elseif($dossier->status == 'rejete')
                                            <i class="fas fa-times mr-1"></i>
                                        @else
                                            <i class="fas fa-spinner mr-1"></i>
                                        @endif
                                        {{ ucfirst($dossier->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                    <i class="fas fa-calendar-alt mr-1"></i>{{ $dossier->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                    {{ $dossier->lieu }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium no-print">
                                    <div class="flex space-x-2">
                                        <a href="{{ route('admin.dossiers.edit', $dossier->id) }}" class="text-blue-600 hover:text-blue-900 transition-colors" title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button onclick="printDossier({{ $dossier->id }})" class="text-green-600 hover:text-green-900 transition-colors" title="Imprimer">
                                            <i class="fas fa-print"></i>
                                        </button>
                                        <form action="{{ route('admin.dossiers.delete', $dossier->id) }}" method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce dossier ?')">
                                            @csrf
                                            <button type="submit" class="text-red-600 hover:text-red-900 transition-colors" title="Supprimer">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center">
                                    <i class="fas fa-folder-open text-4xl text-gray-300 mb-2"></i>
                                    <p class="text-gray-500">Aucun dossier administratif trouvé</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="bg-gray-50 px-6 py-3 flex items-center justify-between border-t border-gray-200 no-print">
                <div class="flex-1 flex justify-between sm:hidden">
                    <a href="#" class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">Précédent</a>
                    <a href="#" class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">Suivant</a>
                </div>
                <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm text-gray-700">
                            Affichage de <span class="font-medium">{{ $dossiers->firstItem() }}</span> à <span class="font-medium">{{ $dossiers->lastItem() }}</span> sur <span class="font-medium">{{ $dossiers->total() }}</span> dossiers
                        </p>
                    </div>
                    <div>
                        {{ $dossiers->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gradient-to-r from-gray-800 to-gray-900 text-white py-6 mt-12 no-print">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="text-center md:text-left mb-4 md:mb-0">
                    <p class="text-sm"> 2025 République du Tchad - Service Administratif National</p>
                    <p class="text-xs text-gray-400 mt-1">Tous droits réservés | Version 2.0</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        // Fonctionnalités de recherche et filtre
        document.getElementById('searchInput').addEventListener('input', filterTable);
        document.getElementById('typeFilter').addEventListener('change', filterTable);
        document.getElementById('statusFilter').addEventListener('change', filterTable);
        document.getElementById('dateFilter').addEventListener('change', filterTable);

        function filterTable() {
            const searchValue = document.getElementById('searchInput').value.toLowerCase();
            const typeValue = document.getElementById('typeFilter').value;
            const statusValue = document.getElementById('statusFilter').value;
            const dateValue = document.getElementById('dateFilter').value;
            
            const rows = document.querySelectorAll('.dossier-row');
            let visibleCount = 0;
            
            rows.forEach(row => {
                const reference = row.cells[0].textContent.toLowerCase();
                const type = row.cells[1].textContent.toLowerCase();
                const status = row.cells[2].textContent.toLowerCase();
                const date = row.cells[3].textContent;
                
                const matchesSearch = reference.includes(searchValue) || type.includes(searchValue);
                const matchesType = !typeValue || type.includes(typeValue);
                const matchesStatus = !statusValue || status.includes(statusValue);
                const matchesDate = !dateValue || date.includes(dateValue);
                
                if (matchesSearch && matchesType && matchesStatus && matchesDate) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });
            
            document.getElementById('filterCount').textContent = 
                `Affichage de ${visibleCount} dossier${visibleCount !== 1 ? 's' : ''}`;
            document.getElementById('dossierCount').textContent = 
                `Total: ${visibleCount} dossier${visibleCount !== 1 ? 's' : ''}`;
        }

        function resetFilters() {
            document.getElementById('searchInput').value = '';
            document.getElementById('typeFilter').value = '';
            document.getElementById('statusFilter').value = '';
            document.getElementById('dateFilter').value = '';
            filterTable();
        }

        function exportToExcel() {
            alert('Exportation Excel en cours...');
            // Implémentation réelle nécessiterait une bibliothèque comme SheetJS
        }

        function exportToPDF() {
            alert('Exportation PDF en cours...');
            // Implémentation réelle nécessiterait une bibliothèque comme jsPDF
        }

        function printTable() {
            window.print();
        }

        function printDossier(id) {
            // Ouvrir une nouvelle fenêtre pour imprimer un dossier spécifique
            const printWindow = window.open('', '_blank');
            printWindow.document.write(`
                <html>
                <head>
                    <title>Dossier ${id}</title>
                    <style>
                        body { font-family: Arial, sans-serif; padding: 20px; }
                        .header { text-align: center; margin-bottom: 30px; }
                        .content { margin: 20px 0; }
                        .footer { margin-top: 50px; text-align: center; font-size: 12px; }
                    </style>
                </head>
                <body>
                    <div class="header">
                        <h1>République du Tchad</h1>
                        <h2>Service Administratif National</h2>
                        <h3>Dossier Administratif N°${id}</h3>
                    </div>
                    <div class="content">
                        <p><strong>Type:</strong> Naissance</p>
                        <p><strong>Statut:</strong> En attente</p>
                        <p><strong>Date:</strong> 12/01/2025</p>
                        <p><strong>Lieu:</strong> Hôpital Central, N'Djaména</p>
                        <p><strong>Description:</strong> Dossier de naissance pour le nouveau-né...</p>
                    </div>
                    <div class="footer">
                        <p>Émis le: ${new Date().toLocaleDateString('fr-FR')}</p>
                        <p>Ce document est officiel et certifié par le Service Administratif National</p>
                    </div>
                </body>
                </html>
            `);
            printWindow.document.close();
            printWindow.print();
        }

        // Initialisation
        document.addEventListener('DOMContentLoaded', function() {
            filterTable();
        });
    </script>
</body>
</html>
