@extends('admin.layouts.app')

@section('title', 'Modifier le Dossier')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Modifier le Dossier</h3>
                    <a href="{{ route('admin.dossiers') }}" class="btn btn-secondary float-right">
                        <i class="fas fa-arrow-left"></i> Retour
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.dossiers.update', $dossier->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="reference_number">Numéro de Référence</label>
                                    <input type="text" class="form-control @error('reference_number') is-invalid @enderror" 
                                           id="reference_number" name="reference_number" value="{{ old('reference_number', $dossier->reference_number) }}" required>
                                    @error('reference_number')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="type">Type de Dossier</label>
                                    <select class="form-control @error('type') is-invalid @enderror" id="type" name="type" required>
                                        <option value="">Sélectionner un type</option>
                                        <option value="naissance" {{ old('type', $dossier->type) == 'naissance' ? 'selected' : '' }}>Naissance</option>
                                        <option value="deces" {{ old('type', $dossier->type) == 'deces' ? 'selected' : '' }}>Décès</option>
                                        <option value="mariage" {{ old('type', $dossier->type) == 'mariage' ? 'selected' : '' }}>Mariage</option>
                                        <option value="autre" {{ old('type', $dossier->type) == 'autre' ? 'selected' : '' }}>Autre</option>
                                    </select>
                                    @error('type')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="date_evenement">Date de l'Événement</label>
                                    <input type="date" class="form-control @error('date_evenement') is-invalid @enderror" 
                                           id="date_evenement" name="date_evenement" value="{{ old('date_evenement', $dossier->date_evenement) }}">
                                    @error('date_evenement')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="lieu_evenement">Lieu de l'Événement</label>
                                    <input type="text" class="form-control @error('lieu_evenement') is-invalid @enderror" 
                                           id="lieu_evenement" name="lieu_evenement" value="{{ old('lieu_evenement', $dossier->lieu_evenement) }}">
                                    @error('lieu_evenement')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status">Statut</label>
                                    <select class="form-control @error('status') is-invalid @enderror" id="status" name="status" required>
                                        <option value="">Sélectionner un statut</option>
                                        <option value="en_attente" {{ old('status', $dossier->status) == 'en_attente' ? 'selected' : '' }}>En Attente</option>
                                        <option value="en_cours" {{ old('status', $dossier->status) == 'en_cours' ? 'selected' : '' }}>En Cours</option>
                                        <option value="approuve" {{ old('status', $dossier->status) == 'approuve' ? 'selected' : '' }}>Approuvé</option>
                                        <option value="rejete" {{ old('status', $dossier->status) == 'rejete' ? 'selected' : '' }}>Rejeté</option>
                                    </select>
                                    @error('status')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="4">{{ old('description', $dossier->description) }}</textarea>
                            @error('description')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Mettre à Jour
                            </button>
                            <a href="{{ route('admin.dossiers') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Annuler
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection