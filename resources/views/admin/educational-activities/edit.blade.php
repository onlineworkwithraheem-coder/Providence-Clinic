@extends('layouts.app')

@section('title', 'Edit Educational Activity - Admin')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Edit Activity: {{ $educationalActivity->title }}</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.educational-activities.update', $educationalActivity) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="title" class="form-label">Activity Title *</label>
                                    <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                           id="title" name="title" value="{{ old('title', $educationalActivity->title) }}" required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="type" class="form-label">Activity Type *</label>
                                    <select class="form-control @error('type') is-invalid @enderror" id="type" name="type" required>
                                        <option value="">Select Type</option>
                                        <option value="Seminar" {{ old('type', $educationalActivity->type) == 'Seminar' ? 'selected' : '' }}>Seminar</option>
                                        <option value="Workshop" {{ old('type', $educationalActivity->type) == 'Workshop' ? 'selected' : '' }}>Workshop</option>
                                        <option value="Lecture" {{ old('type', $educationalActivity->type) == 'Lecture' ? 'selected' : '' }}>Lecture</option>
                                        <option value="Practical" {{ old('type', $educationalActivity->type) == 'Practical' ? 'selected' : '' }}>Practical Session</option>
                                        <option value="Conference" {{ old('type', $educationalActivity->type) == 'Conference' ? 'selected' : '' }}>Conference</option>
                                        <option value="Webinar" {{ old('type', $educationalActivity->type) == 'Webinar' ? 'selected' : '' }}>Webinar</option>
                                    </select>
                                    @error('type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description *</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="4" required>{{ old('description', $educationalActivity->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="date_time" class="form-label">Date & Time *</label>
                                    <input type="datetime-local" class="form-control @error('date_time') is-invalid @enderror" 
                                           id="date_time" name="date_time" value="{{ old('date_time', $educationalActivity->date_time->format('Y-m-d\TH:i')) }}" required>
                                    @error('date_time')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="duration" class="form-label">Duration *</label>
                                    <input type="text" class="form-control @error('duration') is-invalid @enderror" 
                                           id="duration" name="duration" value="{{ old('duration', $educationalActivity->duration) }}" 
                                           placeholder="e.g., 2 hours, 1 day, 3 days" required>
                                    @error('duration')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="instructor" class="form-label">Instructor *</label>
                                    <input type="text" class="form-control @error('instructor') is-invalid @enderror" 
                                           id="instructor" name="instructor" value="{{ old('instructor', $educationalActivity->instructor) }}" required>
                                    @error('instructor')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="location" class="form-label">Location *</label>
                                    <input type="text" class="form-control @error('location') is-invalid @enderror" 
                                           id="location" name="location" value="{{ old('location', $educationalActivity->location) }}" required>
                                    @error('location')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="max_participants" class="form-label">Maximum Participants *</label>
                            <input type="number" class="form-control @error('max_participants') is-invalid @enderror" 
                                   id="max_participants" name="max_participants" value="{{ old('max_participants', $educationalActivity->max_participants) }}" 
                                   min="1" required>
                            @error('max_participants')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="is_active" 
                                       name="is_active" value="1" {{ old('is_active', $educationalActivity->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">
                                    Active (Accepting Registrations)
                                </label>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i>Update Activity
                            </button>
                            <a href="{{ route('admin.educational-activities.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-1"></i>Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection