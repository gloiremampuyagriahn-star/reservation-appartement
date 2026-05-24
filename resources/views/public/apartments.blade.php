@extends('layouts.app')
@section('content')
<style>
    .page-header {
        background: #1a1c1e;
        padding: 100px 0 60px;
        color: white;
        margin-top: -100px;
    }
    .apartment-card {
        border: none;
        border-radius: 20px;
        overflow: hidden;
        transition: all 0.3s;
        background: white;
    }
    .apartment-card:hover { transform: translateY(-10px); box-shadow: 0 15px 30px rgba(0,0,0,0.1); }
    .img-wrapper { position: relative; height: 200px; overflow: hidden; }
    .img-wrapper img { width: 100%; height: 100%; object-fit: cover; transition: 0.5s; }
    .apartment-card:hover .img-wrapper img { transform: scale(1.1); }
</style>

<div class="page-header text-center">
    <div class="container" data-aos="fade-down">
        <h1 class="display-4 fw-bold">{{ __('messages.apartments.title') }}</h1>
        <p class="lead opacity-75">{{ __('messages.apartments.desc') }}</p>
    </div>
</div>

<div class="container section-padding">
    <div class="row g-4">
        @forelse($apartments as $apartment)
            <div class="col-md-4" data-aos="fade-up">
                <div class="apartment-card shadow-sm h-100">
                    <div class="img-wrapper">
                        @if($apartment->images->count() > 0)
                            <img src="{{ asset('uploads/apartments/' . $apartment->images->first()->image) }}" alt="{{ $apartment->title }}">
                        @else
                            <div class="bg-light w-100 h-100 d-flex align-items-center justify-content-center">
                                <i class="fas fa-image fs-1 text-muted opacity-25"></i>
                            </div>
                        @endif
                        <div class="position-absolute top-0 end-0 p-3">
                            <span class="badge rounded-pill bg-{{ $apartment->status == 'Libre' ? 'success' : 'danger' }} px-3 py-2 shadow-sm">
                                {{ $apartment->status == 'Libre' ? __('messages.apartments.status_free') : __('messages.apartments.status_occupied') }}
                            </span>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                             <h5 class="fw-bold mb-0">{{ $apartment->title }}</h5>
                             <h5 class="text-primary fw-bold mb-0">{{ $apartment->price }}€/{{ $apartment->price_unit }}</h5>
                        </div>
                        <p class="text-muted small mb-3"><i class="fas fa-map-marker-alt me-2"></i>{{ $apartment->address }}</p>
                        <div class="d-flex gap-3 mb-4 text-muted small">
                            <span><i class="fas fa-bed me-1"></i> {{ $apartment->rooms ?? 2 }} {{ __('messages.apartments.rooms') }}</span>
                            <span><i class="fas fa-expand-arrows-alt me-1"></i> {{ $apartment->square_meters ?? 45 }} m²</span>
                        </div>
                        <a href="/apartment/{{ $apartment->id }}" class="btn btn-primary w-100 rounded-pill fw-bold py-2">{{ __('messages.apartments.details') }}</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <i class="fas fa-search fs-1 text-muted mb-3"></i>
                <h3>{{ __('messages.apartments.empty_title') }}</h3>
                <p class="text-muted">{{ __('messages.apartments.empty_desc') }}</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
