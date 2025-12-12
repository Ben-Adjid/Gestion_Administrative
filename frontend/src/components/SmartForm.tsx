import React, { useState, useEffect } from 'react';
import { DocumentIcon, CheckCircleIcon, ExclamationTriangleIcon, SparklesIcon } from '@heroicons/react/24/outline';
import axios from 'axios';

interface SmartFormProps {
  dossierType: string;
  onSubmit: (data: any) => void;
}

export default function SmartForm({ dossierType, onSubmit }: SmartFormProps) {
  const [formData, setFormData] = useState({});
  const [suggestions, setSuggestions] = useState([]);
  const [isAnalyzing, setIsAnalyzing] = useState(false);
  const [validationErrors, setValidationErrors] = useState({});
  const [progress, setProgress] = useState(0);

  const formFields = {
    naissance: [
      { name: 'nom_enfant', label: "Nom de l'enfant", type: 'text', required: true, placeholder: 'Ex: ASSIDICK' },
      { name: 'prenoms_enfant', label: "Prénoms de l'enfant", type: 'text', required: true, placeholder: 'Ex: Aboubakar Mahamat' },
      { name: 'date_naissance', label: 'Date de naissance', type: 'date', required: true },
      { name: 'heure_naissance', label: 'Heure de naissance', type: 'time', required: false },
      { name: 'lieu_naissance', label: 'Lieu de naissance', type: 'text', required: true, placeholder: 'Ex: Hôpital Général' },
      { name: 'nom_pere', label: 'Nom du père', type: 'text', required: true, placeholder: 'Ex: ADJID' },
      { name: 'prenoms_pere', label: 'Prénoms du père', type: 'text', required: true, placeholder: 'Ex: Mahamat Bachir' },
      { name: 'profession_pere', label: 'Profession du père', type: 'text', required: true, placeholder: 'Ex: Fonctionnaire' },
      { name: 'nom_mere', label: 'Nom de la mère', type: 'text', required: true, placeholder: 'Ex: ABDOU' },
      { name: 'prenoms_mere', label: 'Prénoms de la mère', type: 'text', required: true, placeholder: 'Ex: Achta Oumar' },
      { name: 'profession_mere', label: 'Profession de la mère', type: 'text', required: true, placeholder: 'Ex: Commerçante' },
    ],
    mariage: [
      { name: 'nom_epoux', label: "Nom de l'époux", type: 'text', required: true, placeholder: 'Ex: MAHAMAT' },
      { name: 'prenoms_epoux', label: 'Prénoms de l\'époux', type: 'text', required: true, placeholder: 'Ex: Ahmed Idriss' },
      { name: 'date_naissance_epoux', label: 'Date de naissance époux', type: 'date', required: true },
      { name: 'profession_epoux', label: 'Profession époux', type: 'text', required: true, placeholder: 'Ex: Enseignant' },
      { name: 'nom_epouse', label: 'Nom de l\'épouse', type: 'text', required: true, placeholder: 'Ex: ABDOULAYE' },
      { name: 'prenoms_epouse', label: 'Prénoms de l\'épouse', type: 'text', required: true, placeholder: 'Ex: Fatimé Ali' },
      { name: 'date_naissance_epouse', label: 'Date de naissance épouse', type: 'date', required: true },
      { name: 'profession_epouse', label: 'Profession épouse', type: 'text', required: true, placeholder: 'Ex: Infirmière' },
      { name: 'date_mariage', label: 'Date du mariage', type: 'date', required: true },
      { name: 'lieu_mariage', label: 'Lieu du mariage', type: 'text', required: true, placeholder: 'Ex: Mairie de N\'Djaména' },
    ],
    deces: [
      { name: 'nom_defunt', label: 'Nom du défunt', type: 'text', required: true, placeholder: 'Ex: MAHAMAT' },
      { name: 'prenoms_defunt', label: 'Prénoms du défunt', type: 'text', required: true, placeholder: 'Ex: Saleh Ahmat' },
      { name: 'date_naissance_defunt', label: 'Date de naissance du défunt', type: ' epoque', required: true },
      { name: 'age_defunt', label: 'Âge du défunt', type: 'number', required: true, placeholder: 'Ex: 65' },
      { name: 'date_deces', label: 'Date du décès', type: 'date', required: true },
      { name: 'lieu_deces', label: 'Lieu du décès', type: 'text', required: true, placeholder: 'Ex: Hôpital Général' },
      { name: 'cause_deces', label: 'Cause du décès', type: 'text', required: true, placeholder: 'Ex: Arrêt cardiaque' },
      { name: 'nom_declarant', label: 'Nom du déclarant', type: 'text', required: true, placeholder: 'Ex: MAHAMAT Ali' },
    ]
  };

  const currentFields = formFields[dossierType] || [];

  useEffect(() => {
    calculateProgress();
  }, [formData]);

  const calculateProgress = () => {
    const filledFields = currentFields.filter(field => 
      formData[field.name] && formData[field.name].trim() !== ''
    ).length;
    const totalFields = currentFields.filter(field => field.required).length;
    const progressPercentage = totalFields > 0 ? Math.round((filledFields / totalFields) * 100) : 0;
    setProgress(progressPercentage);
  };

  const handleInputChange = (name: string, value: string) => {
    setFormData(prev => ({ ...prev, [name]: value }));
    
    // Validation en temps réel
    const field = currentFields.find(f => f.name === name);
    if (field?.required && !value.trim()) {
      setValidationErrors(prev => ({ ...prev, [name]: 'Ce champ est obligatoire' }));
    } else {
      setValidationErrors(prev => {
        const newErrors = { ...prev };
        delete newErrors[name];
        return newErrors;
      });
    }

    // Suggestions intelligentes
    if (value.length > 2) {
      generateSuggestions(name, value);
    }
  };

  const generateSuggestions = async (fieldName: string, value: string) => {
    setIsAnalyzing(true);
    try {
      // Simuler une API d'autocomplétion
      await new Promise(resolve => setTimeout(resolve, 500));
      
      const mockSuggestions = {
        nom_enfant: ['ASSIDICK', 'MAHAMAT', 'ADJID', 'ABDOULAYE'],
        nom_pere: ['MAHAMAT', 'ADJID', 'HASSAN', 'IBRAHIM'],
        nom_mere: ['ABDOU', 'ACHTA', 'FATIME', 'KHADIDJA'],
        profession_pere: ['Fonctionnaire', 'Enseignant', 'Commerçant', 'Agriculteur'],
        profession_mere: ['Commerçante', 'Enseignante', 'Fonctionnaire', 'Ménagère'],
        lieu_naissance: ['Hôpital Général de N\'Djaména', 'Centre de Santé de Moundou', 'Maternité de Sarh'],
      };

      const suggestions = mockSuggestions[fieldName] || [];
      const filtered = suggestions.filter(s => s.toLowerCase().includes(value.toLowerCase()));
      setSuggestions(filtered.slice(0, 3));
    } catch (error) {
      console.error('Error generating suggestions:', error);
    } finally {
      setIsAnalyzing(false);
    }
  };

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    
    // Validation finale
    const errors: any = {};
    currentFields.forEach(field => {
      if (field.required && (!formData[field.name] || formData[field.name].trim() === '')) {
        errors[field.name] = 'Ce champ est obligatoire';
      }
    });

    if (Object.keys(errors).length > 0) {
      setValidationErrors(errors);
      return;
    }

    onSubmit(formData);
  };

  const renderField = (field: any) => {
    const value = formData[field.name] || '';
    const hasError = validationErrors[field.name];
    const showSuggestions = suggestions.length > 0 && isAnalyzing === false;

    return (
      <div key={field.name} className="space-y-2">
        <label className="block text-sm font-medium text-gray-700">
          {field.label}
          {field.required && <span className="text-red-500 ml-1">*</span>}
        </label>
        
        <div className="relative">
          <input
            type={field.type}
            value={value}
            onChange={(e) => handleInputChange(field.name, e.target.value)}
            placeholder={field.placeholder}
            className={`w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 transition-all ${
              hasError 
                ? 'border-red-500 focus:ring-red-500 bg-red-50' 
                : 'border-gray-300 focus:ring-blue-500 focus:border-blue-500'
            }`}
          />
          
          {isAnalyzing && (
            <div className="absolute right-3 top-3">
              <SparklesIcon className="h-5 w-5 text-blue-500 animate-pulse" />
            </div>
          )}
        </div>

        {hasError && (
          <div className="flex items-center text-red-500 text-sm">
            <ExclamationTriangleIcon className="h-4 w-4 mr-1" />
            {hasError}
          </div>
        )}

        {showSuggestions && (
          <div className="absolute z-10 w-full bg-white border border-gray-200 rounded-lg shadow-lg mt-1">
            {suggestions.map((suggestion, index) => (
              <button
                key={index}
                type="button"
                onClick={() => {
                  handleInputChange(field.name, suggestion);
                  setSuggestions([]);
                }}
                className="w-full text-left px-4 py-2 hover:bg-gray-100 transition-colors"
              >
                {suggestion}
              </button>
            ))}
          </div>
        )}
      </div>
    );
  };

  return (
    <div className="bg-white rounded-xl shadow-lg p-6">
      <div className="flex items-center justify-between mb-6">
        <h2 className="text-2xl font-bold text-gray-800 flex items-center">
          <DocumentIcon className="h-6 w-6 mr-2 text-blue-600" />
          Formulaire Intelligent {dossierType}
        </h2>
        
        <div className="flex items-center space-x-2">
          <div className="text-sm text-gray-600">Progression</div>
          <div className="w-32 bg-gray-200 rounded-full h-2">
            <div 
              className="bg-blue-600 h-2 rounded-full transition-all duration-300"
              style={{ width: `${progress}%` }}
            />
          </div>
          <div className="text-sm font-medium text-blue-600">{progress}%</div>
        </div>
      </div>

      <form onSubmit={handleSubmit} className="space-y-6">
        <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
          {currentFields.map(field => renderField(field))}
        </div>

        <div className="flex items-center justify-between pt-6 border-t">
          <div className="flex items-center text-sm text-gray-500">
            <CheckCircleIcon className="h-4 w-4 mr-1 text-green-500" />
            {currentFields.filter(f => formData[f.name]).length} / {currentFields.length} champs complétés
          </div>
          
          <button
            type="submit"
            disabled={progress < 100}
            className="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 disabled:bg-gray-400 disabled:cursor-not-allowed transition-colors flex items-center"
          >
            <DocumentIcon className="h-5 w-5 mr-2" />
            Soumettre le dossier
          </button>
        </div>
      </form>
    </div>
  );
}
