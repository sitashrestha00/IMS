@extends('layouts.userMain')
@section('content')

@php
    // Define a palette of soft background colors for the cards
    $colors = ['#e9f7ef', '#e8f0fe', '#fef8e7', '#fdeee8', '#eef9f9', '#fce8f3'];
    // Get the background color from the URL query parameter, if it exists
    $bgColor = request()->get('color') ? '#' . request()->get('color') : null;
@endphp

<style>
    /* --- Google Font --- */
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

    /* --- Custom Styles --- */
    body {
        background-color: #f8f9fa;
        font-family: 'Poppins', sans-serif;
    }

    .card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 4px 25px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
    }
    
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
    }

    .card-header {
        background-color: transparent;
        border-bottom: 1px solid rgba(0,0,0,0.05);
        border-top-left-radius: 15px;
        border-top-right-radius: 15px;
        padding: 1.25rem;
    }

    .card-header h3, .card-header h5 {
        font-weight: 600;
        font-size: 1.4rem;
        margin-bottom: 0.25rem;
        color: #343a40; /* Default dark text color */
    }
    
    .card-header h5 {
        font-weight: 400;
        font-size: 0.95rem;
    }

    /* This class is applied only when NO color is passed in the URL */
    .card-header.main-internship-header {
        background: linear-gradient(45deg, #007bff, #0056b3);
        border-bottom: none;
    }
    
    /* Change header text to white ONLY for the gradient header */
    .main-internship-header h3, .main-internship-header h5 {
        color: white;
    }
    
    /* New style for the 'No longer accepting applications' pill */
    .application-status-pill {
        display: inline-block;
        background-color: #dc3545; /* Red background color */
        color: white;
        padding: 6px 15px;
        border-radius: 50px; /* Pill shape */
        font-weight: 500;
        font-size: 0.9rem;
        margin-top: 1rem;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .internship-details-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 1rem;
        padding: 1rem 0;
    }

    .detail-item {
        display: flex;
        align-items: center;
        background-color: rgba(255,255,255,0.6); /* Slightly transparent white for colored backgrounds */
        padding: 9px 12px;
        border-radius: 8px;
    }

    .detail-item .fas {
        font-size: 1rem;
        color: #007bff;
        margin-right: 12px;
        width: 20px;
        text-align: center;
    }

    .detail-item span {
        font-size: 0.85rem;
    }
    
    .section-title {
        font-weight: 600;
        font-size: 1.05rem;
        margin-top: 1.5rem;
        margin-bottom: 0.75rem;
        border-left: 4px solid #007bff;
        padding-left: 10px;
    }
    
    .responsibilities-list {
        list-style: none;
        padding-left: 0;
    }

    .responsibilities-list li {
        position: relative;
        padding-left: 25px;
        margin-bottom: 8px;
        font-size: 0.9rem;
    }

    .responsibilities-list li::before {
        content: '\f058';
        font-family: 'Font Awesome 5 Free';
        font-weight: 900;
        position: absolute;
        left: 0;
        top: 2px;
        color: #28a745;
    }

    .btn {
        border-radius: 8px;
        font-weight: 500;
        padding: 8px 18px;
        transition: all 0.3s ease;
    }
    
    .btn-primary {
        background-color: #007bff;
        border-color: #007bff;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0, 123, 255, 0.3);
    }
    
    .btn-success {
        background-color: #28a745;
        border-color: #28a745;
    }
    
    .btn-success:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
    }
    
    .btn.applied {
        background-color: #fe4066;
        border-color: #fe4066;
        cursor: not-allowed;
    }

    /* --- 3D Card Style for Recommendations --- */
    .recommended-card {
        margin-bottom: 1rem;
        border: 1px solid #e0e0e0;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05), 0 4px 8px rgba(0,0,0,0.05);
        border-bottom: 3px solid #ccc;
    }
    .recommended-card:hover {
        box-shadow: 0 4px 8px rgba(0,0,0,0.08), 0 8px 16px rgba(0,0,0,0.08);
        border-bottom-color: #bbb;
    }
    /* --- End 3D Card Style --- */

    .recommended-card .card-body {
        padding: 1rem;
        background-color: transparent;
        display: flex;
        flex-direction: column;
        height: 100%;
    }
    
    .recommended-card .card-title {
        font-weight: 600;
        font-size: 1rem;
        color: #343a40;
    }
    
    .recommended-card .card-text {
        font-size: 0.85rem;
        margin-bottom: 0.75rem;
        flex-grow: 1;
    }

    .modal-content {
        border-radius: 15px;
    }

    .modal-header {
        border-bottom: none;
    }
    
    .modal-footer {
        border-top: none;
    }

    /* --- Custom Details Button Style --- */
    .btn-details {
        display: inline-flex;
        align-items: center;
        background-color: #343a40; /* Dark color */
        color: #fff;
        padding: 5px 6px 5px 14px; /* top/bottom left right */
        border-radius: 50px; /* Pill shape */
        font-weight: 500;
        font-size: 0.8rem;
        text-decoration: none;
        transition: background-color 0.2s ease;
    }

    .btn-details:hover {
        background-color: #23272b; /* Slightly lighter on hover */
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
        margin-right: 0; /* Override default margin */
    }
    /* --- End Custom Button Style --- */

    /* Confetti Canvas */
    #confetti-canvas {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        z-index: 1051; /* Higher than modal backdrop */
    }
    
    /* New styles for skills section */
    .skills-container {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 15px;
    }
    .skill-bubble {
        background-color: #cfe2ff; /* Light blue color */
        color: #084298;
        padding: 6px 12px;
        border-radius: 16px;
        font-size: 0.85rem;
        font-weight: 500;
        white-space: nowrap;
    }

    /* Loading spinner */
    .spinner-border-sm {
        width: 1rem;
        height: 1rem;
    }
    
