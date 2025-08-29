@extends('layouts.app')
<link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900&display=swap"
    rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;500;600;700&display=swap" rel="stylesheet">
@section('content')
<!-- ofcanvus menu start -->
<div class="at_offcanvus_menu position-fixed">
    <button class="at-offcanvus-close"><i class="fa-solid fa-xmark"></i></button>
    <a href="#" class="logo-wrapper d-inline-block mb-5"><img src="{{ asset('assets/img/logo-black.png') }}"
            alt="logo"></a>
    <div class="offcanvus-content">
        <h4 class="mb-4">About Us</h4>
        <p>Explain to you how all this mistaken denouncing pleasure and praising pain was born and we will give you a
            complete account of the system, and expound the actual teachings.</p>
        <p>Mistaken denouncing pleasure and praising pain was born and we will give you complete account of the system
            expound.</p>
        <a href="#" class="btn btn-primary mt-4">About Us</a>
    </div>
    <div class="offcanvus-contact">
        <h4 class="mb-4 mt-5">Contact Info</h4>
        <ul class="at_canvus_address">
            <li>Chicago 12, Melborne City, USA</li>
            <li>+8801682648101</li>
            <li>info@example.com</li>
        </ul>
    </div>
    <div class="at_canvus_social mt-4">
        <a href="{{ @$setting->facebook }}" class="social-btn"><i class="fab fa-facebook-f"></i></a>
        <a href="{{ @$setting->instagram }}" class="social-btn"><i class="fab fa-instagram"></i></a>
        <a href="{{ @$setting->whatsapp }}"><i class="fab fa-whatsapp "></i></a>
        <a href="{{ @$setting->twitter }}" class="social-btn"><i class="fab fa-twitter"></i></a>
    </div>
</div>
<!-- ofcanvus menu end -->

<!--hero section start-->
<section class="dealership-hero position-relative overflow-hidden">
    <div class="swiper at-hero-slider-wrapper" data-speed="900">
        <div class="swiper-wrapper">
            @foreach ($slider as $sliders)
            <div class="swiper-slide">
                <div class="dl-hero-single">
                    <div class="container">
                        <div class="at_hero_slider">
                            <div class="row">
                                <div class="col-xl-7">
                                    <div class="at-hero-title">
                                        <span class="at-subtitle text-primary position-relative fw-bold">{{
                                            @$sliders->caption }}</span>
                                        <h1 class="text-white mb-4 mt-3 display-4">{{ @$sliders->title }}</h1>
                                        <p class="mb-30">{{ @$sliders->description }} </p>

                                    </div>
                                </div>
                                <div class="col-xl-5">
                                    <div class="at-hero-banner position-relative mt-4 mt-sm-0">
                                        <img src="{{ asset('storage/' . $sliders->logo) }}" alt="car"
                                            class="at_hero_car">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="swiper-pagination"></div>
    </div>
    <a href="#brands" class="position-absolute btn-scroll-down d-none d-xl-block"><span class="me-2">
            <svg width="49" height="28" viewBox="0 0 49 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M42.5 9L47.715 14.1189M47.715 14.1189L42.5 19.3339M47.715 14.1189H19.5" stroke="#FC0012"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                <rect x="1" y="1" width="32" height="26" rx="13" stroke="#FC0012" stroke-width="2" />
            </svg>
        </span>Scroll Down
    </a>
    <div class="at-header-social d-none d-sm-flex align-items-center position-absolute">
        <span class="title">Follow on</span>
        <ul class="social-list ms-3">
            <li><a href="{{ @$setting->facebook }}"><i class="fab fa-facebook-f"></i></a></li>
            <li><a href="{{ @$setting->twitter }}"><i class="fab fa-twitter"></i></a></li>
            <li><a href="{{ @$setting->whatsapp }}"><i class="fab fa-whatsapp "></i></a></li>
            <li><a href="{{ @$setting->instagram }}"><i class="fab fa-instagram"></i></a></li>
        </ul>
    </div>
</section>
<!--hero section end-->

