@extends('admin.layouts.app')

@section('title', 'Générateur de Documents Administratifs')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">Générateur de Documents Administratifs</h1>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition-shadow cursor-pointer" onclick="showForm('naissance')">
            <div class="text-center">
                <i class="fas fa-baby text-4xl text-blue-500 mb-4"></i>
                <h3 class="text-xl font-semibold mb-2">Acte de Naissance</h3>
                <p class="text-gray-600">Générer un acte de naissance officiel</p>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition-shadow cursor-pointer" onclick="showForm('mariage')">
            <div class="text-center">
                <i class="fas fa-heart text-4xl text-pink-500 mb-4"></i>
                <h3 class="text-xl font-semibold mb-2">Acte de Mariage</h3>
                <p class="text-gray-600">Générer un acte de mariage officiel</p>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition-shadow cursor-pointer" onclick="showForm('deces')">
            <div class="text-center">
                <i class="fas fa-cross text-4xl text-gray-500 mb-4"></i>
                <h3 class="text-xl font-semibold mb-2">Acte de Décès</h3>
                <p class="text-gray-600">Générer un acte de décès officiel</p>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition-shadow cursor-pointer" onclick="showForm('nationalite')">
            <div class="text-center">
                <i class="fas fa-flag text-4xl text-green-500 mb-4"></i>
                <h3 class="text-xl font-semibold mb-2">Attestation de Nationalité</h3>
                <p class="text-gray-600">Générer une attestation de nationalité</p>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition-shadow cursor-pointer" onclick="showForm('residence')">
            <div class="text-center">
                <i class="fas fa-home text-4xl text-purple-500 mb-4"></i>
                <h3 class="text-xl font-semibold mb-2">Attestation de Résidence</h3>
                <p class="text-gray-600">Générer une attestation de résidence</p>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition-shadow cursor-pointer" onclick="showForm('passeport')">
            <div class="text-center">
                <i class="fas fa-passport text-4xl text-red-500 mb-4"></i>
                <h3 class="text-xl font-semibold mb-2">Demande de Passeport</h3>
                <p class="text-gray-600">Générer une demande de passeport</p>
            </div>
        </div>
    </div>
    
    <!-- Modal -->
    <div id="documentModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-10 mx-auto p-6 border w-full max-w-6xl shadow-2xl rounded-lg bg-white">
            <div class="flex justify-between items-center pb-3">
                <h3 id="modal-title" class="text-2xl font-bold text-gray-900"></h3>
                <button type="button" onclick="hideModal()" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                    </svg>
                </button>
            </div>
            
            <form id="document-form" method="POST" action="{{ route('admin.documents.generator.submit') }}">
                @csrf
                <div id="form-fields" class="max-h-screen overflow-y-auto py-4"></div>
                <div class="flex justify-end space-x-4 mt-6 pt-6 border-t">
                    <button type="button" onclick="hideModal()" class="px-6 py-3 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 font-semibold">
                        Annuler
                    </button>
                    <button type="submit" class="px-6 py-3 bg-blue-500 text-white rounded-lg hover:bg-blue-600 font-semibold">
                        Générer le document
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const forms = {
    naissance: {
        title: "Acte de Naissance",
        fields: [
            {name: "nom_enfant", label: "Nom de l'enfant", type: "text", required: true, placeholder: "Ex: MAHAMAT"},
            {name: "prenoms_enfant", label: "Prénoms de l'enfant", type: "text", required: true, placeholder: "Ex: Saleh Ahmat"},
            {name: "date_naissance", label: "Date de naissance", type: "date", required: true},
            {name: "heure_naissance", label: "Heure de naissance", type: "time", required: false},
            {name: "lieu_naissance", label: "Lieu de naissance", type: "text", required: true, placeholder: "Ex: N'Djaména"},
            {name: "commune_naissance", label: "Commune", type: "text", required: true, placeholder: "Ex: 1er Arrondissement"},
            {name: "sexe_enfant", label: "Sexe", type: "select", required: true, options: ["M", "F"]},
            {name: "nom_pere", label: "Nom du père", type: "text", required: true, placeholder: "Ex: MAHAMAT"},
            {name: "prenoms_pere", label: "Prénoms du père", type: "text", required: true, placeholder: "Ex: Adam"},
            {name: "date_naissance_pere", label: "Date de naissance du père", type: "date", required: true},
            {name: "lieu_naissance_pere", label: "Lieu de naissance du père", type: "text", required: true, placeholder: "Ex: Moundou"},
            {name: "profession_pere", label: "Profession du père", type: "text", required: true, placeholder: "Ex: Fonctionnaire"},
            {name: "domicile_pere", label: "Domicile du père", type: "text", required: true, placeholder: "Ex: Quartier Diguel"},
            {name: "nom_mere", label: "Nom de la mère", type: "text", required: true, placeholder: "Ex: ABDOULAYE"},
            {name: "prenoms_mere", label: "Prénoms de la mère", type: "text", required: true, placeholder: "Ex: Fatimé"},
            {name: "date_naissance_mere", label: "Date de naissance de la mère", type: "date", required: true},
            {name: "lieu_naissance_mere", label: "Lieu de naissance de la mère", type: "text", required: true, placeholder: "Ex: Sarh"},
            {name: "profession_mere", label: "Profession de la mère", type: "text", required: true, placeholder: "Ex: Enseignante"},
            {name: "domicile_mere", label: "Domicile de la mère", type: "text", required: true, placeholder: "Ex: Quartier Chagoua"},
            {name: "nationalite_enfant", label: "Nationalité de l'enfant", type: "text", required: true, placeholder: "Ex: Tchadienne"},
            {name: "reference_acte", label: "Référence de l'acte", type: "text", required: true, placeholder: "Ex: N°123/2024"},
            {name: "date_delivrance", label: "Date de délivrance", type: "date", required: true},
            {name: "centre_etat_civil", label: "Centre d'état civil", type: "text", required: true, placeholder: "Ex: Mairie du 1er Arrondissement"},
            {name: "officier_etat_civil", label: "Officier d'état civil", type: "text", required: true, placeholder: "Ex: M. Adam Hassan"}
        ]
    },
    mariage: {
        title: "Acte de Mariage",
        fields: [
            {name: "nom_epoux", label: "Nom de l'époux", type: "text", required: true, placeholder: "Ex: MAHAMAT"},
            {name: "prenoms_epoux", label: "Prénoms de l'époux", type: "text", required: true, placeholder: "Ex: Saleh"},
            {name: "date_naissance_epoux", label: "Date de naissance de l'époux", type: "date", required: true},
            {name: "lieu_naissance_epoux", label: "Lieu de naissance de l'époux", type: "text", required: true, placeholder: "Ex: N'Djaména"},
            {name: "profession_epoux", label: "Profession de l'époux", type: "text", required: true, placeholder: "Ex: Ingénieur"},
            {name: "domicile_epoux", label: "Domicile de l'époux", type: "text", required: true, placeholder: "Ex: Quartier Diguel"},
            {name: "nom_epouse", label: "Nom de l'épouse", type: "text", required: true, placeholder: "Ex: ABDOULAYE"},
            {name: "prenoms_epouse", label: "Prénoms de l'épouse", type: "text", required: true, placeholder: "Ex: Fatimé"},
            {name: "date_naissance_epouse", label: "Date de naissance de l'épouse", type: "date", required: true},
            {name: "lieu_naissance_epouse", label: "Lieu de naissance de l'épouse", type: "text", required: true, placeholder: "Ex: Moundou"},
            {name: "profession_epouse", label: "Profession de l'épouse", type: "text", required: true, placeholder: "Ex: Enseignante"},
            {name: "domicile_epouse", label: "Domicile de l'épouse", type: "text", required: true, placeholder: "Ex: Quartier Chagoua"},
            {name: "date_mariage", label: "Date du mariage", type: "date", required: true},
            {name: "heure_mariage", label: "Heure du mariage", type: "time", required: false},
            {name: "lieu_mariage", label: "Lieu du mariage", type: "text", required: true, placeholder: "Ex: Mairie du 5ème Arrondissement"},
            {name: "reference_acte", label: "Référence de l'acte", type: "text", required: true, placeholder: "Ex: N°456/2024"},
            {name: "date_delivrance", label: "Date de délivrance", type: "date", required: true},
            {name: "officier_etat_civil", label: "Officier d'état civil", type: "text", required: true, placeholder: "Ex: M. Adam Hassan"},
            {name: "nom_temoin1", label: "Nom du témoin 1", type: "text", required: true, placeholder: "Ex: ALI"},
            {name: "prenoms_temoin1", label: "Prénoms du témoin 1", type: "text", required: true, placeholder: "Ex: Mahamat"},
            {name: "nom_temoin2", label: "Nom du témoin 2", type: "text", required: true, placeholder: "Ex: DICKO"},
            {name: "prenoms_temoin2", label: "Prénoms du témoin 2", type: "text", required: true, placeholder: "Ex: Amina"},
            {name: "regime_matrimonial", label: "Régime matrimonial", type: "select", required: true, options: ["Communauté de biens", "Séparation de biens", "Participation aux acquêts"]}
        ]
    },
    deces: {
        title: "Acte de Décès",
        fields: [
            {name: "nom_defunt", label: "Nom du défunt", type: "text", required: true, placeholder: "Ex: MAHAMAT"},
            {name: "prenoms_defunt", label: "Prénoms du défunt", type: "text", required: true, placeholder: "Ex: Saleh Ahmat"},
            {name: "date_naissance_defunt", label: "Date de naissance", type: "date", required: true},
            {name: "lieu_naissance_defunt", label: "Lieu de naissance", type: "text", required: true, placeholder: "Ex: N'Djaména"},
            {name: "age_defunt", label: "Âge au décès", type: "number", required: true, placeholder: "Ex: 65"},
            {name: "nationalite_defunt", label: "Nationalité", type: "text", required: true, placeholder: "Ex: Tchadienne"},
            {name: "profession_defunt", label: "Profession", type: "text", required: true, placeholder: "Ex: Retraité"},
            {name: "domicile_defunt", label: "Domicile", type: "text", required: true, placeholder: "Ex: Quartier Dembé"},
            {name: "date_deces", label: "Date du décès", type: "date", required: true},
            {name: "heure_deces", label: "Heure du décès", type: "time", required: false},
            {name: "lieu_deces", label: "Lieu du décès", type: "text", required: true, placeholder: "Ex: Hôpital Général"},
            {name: "cause_deces", label: "Cause du décès", type: "text", required: true, placeholder: "Ex: Maladie"},
            {name: "nom_pere_defunt", label: "Nom du père", type: "text", required: true, placeholder: "Ex: MAHAMAT"},
            {name: "prenoms_pere_defunt", label: "Prénoms du père", type: "text", required: true, placeholder: "Ex: Adam"},
            {name: "nom_mere_defunt", label: "Nom de la mère", type: "text", required: true, placeholder: "Ex: ABDOULAYE"},
            {name: "prenoms_mere_defunt", label: "Prénoms de la mère", type: "text", required: true, placeholder: "Ex: Fatimé"},
            {name: "nom_conjoint_defunt", label: "Nom du conjoint", type: "text", required: false, placeholder: "Ex: ALI"},
            {name: "prenoms_conjoint_defunt", label: "Prénoms du conjoint", type: "text", required: false, placeholder: "Ex: Aïcha"},
            {name: "reference_acte", label: "Référence de l'acte", type: "text", required: true, placeholder: "Ex: N°789/2024"},
            {name: "date_delivrance", label: "Date de délivrance", type: "date", required: true},
            {name: "centre_etat_civil", label: "Centre d'état civil", type: "text", required: true, placeholder: "Ex: Mairie du 3ème Arrondissement"},
            {name: "declarant_nom", label: "Nom du déclarant", type: "text", required: true, placeholder: "Ex: DICKO"},
            {name: "declarant_prenoms", label: "Prénoms du déclarant", type: "text", required: true, placeholder: "Ex: Mahamat"},
            {name: "declarant_lien", label: "Lien avec le défunt", type: "text", required: true, placeholder: "Ex: Fils"}
        ]
    },
    nationalite: {
        title: "Attestation de Nationalité",
        fields: [
            {name: "nom_demandeur", label: "Nom", type: "text", required: true, placeholder: "Ex: MAHAMAT"},
            {name: "prenoms_demandeur", label: "Prénoms", type: "text", required: true, placeholder: "Ex: Saleh Ahmat"},
            {name: "date_naissance", label: "Date de naissance", type: "date", required: true},
            {name: "lieu_naissance", label: "Lieu de naissance", type: "text", required: true, placeholder: "Ex: N'Djaména"},
            {name: "nationalite", label: "Nationalité", type: "text", required: true, placeholder: "Ex: Tchadienne"},
            {name: "profession", label: "Profession", type: "text", required: true, placeholder: "Ex: Fonctionnaire"},
            {name: "domicile", label: "Domicile", type: "text", required: true, placeholder: "Ex: Quartier Diguel"},
            {name: "telephone", label: "Téléphone", type: "tel", required: false, placeholder: "Ex: +235 66 00 00 00"},
            {name: "email", label: "Email", type: "email", required: false, placeholder: "Ex: email@example.com"},
            {name: "nom_pere", label: "Nom du père", type: "text", required: true, placeholder: "Ex: MAHAMAT"},
            {name: "prenoms_pere", label: "Prénoms du père", type: "text", required: true, placeholder: "Ex: Adam"},
            {name: "nationalite_pere", label: "Nationalité du père", type: "text", required: true, placeholder: "Ex: Tchadienne"},
            {name: "nom_mere", label: "Nom de la mère", type: "text", required: true, placeholder: "Ex: ABDOULAYE"},
            {name: "prenoms_mere", label: "Prénoms de la mère", type: "text", required: true, placeholder: "Ex: Fatimé"},
            {name: "nationalite_mere", label: "Nationalité de la mère", type: "text", required: true, placeholder: "Ex: Tchadienne"},
            {name: "reference_attestation", label: "Référence", type: "text", required: true, placeholder: "Ex: N°321/2024"},
            {name: "date_delivrance", label: "Date de délivrance", type: "date", required: true},
            {name: "motif", label: "Motif", type: "text", required: true, placeholder: "Ex: Demande de passeport"},
            {name: "autorite_delivrante", label: "Autorité délivrante", type: "text", required: true, placeholder: "Ex: Préfecture de N'Djaména"},
            {name: "numero_carte", label: "Numéro carte d'identité", type: "text", required: false, placeholder: "Ex: TD123456789"}
        ]
    },
    residence: {
        title: "Attestation de Résidence",
        fields: [
            {name: "nom_resident", label: "Nom", type: "text", required: true, placeholder: "Ex: MAHAMAT"},
            {name: "prenoms_resident", label: "Prénoms", type: "text", required: true, placeholder: "Ex: Saleh Ahmat"},
            {name: "date_naissance", label: "Date de naissance", type: "date", required: true},
            {name: "lieu_naissance", label: "Lieu de naissance", type: "text", required: true, placeholder: "Ex: N'Djaména"},
            {name: "nationalite", label: "Nationalité", type: "text", required: true, placeholder: "Ex: Tchadienne"},
            {name: "profession", label: "Profession", type: "text", required: true, placeholder: "Ex: Commerçant"},
            {name: "adresse_complete", label: "Adresse complète", type: "text", required: true, placeholder: "Ex: Rue 123, Quartier Diguel, N'Djaména"},
            {name: "quartier", label: "Quartier", type: "text", required: true, placeholder: "Ex: Diguel"},
            {name: "arrondissement", label: "Arrondissement", type: "text", required: true, placeholder: "Ex: 1er Arrondissement"},
            {name: "date_arrivee", label: "Date d'arrivée dans le quartier", type: "date", required: true},
            {name: "type_habitation", label: "Type d'habitation", type: "select", required: true, options: ["Propriétaire", "Locataire", "Hébergé"]},
            {name: "telephone", label: "Téléphone", type: "tel", required: false, placeholder: "Ex: +235 66 00 00 00"},
            {name: "reference_attestation", label: "Référence", type: "text", required: true, placeholder: "Ex: N°654/2024"},
            {name: "date_delivrance", label: "Date de délivrance", type: "date", required: true},
            {name: "autorite_delivrante", label: "Autorité délivrante", type: "text", required: true, placeholder: "Ex: Mairie du 1er Arrondissement"},
            {name: "nom_temoin1", label: "Nom du témoin 1", type: "text", required: true, placeholder: "Ex: ALI"},
            {name: "prenoms_temoin1", label: "Prénoms du témoin 1", type: "text", required: true, placeholder: "Ex: Mahamat"},
            {name: "nom_temoin2", label: "Nom du témoin 2", type: "text", required: true, placeholder: "Ex: DICKO"},
            {name: "prenoms_temoin2", label: "Prénoms du témoin 2", type: "text", required: true, placeholder: "Ex: Amina"}
        ]
    },
    passeport: {
        title: "Demande de Passeport",
        fields: [
            {name: "nom_demandeur", label: "Nom", type: "text", required: true, placeholder: "Ex: MAHAMAT"},
            {name: "prenoms_demandeur", label: "Prénoms", type: "text", required: true, placeholder: "Ex: Saleh Ahmat"},
            {name: "date_naissance", label: "Date de naissance", type: "date", required: true},
            {name: "lieu_naissance", label: "Lieu de naissance", type: "text", required: true, placeholder: "Ex: N'Djaména"},
            {name: "nationalite", label: "Nationalité", type: "text", required: true, placeholder: "Ex: Tchadienne"},
            {name: "profession", label: "Profession", type: "text", required: true, placeholder: "Ex: Fonctionnaire"},
            {name: "domicile", label: "Domicile", type: "text", required: true, placeholder: "Ex: Quartier Diguel"},
            {name: "telephone", label: "Téléphone", type: "tel", required: true, placeholder: "Ex: +235 66 00 00 00"},
            {name: "email", label: "Email", type: "email", required: false, placeholder: "Ex: email@example.com"},
            {name: "type_passeport", label: "Type de passeport", type: "select", required: true, options: ["Ordinaire", "Diplomatique", "Service"]},
            {name: "validite", label: "Validité souhaitée", type: "select", required: true, options: ["5 ans", "10 ans"]},
            {name: "motif_voyage", label: "Motif du voyage", type: "text", required: true, placeholder: "Ex: Tourisme, Affaires, Études"},
            {name: "destination_pays", label: "Pays de destination", type: "text", required: true, placeholder: "Ex: France, USA, Chine"},
            {name: "numero_carte_identite", label: "Numéro carte d'identité", type: "text", required: true, placeholder: "Ex: TD123456789"},
            {name: "date_delivrance_carte", label: "Date de délivrance carte", type: "date", required: true},
            {name: "lieu_delivrance_carte", label: "Lieu de délivrance carte", type: "text", required: true, placeholder: "Ex: N'Djaména"},
            {name: "reference_demande", label: "Référence de la demande", type: "text", required: true, placeholder: "Ex: N°987/2024"},
            {name: "date_demande", label: "Date de la demande", type: "date", required: true},
            {name: "bureau_delivrance", label: "Bureau de délivrance", type: "text", required: true, placeholder: "Ex: Direction Générale de la Police"}
        ]
    }
};

