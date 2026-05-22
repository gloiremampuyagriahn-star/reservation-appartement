@extends('layouts.admin')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Gestion des Appartements</h2>
    <div class="d-flex align-items-center">
        <form action="/admin/apartments" method="GET" class="d-flex me-3" style="width: 300px;">
            <input type="text" name="search" class="form-control me-2" placeholder="Rechercher..." value="{{ request('search') }}">
            <button type="submit" class="btn btn-outline-primary btn-sm">Filtrer</button>
        </form>
        <a href="/admin/apartments/create" class="btn btn-primary">Ajouter un appartement</a>
    </div>
</div>

<div class="table-responsive bg-white rounded-4 shadow-sm border overflow-hidden">
    <table class="table table-hover align-middle mb-0">
        <thead class="bg-dark text-white">
            <tr>
                <th class="ps-4">ID</th>
                <th><i class="fas fa-image me-2"></i>Aperçu</th>
                <th><i class="fas fa-tag me-2"></i>Titre</th>
                <th><i class="fas fa-euro-sign me-2"></i>Prix</th>
                <th class="text-center">Statut</th>
                <th class="text-center px-4">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($apartments as $apartment)
            <tr>
                <td class="ps-4 fw-bold">#{{ $apartment->id }}</td>
                <td>
                    @if($apartment->images->count() > 0)
                        <img src="{{ asset('uploads/apartments/' . $apartment->images->first()->image) }}" class="rounded shadow-sm" style="width: 70px; height: 45px; object-fit: cover;">
                    @else
                        <div class="rounded bg-light d-flex align-items-center justify-content-center border" style="width: 70px; height: 45px;">
                            <i class="fas fa-image text-muted opacity-50"></i>
                        </div>
                    @endif
                </td>
                <td>
                    <span class="fw-bold d-block">{{ $apartment->title }}</span>
                    <small class="text-muted"><i class="fas fa-map-marker-alt me-1 text-danger"></i> {{ $apartment->address }}</small>
                </td>
                <td><span class="text-primary fw-bold">{{ $apartment->price }} €</span> <small class="text-muted">/nuit</small></td>
                <td class="text-center">
                    <span class="badge rounded-pill bg-{{ $apartment->status == 'Libre' ? 'success' : 'warning' }} px-3 py-2">
                        {{ $apartment->status }}
                    </span>
                </td>
                <td class="text-center pe-4">
                    <div class="btn-group shadow-sm rounded-pill overflow-hidden">
                        <a href="/admin/apartments/{{ $apartment->id }}/edit" class="btn btn-sm btn-white border-0 px-3" title="Modifier">
                            <i class="fas fa-edit text-primary"></i>
                        </a>
                        <form action="/admin/apartments/{{ $apartment->id }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-white border-0 px-3" onclick="return confirm('Supprimer cet appartement ?')" title="Supprimer">
                                <i class="fas fa-trash text-danger"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center py-5">
                    <div class="py-5">
                        <i class="fas fa-box-open fs-1 text-muted mb-3 d-block"></i>
                        <h4 class="text-muted">Aucun appartement trouvé</h4>
                        <p class="text-muted mb-0">Commencez par ajouter un bien immobilier à votre catalogue.</p>
                        <a href="/admin/apartments/create" class="btn btn-primary mt-3 rounded-pill px-4">
                            <i class="fas fa-plus me-2"></i>Ajouter maintenant
                        </a>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
