@extends('frontend.layouts.master')

@section('styles')
    <style>
        .theme_credential, .theme_details, .theme_details h6{
            font-size: 14px;
        }
    </style>
@endsection

@section('content')

    <!-- Page Header Start -->
    <div class="container-fluid page-header py-5 mb-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container text-center py-5">
            <h1 class="display-4 text-white animated slideInDown mb-3">Courier Management</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a class="text-white" href="#">Home</a></li>
                    <li class="breadcrumb-item"><a class="text-white" href="#">Pages</a></li>
                    <li class="breadcrumb-item text-primary active" aria-current="page">Courier Management</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->


    <!-- Service Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-8">
                    <div class="card border-0 shadow">
                        <div class="card-body">
                            <h6 class="section-title bg-white text-start text-primary pe-3">COURIER MANAGEMENT</h6>
                            <h5 class="mb-4">Digital Courier Service</h5>
                            <img class="img-fluid rounded mb-4 w-100" src="{{ asset('/frontend') }}/img/products/courier.png"  alt="">

                            <p>It is a  laravel courier management application for organizing last-mile delivery operations. This application involves scheduling order deliveries and assigning them to couriers, overseeing operations, planning and optimizing routes, overseeing vehicles, managing fuel, and handling courier expense approvals.</p>
                            <h5>Demo</h5>
                            <hr>
                            <ul class="list-unstyled theme_credential">
                                <li>
                                    <strong>Check Demo:</strong>
                                    <a href="https://courier.orangesoftbd.org" target="_blank" rel="nofollow">https://courier.orangesoftbd.org/</a>
                                </li>
                            </ul>
                            <h5>Credential</h5>
                            <hr>
                            <h6>Admin Credential</h6>
                            <ul class="list-unstyled theme_credential">
                                <li>
                                <li>
                                    <strong>Admin Login Page:</strong>
                                    <a href="https://courier.orangesoftbd.org/admin/login" target="_blank" rel="nofollow">https://courier.orangesoftbd.org/admin/login</a>
                                </li>
                                </li>
                                <li>
                                    <strong>Email:</strong> admin@bytecode.com
                                </li>
                                <li>
                                    <strong>Password:</strong> 12345678
                                </li>
                            </ul>

                            <h6>Merchant Credential</h6>
                            <ul class="list-unstyled theme_credential">
                                <li>
                                    <strong>Check Demo:</strong>
                                    <a href="https://courier.orangesoftbd.org/login" rel="nofollow">https://courier.orangesoftbd.org/login</a>
                                </li>
                                <li>
                                    <strong>ID:</strong> 01974944730
                                </li>
                                <li>
                                    <strong>Password:</strong> 123456
                                </li>
                            </ul>

                            <h6>Delivery Person Credential</h6>
                            <ul class="list-unstyled theme_credential">
                                <li>
                                    <strong>Check Demo:</strong>
                                    <a href="https://courier.orangesoftbd.org/login" rel="nofollow">https://courier.orangesoftbd.org/login</a>
                                </li>
                                <li>
                                    <strong>ID:</strong> 01814123456
                                </li>
                                <li>
                                    <strong>Password:</strong> 123456
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow">
                        <div class="card-header pt-3 bg-white h5">
                            <h5 class="card-title text-uppercase">Features</h5>
                        </div>
                        <div class="theme_details">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item text-muted"><i class="fa fa-check me-3 text-info"></i>  Built with PHP Laravel framework</li>
                                <li class="list-group-item text-muted"><i class="fa fa-check me-3 text-info"></i>Add shipper info, Receiver info and Shipment info. </li>
                                <li class="list-group-item text-muted"><i class="fa fa-check me-3 text-info"></i> Edit/Update Shipment. </li>
                                <li class="list-group-item text-muted"><i class="fa fa-check me-3 text-info"></i>  Report of all customer.</li>
                                <li class="list-group-item text-muted"><i class="fa fa-check me-3 text-info"></i> Report of all consignment.</li>
                                <li class="list-group-item text-muted"><i class="fa fa-check me-3 text-info"></i> Automatic Notifications.</li>
                                <li class="list-group-item text-muted"><i class="fa fa-check me-3 text-info"></i>Contact Us.</li>
                                <li class="list-group-item text-muted"><i class="fa fa-check me-3 text-info"></i>  Advance Search</li>
                                <li class="list-group-item text-muted"><i class="fa fa-check me-3 text-info"></i>  Easy Installation</li>
                                <li class="list-group-item text-muted"><i class="fa fa-check me-3 text-info"></i>  Priority Support</li>
                            </ul>
                        </div>

                    </div>

                    <div class="card mt-5 border-0 shadow">
                        <div class="card-header pt-3 bg-white h5">
                            <h5 class="card-title text-uppercase">Theme Details</h5>
                        </div>
                        <div class="card-body theme_details">
                            <div class="row">
                                <div class="col-sm-5"><h6 class="mb-0">Documentation</h6></div>
                                <div class="col-sm-7 text-secondary"> Well Documented</div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-5"><h6 class="mb-0">Layout</h6></div>
                                <div class="col-sm-7 text-secondary"> Responsive</div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-5"><h6 class="mb-0">Compatible Browsers :</h6></div>
                                <div class="col-sm-7 text-secondary"> IE11, Firefox, Safari, Opera, Chrome, Edge</div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-5"><h6 class="mb-0">Software Version:</h6></div>
                                <div class="col-sm-7 text-secondary"> Laravel-7, PHP-7.4, 8.0</div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Service End -->
@endsection

