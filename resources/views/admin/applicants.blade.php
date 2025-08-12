@extends('layouts.adminMain')

@section('content')

@php
    // Define a palette of soft background colors for the cards
    $colors = ['#e9f7ef', '#e8f0fe', '#fef8e7', '#fdeee8', '#eef9f9', '#fce8f3'];
@endphp

<style>
    /* --- Google Font --- */
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

    /* --- Custom Styles --- */
    .admin-applicants-page {
        font-family: 'Poppins', sans-serif;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
    }

    .page-title {
        font-weight: 700;
        color: #343a40;
    }

    .applicant-card {
        border: 1px solid #e9ecef;
        border-radius: 15px;
        box-shadow: 0 4px 25px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        height: 100%;
    }
    
    .applicant-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
        border-color: #007bff;
    }

    .applicant-card .card-header {
        background-color: transparent;
        color: #343a40;
        border-bottom: 1px solid rgba(0,0,0,0.05);
        padding: 1rem 1.25rem;
    }
    
    .applicant-card .card-header h5 {
        margin: 0;
        font-weight: 600;
        font-size: 1.1rem;
    }
    
    .applicant-card .card-body {
        flex-grow: 1;
        padding: 1.25rem;
        display: flex;
        flex-direction: column;
    }

    .applicant-card .card-footer {
        background-color: transparent;
        border-top: 1px solid rgba(0,0,0,0.05);
        padding: 0.75rem 1.25rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .detail-item {
        display: flex;
        align-items: center;
        margin-bottom: 0.75rem;
        color: #6c757d;
        font-size: 0.9rem;
    }

    .detail-item .fas {
        width: 20px;
        text-align: center;
        margin-right: 10px;
        color: #007bff;
    }

    .no-applications-container {
        text-align: center;
        padding: 4rem 1rem;
        background-color: #fff;
        border-radius: 15px;
        box-shadow: 0 4px 25px rgba(0, 0, 0, 0.08);
    }
    .no-applications-container i {
        font-size: 4rem;
        color: #007bff;
        margin-bottom: 1.5rem;
    }
     .no-applications-container p {
        font-size: 1.2rem;
        color: #6c757d;
     }

    /* --- Custom Details Button Style --- */
    .btn-details {
        display: inline-flex;
        align-items: center;
        background-color: #343a40;
        color: #fff;
        padding: 5px 6px 5px 14px;
        border-radius: 50px;
        font-weight: 500;
        font-size: 0.8rem;
        text-decoration: none;
        transition: background-color 0.2s ease;
    }

    .btn-details:hover {
        background-color: #23272b;
        color: #fff;
        text-decoration: none;
    }

    .btn-details .icon-circle {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 22px;
        height: 22px;
        background-color: rgba(255, 255, 255, 0.15);
        border-radius: 50%;
        margin-left: 10px;
    }

    .btn-details .icon-circle .fas {
        font-size: 0.65rem;
        color: #fff;
        margin: 0;
    }
</style>

<div class="container mt-5 admin-applicants-page">
    <div class="page-header">
        <h2 class="page-title">Internship Applications</h2>
        <!-- Sorting Form -->
        <form method="GET" action="{{ route('my.applicants') }}" class="d-flex align-items-center">
            <label for="sortBy" class="mb-0 mr-2" style="white-space: nowrap;">Sort By:</label>
            <select name="sortBy" id="sortBy" class="form-control form-control-sm" style="max-width: 180px;" onchange="this.form.submit()">
                <option value="created_at_desc" {{ request('sortBy') === 'created_at_desc' ? 'selected' : '' }}>Newest First</option>
                <option value="created_at_asc" {{ request('sortBy') === 'created_at_asc' ? 'selected' : '' }}>Oldest First</option>
            </select>
        </form>
    </div>

    @if($applications->isEmpty())
        <div class="no-applications-container">
            <i class="fas fa-folder-open"></i>
            <p>No applications have been received yet.</p>
        </div>
    @else
        <div class="row">
            @foreach($applications as $application)
                @php
                    $color = $colors[$loop->index % count($colors)];
                @endphp
                <div class="col-md-4 mb-4">
                    <div class="applicant-card" style="background-color: {{ $color }};">
                        <div class="card-header">
                            <h5>{{ $application->internship->title }}</h5>
                        </div>
                        <div class="card-body">
                            <div class="detail-item">
                                <i class="fas fa-user"></i>
                                {{-- This is the fix: Check if the user relationship is valid before accessing the name --}}
                                @if($application->user)
                                    <span><b>Applicant:</b> {{ $application->user->name }}</span>
                                @else
                                    <span><b>Applicant:</b> User Not Found</span>
                                @endif
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-building"></i>
                                <span><b>Company:</b> {{ $application->internship->company_name }}</span>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <span><b>Location:</b> {{ $application->internship->location }}</span>
                            </div>
                            <div class="detail-item mt-auto">
                                <i class="fas fa-calendar-check"></i>
                                <span><b>Applied On:</b> {{ $application->created_at->format('d M, Y') }}</span>
                            </div>
                        </div>
                        <div class="card-footer">
                            @if($application->cv)
                                <a href="{{ asset('storage/app/public/' . $application->cv) }}" class="btn-details">
                                    View CV
                                    <span class="icon-circle">
                                        <i class="fas fa-chevron-right"></i>
                                    </span>
                                </a>
                            @else
                                <p class="text-muted mb-0">No CV Submitted</p>
                            @endif
                            
                            <!-- Delete Button -->
                            <form action="{{ route('applications.destroy', $application->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this application?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
