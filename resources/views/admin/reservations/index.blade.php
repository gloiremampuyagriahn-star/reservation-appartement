@extends('layouts.admin')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Gestion des Réservations</h2>
    <form action="/admin/reservations" method="GET" class="d-flex" style="width: 400px;">
        <input type="text" name="search" class="form-control me-2" placeholder="Rechercher par Nom, Postnom, Sexe..." value="{{ request('search') }}">
        <button type="submit" class="btn btn-primary">Rechercher</button>
    </form>
</div>

<div class="table-responsive bg-white rounded-4 shadow-sm border overflow-hidden">
    <table class="table table-hover align-middle mb-0">
        <thead class="bg-primary text-white">
            <tr>
                <th class="ps-4">ID</th>
                <th><i class="fas fa-id-card me-2"></i>Client</th>
                <th><i class="fas fa-building me-2"></i>Appartement</th>
                <th><i class="fas fa-clock me-2"></i>Période</th>
                <th>Statut</th>
                <th class="text-center px-4">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reservations as $reservation)
            <tr>
                <td class="ps-4 fw-bold">#{{ $reservation->id }}</td>
                <td>
                    <div class="d-flex align-items-center">
                        @if($reservation->client_photo)
                            <img src="{{ asset('uploads/identities/' . $reservation->client_photo) }}" class="rounded-pill me-3 border shadow-sm" style="width: 50px; height: 50px; object-fit: cover;">
                        @else
                            <div class="rounded-pill me-3 bg-light d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-user-circle text-muted fs-2"></i>
                            </div>
                        @endif
                        <div>
                            <span class="fw-bold d-block">{{ $reservation->client_nom }} {{ $reservation->client_prenom }}</span>
                            <small class="text-muted"><i class="fas fa-phone-alt me-1"></i> {{ $reservation->client_telephone }}</small>
                        </div>
                    </div>
                </td>
                <td>
                    <span class="d-block fw-semibold text-truncate" style="max-width: 150px;">{{ $reservation->apartment->title ?? 'N/A' }}</span>
                    <small class="text-primary fw-bold">{{ $reservation->apartment->price }} € / nuit</small>
                </td>
                <td>
                    <div class="small">
                        <i class="fas fa-sign-in-alt text-success me-1"></i> {{ $reservation->check_in }}<br>
                        <i class="fas fa-sign-out-alt text-danger me-1"></i> {{ $reservation->check_out }}
                    </div>
                </td>
                <td>
                    @php 
                        $statusClass = [
                            'En attente' => 'warning',
                            'Approuvée' => 'success',
                            'Refusée' => 'danger'
                        ][$reservation->status] ?? 'secondary';
                    @endphp
                    <span class="badge rounded-pill bg-{{ $statusClass }} px-3 py-2">
                        {{ $reservation->status }}
                    </span>
                </td>
                <td class="text-center pe-4">
                    <div class="btn-group shadow-sm rounded-pill overflow-hidden">
                        <form action="/admin/reservations/{{ $reservation->id }}" method="POST" class="d-inline">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="status" value="Approuvée">
                            <button class="btn btn-sm btn-success border-0 px-3" title="Approuver" {{ $reservation->status == 'Approuvée' ? 'disabled' : '' }}>
                                <i class="fas fa-check"></i>
                            </button>
                        </form>
                        <form action="/admin/reservations/{{ $reservation->id }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger border-0 px-3" onclick="return confirm('Refuser cette réservation ?')" title="Refuser">
                                <i class="fas fa-times"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center py-5">
                    <div class="py-5">
                        <i class="fas fa-search fs-1 text-muted mb-3 d-block"></i>
                        <h4 class="text-muted">Aucun résultat trouvé</h4>
                        <p class="text-muted mb-0">Essayez de modifier vos critères de recherche.</p>
                        @if(request('search'))
                            <a href="/admin/reservations" class="btn btn-link">Voir toutes les réservations</a>
                        @endif
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