<!--search box -->
<div class="at-search-box">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="at-search-box-filter bg-white">
                    <ul class="nav nav-tabs border-0 justify-content-center justify-content-sm-start">
                        <li><a href="#all_status" data-bs-toggle="tab" class="active">Book Anytime/Anywhere/Anydistance</a></li>
                        {{-- <li><a href="#all_status" data-bs-toggle="tab" class="active">Self Drive Cars</a></li> --}}
                        {{-- <li><a href="#new_car" data-bs-toggle="tab">Self Drive One Way</a></li> --}}
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="all_status">
                            <form action="{{ URL::to('/carlisting') }}"
                                class="at-search-filter d-flex align-items-center">
                                <div class="input-field">
                                    <label>Pick Up Location</label>
                                    <select class="form-select select2" name="pickup_location" id="pickup_location"
                                        required>
                                        <option>Choose Office</option>
                                        @foreach ($location as $locations)
                                        <option>{{ $locations->city }}</option>
                                        @endforeach
                                    </select>
                                    <div class="input-group mb-3 mt-4" id="addtextvalue">
                                        Address of Pickup:
                                        <div class="input-group">
                                            <input type="text" id="auto" name="pickup_location_other"
                                                class="search-outer form-control as-input"
                                                placeholder="Add Your Pickup Address" spellcheck="false">

                                        </div>
                                    </div>
                                </div>
                                <div class=" has-icon date-field mt-20 position-relative">
                                    <span class="label-icon"><i class="fa-solid fa-calendar-days"></i></span>
                                    <label>Pick Up Date</label>
                                    <input type="text" name="pickup_date"
                                        class="theme-date-input border form-control" placeholder="Select Pickup Date and Time"
                                        required data-date-autoclose="true">
                                </div>
                                <div class="input-field">
                                    <label>Return Location</label>
                                    <select class="form-select" name="drop_location" id="drop_location">

                                        <option>Choose Office</option>
                                        @foreach ($location as $locations)
                                        <option value="{{$locations->city}}">{{ $locations->city }}</option>
                                        @endforeach
                                    </select>
                                    <div class="input-group mb-3 mt-4" id="addtextvaluetwo">
                                        Address of Drop:
                                        <div class="input-group">
                                            <input type="text" id="auto1" name="drop_location_other"
                                                class="search-outer form-control as-input"
                                                placeholder="Add Your Drop Location" spellcheck="false">

                                        </div>
                                        @error('pickup_location')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="input-field has-icon position-relative">
                                    <span class="label-icon"><i class="fa-solid fa-calendar-days"></i></span>
                                    <label>Return Date</label>
                                    <input type="text" name="drop_date" class="border form-control theme-date-input"
                                        placeholder="Select Return Date and Time" required data-date-autoclose="true">
                                </div>
                                <div class="submit-btn align-self-end">
                                    <button class="btn btn-primary btn-md" type="submit">Search Now</button>
                                </div>
                            </form>
                        </div>
                        <div class="tab-pane fade" id="new_car">
                        <form action="{{ URL::to('/carlistings') }}"
                                class="at-search-filter d-flex align-items-center">
                                <div class="input-field">
                                    <label>Pick Up Location</label>
                                    <select class="form-select select2" name="pickup_location" id="pickup_location1"
                                        required>
                                        <option>Choose Office</option>
                                        @foreach ($location as $locations)
                                        <option>{{ $locations->city }}</option>
                                        @endforeach
                                    </select>
                                    <div class="input-group mb-3 mt-4" id="addtextvalue1">
                                        Address of Pickup:
                                        <div class="input-group">
                                            <input type="text" id="auto" name="pickup_location"
                                                class="search-outer form-control as-input"
                                                placeholder="Add Your Pickup Address" spellcheck="false">

                                        </div>
                                    </div>
                                </div>
                                <div class=" has-icon date-field mt-20 position-relative">
                                    <span class="label-icon"><i class="fa-solid fa-calendar-days"></i></span>
                                    <label>Pick Up Date</label>
                                    <input type="text" name="pickup_date"
                                        class="theme-date-input border form-control" placeholder="Select Pickup Date and Time"
                                        required>
                                </div>
                                <div class="input-field">
                                    <label>Return Location</label>
                                    <select class="form-select" name="drop_location" id="drop_location1">

                                        <option>Choose Office</option>
                                        @foreach ($location as $locations)
                                        <option value="{{$locations->city}}">{{ $locations->city }}</option>
                                        @endforeach
                                    </select>
                                    <div class="input-group mb-3 mt-4" id="addtextvaluetwo1">
                                        Address of Drop:
                                        <div class="input-group">
                                            <input type="text" id="auto1" name="drop_location"
                                                class="search-outer form-control as-input"
                                                placeholder="Add Your Drop Location" spellcheck="false">

                                        </div>
                                        @error('pickup_location')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="input-field has-icon position-relative">
                                    <span class="label-icon"><i class="fa-solid fa-calendar-days"></i></span>
                                    <label>Return Date</label>
                                    <input type="text" name="drop_date" class="border form-control theme-date-input"
                                        placeholder="Select Return Date and Time" required>
                                </div>
                                <div class="submit-btn align-self-end">
                                    <button class="btn btn-primary btn-md" type="submit">Search Now</button>
                                </div>
                            </form>
                            <!-- <span>Click Here to find out One way Car Lists.</span>
                                        <a href="{{ URL::to('/onewaylist') }}" class="btn btn-primary btn-sm">Click Here</a> -->
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
</div>
<!--search box end-->

