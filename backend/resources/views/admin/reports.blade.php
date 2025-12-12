@extends('admin.layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-purple-500 to-purple-600 text-white p-6">
            <h1 class="text-2xl font-bold flex items-center">
                <i class="fas fa-chart-bar mr-3"></i>
                Rapports et Statistiques
            </h1>
            <p class="text-purple-100 mt-2">Analyse des données administratives</p>
        </div>
        
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-6 rounded-xl border border-blue-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-blue-600 text-sm font-medium">Total Dossiers</p>
                            <p class="text-3xl font-bold text-blue-900 mt-2">1,234</p>
                            <p class="text-blue-600 text-sm mt-2">
                                <i class="fas fa-arrow-up mr-1"></i>+12% ce mois
                            </p>
                        </div>
                        <div class="bg-blue-500 text-white p-3 rounded-full">
                            <i class="fas fa-folder text-2xl"></i>
                        </div>
                    </div>
                </div>
                
                <div class="bg-gradient-to-br from-green-50 to-green-100 p-6 rounded-xl border border-green-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-green-600 text-sm font-medium">Documents Générés</p>
                            <p class="text-3xl font-bold text-green-900 mt-2">856</p>
                            <p class="text-green-600 text-sm mt-2">
                                <i class="fas fa-arrow-up mr-1"></i>+8% ce mois
                            </p>
                        </div>
                        <div class="bg-green-500 text-white p-3 rounded-full">
                            <i class="fas fa-file-alt text-2xl"></i>
                        </div>
                    </div>
                </div>
                
                <div class="bg-gradient-to-br from-purple-50 to-purple-100 p-6 rounded-xl border border-purple-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-purple-600 text-sm font-medium">Utilisateurs Actifs</p>
                            <p class="text-3xl font-bold text-purple-900 mt-2">42</p>
                            <p class="text-purple-600 text-sm mt-2">
                                <i class="fas fa-arrow-up mr-1"></i>+3 ce mois
                            </p>
                        </div>
                        <div class="bg-purple-500 text-white p-3 rounded-full">
                            <i class="fas fa-users text-2xl"></i>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white border border-gray-200 rounded-xl p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Dossiers par Mois</h3>
                    <div class="space-y-3">
                        <div class="flex items-center">
                            <span class="text-sm text-gray-600 w-16">Jan</span>
                            <div class="flex-1 bg-gray-200 rounded-full h-6 ml-3">
                                <div class="bg-blue-500 h-6 rounded-full flex items-center justify-end pr-2" style="width: 75%">
                                    <span class="text-xs text-white font-medium">75</span>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <span class="text-sm text-gray-600 w-16">Fév</span>
                            <div class="flex-1 bg-gray-200 rounded-full h-6 ml-3">
                                <div class="bg-blue-500 h-6 rounded-full flex items-center justify-end pr-2" style="width: 85%">
                                    <span class="text-xs text-white font-medium">85</span>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <span class="text-sm text-gray-600 w-16">Mar</span>
                            <div class="flex-1 bg-gray-200 rounded-full h-6 ml-3">
                                <div class="bg-blue-500 h-6 rounded-full flex items-center justify-end pr-2" style="width: 92%">
                                    <span class="text-xs text-white font-medium">92</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white border border-gray-200 rounded-xl p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Types de Documents</h3>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex items-center">
                                <div class="w-3 h-3 bg-blue-500 rounded-full mr-3"></div>
                                <span class="text-sm text-gray-700">Acte de Naissance</span>
                            </div>
                            <span class="text-sm font-medium text-gray-900">324</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex items-center">
                                <div class="w-3 h-3 bg-green-500 rounded-full mr-3"></div>
                                <span class="text-sm text-gray-700">Certificat de Résidence</span>
                            </div>
                            <span class="text-sm font-medium text-gray-900">256</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex items-center">
                                <div class="w-3 h-3 bg-purple-500 rounded-full mr-3"></div>
                                <span class="text-sm text-gray-700">Carte Nationale</span>
                            </div>
                            <span class="text-sm font-medium text-gray-900">189</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="flex flex-wrap gap-4 mt-8">
                <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="fas fa-download mr-2"></i>Exporter PDF
                </button>
                <button class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors">
                    <i class="fas fa-file-excel mr-2"></i>Exporter Excel
                </button>
                <button class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition-colors">
                    <i class="fas fa-print mr-2"></i>Imprimer
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
