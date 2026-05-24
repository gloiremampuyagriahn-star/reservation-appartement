@extends('layouts.admin')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Modifier : {{ $apartment->title }}</h2>
    <a href="/admin/apartments" class="btn btn-outline-secondary rounded-pill px-4"><i class="fas fa-arrow-left me-2"></i>Retour</a>
</div>

<div class="card shadow-sm border-0 rounded-4 animate-fade">
    <div class="card-body p-4 p-md-5">
        <form action="/admin/apartments/{{ $apartment->id }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label small fw-bold text-uppercase">Titre du Bien</label>
                    <input type="text" name="title" class="form-control rounded-3 py-2" value="{{ $apartment->title }}" required>
                </div>
                
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-uppercase">Prix</label>
                    <input type="number" step="0.01" name="price" class="form-control rounded-3 py-2" value="{{ $apartment->price }}" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label small fw-bold text-uppercase">Unité de Prix</label>
                    <select name="price_unit" class="form-control rounded-3 py-2">
                        <option value="heure" {{ $apartment->price_unit == 'heure' ? 'selected' : '' }}>par Heure</option>
                        <option value="nuit" {{ $apartment->price_unit == 'nuit' ? 'selected' : '' }}>par Nuit</option>
                        <option value="jour" {{ $apartment->price_unit == 'jour' ? 'selected' : '' }}>par Jour</option>
                        <option value="mois" {{ $apartment->price_unit == 'mois' ? 'selected' : '' }}>par Mois</option>
                        <option value="année" {{ $apartment->price_unit == 'année' ? 'selected' : '' }}>par Année</option>
                    </select>
                </div>

                <div class="col-md-12">
                    <label class="form-label small fw-bold text-uppercase">Description Détaillée</label>
                    <textarea name="description" class="form-control rounded-3" rows="5" required>{{ $apartment->description }}</textarea>
                </div>

                <div class="col-md-12">
                    <label class="form-label small fw-bold text-uppercase">Adresse Complète</label>
                    <input type="text" name="address" class="form-control rounded-3 py-2 border-0 bg-light" value="{{ $apartment->address }}" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label small fw-bold text-uppercase">Chambres</label>
                    <input type="number" name="rooms" class="form-control rounded-3" value="{{ $apartment->rooms }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-uppercase">Salles de bain</label>
                    <input type="number" name="bathrooms" class="form-control rounded-3" value="{{ $apartment->bathrooms }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-uppercase">Étoiles</label>
                    <input type="number" name="stars" class="form-control rounded-3" min="1" max="5" value="{{ $apartment->stars }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-uppercase">Statut Actuel</label>
                    <select name="status" class="form-control rounded-3">
                        <option value="Libre" {{ $apartment->status == 'Libre' ? 'selected' : '' }}>Libre</option>
                        <option value="Occupé" {{ $apartment->status == 'Occupé' ? 'selected' : '' }}>Occupé</option>
                        <option value="Entretien" {{ $apartment->status == 'Entretien' ? 'selected' : '' }}>Entretien</option>
                    </select>
                </div>

                <!-- Équipements Section -->
                <div class="col-md-12 mt-4">
                    <h6 class="fw-bold small text-uppercase mb-3">Équipements Disponibles</h6>
                    <div class="row g-3 bg-light p-3 rounded-4">
                        <div class="col-6 col-md-3">
                            <div class="form-check form-switch py-2">
                                <input class="form-check-input" type="checkbox" name="has_wifi" id="has_wifi" {{ $apartment->has_wifi ? 'checked' : '' }}>
                                <label class="form-check-label fw-bold" for="has_wifi"><i class="fas fa-wifi me-2"></i>Wi-Fi</label>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="form-check form-switch py-2">
                                <input class="form-check-input" type="checkbox" name="has_ac" id="has_ac" {{ $apartment->has_ac ? 'checked' : '' }}>
                                <label class="form-check-label fw-bold" for="has_ac"><i class="fas fa-snowflake me-2"></i>Air Cond.</label>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="form-check form-switch py-2">
                                <input class="form-check-input" type="checkbox" name="has_parking" id="has_parking" {{ $apartment->has_parking ? 'checked' : '' }}>
                                <label class="form-check-label fw-bold" for="has_parking"><i class="fas fa-parking me-2"></i>Parking</label>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="form-check form-switch py-2">
                                <input class="form-check-input" type="checkbox" name="has_tv" id="has_tv" {{ $apartment->has_tv ? 'checked' : '' }}>
                                <label class="form-check-label fw-bold" for="has_tv"><i class="fas fa-tv me-2"></i>Smart TV</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-12">
                    <label class="form-label small fw-bold text-uppercase text-primary"><i class="fas fa-plus-circle me-2"></i>Ajouter de nouvelles Photos</label>
                    <div class="bg-light p-4 rounded-4 border-2 border-dashed text-center">
                         <input type="file" name="images[]" class="form-control" multiple accept="image/*">
                         <p class="small text-muted mt-2 mb-0">Les nouvelles photos s'ajouteront à la galerie existante.</p>
                    </div>
                </div>
                
                <div class="col-md-12 mt-3">
                    <h6 class="fw-bold small text-uppercase mb-3">Photos actuelles :</h6>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($apartment->images as $image)
                            <div class="position-relative">
                                <img src="{{ asset('uploads/apartments/'.$image->image) }}" class="rounded-3" style="width: 100px; height: 75px; object-fit: cover;">
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="mt-5">
                <button class="btn btn-primary btn-lg rounded-pill px-5 shadow-sm" type="submit">Actualiser les données</button>
            </div>
        </form>
    </div>
</div>
@endsection