<!--about section start-->
<section class="h3-about-section pb-120">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="at-section-title text-center">
                    <span class="at-subtitle position-relative lead text-primary shape-primary">Why Choose Us</span>
                    <h2 class="h1 mt-2 mb-4">Why Choose Anytime Travels?</h2>
                    <!-- <p class="fw-500 mb-0">Dynamically unleash market positioning convergence for scalable infrastructures Rapidiously virtual infrastructures rather than market-driven action items.</p> -->
                </div>
            </div>
        </div>
        <div class="row justify-content-center mt-4 g-4">
            <div class="col-md-4 col-lg-4">
                <div class="h2-about-item-box bg-white rounded position-relative z-1">
                    <span class="icon-bg position-absolute z--1"><img
                            src="{{ asset('assets/img/icons/pointer-bg.svg') }}" alt="bg-icon"></span>
                    <span class="icon-wrapper d-flex align-items-center justify-content-center rounded-circle bg-green">
                        <img src="{{ asset('assets/img/icons/pointer.svg') }}" alt="not found" class="img-fluid">
                    </span>
                    <h5 class="mb-4 mt-20">Easy & Fast Booking</h5>
                </div>
            </div>
            <div class="col-md-4 col-lg-4">
                <div class="h2-about-item-box bg-white rounded position-relative z-1">
                    <span class="icon-bg position-absolute z--1"><img src="{{ asset('assets/img/icons/pin-bg.svg') }}"
                            alt="bg-icon"></span>
                    <span
                        class="icon-wrapper d-flex align-items-center justify-content-center rounded-circle bg-primary">
                        <img src="{{ asset('assets/img/icons/pin.svg') }}" alt="not found" class="img-fluid">
                    </span>
                    <h5 class="mb-4 mt-20">Many Pickup Location</h5>
                </div>
            </div>
            <div class="col-md-4 col-lg-4">
                <div class="h2-about-item-box bg-white rounded position-relative z-1">
                    <span class="icon-bg position-absolute z--1"><img
                            src="{{ asset('assets/img/icons/comment-bg.svg') }}" alt="bg-icon"></span>
                    <span class="icon-wrapper d-flex align-items-center justify-content-center rounded-circle bg-blue">
                        <img src="{{ asset('assets/img/icons/comment.svg') }}" alt="not found" class="img-fluid">
                    </span>
                    <h5 class="mb-4 mt-20">Customer Satisfaction</h5>
                </div>
            </div>


        </div>
    </div>
</section>
<!--about section end-->

<!--progress section start-->
<section class="h3-progress pb-50">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-xl-7">
                <div class="h3-progress-left position-relative pe-0 pe-lg-4">
                    <img src="{{ asset('assets/img/travel2.jpg') }}" alt="man" class="img-fluid">
                    <div class="progress-counter-box position-absolute end-0 top-0 text-end pe-4">
                        <h2 class="counter-text text-primary">6<sup>+</sup></h2>
                        <span>Year's Experience Car <br>Rental Service</span>
                    </div>
                </div>
            </div>
            <div class="col-xl-5">
                <div class="h3-progress-right mt-50 mt-xl-0">
                    <div class="at-section-title">
                        <span class="at-subtitle lead text-secondary shape-primary position-relative">About our <mark
                                class="bg-transparent text-primary p-0">Anytime Travels</mark></span>
                        <h2 class="h1 mt-3 mb-3">We are Providing Best Car Rental Services</h2>
                        <p>We empathize with your suffering when traveling in an escort-driven vehicle, which is why we offered Anytime Travels the intriguing idea of Book Anytime Anywhere Anydistance..</p>
                    </div>
                    <div class="progress-bar-wrapper mb-5">
                        <div class="single-progress">
                            <h5 class="mb-2">Name for Quality Vehicles</h5>
                            <div class="progress-bar-line">
                                <div class="progress" data-percent="85" data-color="#FC0012"><span>85%</span></div>
                            </div>
                        </div>

                        <div class="single-progress">
                            <h5 class="mb-2">Exclusive Service</h5>
                            <div class="progress-bar-line">
                                <div class="progress" data-percent="90" data-color="#FC0012"><span>90%</span></div>
                            </div>
                        </div>
                    </div>
                    <a href="{{ URL::to('/about') }}" class="btn btn-secondary">Explore More</a>
                </div>
            </div>
        </div>
    </div>
