@extends('layouts.app')

@section('title', 'Edit Medicine - Admin')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Edit Medicine: {{ $medicine->name }}</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.medicines.update', $medicine->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="code" class="form-label">Medicine Code *</label>
                                    <input type="text" class="form-control @error('code') is-invalid @enderror" 
                                           id="code" name="code" value="{{ old('code', $medicine->code) }}" required>
                                    @error('code')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Medicine Name *</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name', $medicine->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="type" class="form-label">Type *</label>
                                    <select class="form-control @error('type') is-invalid @enderror" id="type" name="type" required>
                                        <option value="">Select Type</option>
                                        <option value="Tablet" {{ old('type', $medicine->type) == 'Tablet' ? 'selected' : '' }}>Tablet</option>
                                        <option value="Capsule" {{ old('type', $medicine->type) == 'Capsule' ? 'selected' : '' }}>Capsule</option>
                                        <option value="Syrup" {{ old('type', $medicine->type) == 'Syrup' ? 'selected' : '' }}>Syrup</option>
                                        <option value="Injection" {{ old('type', $medicine->type) == 'Injection' ? 'selected' : '' }}>Injection</option>
                                        <option value="Ointment" {{ old('type', $medicine->type) == 'Ointment' ? 'selected' : '' }}>Ointment</option>
                                        <option value="Drops" {{ old('type', $medicine->type) == 'Drops' ? 'selected' : '' }}>Drops</option>
                                    </select>
                                    @error('type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="category" class="form-label">Category *</label>
                                    <select class="form-control @error('category') is-invalid @enderror" id="category" name="category" required>
                                        <option value="">Select Category</option>
                                        <option value="Antibiotic" {{ old('category', $medicine->category) == 'Antibiotic' ? 'selected' : '' }}>Antibiotic</option>
                                        <option value="Pain Relief" {{ old('category', $medicine->category) == 'Pain Relief' ? 'selected' : '' }}>Pain Relief</option>
                                        <option value="Diabetes" {{ old('category', $medicine->category) == 'Diabetes' ? 'selected' : '' }}>Diabetes</option>
                                        <option value="Cholesterol" {{ old('category', $medicine->category) == 'Cholesterol' ? 'selected' : '' }}>Cholesterol</option>
                                        <option value="Supplement" {{ old('category', $medicine->category) == 'Supplement' ? 'selected' : '' }}>Supplement</option>
                                        <option value="Cardiac" {{ old('category', $medicine->category) == 'Cardiac' ? 'selected' : '' }}>Cardiac</option>
                                        <option value="Respiratory" {{ old('category', $medicine->category) == 'Respiratory' ? 'selected' : '' }}>Respiratory</option>
                                    </select>
                                    @error('category')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description *</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="3" required>{{ old('description', $medicine->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="price" class="form-label">Price ($) *</label>
                                    <input type="number" step="0.01" class="form-control @error('price') is-invalid @enderror" 
                                           id="price" name="price" value="{{ old('price', $medicine->price) }}" required>
                                    @error('price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="stock_quantity" class="form-label">Stock Quantity *</label>
                                    <input type="number" class="form-control @error('stock_quantity') is-invalid @enderror" 
                                           id="stock_quantity" name="stock_quantity" value="{{ old('stock_quantity', $medicine->stock_quantity) }}" required>
                                    @error('stock_quantity')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="expiry_date" class="form-label">Expiry Date *</label>
                                    <input type="date" class="form-control @error('expiry_date') is-invalid @enderror" 
                                           id="expiry_date" name="expiry_date" value="{{ old('expiry_date', $medicine->expiry_date->format('Y-m-d')) }}" required>
                                    @error('expiry_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="manufacturer" class="form-label">Manufacturer *</label>
                                    <input type="text" class="form-control @error('manufacturer') is-invalid @enderror" 
                                           id="manufacturer" name="manufacturer" value="{{ old('manufacturer', $medicine->manufacturer) }}" required>
                                    @error('manufacturer')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="image" class="form-label">Image URL</label>
                                    <input type="text" class="form-control @error('image') is-invalid @enderror" 
                                           id="image" name="image" value="{{ old('image', $medicine->image) }}" placeholder="Optional">
                                    @error('image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="requires_prescription" 
                                       name="requires_prescription" value="1" {{ old('requires_prescription', $medicine->requires_prescription) ? 'checked' : '' }}>
                                <label class="form-check-label" for="requires_prescription">
                                    Requires Prescription
                                </label>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i>Update Medicine
                            </button>
                            <a href="{{ route('admin.medicines.index') }}" class="btn btn-secondary">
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