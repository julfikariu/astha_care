@extends('frontend.layouts.master')


@section('content')

    <!-- Page Header Start -->
    <div class="container-fluid page-header py-5 mb-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container text-center py-5">
            <h1 class="display-4 text-white animated slideInDown mb-3">About Us</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a class="text-white" href="#">Home</a></li>
                    <li class="breadcrumb-item"><a class="text-white" href="#">Pages</a></li>
                    <li class="breadcrumb-item text-primary active" aria-current="page">About Us</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->


    <!-- About Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="img-border">
                        <img class="img-fluid" src="{{asset('/frontend')}}/img/about.jpg" alt="">
                    </div>
                </div>
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="h-100">
                        <h6 class="section-title bg-white text-start text-primary pe-3">About Us</h6>
                        <p style="text-align: justify">
                            OneZeroBD Limited is one of the most creative designs, development and innovative IT based Software Company in Bangladesh. We offer professional Educational, Business & Health relevant Software development and service. Our dedicated and enthusiastic team provides professional IT solutions and service that help your business to improve your profile and online presence. We deliver the highest levels of service which help you minimum marketing and low production costs, all without compromising on creativity, quality or results. Our expertise lies in providing a range of services and solutions. We provide you with all those IT solution and services that you need.
                        </p>
                        <p class="mb-4" style="text-align: justify">
                            OneZeroSchool is one of the top most innovative educational institute management software in Bangladesh. It is totally web based software. It is help you to fully Automation and Digitalization of your educational institute like School, College, Vocational, Polytechnic, Madrasaha and also Training Center. If you use it you haven’t no need others website or software to manage your institute (all-in-one). It is help to increase the administrative and academic performance & efficiency of Teachers, Students and also others staffs. It is so user friendly.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->
    <!-- Feature Start -->
    {{--<div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="h-100">
                        <h6 class="section-title bg-white text-start text-primary pe-3">Why Choose Us</h6>
                        <p class="mb-4" style="text-align: justify">
                            OneZeroBD Limited is one of the most creative designs, development and innovative IT based Software Company in Bangladesh. We offer professional Educational, Business & Health relevant Software development and service. Our dedicated and enthusiastic team provides professional IT solutions and service that help your business to improve your profile and online presence. We deliver the highest levels of service which help you minimum marketing and low production costs, all without compromising on creativity, quality or results. Our expertise lies in providing a range of services and solutions. We provide you with all those IT solution and services that you need. OneZeroSchool is one of the top most innovative educational institute management software in Bangladesh. It is totally web based software. It is help you to fully Automation and Digitalization of your educational institute like School, College, Vocational, Polytechnic, Madrasaha and also Training Center. If you use it you haven’t no need others website or software to manage your institute (all-in-one). It is help to increase the administrative and academic performance & efficiency of Teachers, Students and also others staffs. It is so user friendly.
                        </p>
                    </div>
                </div>
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="img-border">
                        <img class="img-fluid" src="{{asset('/frontend')}}/img/feature.jpg" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>--}}
    <!-- Feature End -->

@endsection