</section>
<!--progress section end-->

<!--app section start-->
{{-- <section class=" position-relative z-1 overflow-hidden">
    <div class="apps-section">
        <div class="container">
            <div class="apps-content-wrapper position-relative z-1 overflow-hidden rounded">
                <img src="{{ asset('assets/img/shapes/apps-bg-shape.png') }}" alt="not found"
                    class="position-absolute z--1 end-0 top-0">
                <div class="row">
                    <div class="col-xxl-5 col-xl-6">
                        <div class="apps-left">
                            <h2 class="h1 mb-3">Anytime Travels User Friendly App Available</h2>
                            <p class="mb-0">Appropriately monetize one-to-one interfaces rather than cutting-edge
                                Competently disinte rmediate backward.</p>
                            <div class="apps-btn-group mt-40 d-flex align-items-center flex-wrap">
                                <a href="#" class="app-btn primary-btn d-inline-flex align-items-center">
                                    <span class="icon-wrapper me-2"><i class="fa-brands fa-google-play"></i></span>
                                    <div class="app-btn-content">
                                        <span>Get it on</span>
                                        <strong>Google Play</strong>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl-7 col-xl-6 align-self-end">
                        <div class="apps-right position-relative z-1 mt-60 mt-xl-0">
                            <button class="bg-white wallet-btn shadow rounded-circle text-primary position-absolute"><i
                                    class="fa-solid fa-wallet"></i></button>
                            <button class="bg-white heart-btn shadow rounded-circle text-primary position-absolute"><i
                                    class="fa-solid fa-heart"></i></button>
                            <div
                                class="download-countdown d-inline-flex align-items-center rounded bg-white shadow position-absolute">
                                <img src="{{ asset('assets/img/home1/author-1.png') }}" alt="author"
                                    class="rounded-cricle flex-shrink-0">
                                <div class="download-countdown-content ms-3">
                                    <span>Download App</span>
                                    <h5 class="mb-0"><span>5</span><span>k+</span></h5>
                                </div>
                            </div>
                            <img src="{{ asset('assets/img/home1/apps-bg.png') }}" alt="car" class="img-fluid">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section> --}}
<!--faq & app section end-->

