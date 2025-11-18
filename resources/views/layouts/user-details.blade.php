@extends('layouts.superMain')

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h4 class="mb-0">User Profile: {{ $user->name }}</h4>
        </div>
        <div class="col-auto">
            {{-- Assuming a route to go back to the user list --}}
            <a href="{{ route('superadmin.users.index') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-arrow-left me-2"></i>Back to Users
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card shadow mb-4">
            <div class="card-body">
                <div class="row">
                    {{-- User Avatar/Status Column --}}
                    <div class="col-md-3 text-center mb-4 mb-md-0">
                        <div class="user-avatar mx-auto mb-3" style="width: 100px; height: 100px; border-radius: 50%; background-color: #4e73df; color: white; display: flex; align-items: center; justify-content: center; font-size: 3rem;">
                            <i class="fas fa-user"></i>
                        </div>
                        <h5 class="card-title">{{ $user->name }}</h5>
                        <p class="text-muted">{{ $user->email }}</p>

                        <span class="badge {{ $user->status == 'active' ? 'bg-success' : ($user->status == 'inactive' ? 'bg-danger' : 'bg-warning') }}">
                            <i class="fas fa-circle me-1"></i> {{ ucfirst($user->status) }}
                        </span>

                        {{-- Quick Status Toggle (Optional) --}}
                        <div class="mt-3">
                            <form action="{{ route('superadmin.users.toggle-status', $user->id) }}" method="POST">
                                @csrf
                                <button type="submit" name="status" value="{{ $user->status == 'active' ? 'inactive' : 'active' }}" 
                                    class="btn btn-sm btn-{{ $user->status == 'active' ? 'danger' : 'success' }} mt-2">
                                    <i class="fas fa-{{ $user->status == 'active' ? 'ban' : 'check' }} me-1"></i> 
                                    {{ $user->status == 'active' ? 'Deactivate User' : 'Activate User' }}
                                </button>
                            </form>
                        </div>
                    </div>

                    {{-- User Details Column --}}
                    <div class="col-md-9">
                        <h6 class="mb-3 text-primary"><i class="fas fa-info-circle me-1"></i> Basic Information</h6>
                        
                        <div class="row">
                            
                            {{-- Detail Column 1 (Email) --}}
                            <div class="col-md-4 mb-3">
                                <label class="text-muted small mb-0"><i class="fas fa-envelope me-1"></i> Email</label>
                                <p class="mb-0 font-weight-bold">{{ $user->email }}</p>
                            </div>

                            {{-- Detail Column 2 (Phone) --}}
                            {{-- <div class="col-md-4 mb-3">
                                <label class="text-muted small mb-0"><i class="fas fa-phone me-1"></i> Phone</label>
                                <p class="mb-0 font-weight-bold">{{ $user->contact_number ?? 'N/A' }}</p>
                            </div> --}}

                            {{-- Detail Column 3 (Registered Date) --}}
                            <div class="col-md-4 mb-3">
                                <label class="text-muted small mb-0"><i class="fas fa-calendar-alt me-1"></i> Registered Date</label>
                                <p class="mb-0 font-weight-bold">{{ $user->created_at?->format('M d, Y') ?? 'N/A' }}</p>
                            </div>
                            
                            {{-- Detail Column 4 (CV/Resume Placeholder) --}}
                            {{-- <div class="col-md-4 mb-3">
                                <label class="text-muted small mb-0"><i class="fas fa-file-pdf me-1"></i> CV/Resume</label>
                                <p class="mb-0 font-weight-bold">
                                    {{-- ASSUMPTION: You have a field like 'cv_path' on the users table --}}
                                    {{-- @if (!empty($user->cv_path))
                                        <a href="{{ Storage::url($user->cv_path) }}" target="_blank" class="text-info text-decoration-none">
                                            View/Download <i class="fas fa-download ms-1"></i>
                                        </a>
                                    @else
                                        N/A
                                    @endif
                                </p>
                            </div> --}} 

                        </div>
                        
                        <hr class="my-4">

                        {{-- Skills Section --}}
                        <h6 class="mb-3 text-primary"><i class="fas fa-wrench me-1"></i> Skills</h6>
                        <div class="skills-list">
                            @if ($user->skills->isNotEmpty())
                                @foreach ($user->skills as $skill)
                                    <span class="badge bg-secondary me-2 mb-2 p-2 rounded-pill">{{ $skill->name }}</span>
                                @endforeach
                            @else
                                <p class="text-muted">This user has not listed any skills yet.</p>
                            @endif
                        </div>

                        <hr class="my-4">

                        {{-- Applications/History Section (Placeholder) --}}
                        {{-- <h6 class="mb-3 text-primary"><i class="fas fa-history me-1"></i> Internship History</h6>
                        <p class="text-muted">View past and current internship applications or posts created by this user.</p>
                        <a href="#" class="btn btn-outline-primary btn-sm">
                            View Applications ({{ $user->applications_count ?? 0 }})
                        </a> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
