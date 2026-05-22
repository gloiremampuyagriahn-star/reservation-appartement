@extends('layouts.app')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5" data-aos="flip-up">
        <div class="card border-0 shadow-lg rounded-5 mt-5">
            <div class="card-body p-5">
                <div class="text-center mb-4">
                    <div class="bg-primary bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
                        <i class="fas fa-key text-primary fs-2"></i>
                    </div>
                    <h3 class="fw-bold">Mot de passe oublié ?</h3>
                    <p class="text-muted">Entrez votre email pour recevoir un nouveau mot de passe par Email et SMS.</p>
                </div>

                @if(session('success'))
                    <div class="alert alert-success border-0 small py-3"><i class="fas fa-check-circle me-2"></i> {{ session('success') }}</div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger border-0 small py-3"><i class="fas fa-exclamation-triangle me-2"></i> {{ $errors->first() }}</div>
                @endif

                <form action="/forgot-password" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-uppercase">Adresse E-mail</label>
                        <input type="email" name="email" class="form-control bg-light border-0 py-3 rounded-pill" placeholder="votre@email.com" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill fw-bold shadow-sm">
                        Recevoir mon nouveau mot de passe
                    </button>
                    
                    <div class="text-center mt-4">
                        <a href="/login" class="text-decoration-none small fw-bold"><i class="fas fa-arrow-left me-2"></i> Retour à la connexion</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