<!--car booking section-->
<section class="car-booking ptb-120">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="title-style-2 text-center">
                    <span class="subtitle lead text-secondary">Regular <mark
                            class="bg-transparent p-0 text-primary">Car</mark></span>
                    <h2 class="h1 mt-20 mb-20">Book Your Suitable Car</h2>
                </div>
            </div>
        </div>
        <div class="row mt-30 g-4">
            @foreach ($vehicle as $value)
            <div class="col-xl-4 col-lg-6 col-md-6">

                <div class="h3-car-card bg-white rounded" style="height: 500px;">
                    <div class="feature-img position-relative overflow-hidden">
                        <img src="{{ 'storage/vehicle/' . $value->picture }}" alt="car" class="img-fluid"
                            style="height:170px;max-width:80%">
                    </div>
                    <div class="h3-blog-card-content mt-30">
                        <a href="#">
                            <h4>{{ $value->name }}</h4>
                        </a>
                        <div class="pricing-info d-flex align-items-center mt-4">

                            @if ($value->offer_price)
                            <div class="info-left">
                                <span class="text-secondary fw-semibold"><span
                                        class="h6 text-primary mb-0 d-inline-block"
                                        style="text-decoration: line-through">{{ $value->rate_24 }}</span>
                                    / 24 Hours</span>
                            </div>
                            <div class="info-right ms-12">
                                <span class="text-secondary fw-semibold"><span class="h6 mb-0 d-inline-block"
                                        style="color:green">{{ $value->offer_price }}</span> /24 Hour</span>

                            </div>
                            @else
                            <div class="info-left">
                                <span class="text-secondary fw-semibold"><span
                                        class="h6 mb-0 d-inline-block text-primary">{{ $value->rate_24 }}</span>
                                    /24 Hour</span>
                            </div>
                            @endif
                        </div>
                        <p style="font-size: 12px; marging-top:5px;text-transform: lowercase;color:red" class="mt-3">
                            Offer Applicable for More Than 24 hours</p>
                        <hr class="spacer mt-3 mb-3">
                        <div class="card-feature-box d-flex align-items-center flex-wrap mb-30">
                            <div class="icon-box d-flex align-items-center">
                                <span class="me-2"><i class="flaticon-drive"></i></span>
                                Passengers: {{ $value->passenger }}
                            </div>
                            <div class="icon-box d-flex align-items-center">
                                <span class="me-2"><i class="flaticon-suitcase"></i></span>
                                Suitcase: {{ $value->baggage }}
                            </div>
                            <div class="icon-box d-flex align-items-center">
                                <span class="me-2"><i class="flaticon-car-door"></i></span>
                                Doors: {{ $value->doors }}
                            </div>
                        </div>
                        @if ($value->status == 1)
                            <a href="{{ URL::to('bookride') }}"
                                class="btn outline-btn d-block btn-md btn-secondary text-white">Book Now</a>
                        @else
                            <a href="#" class="btn outline-btn d-block btn-md btn-secondary text-white disabled">Booked</a>                         
                            @if(!empty($value->dropupdate)) <!-- Check if pickupdate is available -->
                                <p class="text-info d-block"><i class="fa fa-bell"></i> Available from-
                                    {{ \Carbon\Carbon::parse($value->dropupdate)->format('d M Y h:i A') }}                        
                                </p> 
                            @endif
                        @endif

                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <!-- <center><a href="{{ URL::to('/carlisting') }}" class="btn btn-primary mt-10">Explore More</a></center> -->

    </div>
</section>
<!--car booking section-->


<!--contact section start-->
<div class="h2-contact-section position-relative pb-40">
    <div class="container">
        <div class="h2-contact-wrapper bg-secondary rounded overflow-hidden">
            <div class="row justify-content-between">
                <div class="col-lg-5">
                    <div class="h2-contact-left position-relative z-1 bg-primary text-center text-sm-start">
                        <h3 class="mb-0 text-white">Trusted Source in Car Rent <mark
                                class="bg-transparent p-0 text-white position-relative">Services</mark></h3>
                    </div>
                </div>
                <div class="col-lg-6 align-self-center">
                    <div class="h2-contact-right d-sm-flex align-items-center text-center text-sm-start">
                        <span
                            class="icon-wrapper bg-white d-inline-flex align-items-center justify-content-center flex-shrink-0 rounded-circle text-primary"><i
                                class="flaticon-chat-1"></i></span>
                        <div class="h2-contact-right-content ms-sm-3 mt-4 mt-sm-0">
                            <h6 class="mb-0 text-white">Need help? Talk to an <mark
                                    class="text-primary position-relative bg-transparent p-0">Expert</mark></h6>
                            <h3 class="mt-3 mb-0 text-white">Call&nbsp; @if ($setting->phone)
                                {{ @$setting->phone }} @else{{ @$setting->phone2 }}
                                @endif
                            </h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--contact section end-->


<!--feedback section start-->
<section class="dl2-feedback-section ptb-120 position-relative z-1 overflow-hidden">
    <img src="{{ asset('assets/img/shapes/dot-red-bg.png') }}" alt="not found"
        class="position-absolute start-0 top-0 z--1">
    <div class="container">
        <div class="row justify-content-between align-items-center">
            <div class="col-xl-12">
                <div class="dl2-feedback-left">
                    <h2 class="h1 mb-30">Whats Our People Says</h2>
                    <div class="dl2-feedback-slider swiper">
                        <div class="swiper-wrapper">
                            <div class="dl2-feedback-single swiper-slide">
                                <img src="{{ asset('assets/img/icons/quote.png') }}" alt="quote">
                                <h5 class="mb-3 mt-3">Wonderful Experience Provider.</h5>
                                <p class="mb-30">Proactively target customer directed infrastructures via parallel
                                    e-business. Authoritatively coordinate superior potentialities through value-added
                                    content. Rapidiously visualize collaborative growth strategies before client-focused
                                    web services. Competently strategize out-of-the-box e-services.</p>
                                <div class="dl2-feedback-client d-flex align-items-center">

                                    <div class="ms-3">
                                        <h6 class="mb-1">Ravi</h6>
                                    </div>
                                </div>
                            </div>
                            <div class="dl2-feedback-single swiper-slide">
                                <img src="{{ asset('assets/img/icons/quote.png') }}" alt="quote">
                                <h5 class="mb-3 mt-3">Wonderful Experience Provider.</h5>
                                <p class="mb-30">Proactively target customer directed infrastructures via parallel
                                    e-business. Authoritatively coordinate superior potentialities through value-added
                                    content. Rapidiously visualize collaborative growth strategies before client-focused
                                    web services. Competently strategize out-of-the-box e-services.</p>
                                <div class="dl2-feedback-client d-flex align-items-center">
                                    <div class="ms-3">
                                        <h6 class="mb-1">Swati</h6>
                                    </div>
                                </div>
                            </div>
                            <div class="dl2-feedback-single swiper-slide">
                                <img src="{{ asset('assets/img/icons/quote.png') }}" alt="quote">
                                <h5 class="mb-3 mt-3">Wonderful Experience Provider.</h5>
                                <p class="mb-30">Proactively target customer directed infrastructures via parallel
                                    e-business. Authoritatively coordinate superior potentialities through value-added
                                    content. Rapidiously visualize collaborative growth strategies before client-focused
                                    web services. Competently strategize out-of-the-box e-services.</p>
                                <div class="dl2-feedback-client d-flex align-items-center">
                                    <div class="ms-3">
                                        <h6 class="mb-1">Rajiv</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            {{-- <div class="col-xl-5">
                <div class="clients-circle mt-5 mt-xl-0">
                    <img src="{{ asset('assets/img/author/testimonial.png') }}" alt="clients" class="img-fluid">
                </div>
            </div> --}}
        </div>
    </div>

</section>

<!--feedback section end-->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    $(document).ready(function () {
        $("#pickup_location").change(function () {
            if ($(this).val() == "Others") {
                $("#addtextvalue").show();
            } else {
                $("#addtextvalue").hide(); 
            }
        });
        $("#addtextvalue").hide();
    });

    $(document).ready(function () {
        $("#pickup_location1").change(function () {
            if ($(this).val() == "Others") {
                $("#addtextvalue1").show();
            } else {
                $("#addtextvalue1").hide();
            }
        });
        $("#addtextvalue1").hide();
    });

    //script adding text value two  

    $(document).ready(function () {


        $("#drop_location").change(function () {
            if ($(this).val() == "Others") {
                $("#addtextvaluetwo").show();
            } else {
                $("#addtextvaluetwo").hide();
            }
        });
        $("#addtextvaluetwo").hide();
    });

    $(document).ready(function () {


$("#drop_location1").change(function () {
    if ($(this).val() == "Others") {
        $("#addtextvaluetwo1").show();
    } else {
        $("#addtextvaluetwo1").hide();
    }
});
$("#addtextvaluetwo1").hide();
});
</script>
<!--script for hide and show function-->
<script>
    $(document).ready(function () {
        $("#pickup_location").change(function () {
            var pickup = $(this).val();
            console.log(pickup);
            $("#drop_location").change(function () {
                var drop = $(this).val();
                console.log(drop);
                if (pickup == "Others" && drop == "Others") {
                    $("#pickdrop").show();
                    $("#oneside").hide();
                } else if (pickup == "Others" && drop != "Others") {
                    $("#pickdrop").hide();
                    $("#oneside").show();
                } else if (pickup != "Others" && drop == "Others") {
                    $("#pickdrop").hide();
                    $("#oneside").show();
                } else {
                    $("#oneside").hide();
                    $("#pickdrop").hide();
                }

            });

        });
        $("#pickdrop").hide();
        $("#oneside").hide();
    });

    $(document).ready(function () {
        $("#pickup_location1").change(function () {
            var pickup = $(this).val();
            console.log(pickup);
            $("#drop_location1").change(function () {
                var drop = $(this).val();
                console.log(drop);
                if (pickup == "Others" && drop == "Others") {
                    $("#pickdrop").show();
                    $("#oneside").hide();
                } else if (pickup == "Others" && drop != "Others") {
                    $("#pickdrop").hide();
                    $("#oneside").show();
                } else if (pickup != "Others" && drop == "Others") {
                    $("#pickdrop").hide();
                    $("#oneside").show();
                } else {
                    $("#oneside").hide();
                    $("#pickdrop").hide();
                }

            });

        });
        $("#pickdrop").hide();
        $("#oneside").hide();
    });
</script>
   
@endsection