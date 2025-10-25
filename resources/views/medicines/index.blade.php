@extends('layouts.app')

@section('title', 'Medicines - Providence Clinic')

@section('content')
    <!-- Hero Section -->
    <section class="hero-section" style="background: linear-gradient(rgba(42, 157, 244, 0.9), rgba(24, 123, 205, 0.9)), url('https://images.unsplash.com/photo-1585435557343-3b092031d5ad?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1920&q=80'); background-size: cover; background-position: center;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-4 fw-bold mb-4">Pharmaceutical Medicines</h1>
                    <p class="lead mb-4">Quality medicines and pharmaceutical products for comprehensive healthcare</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Medicines Section -->
    <section class="py-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="section-title">Our Medicine Collection</h2>
                    <p class="text-muted">Carefully curated pharmaceutical products meeting quality standards</p>
                </div>
            </div>

            <!-- Category Filter -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="d-flex flex-wrap gap-2 justify-content-center">
                        <button class="btn btn-outline-primary active" data-filter="all">All Medicines</button>
                        @foreach($categories as $category)
                        <button class="btn btn-outline-primary" data-filter="{{ Str::slug($category) }}">
                            {{ $category }}
                        </button>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="row g-4" id="medicines-container">
                @foreach($medicines as $medicine)
                <div class="col-md-6 col-lg-4 medicine-item" data-category="{{ Str::slug($medicine->category) }}">
                    <div class="card service-card h-100">
                        <div class="position-relative">
                            <img src="{{ $medicine->image_url }}" class="card-img-top" alt="{{ $medicine->name }}" style="height: 250px; object-fit: cover;">
                            @if($medicine->requires_prescription)
                            <span class="position-absolute top-0 end-0 badge bg-danger m-2">
                                <i class="fas fa-prescription me-1"></i>Rx
                            </span>
                            @else
                            <span class="position-absolute top-0 end-0 badge bg-success m-2">
                                <i class="fas fa-shopping-cart me-1"></i>OTC
                            </span>
                            @endif
                        </div>
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="card-title fw-bold">{{ $medicine->name }}</h5>
                                <span class="badge bg-info">{{ $medicine->type }}</span>
                            </div>
                            
                            <div class="medicine-details mb-3">
                                <div class="d-flex justify-content-between text-sm mb-1">
                                    <span class="text-muted">Code:</span>
                                    <strong>{{ $medicine->code }}</strong>
                                </div>
                                <div class="d-flex justify-content-between text-sm mb-1">
                                    <span class="text-muted">Category:</span>
                                    <span class="badge bg-primary">{{ $medicine->category }}</span>
                                </div>
                                <div class="d-flex justify-content-between text-sm mb-1">
                                    <span class="text-muted">Manufacturer:</span>
                                    <strong>{{ $medicine->manufacturer }}</strong>
                                </div>
                                <div class="d-flex justify-content-between text-sm mb-1">
                                    <span class="text-muted">Expiry:</span>
                                    <strong class="{{ $medicine->expiry_date->isPast() ? 'text-danger' : 'text-success' }}">
                                        {{ $medicine->expiry_date->format('M Y') }}
                                    </strong>
                                </div>
                            </div>

                            <p class="card-text text-muted flex-grow-1 small">
                                {{ Str::limit($medicine->description, 100) }}
                            </p>
                            
                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <div>
                                    <h5 class="text-primary mb-0">${{ number_format($medicine->price, 2) }}</h5>
                                    <small class="text-muted">
                                        @if($medicine->stock_quantity > 0)
                                            <span class="text-success">In Stock ({{ $medicine->stock_quantity }})</span>
                                        @else
                                            <span class="text-danger">Out of Stock</span>
                                        @endif
                                    </small>
                                </div>
                                @if($medicine->stock_quantity > 0)
                                    <button class="btn btn-primary btn-sm">
                                        <i class="fas fa-cart-plus me-1"></i>Add to Cart
                                    </button>
                                @else
                                    <button class="btn btn-secondary btn-sm" disabled>
                                        <i class="fas fa-clock me-1"></i>Out of Stock
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            @if($medicines->isEmpty())
            <div class="text-center py-5">
                <i class="fas fa-pills fa-4x text-muted mb-3"></i>
                <h4 class="text-muted">No medicines available at the moment</h4>
                <p class="text-muted">Please check back later for updates</p>
            </div>
            @endif
        </div>
    </section>

    <!-- Prescription Info Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="alert alert-info">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-info-circle fa-2x"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h5>Prescription Information</h5>
                                <p class="mb-0">
                                    <strong>Rx</strong> indicates prescription-required medicines. 
                                    <strong>OTC</strong> indicates over-the-counter medicines available without prescription.
                                    Please consult with healthcare professionals before using any medication.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterButtons = document.querySelectorAll('[data-filter]');
    const medicineItems = document.querySelectorAll('.medicine-item');

    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            const filter = this.getAttribute('data-filter');
            
            // Update active button
            filterButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            
            // Filter items
            medicineItems.forEach(item => {
                if (filter === 'all' || item.getAttribute('data-category') === filter) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
});
</script>
@endpush