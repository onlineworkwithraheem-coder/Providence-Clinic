@extends('layouts.app')

@section('title', 'Scientific Equipment - Providence Clinic')

@section('content')
    <!-- Hero Section -->
    <section class="hero-section" style="background: linear-gradient(rgba(42, 157, 244, 0.9), rgba(24, 123, 205, 0.9)), url('https://images.unsplash.com/photo-1559757175-0eb30cd8c063?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1920&q=80'); background-size: cover; background-position: center;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-4 fw-bold mb-4">Scientific Equipment</h1>
                    <p class="lead mb-4">Advanced medical apparatus and laboratory equipment for modern healthcare facilities</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Equipment Section -->
    <section class="py-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="section-title">Our Equipment Collection</h2>
                    <p class="text-muted">High-quality scientific apparatus for accurate diagnostics and research</p>
                </div>
            </div>

            <div class="row g-4">
                @foreach($apparatus as $item)
                <div class="col-md-6 col-lg-4">
                    <div class="card service-card h-100">
                        <img src="{{ $item->image_url }}" class="card-img-top" alt="{{ $item->name }}" style="height: 250px; object-fit: cover;">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="card-title fw-bold">{{ $item->name }}</h5>
                                <span class="badge bg-primary">{{ $item->category }}</span>
                            </div>
                            <p class="card-text text-muted flex-grow-1">{{ Str::limit($item->description, 120) }}</p>
                            
                            <div class="specifications mb-3">
                                <small class="text-muted">
                                    <i class="fas fa-info-circle me-1"></i>
                                    {{ Str::limit($item->specifications, 80) }}
                                </small>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <div>
                                    <h5 class="text-primary mb-0">${{ number_format($item->price, 2) }}</h5>
                                    <small class="text-muted">
                                        @if($item->stock_quantity > 0)
                                            <span class="text-success">In Stock ({{ $item->stock_quantity }})</span>
                                        @else
                                            <span class="text-danger">Out of Stock</span>
                                        @endif
                                    </small>
                                </div>
                                @if($item->is_available && $item->stock_quantity > 0)
                                    <button class="btn btn-primary btn-sm">
                                        <i class="fas fa-shopping-cart me-1"></i>Inquire
                                    </button>
                                @else
                                    <button class="btn btn-secondary btn-sm" disabled>
                                        <i class="fas fa-clock me-1"></i>Unavailable
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            @if($apparatus->isEmpty())
            <div class="text-center py-5">
                <i class="fas fa-microscope fa-4x text-muted mb-3"></i>
                <h4 class="text-muted">No equipment available at the moment</h4>
                <p class="text-muted">Please check back later for updates</p>
            </div>
            @endif
        </div>
    </section>

    <!-- Categories Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 mx-auto">
                    <h2 class="section-title text-center">Equipment Categories</h2>
                    <div class="row g-4">
                        @php
                            $categories = [
                                ['icon' => 'fa-microscope', 'name' => 'Laboratory Equipment', 'count' => $apparatus->where('category', 'Laboratory Equipment')->count()],
                                ['icon' => 'fa-heart-pulse', 'name' => 'Cardiology', 'count' => $apparatus->where('category', 'Cardiology')->count()],
                                ['icon' => 'fa-stethoscope', 'name' => 'Vital Signs', 'count' => $apparatus->where('category', 'Vital Signs')->count()],
                                ['icon' => 'fa-bed', 'name' => 'Examination Equipment', 'count' => $apparatus->where('category', 'Examination Equipment')->count()],
                            ];
                        @endphp
                        
                        @foreach($categories as $category)
                        <div class="col-md-6 col-lg-3">
                            <div class="feature-box text-center">
                                <i class="fas {{ $category['icon'] }} fa-3x text-primary mb-3"></i>
                                <h5>{{ $category['name'] }}</h5>
                                <p class="text-muted mb-0">{{ $category['count'] }} items available</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection