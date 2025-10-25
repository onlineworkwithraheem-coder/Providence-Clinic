@extends('layouts.app')

@section('title', 'Admin - Educational Activities Management')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Educational Activities Management</h3>
                    <a href="{{ route('admin.educational-activities.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i>Add New Activity
                    </a>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Title</th>
                                    <th>Type</th>
                                    <th>Date & Time</th>
                                    <th>Instructor</th>
                                    <th>Participants</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($activities as $activity)
                                <tr>
                                    <td>{{ $activity->id }}</td>
                                    <td>{{ $activity->title }}</td>
                                    <td>
                                        <span class="badge bg-{{ $activity->type === 'Seminar' ? 'info' : ($activity->type === 'Practical' ? 'success' : ($activity->type === 'Lecture' ? 'warning' : 'secondary')) }}">
                                            {{ $activity->type }}
                                        </span>
                                    </td>
                                    <td>
                                        <small>
                                            {{ $activity->formatted_date }}<br>
                                            {{ $activity->formatted_time }}
                                        </small>
                                    </td>
                                    <td>{{ $activity->instructor }}</td>
                                    <td>{{ $activity->max_participants }}</td>
                                    <td>
                                        @if($activity->is_active)
                                            @if($activity->is_upcoming)
                                                <span class="badge bg-success">Upcoming</span>
                                            @else
                                                <span class="badge bg-secondary">Completed</span>
                                            @endif
                                        @else
                                            <span class="badge bg-danger">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ route('admin.educational-activities.edit', $activity->id) }}" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.educational-activities.destroy', $activity->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this activity?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center">No educational activities found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection