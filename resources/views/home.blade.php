@extends('layouts.app')

@section('title', 'Providence Clinic - Advanced Healthcare Solutions')

@section('content')
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-4 fw-bold mb-4">Advanced Healthcare Solutions</h1>
                    <p class="lead mb-4">Providing cutting-edge medical equipment, quality pharmaceuticals, and comprehensive educational programs for modern healthcare facilities.</p>
                    <div class="d-flex gap-3 justify-content-center flex-wrap">
                        <a href="{{ route('scientific.apparatus') }}" class="btn btn-light btn-lg">Explore Equipment</a>
                        <a href="{{ route('contact') }}" class="btn btn-outline-light btn-lg">Contact Us</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Introduction Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 mx-auto">
                    <h2 class="section-title text-center">Welcome to Providence Clinic</h2>
                    <div class="row">
                        <div class="col-md-6">
                            <p class="mb-4">From the beginning in the scientific laboratories and research establishments, computers have become essential for modern business and industry. Today their presence is felt in all ways of life including healthcare delivery systems.</p>
                            <p>Computers have very large storing capacity and do not make mistakes. Error in computing is generally due to negligence rather than logical faults. The vital characteristics of each module play a central role in our operations.</p>
                        </div>
                        <div class="col-md-6">
                            <div class="feature-box">
                                <i class="fas fa-brain fa-3x text-primary mb-3"></i>
                                <h5>Smart Technology</h5>
                                <p>Leveraging advanced computing systems for accurate and efficient healthcare solutions.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="section-title text-center">Our Services</h2>
            <div class="row g-4">
                <!-- Scientific Application -->
                <div class="col-md-6 col-lg-3">
                    <div class="service-card card h-100 text-center p-4">
                        <div class="service-icon">
                            <i class="fas fa-microscope"></i>
                        </div>
                        <h5 class="fw-bold">Scientific Equipment</h5>
                        <p class="text-muted">Advanced medical apparatus including microscopes, ECG machines, cardiac monitors, and more.</p>
                        <a href="{{ route('scientific.apparatus') }}" class="btn btn-primary mt-auto">Learn More</a>
                    </div>
                </div>

                <!-- Medical Application -->
                <div class="col-md-6 col-lg-3">
                    <div class="service-card card h-100 text-center p-4">
                        <div class="service-icon">
                            <i class="fas fa-pills"></i>
                        </div>
                        <h5 class="fw-bold">Pharmaceuticals</h5>
                        <p class="text-muted">Quality medicines properly categorized with detailed information and specifications.</p>
                        <a href="{{ route('medicines') }}" class="btn btn-primary mt-auto">Explore Medicines</a>
                    </div>
                </div>

                <!-- Education Application -->
                <div class="col-md-6 col-lg-3">
                    <div class="service-card card h-100 text-center p-4">
                        <div class="service-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <h5 class="fw-bold">Education & Training</h5>
                        <p class="text-muted">Seminars, lectures, and practical sessions conducted by experienced medical professionals.</p>
                        <a href="{{ route('education') }}" class="btn btn-primary mt-auto">View Programs</a>
                    </div>
                </div>

                <!-- Business Application -->
                <div class="col-md-6 col-lg-3">
                    <div class="service-card card h-100 text-center p-4">
                        <div class="service-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h5 class="fw-bold">Business Solutions</h5>
                        <p class="text-muted">Supply chain management for medicines and scientific equipment with detailed reporting.</p>
                        <a href="{{ route('contact') }}" class="btn btn-primary mt-auto">Get Quote</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2 class="section-title">Why Choose Providence Clinic?</h2>
                    <div class="d-flex mb-4">
                        <div class="flex-shrink-0">
                            <i class="fas fa-check-circle text-success fa-2x"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5>Quality Assurance</h5>
                            <p class="text-muted">All our products meet international quality standards and certifications.</p>
                        </div>
                    </div>
                    <div class="d-flex mb-4">
                        <div class="flex-shrink-0">
                            <i class="fas fa-shipping-fast text-primary fa-2x"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5>Fast Delivery</h5>
                            <p class="text-muted">Quick and reliable delivery services across the region.</p>
                        </div>
                    </div>
                    <div class="d-flex mb-4">
                        <div class="flex-shrink-0">
                            <i class="fas fa-headset text-info fa-2x"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5>24/7 Support</h5>
                            <p class="text-muted">Round-the-clock customer support and technical assistance.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <img src="https://images.unsplash.com/photo-1586773860418-d37222d8fce3?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Medical Equipment" class="img-fluid rounded shadow">
                </div>
            </div>
        </div>
    </section>

    <!-- News & Updates Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="section-title text-center">Latest Updates</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <img src="https://images.unsplash.com/photo-1559757175-0eb30cd8c063?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" class="card-img-top" alt="New Equipment">
                        <div class="card-body">
                            <h5 class="card-title">New Medical Equipment Arrival</h5>
                            <p class="card-text text-muted">We have recently added advanced cardiac monitoring equipment to our inventory.</p>
                            <small class="text-primary"><i class="fas fa-calendar me-1"></i>October 15, 2024</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <img src="https://images.unsplash.com/photo-1576091160399-112ba8d25d1f?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" class="card-img-top" alt="Educational Seminar">
                        <div class="card-body">
                            <h5 class="card-title">Educational Seminar</h5>
                            <p class="card-text text-muted">Join our free seminar on "Advanced Medical Technologies" on November 15th, 2024.</p>
                            <small class="text-primary"><i class="fas fa-calendar me-1"></i>November 15, 2024</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <img src="https://images.unsplash.com/photo-1584982751601-97c24c3c6c67?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" class="card-img-top" alt="New Medicines">
                        <div class="card-body">
                            <h5 class="card-title">New Medicine Categories</h5>
                            <p class="card-text text-muted">Expanded our pharmaceutical range with new specialized medicine categories.</p>
                            <small class="text-primary"><i class="fas fa-calendar me-1"></i>September 28, 2024</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection