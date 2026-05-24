@extends('layouts.app')
@section('content')
<style>
    .detail-header {
        height: 60vh;
        background: url('{{ $apartment->images->count() > 0 ? asset("uploads/apartments/" . $apartment->images->first()->image) : "" }}');
        background-size: cover;
        background-position: center;
        margin-top: -100px;
        position: relative;
    }
    .detail-header::after {
        content: '';
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background: linear-gradient(to bottom, transparent, rgba(0,0,0,0.7));
    }
    .floating-card {
        margin-top: -150px;
        position: relative;
        z-index: 10;
    }
    .booking-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border: none;
        border-radius: 30px;
        box-shadow: 0 40px 100px rgba(0,0,0,0.1);
    }
    .camera-box {
        width: 100%;
        height: 250px;
        background: #000;
        border-radius: 15px;
        overflow: hidden;
        position: relative;
    }
    video { width: 100%; height: 100%; object-fit: cover; }
    #photoCanvas { display: none; }
    
    /* Elegant Carousel */
    .carousel-item img {
        height: 500px;
        object-fit: cover;
        border-radius: 20px;
    }
    .amenity-status {
        width: 25px;
        height: 25px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        margin-right: 10px;
    }
</style>

<div class="detail-header">
    <div class="container h-100 d-flex align-items-end pb-5">
        <div class="text-white z-index-10 position-relative" data-aos="fade-right">
            <span class="badge bg-primary rounded-pill px-4 py-2 mb-3 shadow-sm">{{ __('messages.details.exclusivity') }}</span>
            <h1 class="display-3 fw-bold">{{ $apartment->title }}</h1>
            <p class="fs-5 opacity-90"><i class="fas fa-map-marker-alt me-2"></i>{{ $apartment->address }}</p>
        </div>
    </div>
</div>

<div class="container floating-card mb-5">
    <div class="row g-5">
        <div class="col-lg-7" data-aos="fade-up">
            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
                
                <!-- Professional Gallery Carousel -->
                <div id="apartmentCarousel" class="carousel slide mb-5 shadow-sm rounded-4 overflow-hidden" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        @foreach($apartment->images as $index => $image)
                            <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                <img src="{{ asset('uploads/apartments/' . $image->image) }}" class="d-block w-100" alt="Slide {{ $index }}">
                            </div>
                        @endforeach
                    </div>
                    @if($apartment->images->count() > 1)
                        <button class="carousel-control-prev" type="button" data-bs-target="#apartmentCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon p-3 bg-dark rounded-circle" aria-hidden="true"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#apartmentCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon p-3 bg-dark rounded-circle" aria-hidden="true"></span>
                        </button>
                    @endif
                </div>

                <h3 class="fw-bold mb-4">{{ __('messages.details.about') }}</h3>
                <p class="text-muted fs-5 leading-relaxed mb-5">{{ $apartment->description }}</p>

                <h4 class="fw-bold mb-4">{{ __('messages.details.amenities') }}</h4>
                <div class="row g-4 mb-5">
                    <div class="col-6 col-md-3">
                        <div class="p-3 bg-light rounded-4 text-center h-100">
                            <i class="fas fa-wifi text-primary fs-3 mb-3"></i>
                            <p class="small fw-bold mb-2">{{ __('messages.details.wifi') }}</p>
                            <span class="amenity-status {{ $apartment->has_wifi ? 'bg-success text-white' : 'bg-danger text-white' }}">
                                <i class="fas {{ $apartment->has_wifi ? 'fa-check' : 'fa-times' }} small"></i>
                            </span>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-3 bg-light rounded-4 text-center h-100">
                            <i class="fas fa-snowflake text-primary fs-3 mb-3"></i>
                            <p class="small fw-bold mb-2">{{ __('messages.details.ac') }}</p>
                            <span class="amenity-status {{ $apartment->has_ac ? 'bg-success text-white' : 'bg-danger text-white' }}">
                                <i class="fas {{ $apartment->has_ac ? 'fa-check' : 'fa-times' }} small"></i>
                            </span>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-3 bg-light rounded-4 text-center h-100">
                            <i class="fas fa-parking text-primary fs-3 mb-3"></i>
                            <p class="small fw-bold mb-2">{{ __('messages.details.parking') }}</p>
                            <span class="amenity-status {{ $apartment->has_parking ? 'bg-success text-white' : 'bg-danger text-white' }}">
                                <i class="fas {{ $apartment->has_parking ? 'fa-check' : 'fa-times' }} small"></i>
                            </span>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-3 bg-light rounded-4 text-center h-100">
                            <i class="fas fa-tv text-primary fs-3 mb-3"></i>
                            <p class="small fw-bold mb-2">{{ __('messages.details.tv') }}</p>
                            <span class="amenity-status {{ $apartment->has_tv ? 'bg-success text-white' : 'bg-danger text-white' }}">
                                <i class="fas {{ $apartment->has_tv ? 'fa-check' : 'fa-times' }} small"></i>
                            </span>
                        </div>
                    </div>
                </div>

                <h4 class="fw-bold mb-4">{{ __('messages.details.gallery') }}</h4>
                <div class="d-flex gap-2 flex-wrap">
                    @foreach($apartment->images as $index => $image)
                        <img src="{{ asset('uploads/apartments/' . $image->image) }}" 
                             class="rounded-3 shadow-sm" 
                             style="width: 80px; height: 60px; object-fit: cover; cursor: pointer;"
                             onclick="document.querySelector('#apartmentCarousel').querySelector('.carousel-item.active').classList.remove('active'); document.querySelectorAll('.carousel-item')[{{ $index }}].classList.add('active');">
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-lg-5" data-aos="fade-left">
            @guest
                <div class="card booking-card p-4 p-md-5 text-center shadow-lg border-0" style="border-radius: 30px;">
                    <div class="mb-4 text-warning">
                        <i class="fas fa-lock" style="font-size: 4rem; filter: drop-shadow(0 10px 15px rgba(245, 158, 11, 0.3));"></i>
                    </div>
                    <h3 class="fw-bold mb-3">{{ __('messages.details.booking.lock_title') }}</h3>
                    <p class="text-muted mb-4 fs-6 leading-relaxed">{{ __('messages.details.booking.lock_desc') }}</p>
                    <div class="d-grid gap-3">
                        <a href="/login" class="btn btn-primary py-3 rounded-pill fw-bold fs-5 shadow-sm">{{ __('messages.details.booking.login_btn') }}</a>
                        <a href="/register" class="btn btn-outline-secondary py-3 rounded-pill fw-bold">{{ __('messages.details.booking.register_btn') }}</a>
                    </div>
                </div>
            @else
                @php
                    $nameParts = explode(' ', Auth::user()->name, 2);
                    $firstName = $nameParts[0] ?? '';
                    $lastName = $nameParts[1] ?? '';
                @endphp
                <div class="card booking-card p-4 p-md-5">
                    @if($errors->any())
                        <div class="alert alert-danger border-0 small py-2 mb-3">
                            <i class="fas fa-exclamation-circle me-2"></i> {{ $errors->first() }}
                        </div>
                    @endif
                    @if(session('success'))
                        <div class="alert alert-success border-0 small py-2 mb-3">
                            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                        </div>
                    @endif
                    @if(strtolower($apartment->status) === 'libre' || strtolower($apartment->status) === 'free')
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h3 class="fw-bold mb-0">{{ __('messages.details.booking.title') }}</h3>
                            <h3 class="text-primary fw-bold mb-0">{{ $apartment->price }}€ <small class="text-muted fs-6">/ {{ $apartment->price_unit }}</small></h3>
                        </div>

                        <form action="/reservation" method="POST" id="bookingForm">
                            @csrf
                            <input type="hidden" name="apartment_id" value="{{ $apartment->id }}">
                            <input type="hidden" name="client_photo_data" id="photoInput">

                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">{{ __('messages.details.booking.nom') }}</label>
                                    <input type="text" name="client_nom" value="{{ old('client_nom', $lastName) }}" class="form-control rounded-pill border-light bg-light" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">{{ __('messages.details.booking.prenom') }}</label>
                                    <input type="text" name="client_prenom" value="{{ old('client_prenom', $firstName) }}" class="form-control rounded-pill border-light bg-light" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">{{ __('messages.details.booking.postnom') }}</label>
                                    <input type="text" name="client_postnom" value="{{ old('client_postnom') }}" class="form-control rounded-pill border-light bg-light" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">{{ __('messages.details.booking.sexe') }}</label>
                                    <select name="client_sexe" class="form-select rounded-pill border-light bg-light px-3" required>
                                        <option value="" disabled selected>--</option>
                                        <option value="M" {{ old('client_sexe') == 'M' ? 'selected' : '' }}>{{ __('messages.details.booking.sexe_m') }}</option>
                                        <option value="F" {{ old('client_sexe') == 'F' ? 'selected' : '' }}>{{ __('messages.details.booking.sexe_f') }}</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">{{ __('messages.details.booking.telephone') }}</label>
                                    <input type="text" name="client_telephone" value="{{ old('client_telephone', Auth::user()->phone) }}" class="form-control rounded-pill border-light bg-light" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">{{ __('messages.details.booking.email') }}</label>
                                    <input type="email" name="client_email" value="{{ Auth::user()->email }}" class="form-control rounded-pill border-light px-3" readonly style="background-color: #eef2f7; cursor: not-allowed;" required>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label small fw-bold">{{ __('messages.details.booking.nationalite') }}</label>
                                    <input type="text" name="client_nationalite" value="{{ old('client_nationalite') }}" class="form-control rounded-pill border-light bg-light" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">{{ __('messages.details.booking.check_in') }}</label>
                                    <input type="date" name="check_in" class="form-control rounded-pill border-light bg-light" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">{{ __('messages.details.booking.check_out') }}</label>
                                    <input type="date" name="check_out" class="form-control rounded-pill border-light bg-light" required>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label small fw-bold">{{ __('messages.details.booking.photo') }}</label>
                                <div class="camera-box shadow-inner">
                                    <video id="video" autoplay muted playsinline></video>
                                    <div class="position-absolute bottom-0 start-0 w-100 p-3 bg-gradient-dark text-center">
                                        <button type="button" id="startBtn" class="btn btn-sm btn-outline-light rounded-pill"><i class="fas fa-camera me-1"></i> {{ __('messages.details.booking.open_camera') }}</button>
                                        <button type="button" id="captureBtn" class="btn btn-sm btn-light rounded-pill d-none"><i class="fas fa-check-circle me-1"></i> {{ __('messages.details.booking.capture') }}</button>
                                        <button type="button" id="retakeBtn" class="btn btn-sm btn-danger rounded-pill d-none">{{ __('messages.details.booking.retake') }}</button>
                                    </div>
                                </div>
                                <canvas id="photoCanvas"></canvas>
                                <div id="captureSuccess" class="alert alert-success mt-2 p-2 small d-none"><i class="fas fa-smile me-1"></i> {{ __('messages.details.booking.photo_success') }}</div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill fw-bold fs-5 shadow">{{ __('messages.details.booking.submit') }}</button>
                        </form>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-calendar-times text-danger mb-3" style="font-size: 4rem;"></i>
                            <h3 class="fw-bold">{{ app()->getLocale() == 'en' ? 'Apartment Unavailable' : 'Appartement Non Disponible' }}</h3>
                            <p class="text-muted">{{ app()->getLocale() == 'en' ? 'Sorry, this apartment is currently occupied and cannot be reserved.' : 'Désolé, cet appartement est actuellement occupé et ne peut pas être réservé.' }}</p>
                            <a href="/apartments" class="btn btn-primary rounded-pill mt-3 px-4">{{ app()->getLocale() == 'en' ? 'See Other Apartments' : 'Voir d\'autres appartements' }}</a>
                        </div>
                    @endif
                </div>
            @endguest
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Camera logic remains same
        const video = document.getElementById('video');
        const canvas = document.getElementById('photoCanvas');
        const photoInput = document.getElementById('photoInput');
        const startBtn = document.getElementById('startBtn');
        const captureBtn = document.getElementById('captureBtn');
        const retakeBtn = document.getElementById('retakeBtn');
        const captureSuccess = document.getElementById('captureSuccess');

        if (startBtn) {
            startBtn.addEventListener('click', async () => {
                 try {
                    const stream = await navigator.mediaDevices.getUserMedia({ video: true });
                    video.srcObject = stream;
                    startBtn.classList.add('d-none');
                    captureBtn.classList.remove('d-none');
                 } catch (err) {
                     alert("Erreur d'accès à la caméra : " + err.message);
                 }
            });
        }

        if (captureBtn) {
            captureBtn.addEventListener('click', () => {
                const context = canvas.getContext('2d');
                canvas.width = video.videoWidth;
                canvas.height = video.videoHeight;
                context.drawImage(video, 0, 0, canvas.width, canvas.height);
                const dataUrl = canvas.toDataURL('image/jpeg');
                photoInput.value = dataUrl;
                video.pause();
                captureBtn.classList.add('d-none');
                retakeBtn.classList.remove('d-none');
                captureSuccess.classList.remove('d-none');
            });
        }

        if (retakeBtn) {
            retakeBtn.addEventListener('click', () => {
                video.play();
                photoInput.value = "";
                captureBtn.classList.remove('d-none');
                retakeBtn.classList.add('d-none');
                captureSuccess.classList.add('d-none');
            });
        }
    });
</script>
@endsection
