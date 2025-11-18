@extends('layouts.superMain')

@section('content')
<!-- Page Header -->
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h4 class="mb-0">Welcome to Super Admin Dashboard</h4>
            <p class="text-muted mb-0">Manage your internship management system from here</p>
        </div>
        
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card primary">
            <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                        Total Companies
                    </div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalCompanies ?? '0' }}</div>
                </div>
                <div class="col-auto">
                    <i class="fas fa-building fa-2x text-primary"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card success">
            <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                        Total Users
                    </div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalUsers ?? '0' }}</div>
                </div>
                <div class="col-auto">
                    <i class="fas fa-users fa-2x text-success"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card warning">
            <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                        Active Posts
                    </div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $activePosts ?? '0' }}</div>
                </div>
                <div class="col-auto">
                    <i class="fas fa-file-alt fa-2x text-warning"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card danger">
            <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                    <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                        Applications
                    </div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalApplications ?? '0' }}</div>
                </div>
                <div class="col-auto">
                    <i class="fas fa-clipboard-list fa-2x text-danger"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity and Quick Actions -->


<!-- Charts Row -->
{{-- <div class="row">
    <div class="col-lg-6 mb-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-chart-line me-2"></i>User Registration Trends
                </h6>
            </div>
            <div class="card-body">
                <canvas id="userChart" height="200"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-6 mb-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-chart-pie me-2"></i>Company Distribution
                </h6>
            </div>
            <div class="card-body">
                <canvas id="companyChart" height="200"></canvas>
            </div>
        </div>
    </div>
</div> --}}

@push('styles')
<style>
    .timeline {
        position: relative;
        padding-left: 30px;
    }
    
    .timeline-item {
        position: relative;
        margin-bottom: 20px;
    }
    
    .timeline-marker {
        position: absolute;
        left: -35px;
        top: 5px;
        width: 12px;
        height: 12px;
        background: #007bff;
        border-radius: 50%;
        border: 3px solid #fff;
        box-shadow: 0 0 0 2px #007bff;
    }
    
    .timeline::before {
        content: '';
        position: absolute;
        left: -30px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: #e9ecef;
    }
    
    .timeline-title {
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 5px;
    }
    
    .timeline-text {
        font-size: 13px;
        color: #6c757d;
        margin-bottom: 5px;
    }
</style>
@endpush

@push('scripts')
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // User Registration Chart
    const userCtx = document.getElementById('userChart').getContext('2d');
    new Chart(userCtx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [{
                label: 'New Users',
                data: [12, 19, 8, 15, 25, 22],
                borderColor: '#007bff',
                backgroundColor: 'rgba(0, 123, 255, 0.1)',
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // Company Distribution Chart
    const companyCtx = document.getElementById('companyChart').getContext('2d');
    new Chart(companyCtx, {
        type: 'doughnut',
        data: {
            labels: ['Technology', 'Healthcare', 'Finance', 'Education', 'Others'],
            datasets: [{
                data: [35, 25, 20, 15, 5],
                backgroundColor: [
                    '#007bff',
                    '#28a745',
                    '#ffc107',
                    '#dc3545',
                    '#6c757d'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });

    function generateReport() {
        alert('Report generation feature will be implemented soon!');
    }
</script>
@endpush
@endsection