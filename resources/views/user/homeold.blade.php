@extends('layouts.app')
 @section('content')
    <!-- Banner -->
    <section class="banner-section banner-slider">
        <div class="container">
            <div class="home-banner">
                 @foreach($slider as $name)
                <div class="row align-items-center">
                    <div class="col-lg-6" data-aos="fade-down">
                        <p class="explore-text"> <span><i class="fa-solid fa-thumbs-up me-2"></i></span>{{$name->caption}}</p>
                        <h1><span>{{$name->title}} <br>
                            </span>
                        </h1>
                        <p>{{$name->description}}</p>
                        <div class="view-all">
                            <a href="" class="btn btn-view d-inline-flex align-items-center">View
                                all Cars <span><i class="feather-arrow-right ms-2"></i></span></a>
                        </div>
                    </div>
                   
                    <div class="col-lg-6" data-aos="fade-down">
                        <div class="banner-imgs">
                            <img src="{{URL::to('public/storage/slider').'/'.$name->logo}}" class="img-fluid aos" alt="bannerimage">
                        </div>
                    </div>
                    
                </div>
                @endforeach
            </div>
        </div>
    </section>
    <!-- /Banner -->

    <!-- Buttons -->
        <div class="container mt-3">
            <div class="row">
                <div class="col-md-5" style="background-color: #FFA633;"><center><button class="btn btn-lg oneway text-center" style="max-width:100%;height: 100px;background-color: #FFA633;">One Way</button></center></div>
                <div class="col-md-1 mt-1"></div>
                <div class="col-md-5" style="background-color: #FFA633;"> <center><button class="btn btn-lg twoway text-center" style="max-width:100%;height: 100px;background-color: #FFA633;">Two Way</button></center></div>
                
            </div>
        </div>	
    <!-- /Buttons -->

    <!-- services -->
    <section class="section services">
        <div class="service-right">
            <img src="{{asset('img/bg/service-right.svg') }}" class="img-fluid" alt="services right">
        </div>
        <div class="container">
            <!-- Heading title-->
            <div class="section-heading" data-aos="fade-down">
                <h2>How It Works</h2>
                <p>Book your reservation in 3 easy steps</p>
            </div>
            <!-- /Heading title -->
            <div class="services-work">
                <div class="row">
                    <div class="col-lg-4 col-md-4 col-12" data-aos="fade-down">
                        <div class="services-group">
                            <div class="services-icon border-secondary">
                                <img class="icon-img bg-secondary" src="{{ asset('public/img/icons/services-icon-01.svg') }}" alt="Choose Locations">
                            </div>
                            <div class="services-content">
                                <h3>1. Pick up your location.</h3>
                                <!-- <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum
                                    has been the industry's standard dummy text ever since the 1500s,</p> -->
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-12" data-aos="fade-down">
                        <div class="services-group">
                            <div class="services-icon border-warning">
                                <img class="icon-img bg-warning" src="{{ asset('public/img/icons/services-icon-02.svg') }}" alt="Choose Locations">
                            </div>
                            <div class="services-content">
                                <h3>2. Choose your favorite Vehicle.</h3>
                                <!-- <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum
                                    has been the industry's standard dummy text ever since the 1500s,</p> -->
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-12" data-aos="fade-down">
                        <div class="services-group">
                            <div class="services-icon border-dark">
                                <img class="icon-img bg-dark" src="{{ asset('public/img/icons/payment-3.svg') }}" alt="Choose Locations">
                            </div>
                            <div class="services-content">
                                <h3>3. Make your payment.</h3>
                                <!-- <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum
                                    has been the industry's standard dummy text ever since the 1500s,</p> -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- /services -->

    <!-- Popular Services -->
    <section class="section popular-services popular-explore">
        <div class="container">
          
            <!-- Heading title-->
            <div class="section-heading" data-aos="fade-down">
                <h2>Explore Most Popular Cars</h2>
                <!-- <p>Lorem Ipsum has been the industry's standard dummy text ever since the 1500s,</p> -->
            </div>

            <div class="tab-content">
                <div class="tab-pane active" id="Carmazda">
                    <div class="row">
                        <!-- col -->
                          @foreach($vehicle as $value)
                        <div class="col-lg-4 col-md-6 col-12" data-aos="fade-down">
                            <div class="listing-item">
                                <div class="listing-img">
                                    <a href="#">
                                        <img src="{{URL::to('public/storage/vehicle').'/'.$value->picture}}" class="img-fluid" alt="{{$value->name}}" style="height:250px;">
                                    </a>
                                </div>
                                <div class="listing-content">
                                    <div class="listing-features">
                                        @if($value->offer_percent)
                                        <h3 class="listing-title">
                                            <a href="#">{{$value->name}} ({{$value->offer_percent}})</a>
                                        </h3>
                                        @else
                                         <h3 class="listing-title">
                                            <a href="#">{{$value->name}}</a>
                                        </h3>
                                        @endif
                                    </div>
                                    <div class="listing-details-group">
                                        <ul>
                                            <li>
                                                <span><img src="{{asset('public/img/icons/car-parts-01.svg') }}" alt="Auto"></span>
                                                <p>@if($value->vehicletype->name){{$value->vehicletype->name}} @else - @endif </p>
                                            </li>
                                             <li>
                                                <span><img src="{{asset('public/img/icons/model.svg')}}" alt="Persons"></span>
                                                <p>@if($value->model){{$value->model}} @else -- @endif</p>
                                            </li>
                                            <li>
                                                <span><img src="{{asset('public/img/icons/car-parts-06.svg') }}" alt="10 KM"></span>
                                                <p>@if($value->passenger){{$value->passenger}} Seats @else -- @endif</p>
                                            </li>
                                           
                                        </ul>
                                        <ul>
                                             <li>
                                                <span><img src="{{asset('public/img/icons/bag.svg') }}" alt="Petrol"></span>
                                                <p>@if($value->baggage){{$value->baggage}} Bags @else -- @endif</p>
                                            </li>
                                            <li>
                                                <span><img src="{{asset('public/img/icons/door.svg')}}" alt="Power"></span>
                                                <p>@if($value->doors){{$value->doors}} Doors @else -- @endif</p>
                                            </li>
                                            <li>
                                                <span><img src="{{asset('public/img/icons/ac.svg')}}" alt="2018"></span>
                                                <p>@if($value->cartype){{$value->cartype}} @else -- @endif</p>
                                            </li>
                                           
                                        </ul>
                                    </div>
                                    <div class="#">
                                        
                                        @if($value->offer_price)
                                        <div class="listing-price">
                                            <a style="font-size: 15px;color: red;text-decoration: line-through;font-weight: bold;">Actual price - {{$value->actual_price}}<span>/ Day</span> </a>
                                        </div>
                                        <div class="listing-price">
                                            <a style="font-size: 15px;color: red;font-weight: bold;">Offer Price - {{$value->offer_price}} <span>/ Day</span></a>
                                        </div>
                                        @else
                                         <div class="listing-price">
                                            <a style="font-size: 15px;color: red;font-weight: bold;">{{$value->actual_price}} <span>/ Day</span></a>
                                        </div>
                                        @endif
                                    </div>
                                    <div class="listing-button">
                                        <a href="#" class="btn btn-order"><span><i class="feather-calendar me-2"></i></span>Book Now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                         @endforeach
                        <!-- /col -->
                </div>
            </div>
        </div>
       
    </div>
    </section>
    <!-- /Popular Services -->

   

    <!-- Facts By The Numbers -->
    <section class="section facts-number">
        <div class="facts-left">
            <img src="{{ asset('public/img/bg/facts-left.png') }}" class="img-fluid" alt="facts left">
        </div>
        <div class="facts-right">
            <img src="{{ asset('public/img/bg/facts-right.png') }}" class="img-fluid" alt="facts right">
        </div>
        <div class="container">
            <!-- Heading title-->
            <div class="section-heading" data-aos="fade-down">
                <h2 class="title text-white">Facts By The Numbers</h2>
                <p class="description text-white">Lorem Ipsum has been the industry's standard dummy text ever since the
                    1500s,</p>
            </div>
            <!-- /Heading title -->
            <div class="counter-group">
                <div class="row">
                    <div class="col-lg-3 col-md-6 col-12 d-flex" data-aos="fade-down">
                        <div class="count-group flex-fill">
                            <div class="customer-count d-flex align-items-center">
                                <div class="count-img">
                                    <img src="assets/img/icons/bx-heart.svg" alt="">
                                </div>
                                <div class="count-content">
                                    <h4><span class="counterUp">16</span>K+</h4>
                                    <p>Happy Customers</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-12 d-flex" data-aos="fade-down">
                        <div class="count-group flex-fill">
                            <div class="customer-count d-flex align-items-center">
                                <div class="count-img">
                                    <img src="assets/img/icons/bx-car.svg" alt="">
                                </div>
                                <div class="count-content">
                                    <h4><span class="counterUp">2547</span>+</h4>
                                    <p>Count of Cars</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-12 d-flex" data-aos="fade-down">
                        <div class="count-group flex-fill">
                            <div class="customer-count d-flex align-items-center">
                                <div class="count-img">
                                    <img src="assets/img/icons/bx-headphone.svg" alt="">
                                </div>
                                <div class="count-content">
                                    <h4><span class="counterUp">625</span>K+</h4>
                                    <p>Car Center Solutions</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-12 d-flex" data-aos="fade-down">
                        <div class="count-group flex-fill">
                            <div class="customer-count d-flex align-items-center">
                                <div class="count-img">
                                    <img src="assets/img/icons/bx-history.svg" alt="">
                                </div>
                                <div class="count-content">
                                    <h4><span class="counterUp">200</span>K+</h4>
                                    <p>Total Kilometer</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- /Facts By The Numbers -->

    <!-- Rental deals -->
    <section class="section popular-services">
        <div class="container">
            <!-- Heading title-->
            <div class="section-heading" data-aos="fade-down">
                <h2>Recommended Car Rental Deals</h2>
                <p>Lorem Ipsum has been the industry's standard dummy text ever since the 1500s,</p>
            </div>
            <!-- /Heading title -->
            <div class="row">
                <div class="popular-slider-group">
                    <div class="owl-carousel rental-deal-slider owl-theme">
                        <!-- owl carousel item -->
                        <div class="rental-car-item">
                            <div class="listing-item mb-0">
                                <div class="listing-img">
                                    <a href="listing-details.html">
                                        <img src="assets/img/cars/car-01.jpg" class="img-fluid" alt="Toyota">
                                    </a>
                                </div>
                                <div class="listing-content">
                                    <div class="listing-features">
                                        <div class="fav-item-rental">
                                            <span class="featured-text">$400/day</span>
                                        </div>
                                        <div class="list-rating">
                                            <i class="fas fa-star filled"></i>
                                            <i class="fas fa-star filled"></i>
                                            <i class="fas fa-star filled"></i>
                                            <i class="fa-regular fa-star rating-overall"></i>
                                            <i class="fa-regular fa-star rating-overall"></i>
                                            <span>(3.0)</span>
                                        </div>
                                        <h3 class="listing-title">
                                            <a href="listing-details.html">Toyota Camry SE 350</a>
                                        </h3>
                                        <h6>Listed By : <span>Venis Darren</span></h6>
                                    </div>
                                    <div class="listing-details-group">
                                        <ul>
                                            <li>
                                                <span><img src="assets/img/icons/car-parts-01.svg" alt="Auto"></span>
                                                <p>Auto</p>
                                            </li>
                                            <li>
                                                <span><img src="assets/img/icons/car-parts-02.svg" alt="13 KM"></span>
                                                <p>13 KM</p>
                                            </li>
                                            <li>
                                                <span><img src="assets/img/icons/car-parts-03.svg" alt="Petrol"></span>
                                                <p>Petrol</p>
                                            </li>
                                        </ul>
                                        <ul>
                                            <li>
                                                <span><img src="assets/img/icons/car-parts-04.svg" alt="Power"></span>
                                                <p>Power</p>
                                            </li>
                                            <li>
                                                <span><img src="assets/img/icons/car-parts-05.svg" alt="2018"></span>
                                                <p>2018</p>
                                            </li>
                                            <li>
                                                <span><img src="assets/img/icons/car-parts-06.svg" alt="Persons"></span>
                                                <p>5 Persons</p>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="listing-button">
                                        <a href="listing-details.html" class="btn btn-order"><span><i class="feather-calendar me-2"></i></span>Rent Now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /owl carousel item -->

                        <!-- owl carousel item -->
                        <div class="rental-car-item">
                            <div class="listing-item mb-0">
                                <div class="listing-img">
                                    <a href="listing-details.html">
                                        <img src="assets/img/cars/car-02.jpg" class="img-fluid" alt="Toyota">
                                    </a>
                                </div>
                                <div class="listing-content">
                                    <div class="listing-features">
                                        <div class="fav-item-rental">
                                            <span class="featured-text">$400/day</span>
                                        </div>
                                        <div class="list-rating">
                                            <i class="fas fa-star filled"></i>
                                            <i class="fas fa-star filled"></i>
                                            <i class="fas fa-star filled"></i>
                                            <i class="fas fa-star filled"></i>
                                            <i class="fas fa-star filled"></i>
                                            <span>(5.0)</span>
                                        </div>
                                        <h3 class="listing-title">
                                            <a href="listing-details.html">Toyota Camry SE 350</a>
                                        </h3>
                                        <h6>Listed By : <span>Venis Darren</span></h6>
                                    </div>
                                    <div class="listing-details-group">
                                        <ul>
                                            <li>
                                                <span><img src="assets/img/icons/car-parts-01.svg" alt="Auto"></span>
                                                <p>Auto</p>
                                            </li>
                                            <li>
                                                <span><img src="assets/img/icons/car-parts-02.svg" alt="10 KM"></span>
                                                <p>10 KM</p>
                                            </li>
                                            <li>
                                                <span><img src="assets/img/icons/car-parts-03.svg" alt="Petrol"></span>
                                                <p>Petrol</p>
                                            </li>
                                        </ul>
                                        <ul>
                                            <li>
                                                <span><img src="assets/img/icons/car-parts-04.svg" alt="Power"></span>
                                                <p>Power</p>
                                            </li>
                                            <li>
                                                <span><img src="assets/img/icons/car-parts-05.svg" alt="2018"></span>
                                                <p>2018</p>
                                            </li>
                                            <li>
                                                <span><img src="assets/img/icons/car-parts-06.svg" alt="Persons"></span>
                                                <p>5 Persons</p>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="listing-button">
                                        <a href="listing-details.html" class="btn btn-order"><span><i class="feather-calendar me-2"></i></span>Rent Now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /owl carousel item -->

                        <!-- owl carousel item -->
                        <div class="rental-car-item">
                            <div class="listing-item mb-0">
                                <div class="listing-img">
                                    <a href="listing-details.html">
                                        <img src="assets/img/cars/car-03.jpg" class="img-fluid" alt="Toyota">
                                    </a>
                                </div>
                                <div class="listing-content">
                                    <div class="listing-features">
                                        <div class="fav-item-rental">
                                            <span class="featured-text">$400/day</span>
                                        </div>
                                        <div class="list-rating">
                                            <i class="fas fa-star filled"></i>
                                            <i class="fas fa-star filled"></i>
                                            <i class="fas fa-star filled"></i>
                                            <i class="fas fa-star filled"></i>
                                            <i class="fa-regular fa-star rating-overall"></i>
                                            <span>(4.0)</span>
                                        </div>
                                        <h3 class="listing-title">
                                            <a href="listing-details.html">Toyota Camry SE 350</a>
                                        </h3>
                                        <h6>Listed By : <span>Venis Darren</span></h6>
                                    </div>
                                    <div class="listing-details-group">
                                        <ul>
                                            <li>
                                                <span><img src="assets/img/icons/car-parts-01.svg" alt="Auto"></span>
                                                <p>Auto</p>
                                            </li>
                                            <li>
                                                <span><img src="assets/img/icons/car-parts-02.svg" alt="12 KM"></span>
                                                <p>12 KM</p>
                                            </li>
                                            <li>
                                                <span><img src="assets/img/icons/car-parts-03.svg" alt="Petrol"></span>
                                                <p>Petrol</p>
                                            </li>
                                        </ul>
                                        <ul>
                                            <li>
                                                <span><img src="assets/img/icons/car-parts-04.svg" alt="Power"></span>
                                                <p>Power</p>
                                            </li>
                                            <li>
                                                <span><img src="assets/img/icons/car-parts-05.svg" alt="2018"></span>
                                                <p>2018</p>
                                            </li>
                                            <li>
                                                <span><img src="assets/img/icons/car-parts-06.svg" alt="Persons"></span>
                                                <p>5 Persons</p>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="listing-button">
                                        <a href="listing-details.html" class="btn btn-order"><span><i class="feather-calendar me-2"></i></span>Rent Now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /owl carousel item -->
                    </div>
                </div>
            </div>
            <!-- View More -->
            <div class="view-all text-center" data-aos="fade-down">
                <a href="listing-grid.html" class="btn btn-view d-inline-flex align-items-center">Go to all
                    Cars <span><i class="feather-arrow-right ms-2"></i></span></a>
            </div>
            <!-- View More -->
        </div>
    </section>
    <!-- /Rental deals -->

    <!--Why Choose Us-->
    <!-- About us Testimonials -->
    <!-- FAQ  -->
    <!-- Pricing Plan -->
    <!-- Why Choose Us -->