</style>

<canvas id="confetti-canvas"></canvas>

<div class="container pt-20" style="padding-bottom: 150px;">
    <div class="row">
        <div class="col-lg-8">
            <div class="card mb-4" @if($bgColor) style="background-color: {{ $bgColor }};" @endif>
                <div class="card-header @if(!$bgColor) main-internship-header @endif">
                    <h3>{{ $internship->title }}</h3>
                    <h5>Offered By: {{ $internship->company_name }}</h5>
                </div>
                <div class="card-body p-3">
                    
                    <div class="internship-details-grid">
                        <div class="detail-item">
                            <i class="fas fa-dollar-sign"></i>
                            <span><b>Salary: </b>Rs.{{ $internship->salary }}</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-laptop-house"></i>
                            <span><b>Work Type:</b> {{ $internship->work_type }}</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-level-up-alt"></i>
                            <span><b>Type:</b> {{ $internship->job_type }}</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-hourglass"></i>
                            <span><b>Duration:</b> {{ $internship->duration }}</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span><b>Location:</b> {{ $internship->location }}</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-calendar-alt"></i>
                            <span><b>Deadline: </b> {{ \Carbon\Carbon::parse($internship->deadline)->format('d M Y') }}</span>
                        </div>
                         <div class="detail-item">
                            <i class="fas fa-envelope"></i>
                            <span><b>Apply at:</b> {{ $internship->email }}</span>
                        </div>
                    </div>

                    <hr class="my-3">
                    
                    @php
                        $isDeadlinePassed = \Carbon\Carbon::now()->greaterThan(\Carbon\Carbon::parse($internship->deadline));
                    @endphp
                    @if($isDeadlinePassed)
                        <div class="mb-3">
                            <span class="badge badge-danger application-status-pill">
                                ⛔ No longer accepting applications
                            </span>
                        </div>
                    @else
                        <div class="mb-3">
                            <span class="badge badge-success application-status-pill" style="background-color: #28a745;">
                                 ☑️Actively reviewing applicants
                            </span>
                        </div>
                    @endif

                    {{-- Skills Required Section --}}
                    <div>
                        <h4 class="section-title">Skills Required</h4>
                        <div class="skills-container">
                            @forelse($internship->skills as $skill)
                                <span class="skill-bubble">{{ $skill->name }}</span>
                            @empty
                                <p class="text-secondary" style="font-size: 0.9rem;">No specific skills listed.</p>
                            @endforelse
                        </div>
                    </div>

                    <div>
                        <h4 class="section-title">Job Description</h4>
                        <p class="text-secondary" style="font-size: 0.9rem;">{{ $internship->job_description }}</p>
                    </div>

                    <div>
                        <h4 class="section-title">Responsibilities of the Candidate</h4>
                        <ul class="responsibilities-list">
                            @foreach(explode(',', $internship->responsibilities) as $responsibility)
                                <li>{{ trim($responsibility) }}</li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="mt-3 pt-3 border-top">
                        @if($isDeadlinePassed)
                            <a href="#" class="btn applied text-white " disabled style="pointer-events: none;">
                                <i class="fas fa-times-circle mr-2"></i> Applications Closed
                            </a>
                        @elseif(isset($hasApplied) && $hasApplied)
                            <a href="#" id="applyWithCvBtn" class="btn applied text-white " disabled style="pointer-events: none;">
                                <i class="fas fa-check mr-2"></i> Applied
                            </a>
                        @else
                            <a href="mailto:{{ $internship->email }}" id="applyViaEmailBtn" class="btn btn-primary">
                                <i class="fas fa-envelope mr-2"></i> Apply via Email
                            </a>
                            <a href="#" id="applyWithCvBtn" data-toggle="modal" data-target="#applyWithCvModal" class="btn btn-success">
                                <i class="fas fa-file-alt mr-2"></i> Apply with CV
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <h4 class="mb-3" style="font-weight: 600;">Recommended Internships</h4>
            @foreach($similarInternships as $similar)
            @php
                // Filter out the current page's color from the palette for recommendations
                $recommendationColors = array_diff($colors, [$bgColor]);
                if (empty($recommendationColors)) $recommendationColors = $colors; // Fallback if all colors are the same
                // Cycle through the remaining colors for each card
                $color = array_values($recommendationColors)[$loop->index % count($recommendationColors)];
            @endphp
            <div class="card recommended-card" style="background-color: {{ $color }};">
                <div class="card-body">
                    <h5 class="card-title">{{ $similar->title }}</h5>
                    <h6 class="card-subtitle mb-2 text-muted" style="font-size: 0.8rem;">{{ $similar->company_name }} | {{ $similar->location }}</h6>
                    <p class="card-text text-secondary">{{ $similar->short_description }}</p>
                    <a href="{{ route('internship.more', $similar->id) }}?color={{ ltrim($color, '#') }}" class="btn-details mt-auto" style="align-self: flex-end;">
                        Details
                        <span class="icon-circle">
                            <i class="fas fa-chevron-right"></i>
                        </span>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<!-- CV Upload Modal -->
