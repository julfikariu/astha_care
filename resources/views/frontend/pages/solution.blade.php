@extends('frontend.layouts.master')


@section('content')

    <!-- Page Header Start -->
    <div class="container-fluid page-header py-5 mb-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container text-center py-5">
            <h1 class="display-4 text-white animated slideInDown mb-3">Our Solutions</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a class="text-white" href="#">Home</a></li>
                    <li class="breadcrumb-item"><a class="text-white" href="#">Pages</a></li>
                    <li class="breadcrumb-item text-primary active" aria-current="page">Solutions</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->


   <!-- Project Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
                <h6 class="section-title bg-white text-center text-primary px-3">Our Projects</h6>
                <h1 class="display-6 mb-4">Learn More About Our Complete Projects</h1>
            </div>
            <div class="owl-carousel project-carousel wow fadeInUp" data-wow-delay="0.1s">
                <div class="project-item border rounded h-100 p-4 text-center" data-dot="01">
                    <div class="position-relative mb-4">
                        <img class="img-fluid rounded img-height-11" src="{{ asset('/uploads') }}/projects/EM-06-1.jpg"  alt="">
                        <a href="{{ route('ecommerce_product.details') }}"><i class="fa fa-eye fa-2x"></i></a>
                    </div>
                    <h6>Educational Institute Management</h6>
                    <span class="small">Now world is on your hand. This is not dream, it is real now by the availability of technology.</span>
                </div>
                <div class="project-item border rounded h-100 p-4 text-center" data-dot="02">
                    <div class="position-relative mb-4">
                        <img class="img-fluid rounded img-height-11" src="{{ asset('/uploads') }}/projects/HM-01-1.jpg" alt="">
                        <a href="{{ route('clinic_management.details') }}"><i class="fa fa-eye fa-2x"></i></a>
                    </div>
                    <h6>Hospital Management System</h6>
                    <span class="small">A Hospital Management System (HMS) is an element of health informatics that focuses mainly</span>
                </div>
                <div class="project-item border rounded h-100 p-4 text-center" data-dot="03">
                    <div class="position-relative mb-4">
                        <img class="img-fluid rounded img-height-11" src="{{ asset('/uploads') }}/projects/ERP-05-1.jpg" alt="">
                        <a href="{{ route('inventory_management.details') }}"><i class="fa fa-eye fa-2x"></i></a>
                    </div>
                    <h6>ERP Solution</h6>
                    <span class="small">OneZeroBD Limited is ready to help organizations take advantage of the changing economic tide</span>
                </div>
            </div>
        </div>
    </div>
    <!-- Project End -->
    <!-- Service End -->
@endsection