function showForm(type) {
    const form = forms[type];
    if (!form) return;
    
    document.getElementById('modal-title').textContent = form.title;
    const fieldsContainer = document.getElementById('form-fields');
    fieldsContainer.innerHTML = '';
    
    // Ajouter champ caché pour le type de document
    const hiddenInput = document.createElement('input');
    hiddenInput.type = 'hidden';
    hiddenInput.name = 'document_type';
    hiddenInput.value = type;
    fieldsContainer.appendChild(hiddenInput);
    
    form.fields.forEach(field => {
        const fieldDiv = document.createElement('div');
        fieldDiv.className = 'mb-4';
        
        let fieldHTML = `
            <label class="block text-gray-700 font-semibold mb-2">${field.label}${field.required ? ' *' : ''}</label>
        `;
        
        if (field.type === 'select') {
            fieldHTML += `
                <select name="${field.name}" ${field.required ? 'required' : ''} 
                        class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500">
                    <option value="">Sélectionnez...</option>
                    ${field.options.map(option => `<option value="${option}">${option}</option>`).join('')}
                </select>
            `;
        } else {
            fieldHTML += `
                <input type="${field.type}" name="${field.name}" ${field.required ? 'required' : ''} 
                       placeholder="${field.placeholder || ''}"
                       class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500">
            `;
        }
        
        fieldDiv.innerHTML = fieldHTML;
        fieldsContainer.appendChild(fieldDiv);
    });
    
    // Afficher le modal
    document.getElementById('documentModal').classList.remove('hidden');
}

function hideModal() {
    document.getElementById('documentModal').classList.add('hidden');
}

document.getElementById('document-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Afficher un message de chargement
    const submitBtn = document.querySelector('button[type="submit"]');
    const originalText = submitBtn.textContent;
    submitBtn.textContent = 'Génération en cours...';
    submitBtn.disabled = true;
    
    // Soumettre le formulaire
    this.submit();
});
</script>
@endsection
