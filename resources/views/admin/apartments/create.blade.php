@extends('layouts.admin')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Ajouter un Nouvel Appartement</h2>
    <a href="/admin/apartments" class="btn btn-outline-secondary rounded-pill px-4"><i class="fas fa-arrow-left me-2"></i>Retour</a>
</div>

<div class="card shadow-sm border-0 rounded-4 animate-fade">
    <div class="card-body p-4 p-md-5">
        <form action="/admin/apartments" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label small fw-bold text-uppercase">Titre du Bien</label>
                    <input type="text" name="title" class="form-control rounded-3 py-2" placeholder="Ex: Penthouse de Luxe avec Vue" required>
                </div>
                
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-uppercase">Prix</label>
                    <input type="number" step="0.01" name="price" class="form-control rounded-3 py-2" placeholder="0.00" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label small fw-bold text-uppercase">Unité de Prix</label>
                    <select name="price_unit" class="form-control rounded-3 py-2">
                        <option value="heure">par Heure</option>
                        <option value="nuit" selected>par Nuit</option>
                        <option value="jour">par Jour</option>
                        <option value="mois">par Mois</option>
                        <option value="année">par Année</option>
                    </select>
                </div>

                <div class="col-md-12">
                    <label class="form-label small fw-bold text-uppercase">Description Détaillée</label>
                    <textarea name="description" class="form-control rounded-3" rows="5" placeholder="Décrivez les atouts de votre bien..." required></textarea>
                </div>

                <div class="col-md-12">
                    <label class="form-label small fw-bold text-uppercase">Adresse Complète</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0"><i class="fas fa-map-marker-alt text-danger"></i></span>
                        <input type="text" name="address" class="form-control rounded-3 py-2 border-0 bg-light" placeholder="Ex: 15 Av. des Champs-Élysées, Paris" required>
                    </div>
                </div>

                <div class="col-md-3">
                    <label class="form-label small fw-bold text-uppercase">Chambres</label>
                    <input type="number" name="rooms" class="form-control rounded-3" value="1" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-uppercase">Salles de bain</label>
                    <input type="number" name="bathrooms" class="form-control rounded-3" value="1" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-uppercase">Étoiles (Type)</label>
                    <input type="number" name="stars" class="form-control rounded-3" min="1" max="5" value="3" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-uppercase">Statut Inicial</label>
                    <select name="status" class="form-control rounded-3">
                        <option value="Libre">Libre</option>
                        <option value="Occupé">Occupé</option>
                        <option value="Entretien">Entretien</option>
                    </select>
                </div>

                <!-- Équipements Section -->
                <div class="col-md-12 mt-4">
                    <h6 class="fw-bold small text-uppercase mb-3">Équipements Disponibles</h6>
                    <div class="row g-3 bg-light p-3 rounded-4">
                        <div class="col-6 col-md-3">
                            <div class="form-check form-switch py-2">
                                <input class="form-check-input" type="checkbox" name="has_wifi" id="has_wifi" checked>
                                <label class="form-check-label fw-bold" for="has_wifi"><i class="fas fa-wifi me-2"></i>Wi-Fi</label>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="form-check form-switch py-2">
                                <input class="form-check-input" type="checkbox" name="has_ac" id="has_ac">
                                <label class="form-check-label fw-bold" for="has_ac"><i class="fas fa-snowflake me-2"></i>Air Cond.</label>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="form-check form-switch py-2">
                                <input class="form-check-input" type="checkbox" name="has_parking" id="has_parking">
                                <label class="form-check-label fw-bold" for="has_parking"><i class="fas fa-parking me-2"></i>Parking</label>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="form-check form-switch py-2">
                                <input class="form-check-input" type="checkbox" name="has_tv" id="has_tv">
                                <label class="form-check-label fw-bold" for="has_tv"><i class="fas fa-tv me-2"></i>Smart TV</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-bold text-uppercase text-primary"><i class="fas fa-images me-2"></i>Photos (Sélection multiple)</label>
                    <div class="bg-light p-3 rounded-4 border-2 border-dashed text-center">
                         <input type="file" name="images[]" class="form-control" multiple accept="image/*">
                         <p class="small text-muted mt-2 mb-0">Vous pouvez sélectionner plusieurs photos à la fois.</p>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-bold text-uppercase text-info"><i class="fas fa-video me-2"></i>Vidéo de Présentation</label>
                    <div class="bg-light p-3 rounded-4 border-2 border-dashed text-center">
                        <input type="file" name="video" class="form-control" accept="video/mp4,video/quicktime">
                         <p class="small text-muted mt-2 mb-0">Format MP4 recommandé (Max 20Mo).</p>
                    </div>
                </div>
            </div>

            <div class="mt-5">
                <button class="btn btn-primary btn-lg rounded-pill px-5 shadow-sm" type="submit">Publier l'Appartement</button>
            </div>
        </form>
    </div>
</div>
@endsection
