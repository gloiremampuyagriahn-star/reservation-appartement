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
                        <p class="opacity-75">{{ __('messages.auth.welcome_desc') }}</p>
                    </div>
                    <!-- Right side: Form -->
                    <div class="col-md-7 p-4 p-md-5 bg-white">
                        <div class="mb-5 text-center text-md-start">
                             <h3 class="fw-bold mb-1">{{ __('messages.auth.login_title') }}</h3>
                             <p class="text-muted small">{{ __('messages.auth.login_desc') }}</p>
                        </div>
                        
                        @if($errors->any())
                            <div class="alert alert-danger border-0 small py-2"><i class="fas fa-exclamation-circle me-2"></i> {{ $errors->first() }}</div>
                        @endif

                        <form action="/login" method="POST">
                            @csrf
                            <div class="mb-4">
                                <label class="form-label small fw-bold text-uppercase">{{ __('messages.auth.email') }}</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="fas fa-envelope text-muted"></i></span>
                                    <input type="email" name="email" class="form-control bg-light border-0 py-2" placeholder="admin@{{ strtolower($site_name ?? 'immoresa') }}.com" required>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label small fw-bold text-uppercase">{{ __('messages.auth.password') }}</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="fas fa-lock text-muted"></i></span>
                                    <input type="password" name="password" class="form-control bg-light border-0 py-2" placeholder="••••••••" required>
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="remember" name="remember" checked required>
                                    <label class="form-check-label small fw-bold" for="remember">{{ __('messages.auth.remember') }}</label>
                                </div>
                                <a href="/forgot-password" class="small text-decoration-none">{{ __('messages.auth.forgot') }}</a>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill fw-bold shadow-sm">
                                {{ __('messages.auth.login_btn') }} <i class="fas fa-arrow-right ms-2"></i>
                            </button>
                            
                            <div class="text-center mt-4">
                                <a href="/register" class="small text-decoration-none fw-bold"><i class="fas fa-user-plus me-1"></i> {{ __('messages.auth.no_account') }}</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
