@extends('layouts.admin')
@section('content')
<div class="row mb-5 mb-lg-1 animate-fade">
    <div class="col-md-3 mb-4">
        <div class="card bg-primary text-white p-4 h-100 shadow-sm border-0">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-1 opacity-75 small text-uppercase fw-bold">Appartements</h6>
                    <h2 class="mb-0 fw-extrabold">{{ $stats['total_apartments'] }}</h2>
                </div>
                <i class="fas fa-home fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card bg-success text-white p-4 h-100 shadow-sm border-0">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-1 opacity-75 small text-uppercase fw-bold">Réservations</h6>
                    <h2 class="mb-0 fw-extrabold">{{ $stats['total_reservations'] }}</h2>
                </div>
                <i class="fas fa-calendar-check fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card bg-warning text-dark p-4 h-100 shadow-sm border-0">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-1 opacity-75 small text-uppercase fw-bold">Utilisateurs</h6>
                    <h2 class="mb-0 fw-extrabold">{{ $stats['total_users'] }}</h2>
                </div>
                <i class="fas fa-users fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card bg-info text-white p-4 h-100 shadow-sm border-0">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-1 opacity-75 small text-uppercase fw-bold">Alertes</h6>
                    <h2 class="mb-0 fw-extrabold">{{ $stats['total_notifications'] }}</h2>
                </div>
                <i class="fas fa-bell fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
</div>

<div class="row animate-fade mt-3">
    <div class="col-md-8 mb-4">
        <div class="card p-3 shadow-sm border-0" style="height: 320px;">
            <h6 class="fw-bold mb-3 text-muted small text-uppercase"><i class="fas fa-chart-bar me-2 text-primary"></i>Activité des Réservations</h6>
            <div style="height: 220px;">
                <canvas id="reservationsChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card p-3 shadow-sm border-0" style="height: 320px;">
            <h6 class="fw-bold mb-3 text-muted small text-uppercase"><i class="fas fa-chart-pie me-2 text-success"></i>État du Parc</h6>
            <div style="height: 220px;" class="d-flex justify-content-center">
                <canvas id="statusChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // Histogram
    new Chart(document.getElementById('reservationsChart'), {
        type: 'bar',
        data: {
            labels: ['Jan','Fév','Mar','Avr','Mai','Juin','Juil','Aoû','Sep','Oct','Nov','Déc'],
            datasets: [{
                label: 'Réservations',
                data: @json($chartData),
                backgroundColor: '#0d6efd',
                borderRadius: 5,
                barThickness: 15
            }]
        },
        options: { 
            responsive: true, 
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { display: false } },
                x: { grid: { display: false } }
            }
        }
    });

    // Pie Chart
    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: ['Libre', 'Occupé'],
            datasets: [{
                data: @json($statusData),
                backgroundColor: ['#198754', '#ffc107'],
                borderWidth: 0
            }]
        },
        options: { 
            responsive: true,
            maintainAspectRatio: false,
            plugins: { 
                legend: { position: 'bottom', labels: { usePointStyle: true, padding: 20 } } 
            },
            cutout: '70%'
        }
    });
});
</script>
@endsection
