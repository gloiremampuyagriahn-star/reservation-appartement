@extends('layouts.app')
@section('content')
<div class="bg-primary text-white py-5 mb-5" style="margin-top: -100px; padding-top: 150px !important;">
    <div class="container text-center" data-aos="fade-down">
        <h1 class="display-3 fw-bold">{{ __('messages.contact.title') }}</h1>
        <p class="lead opacity-75">{{ __('messages.contact.desc') }}</p>
    </div>
</div>

<div class="container mb-5">
    <div class="row g-5">
        <div class="col-lg-4" data-aos="fade-right">
            <h3 class="fw-bold mb-4">{{ __('messages.contact.info_title') }}</h3>
            
            <div class="d-flex mb-4">
                <div class="bg-primary bg-opacity-10 p-3 rounded-circle me-3">
                    <i class="fas fa-map-marker-alt text-primary fs-4"></i>
                </div>
                <div>
                    <h6 class="fw-bold mb-1">{{ __('messages.contact.hq') }}</h6>
                    <p class="text-muted">{{ \App\Models\Setting::get('site_address', '15 Avenue des Champs-Élysées, Paris, France') }}</p>
                </div>
            </div>

            <div class="d-flex mb-4">
                <div class="bg-primary bg-opacity-10 p-3 rounded-circle me-3">
                    <i class="fas fa-phone text-primary fs-4"></i>
                </div>
                <div>
                    <h6 class="fw-bold mb-1">{{ __('messages.contact.phone') }}</h6>
                    <p class="text-muted">{{ \App\Models\Setting::get('site_phone', '+33 1 23 45 67 89') }}</p>
                </div>
            </div>

            <div class="d-flex mb-4">
                <div class="bg-primary bg-opacity-10 p-3 rounded-circle me-3">
                    <i class="fas fa-envelope text-primary fs-4"></i>
                </div>
                <div>
                    <h6 class="fw-bold mb-1">{{ __('messages.contact.email') }}</h6>
                    <p class="text-muted">{{ \App\Models\Setting::get('site_email', 'hello@' . strtolower($site_name) . '.com') }}</p>
                </div>
            </div>

            <div class="mt-5 p-4 bg-light rounded-4">
                <h5 class="fw-bold">{{ __('messages.contact.cta_title') }}</h5>
                <p class="small text-muted">{{ __('messages.contact.cta_desc') }}</p>
                <div class="d-flex gap-2">
                    <a href="#" class="btn btn-sm btn-dark rounded-circle"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="btn btn-sm btn-dark rounded-circle"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="btn btn-sm btn-dark rounded-circle"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
        </div>

        <div class="col-lg-8" data-aos="fade-left">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                <iframe 
                    src="{{ \App\Models\Setting::get('contact_map_url', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2624.142047744348!2d2.292292615674389!3d48.8737917!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47e66fec7094e0d7%3A0xd7c36a46979705a!2s15%20Av.%20des%20Champs-%C3%89lys%C3%A9es%2C%2075008%20Paris%2C%20France!5e0!3m2!1sfr!2sfr!4v1683800000000!5m2!1sfr!2sfr') }}" 
                    width="100%" 
                    height="450" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy">
                </iframe>
            </div>

            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5">
                <h3 class="fw-bold mb-4">{{ __('messages.contact.send_msg') }}</h3>
                <form>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <input type="text" class="form-control rounded-pill py-2 px-4 border-light bg-light" placeholder="{{ __('messages.contact.form_name') }}">
                        </div>
                        <div class="col-md-6">
                            <input type="email" class="form-control rounded-pill py-2 px-4 border-light bg-light" placeholder="{{ __('messages.contact.form_email') }}">
                        </div>
                        <div class="col-md-12">
                            <textarea class="form-control rounded-4 py-3 px-4 border-light bg-light" rows="5" placeholder="{{ __('messages.contact.form_msg') }}"></textarea>
                        </div>
                        <div class="col-md-12 text-end">
                            <button class="btn btn-primary btn-lg rounded-pill px-5 shadow-sm">{{ __('messages.contact.send') }} <i class="fas fa-paper-plane ms-2"></i></button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