<section class="section why-choose">
    <div class="choose-left">
        <img src="assets/img/bg/choose-left.png" class="img-fluid" alt="Why Choose Us">
    </div>
    <div class="container">
        <!-- Heading title-->
        <div class="section-heading" data-aos="fade-down">
            <h2>Why Choose Us</h2>
            <p>Lorem Ipsum has been the industry's standard dummy text ever since the 1500s,</p>
        </div>
        <!-- /Heading title -->
        <div class="why-choose-group">
            <div class="row">
                <div class="col-lg-4 col-md-6 col-12 d-flex" data-aos="fade-down">
                    <div class="card flex-fill">
                        <div class="card-body">
                            <div class="choose-img choose-black">
                                <img src="assets/img/icons/bx-selection.svg" alt="">
                            </div>
                            <div class="choose-content">
                                <h4>Easy & Fast Booking</h4>
                                <p>Completely carinate e business testing process whereas fully researched customer
                                    service. Globally extensive content with quality.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-12 d-flex" data-aos="fade-down">
                    <div class="card flex-fill">
                        <div class="card-body">
                            <div class="choose-img choose-secondary">
                                <img src="assets/img/icons/bx-crown.svg" alt="">
                            </div>
                            <div class="choose-content">
                                <h4>Many Pickup Location</h4>
                                <p>Enthusiastically magnetic initiatives with cross-platform sources. Dynamically target
                                    testing procedures through effective.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-12 d-flex" data-aos="fade-down">
                    <div class="card flex-fill">
                        <div class="card-body">
                            <div class="choose-img choose-primary">
                                <img src="assets/img/icons/bx-user-check.svg" alt="">
                            </div>
                            <div class="choose-content">
                                <h4>Customer Satisfaction</h4>
                                <p>Globally user centric method interactive. Seamlessly revolutionize unique portals
                                    corporate collaboration.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- /Why Choose Us -->