<div class="modal fade" id="applyWithCvModal" tabindex="-1" role="dialog" aria-labelledby="applyWithCvLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="applyWithCvLabel">Apply with CV</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="cvUploadForm" action="{{ route('internship.apply', $internship->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label for="cv">Upload Your CV (PDF, DOC, DOCX):</label>
                        <div class="custom-file">
                             <input type="file" name="cv" id="cv" class="custom-file-input" required accept=".pdf,.doc,.docx">
                             <label class="custom-file-label" for="cv">Choose file...</label>
                        </div>
                        <small class="form-text text-muted">Maximum file size: 2MB</small>
                    </div>
                    <button type="submit" class="btn btn-success btn-block mt-4" id="submitBtn">
                        <span id="submitText">Submit Application</span>
                        <span id="submitSpinner" class="spinner-border spinner-border-sm ml-2" role="status" style="display: none;"></span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Success Modal -->
<div class="modal fade" id="applicationSuccessModal" tabindex="-1" role="dialog" aria-labelledby="applicationSuccessLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-body text-center p-4">
                <div class="mb-3">
                    <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
                </div>
                <h5 class="modal-title mb-3" id="applicationSuccessLabel">Application Submitted!</h5>
                <p class="text-muted">Your CV has been sent successfully. We will get back to you shortly.</p>
                <button type="button" class="btn btn-primary mt-2" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Error Modal -->
<div class="modal fade" id="applicationErrorModal" tabindex="-1" role="dialog" aria-labelledby="applicationErrorLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-body text-center p-4">
                <div class="mb-3">
                    <i class="fas fa-exclamation-circle text-danger" style="font-size: 4rem;"></i>
                </div>
                <h5 class="modal-title mb-3" id="applicationErrorLabel">Application Failed</h5>
                <p class="text-muted" id="errorMessage">Something went wrong. Please try again.</p>
                <button type="button" class="btn btn-primary mt-2" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.0.6/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.5.1/dist/confetti.browser.min.js"></script>

<script>
$(document).ready(function() {
    // Show success message if redirected after successful application
    @if(session('success'))
        showSuccessModal();
    @endif

    // Show error message if there was an error
    @if(session('error'))
        showErrorModal("{{ session('error') }}");
    @endif

    // Script to show the file name in the custom file input
    $('.custom-file-input').on('change', function(e) {
        var fileName = e.target.files[0] ? e.target.files[0].name : 'Choose file...';
        $(this).next('.custom-file-label').html(fileName);
    });

    // Script to handle form submission via AJAX
    $('#cvUploadForm').on('submit', function(e) {
        e.preventDefault();
        
        var form = this;
        var formData = new FormData(form);
        
        // Show loading state
        $('#submitBtn').prop('disabled', true);
        $('#submitText').text('Submitting...');
        $('#submitSpinner').show();
        
        // Hide the CV upload modal
        $('#applyWithCvModal').modal('hide');
        
        // Submit the form via AJAX
        $.ajax({
            url: $(form).attr('action'),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    showSuccessModal();
                } else {
                    showErrorModal(response.message || 'Application failed. Please try again.');
                }
            },
            error: function(xhr, status, error) {
                var errorMessage = 'Error submitting application. Please try again.';
                
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                    var errors = xhr.responseJSON.errors;
                    errorMessage = Object.values(errors).flat().join(', ');
                }
                
                showErrorModal(errorMessage);
                
                // Reset form state and show modal again
                resetFormState();
                $('#applyWithCvModal').modal('show');
            }
        });
    });

    function showSuccessModal() {
        // Show the success modal
        $('#applicationSuccessModal').modal('show');
        
        // --- Celebration Effect ---
        var myCanvas = document.getElementById('confetti-canvas');
        if (myCanvas && window.confetti) {
            var myConfetti = confetti.create(myCanvas, {
                resize: true,
                useWorker: true
            });
            myConfetti({
                particleCount: 150,
                spread: 180,
                origin: { y: 0.6 }
            });
        }
        // --- End Celebration Effect ---

        // Change the "Apply with CV" button to "Applied"
        const applyBtn = $('#applyWithCvBtn');
        applyBtn.html('<i class="fas fa-check mr-2"></i> Applied');
        applyBtn.removeClass('btn-success').addClass('applied').prop('disabled', true);
        applyBtn.css('pointer-events', 'none');
        applyBtn.off('click'); // Remove click handler

        // Hide the "Apply via Email" button
        $('#applyViaEmailBtn').hide();
    }

    function showErrorModal(message) {
        $('#errorMessage').text(message);
        $('#applicationErrorModal').modal('show');
    }

    function resetFormState() {
        $('#submitBtn').prop('disabled', false);
        $('#submitText').text('Submit Application');
        $('#submitSpinner').hide();
    }

    // Reset form state when modal is shown
    $('#applyWithCvModal').on('show.bs.modal', function() {
        resetFormState();
    });

    // Reset file input when modal is hidden
    $('#applyWithCvModal').on('hidden.bs.modal', function() {
        $('#cv').val('');
        $('.custom-file-label').html('Choose file...');
        resetFormState();
    });
});
</script>

@endsection