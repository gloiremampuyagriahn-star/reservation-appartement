@extends('layouts.app')
@section('content')
<style>
    .hero-section {
        height: 90vh;
        background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('/images/hero.png');
        background-size: cover;
        background-position: center;
        display: flex;
        align-items: center;
        color: white;
        margin-top: -100px; /* Offset for navbar */
    }
    .feature-card {
        transition: all 0.4s;
        border: none;
        border-radius: 20px;
        overflow: hidden;
        background: white;
    }
    .feature-card:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
    .price-badge {
        background: var(--primary-color);
        color: white;
        padding: 5px 15px;
        border-radius: 50px;
        font-weight: 600;
    }
    .service-icon {
        width: 60px;
        height: 60px;
        background: rgba(13, 110, 253, 0.1);
        color: var(--primary-color);
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 15px;
        margin-bottom: 20px;
    }
</style>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container" data-aos="fade-up">
        <div class="col-lg-7">
            <h1 class="display-3 fw-bold mb-4">{!! __('messages.home.hero_title') !!} <br><span class="text-primary">{!! __('messages.home.hero_subtitle') !!}</span></h1>
            <p class="lead mb-5 opacity-90">{{ __('messages.home.hero_desc') }}</p>
            <div class="d-flex gap-3">
                <a href="/apartments" class="btn btn-primary btn-lg px-5">{{ __('messages.home.explore') }}</a>
                <a href="/about" class="btn btn-outline-light btn-lg px-5 border-2">{{ __('messages.home.learn_more') }}</a>
            </div>
        </div>
    </div>
</section>

<!-- Stats / Features -->
<section class="section-padding bg-white">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="service-icon mx-auto"><i class="fas fa-shield-alt fs-3"></i></div>
                <h4 class="fw-bold">{{ __('messages.home.stats.security') }}</h4>
                <p class="text-muted">{{ __('messages.home.stats.security_desc') }}</p>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="service-icon mx-auto"><i class="fas fa-star fs-3"></i></div>
                <h4 class="fw-bold">{{ __('messages.home.stats.service') }}</h4>
                <p class="text-muted">{{ __('messages.home.stats.service_desc') }}</p>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="service-icon mx-auto"><i class="fas fa-key fs-3"></i></div>
                <h4 class="fw-bold">{{ __('messages.home.stats.access') }}</h4>
                <p class="text-muted">{{ __('messages.home.stats.access_desc') }}</p>
            </div>
        </div>
    </div>
</section>

<!-- Featured Apartments -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-5" data-aos="fade-right">
            <div>
                <h6 class="text-primary fw-bold text-uppercase">{{ __('messages.home.featured.badge') }}</h6>
                <h2 class="display-5 fw-bold">{{ __('messages.home.featured.title') }}</h2>
            </div>
            <a href="/apartments" class="btn btn-link text-decoration-none fw-bold">{{ __('messages.home.featured.view_all') }} <i class="fas fa-arrow-right ms-2"></i></a>
        </div>

        <div class="row g-4">
            @foreach($apartments as $index => $apartment)
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                <div class="feature-card h-100 shadow-sm">
                    <div class="position-relative">
                        @if($apartment->images->count() > 0)
                            <img src="{{ asset('uploads/apartments/' . $apartment->images->first()->image) }}" class="card-img-top" style="height: 250px; object-fit: cover;">
                        @else
                            <div class="bg-secondary bg-opacity-25 d-flex align-items-center justify-content-center" style="height: 250px;">
                                <i class="fas fa-image fs-1 text-muted"></i>
                            </div>
                        @endif
                        <div class="position-absolute bottom-0 start-0 p-3 w-100 bg-gradient-dark">
                            <span class="price-badge">{{ $apartment->price }} € / {{ $apartment->price_unit }}</span>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                             <h5 class="fw-bold mb-0 text-truncate">{{ $apartment->title }}</h5>
                             <span class="badge bg-{{ $apartment->status == 'Libre' ? 'success' : 'danger' }} rounded-pill small px-3">
                                {{ $apartment->status == 'Libre' ? __('messages.apartments.status_free') : __('messages.apartments.status_occupied') }}
                             </span>
                        </div>
                        <p class="text-muted small mb-4"><i class="fas fa-map-marker-alt me-2 text-danger"></i>{{ $apartment->address }}</p>
                        <a href="/apartment/{{ $apartment->id }}" class="btn btn-outline-primary w-100 rounded-pill fw-bold">{{ __('messages.home.featured.details') }}</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="section-padding">
    <div class="container">
        <div class="bg-primary rounded-5 p-5 text-center text-white shadow-lg" data-aos="zoom-in">
            <h2 class="display-4 fw-bold mb-4">{{ __('messages.home.cta.title') }}</h2>
            <p class="lead mb-5 opacity-90">{{ __('messages.home.cta.desc') }}</p>
            <a href="/contact" class="btn btn-light btn-lg px-5 rounded-pill fw-bold text-primary">{{ __('messages.home.cta.btn') }}</a>
        </div>
    </div>
</section>
@endsection