<!-- About us Testimonials -->
<section class="section about-testimonial testimonials-section">
    <div class="container">
        <!-- Heading title-->
        <div class="section-heading" data-aos="fade-down">
            <h2 class="title text-white">What People Say About Us? </h2>
            <p class="description text-white">Lorem Ipsum has been the industry's standard dummy text ever since the
                1500s,</p>
        </div>
        <!-- /Heading title -->
        <div class="owl-carousel about-testimonials testimonial-group mb-0 owl-theme">

            <!-- Carousel Item -->
            <div class="testimonial-item d-flex">
                <div class="card flex-fill">
                    <div class="card-body">
                        <div class="quotes-head"></div>
                        <div class="review-box">
                            <div class="review-profile">
                                <div class="review-img">
                                    <img src="assets/img/profiles/avatar-02.jpg" class="img-fluid" alt="img">
                                </div>
                            </div>
                            <div class="review-details">
                                <h6>Rabien Ustoc</h6>
                                <div class="list-rating">
                                    <div class="list-rating-star">
                                        <i class="fas fa-star filled"></i>
                                        <i class="fas fa-star filled"></i>
                                        <i class="fas fa-star filled"></i>
                                        <i class="fas fa-star filled"></i>
                                        <i class="fas fa-star filled"></i>
                                    </div>
                                    <p><span>(5.0)</span></p>
                                </div>
                            </div>
                        </div>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut
                            labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco
                            laboris nisi ut aliquip ex ea commodo consequat.</p>
                    </div>
                </div>
            </div>
            <!-- /Carousel Item  -->

            <!-- Carousel Item -->
            <div class="testimonial-item d-flex">
                <div class="card flex-fill">
                    <div class="card-body">
                        <div class="quotes-head"></div>
                        <div class="review-box">
                            <div class="review-profile">
                                <div class="review-img">
                                    <img src="assets/img/profiles/avatar-03.jpg" class="img-fluid" alt="img">
                                </div>
                            </div>
                            <div class="review-details">
                                <h6>Valerie L. Ellis</h6>
                                <div class="list-rating">
                                    <div class="list-rating-star">
                                        <i class="fas fa-star filled"></i>
                                        <i class="fas fa-star filled"></i>
                                        <i class="fas fa-star filled"></i>
                                        <i class="fas fa-star filled"></i>
                                        <i class="fa-regular fa-star rating-overall"></i>
                                    </div>
                                    <p><span>(4.0)</span></p>
                                </div>
                            </div>
                        </div>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut
                            labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco
                            laboris nisi ut aliquip ex ea commodo consequat.</p>
                    </div>
                </div>
            </div>
            <!-- /Carousel Item  -->

            <!-- Carousel Item -->
            <div class="testimonial-item d-flex">
                <div class="card flex-fill">
                    <div class="card-body">
                        <div class="quotes-head"></div>
                        <div class="review-box">
                            <div class="review-profile">
                                <div class="review-img">
                                    <img src="assets/img/profiles/avatar-04.jpg" class="img-fluid" alt="img">
                                </div>
                            </div>
                            <div class="review-details">
                                <h6>Laverne Marier</h6>
                                <div class="list-rating">
                                    <div class="list-rating-star">
                                        <i class="fas fa-star filled"></i>
                                        <i class="fas fa-star filled"></i>
                                        <i class="fas fa-star filled"></i>
                                        <i class="fas fa-star filled"></i>
                                        <i class="fas fa-star filled"></i>
                                    </div>
                                    <p><span>(5.0)</span></p>
                                </div>
                            </div>
                        </div>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut
                            labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco
                            laboris nisi ut aliquip ex ea commodo consequat.</p>
                    </div>
                </div>
            </div>
            <!-- /Carousel Item  -->

            <!-- Carousel Item -->
            <div class="testimonial-item d-flex">
                <div class="card flex-fill">
                    <div class="card-body">
                        <div class="quotes-head"></div>
                        <div class="review-box">
                            <div class="review-profile">
                                <div class="review-img">
                                    <img src="assets/img/profiles/avatar-06.jpg" class="img-fluid" alt="img">
                                </div>
                            </div>
                            <div class="review-details">
                                <h6>Sydney Salmons</h6>
                                <div class="list-rating">
                                    <div class="list-rating-star">
                                        <i class="fas fa-star filled"></i>
                                        <i class="fas fa-star filled"></i>
                                        <i class="fas fa-star filled"></i>
                                        <i class="fas fa-star filled"></i>
                                        <i class="fa-regular fa-star rating-overall"></i>
                                    </div>
                                    <p><span>(4.0)</span></p>
                                </div>
                            </div>
                        </div>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut
                            labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco
                            laboris nisi ut aliquip ex ea commodo consequat.</p>
                    </div>
                </div>
            </div>
            <!-- /Carousel Item  -->

            <!-- Carousel Item -->
            <div class="testimonial-item d-flex">
                <div class="card flex-fill">
                    <div class="card-body">
                        <div class="quotes-head"></div>
                        <div class="review-box">
                            <div class="review-profile">
                                <div class="review-img">
                                    <img src="assets/img/profiles/avatar-07.jpg" class="img-fluid" alt="img">
                                </div>
                            </div>
                            <div class="review-details">
                                <h6>Lucas Moquin</h6>
                                <div class="list-rating">
                                    <div class="list-rating-star">
                                        <i class="fas fa-star filled"></i>
                                        <i class="fas fa-star filled"></i>
                                        <i class="fas fa-star filled"></i>
                                        <i class="fas fa-star filled"></i>
                                        <i class="fas fa-star filled"></i>
                                    </div>
                                    <p><span>(5.0)</span></p>
                                </div>
                            </div>
                        </div>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut
                            labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco
                            laboris nisi ut aliquip ex ea commodo consequat.</p>
                    </div>
                </div>
            </div>
            <!-- /Carousel Item  -->
        </div>
    </div>
