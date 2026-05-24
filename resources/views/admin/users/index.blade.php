@extends('layouts.admin')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Gestion des Utilisateurs</h2>
    <form action="/admin/users" method="GET" class="d-flex" style="width: 300px;">
        <input type="text" name="search" class="form-control me-2" placeholder="Rechercher..." value="{{ request('search') }}">
        <button type="submit" class="btn btn-primary">Chercher</button>
    </form>
</div>
<div class="table-responsive bg-white rounded-4 shadow-sm border overflow-hidden">
    <table class="table table-hover align-middle mb-0">
        <thead class="bg-secondary text-white">
            <tr>
                <th class="ps-4">ID</th>
                <th><i class="fas fa-user me-2"></i>Utilisateur</th>
                <th><i class="fas fa-envelope me-2"></i>Email</th>
                <th><i class="fas fa-user-tag me-2"></i>Rôle</th>
                <th><i class="fas fa-calendar-alt me-2"></i>Inscription</th>
                <th class="text-center px-4">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            <tr>
                <td class="ps-4 fw-bold">#{{ $user->id }}</td>
                <td>
                    <div class="d-flex align-items-center">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <span class="fw-bold">{{ $user->name }}</span>
                    </div>
                </td>
                <td>{{ $user->email }}</td>
                <td><span class="badge bg-{{ $user->role == 'admin' ? 'danger' : 'info' }} rounded-pill px-3">{{ ucfirst($user->role) }}</span></td>
                <td>{{ $user->created_at->format('d/m/Y') }}</td>
                <td class="text-center pe-4">
                    <button class="btn btn-sm btn-white border shadow-sm rounded-pill" title="Voir l'historique">
                        <i class="fas fa-history text-muted"></i>
                    </button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center py-5">
                    <div class="py-5">
                        <i class="fas fa-users-slash fs-1 text-muted mb-3 d-block"></i>
                        <h4 class="text-muted">Aucun utilisateur trouvé</h4>
                        <p class="text-muted">Aucun compte ne correspond à votre recherche.</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
