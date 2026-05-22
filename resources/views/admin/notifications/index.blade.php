@extends('layouts.admin')
@section('content')
<h2 class="mb-4">Notifications & Alertes</h2>

<div class="row">
    <div class="col-md-8">
        <div class="card shadow-sm border-0 mb-4 animate-fade">
            <div class="card-header bg-white p-4 border-bottom">
                <h5 class="mb-0 fw-bold"><i class="fas fa-calendar-alt text-primary me-2"></i>Nouvelles Demandes de Réservation</h5>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @forelse($unread_reservations as $res)
                        <div class="list-group-item p-4">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="d-flex">
                                    <div class="bg-primary bg-opacity-10 p-3 rounded-circle me-3">
                                        <i class="fas fa-hand-holding-heart text-primary fs-4"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-1">{{ $res->client_nom }} {{ $res->client_prenom }}</h6>
                                        <p class="text-muted small mb-2">A réservé l'appartement <strong>{{ $res->apartment->title }}</strong></p>
                                        <div class="badge bg-light text-dark border p-2 mb-2 d-inline-block">
                                            <i class="fas fa-phone me-1 text-success"></i> {{ $res->client_telephone }}
                                        </div>
                                    </div>
                                </div>
                                <a href="/admin/reservations" class="btn btn-sm btn-outline-primary rounded-pill px-3">Détails</a>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5">
                            <i class="fas fa-check-circle text-success fs-1 mb-3"></i>
                            <p class="text-muted fw-bold">Toutes les réservations ont été traitées !</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0 animate-fade">
            <div class="card-header bg-white p-4 border-bottom">
                <h5 class="mb-0 fw-bold"><i class="fas fa-history text-muted me-2"></i>Historique</h5>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @foreach($notifications as $notif)
                        <div class="list-group-item p-3 border-0 border-bottom">
                            <small class="text-muted d-block mb-1">{{ $notif->created_at->diffForHumans() }}</small>
                            <span class="fw-bold d-block">{{ $notif->title }}</span>
                            <p class="small text-muted mb-0">{{ $notif->message }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