</section>
<!-- About us Testimonials -->


<!-- FAQ  -->
<section class="section faq-section bg-light-primary">
    <div class="container">
        <!-- Heading title-->
        <div class="section-heading" data-aos="fade-down">
            <h2>Frequently Asked Questions </h2>
            <p>Lorem Ipsum has been the industry's standard dummy text ever since the 1500s,</p>
        </div>
        <!-- /Heading title -->
        <div class="faq-info">
            <div class="faq-card bg-white" data-aos="fade-down">
                <h4 class="faq-title">
                    <a class="collapsed" data-bs-toggle="collapse" href="#faqOne" aria-expanded="false">What is
                        about rental car deals?</a>
                </h4>
                <div id="faqOne" class="card-collapse collapse">
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut
                        labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco
                        laboris nisi ut aliquip ex ea commodo consequat.</p>
                </div>
            </div>
            <div class="faq-card bg-white" data-aos="fade-down">
                <h4 class="faq-title">
                    <a class="collapsed" data-bs-toggle="collapse" href="#faqTwo" aria-expanded="false">In which
                        areas do you operate?</a>
                </h4>
                <div id="faqTwo" class="card-collapse collapse">
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut
                        labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco
                        laboris nisi ut aliquip ex ea commodo consequat.</p>
                </div>
            </div>
            <div class="faq-card bg-white" data-aos="fade-down">
                <h4 class="faq-title">
                    <a class="collapsed" data-bs-toggle="collapse" href="#faqThree" aria-expanded="false">Sed ut
                        perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium?</a>
                </h4>
                <div id="faqThree" class="card-collapse collapse">
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut
                        labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco
                        laboris nisi ut aliquip ex ea commodo consequat.</p>
                </div>
            </div>
            <div class="faq-card bg-white" data-aos="fade-down">
                <h4 class="faq-title">
                    <a class="collapsed" data-bs-toggle="collapse" href="#faqFour" aria-expanded="false">Nemo
                        enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia?</a>
                </h4>
                <div id="faqFour" class="card-collapse collapse">
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut
                        labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco
                        laboris nisi ut aliquip ex ea commodo consequat.</p>
                </div>
            </div>
            <div class="faq-card bg-white" data-aos="fade-down">
                <h4 class="faq-title">
                    <a class="collapsed" data-bs-toggle="collapse" href="#faqFive" aria-expanded="false">Lorem
                        ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor?</a>
                </h4>
                <div id="faqFive" class="card-collapse collapse">
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut
                        labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco
                        laboris nisi ut aliquip ex ea commodo consequat.</p>
                </div>
            </div>
            <div class="faq-card bg-white" data-aos="fade-down">
                <h4 class="faq-title">
                    <a class="collapsed" data-bs-toggle="collapse" href="#faqSix" aria-expanded="false">eque
                        porro quisquam est, qui dolorem ipsum quia dolor sit amet, consectetur, adipisci velit?</a>
                </h4>
                <div id="faqSix" class="card-collapse collapse">
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut
                        labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco
                        laboris nisi ut aliquip ex ea commodo consequat.</p>
                </div>
            </div>
            <div class="faq-card bg-white" data-aos="fade-down">
                <h4 class="faq-title">
                    <a class="collapsed" data-bs-toggle="collapse" href="#faqSeven" aria-expanded="false">Nam
                        libero tempore, cum soluta nobis est eligendi optio cumque nihil impedit quo minus id quod?</a>
                </h4>
                <div id="faqSeven" class="card-collapse collapse">
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut
                        labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco
                        laboris nisi ut aliquip ex ea commodo consequat.</p>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- /FAQ -->
   
    <!-- /FAQ  -->
    <!-- /About us Testimonials -->
    <!--/Why Choose Us-->

    <!-- scrollToTop start -->
<div class="progress-wrap active-progress">
    <svg class="progress-circle svg-content" width="100%" height="100%" viewbox="-1 -1 102 102">
        <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" style="transition: stroke-dashoffset 10ms linear 0s; stroke-dasharray: 307.919px, 307.919px; stroke-dashoffset: 228.265px;">
        </path>
    </svg>
</div>
<!-- scrollToTop end -->
@endsection