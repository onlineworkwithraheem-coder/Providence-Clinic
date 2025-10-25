@extends('layouts.app')

@section('title', 'Edit Scientific Apparatus - Admin')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Edit Apparatus: {{ $scientificApparatus->name }}</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.scientific-apparatus.update', $scientificApparatus) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Apparatus Name *</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name', $scientificApparatus->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="category" class="form-label">Category *</label>
                                    <select class="form-control @error('category') is-invalid @enderror" id="category" name="category" required>
                                        <option value="">Select Category</option>
                                        <option value="Laboratory Equipment" {{ old('category', $scientificApparatus->category) == 'Laboratory Equipment' ? 'selected' : '' }}>Laboratory Equipment</option>
                                        <option value="Cardiology" {{ old('category', $scientificApparatus->category) == 'Cardiology' ? 'selected' : '' }}>Cardiology</option>
                                        <option value="Vital Signs" {{ old('category', $scientificApparatus->category) == 'Vital Signs' ? 'selected' : '' }}>Vital Signs</option>
                                        <option value="Examination Equipment" {{ old('category', $scientificApparatus->category) == 'Examination Equipment' ? 'selected' : '' }}>Examination Equipment</option>
                                        <option value="Diagnostic Equipment" {{ old('category', $scientificApparatus->category) == 'Diagnostic Equipment' ? 'selected' : '' }}>Diagnostic Equipment</option>
                                        <option value="Surgical Equipment" {{ old('category', $scientificApparatus->category) == 'Surgical Equipment' ? 'selected' : '' }}>Surgical Equipment</option>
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
                                      id="description" name="description" rows="3" required>{{ old('description', $scientificApparatus->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="specifications" class="form-label">Specifications *</label>
                            <textarea class="form-control @error('specifications') is-invalid @enderror" 
                                      id="specifications" name="specifications" rows="3" required>{{ old('specifications', $scientificApparatus->specifications) }}</textarea>
                            @error('specifications')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="price" class="form-label">Price ($) *</label>
                                    <input type="number" step="0.01" class="form-control @error('price') is-invalid @enderror" 
                                           id="price" name="price" value="{{ old('price', $scientificApparatus->price) }}" required>
                                    @error('price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="stock_quantity" class="form-label">Stock Quantity *</label>
                                    <input type="number" class="form-control @error('stock_quantity') is-invalid @enderror" 
                                           id="stock_quantity" name="stock_quantity" value="{{ old('stock_quantity', $scientificApparatus->stock_quantity) }}" required>
                                    @error('stock_quantity')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label">Image URL</label>
                            <input type="text" class="form-control @error('image') is-invalid @enderror" 
                                   id="image" name="image" value="{{ old('image', $scientificApparatus->image) }}" 
                                   placeholder="Paste image URL from Unsplash.com">
                            <small class="form-text text-muted">
                                Get free images from <a href="https://unsplash.com" target="_blank">Unsplash.com</a>
                            </small>
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="is_available" 
                                       name="is_available" value="1" {{ old('is_available', $scientificApparatus->is_available) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_available">
                                    Available for Sale
                                </label>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i>Update Apparatus
                            </button>
                            <a href="{{ route('admin.scientific-apparatus.index') }}" class="btn btn-secondary">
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