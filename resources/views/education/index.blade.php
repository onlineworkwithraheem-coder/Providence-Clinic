@extends('layouts.app')

@section('title', 'Education & Training - Providence Clinic')

@section('content')
    <!-- Hero Section -->
    <section class="hero-section" style="background: linear-gradient(rgba(42, 157, 244, 0.9), rgba(24, 123, 205, 0.9)), url('https://images.unsplash.com/photo-1576091160399-112ba8d25d1f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1920&q=80'); background-size: cover; background-position: center;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-4 fw-bold mb-4">Education & Training</h1>
                    <p class="lead mb-4">Professional development programs, seminars, and practical training sessions</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Educational Activities Section -->
    <section class="py-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="section-title">Upcoming Activities</h2>
                    <p class="text-muted">Join our educational programs to enhance your medical knowledge and skills</p>
                </div>
            </div>

            <div class="row g-4">
                @foreach($activities as $activity)
                <div class="col-lg-6">
                    <div class="card service-card h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h5 class="card-title fw-bold text-primary">{{ $activity->title }}</h5>
                                    <span class="badge bg-{{ $activity->type === 'Seminar' ? 'info' : ($activity->type === 'Practical' ? 'success' : ($activity->type === 'Lecture' ? 'warning' : 'secondary')) }}">
                                        {{ $activity->type }}
                                    </span>
                                </div>
                                @if($activity->is_upcoming)
                                    <span class="badge bg-success">Upcoming</span>
                                @else
                                    <span class="badge bg-secondary">Completed</span>
                                @endif
                            </div>
                            
                            <p class="card-text text-muted mb-3">{{ $activity->description }}</p>
                            
                            <div class="activity-details">
                                <div class="row text-sm">
                                    <div class="col-md-6 mb-2">
                                        <i class="fas fa-calendar-alt text-primary me-2"></i>
                                        <strong>Date:</strong> {{ $activity->formatted_date }}
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <i class="fas fa-clock text-primary me-2"></i>
                                        <strong>Time:</strong> {{ $activity->formatted_time }}
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <i class="fas fa-user-tie text-primary me-2"></i>
                                        <strong>Instructor:</strong> {{ $activity->instructor }}
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <i class="fas fa-map-marker-alt text-primary me-2"></i>
                                        <strong>Location:</strong> {{ $activity->location }}
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <i class="fas fa-hourglass text-primary me-2"></i>
                                        <strong>Duration:</strong> {{ $activity->duration }}
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <i class="fas fa-users text-primary me-2"></i>
                                        <strong>Seats:</strong> {{ $activity->max_participants }} participants
                                    </div>
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                @if($activity->is_upcoming)
                                    <button class="btn btn-primary">
                                        <i class="fas fa-calendar-plus me-1"></i>Register Now
                                    </button>
                                @else
                                    <button class="btn btn-outline-secondary" disabled>
                                        <i class="fas fa-check me-1"></i>Completed
                                    </button>
                                @endif
                                <small class="text-muted">
                                    {{ $activity->is_active ? 'Registration Open' : 'Registration Closed' }}
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            @if($activities->isEmpty())
            <div class="text-center py-5">
                <i class="fas fa-graduation-cap fa-4x text-muted mb-3"></i>
                <h4 class="text-muted">No educational activities scheduled</h4>
                <p class="text-muted">Please check back later for upcoming programs</p>
            </div>
            @endif
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 mx-auto">
                    <h2 class="section-title text-center">Training Statistics</h2>
                    <div class="row text-center">
                        <div class="col-md-3 mb-4">
                            <div class="feature-box">
                                <i class="fas fa-users fa-3x text-primary mb-3"></i>
                                <h3 class="text-primary">{{ $totalParticipants }}</h3>
                                <p class="text-muted mb-0">Total Participants</p>
                            </div>
                        </div>
                        <div class="col-md-3 mb-4">
                            <div class="feature-box">
                                <i class="fas fa-calendar-check fa-3x text-success mb-3"></i>
                                <h3 class="text-success">{{ $upcomingActivities }}</h3>
                                <p class="text-muted mb-0">Upcoming Sessions</p>
                            </div>
                        </div>
                        <div class="col-md-3 mb-4">
                            <div class="feature-box">
                                <i class="fas fa-chalkboard-teacher fa-3x text-warning mb-3"></i>
                                <h3 class="text-warning">{{ $totalInstructors }}</h3>
                                <p class="text-muted mb-0">Expert Instructors</p>
                            </div>
                        </div>
                        <div class="col-md-3 mb-4">
                            <div class="feature-box">
                                <i class="fas fa-award fa-3x text-info mb-3"></i>
                                <h3 class="text-info">{{ $completedActivities }}</h3>
                                <p class="text-muted mb-0">Programs Completed</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="section-title">Interested in Our Programs?</h2>
                    <p class="text-muted mb-4">Contact us to learn more about our educational offerings or to schedule custom training for your organization.</p>
                    <div class="d-flex gap-3 justify-content-center flex-wrap">
                        <a href="{{ route('contact') }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-envelope me-2"></i>Contact Us
                        </a>
                        <a href="tel:+15551234567" class="btn btn-outline-primary btn-lg">
                            <i class="fas fa-phone me-2"></i>Call Now
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection