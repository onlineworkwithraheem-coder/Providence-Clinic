@extends('layouts.app')

@section('title', 'About Us - Providence Clinic')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">About Providence Clinic</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 text-center">
                            <img src="https://via.placeholder.com/300x200/007bff/ffffff?text=Clinic" alt="Providence Clinic" class="img-fluid rounded mb-3">
                        </div>
                        <div class="col-md-8">
                            <h4>Our Mission</h4>
                            <p>To provide advanced healthcare solutions through cutting-edge technology and quality medical supplies.</p>
                            
                            <h4>Our Vision</h4>
                            <p>To be the leading provider of medical equipment and pharmaceutical supplies in the region.</p>
                            
                            <h4>Our Values</h4>
                            <ul>
                                <li>Quality and Excellence</li>
                                <li>Innovation and Technology</li>
                                <li>Customer Satisfaction</li>
                                <li>Professional Integrity</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection