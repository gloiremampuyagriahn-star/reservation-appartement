@extends('layouts.app')
@section('content')
<style>
    .about-hero {
        height: 60vh;
        background: linear-gradient(rgba(13, 110, 253, 0.8), rgba(0, 56, 153, 0.9)), url('https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&q=80&w=2000');
        background-size: cover;
        background-position: center;
        display: flex;
        align-items: center;
        color: white;
        margin-top: -100px;
        padding-top: 100px;
    }
    .value-card {
        border: none;
        border-radius: 30px;
        padding: 40px;
        transition: all 0.3s;
        height: 100%;
        background: #f8f9fa;
    }
    .value-card:hover {
        background: var(--primary-color);
        color: white;
        transform: translateY(-10px);
    }
    .value-card:hover i, .value-card:hover p { color: white !important; }
    
    .testimonial-card {
        border: none;
        border-radius: 25px;
        position: relative;
        overflow: visible;
        background: white;
        box-shadow: 0 15px 45px rgba(0,0,0,0.05);
    }
    .client-img {
        width: 80px;
        height: 80px;
        border-radius: 20px;
        object-fit: cover;
        border: 5px solid white;
        margin-top: -40px;
        margin-bottom: 20px;
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    .quote-icon {
        position: absolute;
        top: 20px;
        right: 30px;
        font-size: 3rem;
        opacity: 0.1;
    }
</style>

<!-- Hero Section -->
<div class="about-hero">
    <div class="container text-center" data-aos="zoom-in">
        <h6 class="text-uppercase fw-bold mb-3 ls-2">{{ __('messages.about.hero_tag') }}</h6>
        <h1 class="display-2 fw-bold mb-4">{!! __('messages.about.hero_title') !!}</h1>
        <p class="lead mx-auto opacity-75" style="max-width: 700px;">{{ __('messages.about.hero_desc') }}</p>
    </div>
</div>

<!-- Mission & Vision -->
<div class="container section-padding">
    <div class="row align-items-center g-5">
        <div class="col-lg-6" data-aos="fade-right">
            <h6 class="text-primary fw-bold text-uppercase mb-3">{{ __('messages.about.vision.tag') }}</h6>
            <h2 class="display-5 fw-bold mb-4">{{ __('messages.about.vision.title') }}</h2>
            <p class="text-muted fs-5 mb-4 leading-relaxed">{!! __('messages.about.vision.desc', ['site' => '<strong>' . ($site_name ?? 'andros') . '</strong>']) !!}</p>
            
            <div class="row g-4 mt-2">
                <div class="col-sm-6">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-primary bg-opacity-10 p-3 rounded-circle text-primary">
                            <i class="fas fa-gem fs-4"></i>
                        </div>
                        <h6 class="fw-bold mb-0">{{ __('messages.about.vision.premium') }}</h6>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-primary bg-opacity-10 p-3 rounded-circle text-primary">
                            <i class="fas fa-fingerprint fs-4"></i>
                        </div>
                        <h6 class="fw-bold mb-0">{{ __('messages.about.vision.security') }}</h6>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6" data-aos="fade-left">
            <div class="position-relative p-4">
                 <img src="https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&q=80&w=1200" class="img-fluid rounded-5 shadow-lg" alt="Luxe Interior">
                 <div class="position-absolute top-0 start-0 w-100 h-100 border border-primary border-5 rounded-5" style="margin: -20px; z-index: -1;"></div>
            </div>
        </div>
    </div>
</div>

<!-- Values Section -->
<div class="bg-white section-padding">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h6 class="text-primary fw-bold text-uppercase">{{ __('messages.about.values.tag') }}</h6>
            <h2 class="display-5 fw-bold">{{ __('messages.about.values.title') }}</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="value-card text-center">
                    <i class="fas fa-heart text-primary fs-1 mb-4"></i>
                    <h4 class="fw-bold">{{ __('messages.about.values.passion_title') }}</h4>
                    <p class="text-muted mb-0">{{ __('messages.about.values.passion_desc') }}</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="value-card text-center">
                    <i class="fas fa-shield-halved text-primary fs-1 mb-4"></i>
                    <h4 class="fw-bold">{{ __('messages.about.values.integrity_title') }}</h4>
                    <p class="text-muted mb-0">{{ __('messages.about.values.integrity_desc') }}</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="value-card text-center">
                    <i class="fas fa-bolt text-primary fs-1 mb-4"></i>
                    <h4 class="fw-bold">{{ __('messages.about.values.simplicity_title') }}</h4>
                    <p class="text-muted mb-0">{{ __('messages.about.values.simplicity_desc') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Testimonials Section -->
<div class="container section-padding pb-0">
    <div class="text-center mb-5" data-aos="fade-up">
        <h6 class="text-primary fw-bold text-uppercase">{{ __('messages.about.testimonials.tag') }}</h6>
        <h2 class="display-5 fw-bold">{{ __('messages.about.testimonials.title') }}</h2>
    </div>
    <div class="row g-4 mt-4">
        @forelse($testimonials as $t)
        <div class="col-md-4" data-aos="flip-left">
            <div class="testimonial-card p-4 pt-0 h-100">
                <i class="fas fa-quote-right quote-icon"></i>
                <img src="{{ $t->photo ? asset('uploads/testimonials/'.$t->photo) : 'https://i.pravatar.cc/150?u='.$t->id }}" class="client-img" alt="{{ $t->name }}">
                <p class="text-muted italic mb-4">"{{ $t->content }}"</p>
                <div class="d-flex align-items-center mt-auto">
                    <div>
                        <h6 class="fw-bold mb-0">{{ $t->name }}</h6>
                        <small class="text-primary">{{ $t->role }}</small>
                    </div>
                    <div class="ms-auto text-warning">
                        @for($i=0; $i<$t->stars; $i++) <i class="fas fa-star"></i> @endfor
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-md-4">
            <div class="testimonial-card p-4 pt-0">
                <i class="fas fa-quote-right quote-icon"></i>
                <img src="https://i.pravatar.cc/150?u=1" class="client-img" alt="Default">
                <p class="text-muted italic mb-4">"{{ __('messages.about.testimonials.default_quote') }}"</p>
                <div class="d-flex align-items-center">
                    <div>
                        <h6 class="fw-bold mb-0">{{ __('messages.about.testimonials.default_name') }}</h6>
                        <small class="text-primary">{{ __('messages.about.testimonials.default_role') }}</small>
                    </div>
                </div>
            </div>
        </div>
        @endforelse
    </div>
</div>

<!-- CTA -->
<div class="container section-padding">
    <div class="bg-light rounded-5 p-5 text-center shadow-sm" data-aos="zoom-in">
        <h2 class="fw-bold mb-4">{{ __('messages.about.cta.title', ['site' => $site_name ?? 'andros']) }}</h2>
        <a href="/apartments" class="btn btn-primary btn-lg rounded-pill px-5 shadow-sm">{{ __('messages.about.cta.btn') }}</a>
    </div>
</div>
@endsection
