@extends('layouts.app')

@section('title', 'Admin - Medicines Management')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Medicines Management</h3>
                    <a href="{{ route('admin.medicines.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i>Add New Medicine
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
                                    <th>Code</th>
                                    <th>Name</th>
                                    <th>Type</th>
                                    <th>Category</th>
                                    <th>Price</th>
                                    <th>Stock</th>
                                    <th>Prescription</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($medicines as $medicine)
                                <tr>
                                    <td>{{ $medicine->id }}</td>
                                    <td><strong>{{ $medicine->code }}</strong></td>
                                    <td>{{ $medicine->name }}</td>
                                    <td><span class="badge bg-info">{{ $medicine->type }}</span></td>
                                    <td><span class="badge bg-secondary">{{ $medicine->category }}</span></td>
                                    <td>${{ number_format($medicine->price, 2) }}</td>
                                    <td>{{ $medicine->stock_quantity }}</td>
                                    <td>
                                        @if($medicine->requires_prescription)
                                            <span class="badge bg-danger">Rx Required</span>
                                        @else
                                            <span class="badge bg-success">OTC</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($medicine->stock_quantity > 0)
                                            <span class="badge bg-success">In Stock</span>
                                        @else
                                            <span class="badge bg-danger">Out of Stock</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ route('admin.medicines.edit', $medicine->id) }}" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.medicines.destroy', $medicine->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this medicine?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="10" class="text-center">No medicines found.</td>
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