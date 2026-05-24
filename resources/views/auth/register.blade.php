@extends('layouts.app')
@section('content')
<style>
    .auth-card {
        border-radius: 30px;
        border: none;
        box-shadow: 0 40px 80px rgba(0,0,0,0.08);
        overflow: hidden;
        margin-top: 50px;
    }
    .auth-bg {
        background: linear-gradient(135deg, #0d6efd 0%, #003d99 100%);
        padding: 60px;
        color: white;
        display: flex;
        flex-direction: column;
        justify-content: center;
        text-align: center;
    }
</style>

<div class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-8" data-aos="zoom-in">
            <div class="card auth-card">
                <div class="row g-0">
                    <!-- Left side: Branding/Image -->
                    <div class="col-md-5 auth-bg d-none d-md-flex text-center">
                        <i class="fas fa-gem fs-1 mb-4"></i>
                        <h2 class="fw-bold mb-3">{{ __('messages.auth.welcome') }}</h2>
                        <p class="opacity-75">{{ __('messages.auth.register_desc') }}</p>
                    </div>
                    <!-- Right side: Form -->
                    <div class="col-md-7 p-4 p-md-5 bg-white">
                        <div class="mb-4 text-center text-md-start">
                             <h3 class="fw-bold mb-1">{{ __('messages.auth.register_title') }}</h3>
                             <p class="text-muted small">{{ __('messages.auth.register_desc') }}</p>
                        </div>
                        
                        @if($errors->any())
                            <div class="alert alert-danger border-0 small py-2 mb-3">
                                <i class="fas fa-exclamation-circle me-2"></i> {{ __('messages.auth.errors_title') }}
                                <ul class="mb-0 mt-1 ps-3">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="/register" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-uppercase">{{ __('messages.auth.name') }}</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="fas fa-user text-muted"></i></span>
                                    <input type="text" name="name" value="{{ old('name') }}" class="form-control bg-light border-0 py-2" placeholder="Jean Dupont" required>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-uppercase">{{ __('messages.auth.email') }}</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="fas fa-envelope text-muted"></i></span>
                                    <input type="email" name="email" value="{{ old('email') }}" class="form-control bg-light border-0 py-2" placeholder="jean.dupont@example.com" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold text-uppercase">{{ __('messages.auth.phone') }}</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="fas fa-phone text-muted"></i></span>
                                    <input type="text" name="phone" value="{{ old('phone') }}" class="form-control bg-light border-0 py-2" placeholder="+33 6 12 34 56 78">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label small fw-bold text-uppercase">{{ __('messages.auth.password') }}</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-0"><i class="fas fa-lock text-muted"></i></span>
                                        <input type="password" name="password" class="form-control bg-light border-0 py-2" placeholder="••••••••" required>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label small fw-bold text-uppercase">{{ __('messages.auth.confirm_password') }}</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-0"><i class="fas fa-lock text-muted"></i></span>
                                        <input type="password" name="password_confirmation" class="form-control bg-light border-0 py-2" placeholder="••••••••" required>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill fw-bold shadow-sm mt-3">
                                {{ __('messages.auth.register_btn') }} <i class="fas fa-arrow-right ms-2"></i>
                            </button>

                            <div class="text-center mt-4">
                                <a href="/login" class="small text-decoration-none fw-bold"><i class="fas fa-sign-in-alt me-1"></i> {{ __('messages.auth.has_account') }}</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
