@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="col-md-9">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold m-0"><i class="fas fa-tools me-2 text-primary"></i>Paramètres</h2>
            <div class="badge bg-primary px-3 py-2 rounded-pill shadow-sm">Config v2.1</div>
        </div>
        
        <!-- Display Errors -->
        @if($errors->any())
            <div class="alert alert-danger border-0 shadow-sm animate-fade mb-4">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Card 1: Main Site Settings -->
        <div class="card shadow border-0 rounded-4 mb-4">
            <div class="card-body p-4 p-md-5">
                <h5 class="fw-bold mb-4 text-primary border-bottom pb-2 font-serif text-uppercase small">Configuration Générale</h5>
                <form action="/admin/settings" method="POST">
                    @csrf
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">NOM DU SITE</label>
                            <input type="text" name="site_name" class="form-control rounded-pill px-3" value="{{ \App\Models\Setting::get('site_name', 'andros') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">EMAIL SUPPORT</label>
                            <input type="email" name="site_email" class="form-control rounded-pill px-3" value="{{ \App\Models\Setting::get('site_email', 'hello@andros.com') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">TÉLÉPHONE</label>
                            <input type="text" name="site_phone" class="form-control rounded-pill px-3" value="{{ \App\Models\Setting::get('site_phone', '+33 1 23 45 67 89') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">ADRESSE DU SIÈGE</label>
                            <input type="text" name="site_address" class="form-control rounded-pill px-3" value="{{ \App\Models\Setting::get('site_address', '15 Avenue des Champs-Élysées, Paris, France') }}">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label small fw-bold">LOCATION GOOGLE MAPS (URL)</label>
                            <textarea name="contact_map_url" class="form-control rounded-3" rows="2">{{ \App\Models\Setting::get('contact_map_url') }}</textarea>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary rounded-pill px-5 mt-4 fw-bold shadow">Enregistrer tout</button>
                </form>
            </div>
        </div>

        <!-- Card 2: Testimonials Management -->
        <div class="card shadow border-0 rounded-4 mb-4">
            <div class="card-body p-4 p-md-5">
                <h5 class="fw-bold mb-4 text-warning border-bottom pb-2 text-uppercase small">Gestion des Témoignages</h5>
                
                <!-- Quick Add Form -->
                <div class="p-4 bg-light rounded-4 mb-5">
                    <h6 class="fw-bold mb-3"><i class="fas fa-plus-circle me-1"></i>Ajouter un nouveau témoignage</h6>
                    <form action="/admin/testimonials" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="small fw-bold">Nom du Client</label>
                                <input type="text" name="name" class="form-control form-control-sm" required>
                            </div>
                            <div class="col-md-4">
                                <label class="small fw-bold">Rôle / Ville</label>
                                <input type="text" name="role" class="form-control form-control-sm" placeholder="Ex: Voyageur">
                            </div>
                            <div class="col-md-4">
                                <label class="small fw-bold">Note (1-5)</label>
                                <select name="stars" class="form-select form-select-sm">
                                    <option value="5">5 Étoiles</option>
                                    <option value="4">4 Étoiles</option>
                                    <option value="3">3 Étoiles</option>
                                    <option value="2">2 Étoiles</option>
                                    <option value="1">1 Étoile</option>
                                </select>
                            </div>
                            <div class="col-md-12">
                                <label class="small fw-bold">Commentaire</label>
                                <textarea name="content" class="form-control form-control-sm" rows="2" required></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="small fw-bold">Photo du profil (Optionnel)</label>
                                <input type="file" name="photo" class="form-control form-control-sm">
                            </div>
                            <div class="col-md-6 d-flex align-items-end">
                                <button type="submit" class="btn btn-warning btn-sm w-100 rounded-pill fw-bold text-dark px-4 shadow-sm">Créer le témoignage</button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr class="small text-muted">
                                <th>CLIENT</th>
                                <th>COMMENTAIRE</th>
                                <th>NOTE</th>
                                <th class="text-end">ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $t_list = \App\Models\Testimonial::orderBy('created_at', 'desc')->get(); @endphp
                            @foreach($t_list as $t)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if($t->photo)
                                            <img src="{{ asset('uploads/testimonials/'.$t->photo) }}" class="rounded-circle me-2 border border-2 border-white shadow-sm" style="width: 40px; height: 40px; object-fit: cover;">
                                        @else
                                            <div class="bg-primary rounded-circle me-2 d-flex align-items-center justify-content-center text-white small" style="width: 40px; height: 40px;">{{ substr($t->name, 0, 1) }}</div>
                                        @endif
                                        <div>
                                            <div class="fw-bold small">{{ $t->name }}</div>
                                            <div class="text-muted" style="font-size: 0.7rem;">{{ $t->role }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="small">{{ Str::limit($t->content, 60) }}</td>
                                <td class="text-warning small px-0">
                                    @for($i=0; $i<5; $i++)
                                        <i class="fas fa-star {{ $i < $t->stars ? '' : 'text-muted opacity-25' }}"></i>
                                    @endfor
                                </td>
                                <td class="text-end">
                                    <div class="d-flex gap-2 justify-content-end">
                                        <button class="btn btn-outline-primary btn-sm rounded-circle p-0" style="width: 32px; height: 32px;" data-bs-toggle="modal" data-bs-target="#editModal{{ $t->id }}">
                                            <i class="fas fa-edit small"></i>
                                        </button>
                                        <form action="/admin/testimonials/{{ $t->id }}" method="POST" onsubmit="return confirm('Supprimer ?')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-outline-danger btn-sm rounded-circle p-0" style="width: 32px; height: 32px;"><i class="fas fa-trash small"></i></button>
                                        </form>
                                    </div>

                                    <!-- Testimonial Edit Modal -->
                                    <div class="modal fade" id="editModal{{ $t->id }}" tabindex="-1">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content border-0 rounded-4 shadow-lg">
                                                <div class="modal-header border-0 bg-primary text-white rounded-top-4">
                                                    <h5 class="fw-bold mb-0">Modifier le témoignage</h5>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                </div>
                                                <form action="/admin/testimonials/{{ $t->id }}" method="POST" enctype="multipart/form-data">
                                                    @csrf @method('PUT')
                                                    <div class="modal-body p-4 text-start">
                                                        <div class="row g-3">
                                                            <div class="col-md-6">
                                                                <label class="small fw-bold">Nom</label>
                                                                <input type="text" name="name" class="form-control" value="{{ $t->name }}" required>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label class="small fw-bold">Rôle</label>
                                                                <input type="text" name="role" class="form-control" value="{{ $t->role }}">
                                                            </div>
                                                            <div class="col-md-12">
                                                                <label class="small fw-bold">Commentaire</label>
                                                                <textarea name="content" class="form-control" rows="4" required>{{ $t->content }}</textarea>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label class="small fw-bold">Note</label>
                                                                <select name="stars" class="form-select">
                                                                    @for($i=1; $i<=5; $i++)
                                                                        <option value="{{ $i }}" {{ $t->stars == $i ? 'selected' : '' }}>{{ $i }} Étoiles</option>
                                                                    @endfor
                                                                </select>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label class="small fw-bold">Changer la Photo</label>
                                                                <input type="file" name="photo" class="form-control">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer border-0">
                                                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Fermer</button>
                                                        <button type="submit" class="btn btn-primary rounded-pill px-5 shadow">Enregistrer les changements</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Card 3: Security Section -->
        <div class="card shadow border-0 rounded-4">
            <div class="card-body p-4 p-md-5">
                <h5 class="fw-bold mb-4 text-danger border-bottom pb-2 text-uppercase small">Sécurité et Accès</h5>
                <form action="/admin/settings" method="POST">
                    @csrf
                    <div class="row g-4">
                        <div class="col-md-12">
                            <label class="form-label small fw-bold">ANCIEN MOT DE PASSE</label>
                            <input type="password" name="current_password" class="form-control rounded-pill px-3 shadow-none border-light bg-light">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">NOUVEAU MOT DE PASSE</label>
                            <input type="password" name="new_password" class="form-control rounded-pill px-3 shadow-none border-light bg-light">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">CONFIRMER LE MOT DE PASSE</label>
                            <input type="password" name="new_password_confirmation" class="form-control rounded-pill px-3 shadow-none border-light bg-light">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-danger rounded-pill px-5 mt-4 fw-bold shadow">Mettre à jour mon profil</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
