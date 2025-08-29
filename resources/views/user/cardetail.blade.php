@extends('layouts.app')
@section('content')
    <!--breadcrumb section start-->
    <section class="breadcrumb-section position-relative z-2 overflow-hidden mt--75">
        <img src="{{ asset('assets/img/shapes/tire-print-left.png') }}" alt="tire print" class="position-absolute start-0 z-1 tire-print">
        <img src="{{ asset('assets/img/shapes/tire-print-right.png') }}" alt="tire print" class="position-absolute end-0 z-1 tire-print">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <div class="breadcrumb-content-wrapper text-center position-relative z-3">
                        <h1 class="text-white">Car Details</h1>
                        <ol class="breadcrumb justify-content-center">
                            <li class="breadcrumb-item text-white fw-500"><a href="{{ URL::to('/') }}">Home</a></li>
                            <li class="breadcrumb-item text-white fw-500">car</li>
                            <li class="breadcrumb-item text-white fw-500">car details</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--breadcrumb section end-->

    <!--car info-->

    <section class="car-info ptb-30">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="car-info-box bg-white rounded d-flex flex-wrap align-items-center justify-content-between">
                        <h3 class="pt-4">{{ @$vehicle->name }}</h3>
                        <div class="pricing-info d-flex align-items-center mt-4">
                            @if ($vehicle != null && $vehicle->offer_price != null)
                                <div class="info-left">
                                    <span class="text-secondary fw-semibold"
                                        style="font-size: 13px;text-decoration:line-through">Actual
                                        Price : <span class="text-primary mb-0 d-inline-block"
                                            style="text-decoration:line-through;font-size:15px;">{{ $vehicle->rate_24 }}</span>
                                        /24 Hr</span>&nbsp; &nbsp;&nbsp; &nbsp;&nbsp; &nbsp;&nbsp;
                                    &nbsp;
                                    <span class="text-secondary fw-semibold" style="font-size: 13px;">Offer Price: <span
                                            class="mb-0 d-inline-block" style="color:green;font-size:15px;">
                                            {{ $vehicle->offer_price }}</span> /24 Hr
                                    </span>
                                </div>
                            @elseif($vehicle != null)
                                <div class="info-left">
                                    <span class="text-secondary fw-semibold"><span
                                            class="h6 text-primary mb-0 d-inline-block">{{ $vehicle->rate_24 }}</span>
                                        /Day
                                    </span>
                                </div>
                            @else
                                <div class="info-left">
                                    <span class="text-secondary fw-semibold">Vehicle not found</span>
                                </div>
                            @endif
                        </div><br>

                        @if (Session::get('hours') > 0 && Session::get('hours') <= 12)
                        @if (Session::has('rate_type') && Session::get('rate_type') <= '12_hours_price')
                            <p class="text-secondary fw-semibold" style="font-size:14px;">Total
                                Rate for
                                {{ Session::get('hours') }} Hours
                                <span class="h6 mb-0 d-inline-block" style="color:green">₹
                                    {{ $vehicle->hours_12 }}
                                </span>
                            </p>
                        @elseif(Session::has('rate_type') && Session::get('rate_type') <= '24_hours_price')
                            @if ($vehicle->offer_price != null)
                                <p class="text-secondary fw-semibold" style="font-size:14px;">Total
                                    Rate for
                                    {{ Session::get('hours') }} Hours
                                    <span class="h6 mb-0 d-inline-block" style="color:green">₹
                                        {{ $vehicle->offer_price }}
                                    </span>
                                </p>
                            @else
                                <p class="text-secondary fw-semibold" style="font-size:14px;">Total
                                    Rate for
                                    {{ Session::get('hours') }} Hours
                                    <span class="h6 mb-0 d-inline-block" style="color:green">₹
                                        {{ $vehicle->rate_24 }}
                                    </span>
                                </p>
                            @endif
                        @endif
                    @elseif (Session::get('hours') > 12 && Session::get('hours') <= 24)
                        @if ($vehicle->offer_price != null)
                            <p class="text-secondary fw-semibold" style="font-size:14px;">Total
                                Rate for
                                {{ Session::get('hours') }} Hours
                                <span class="h6 mb-0 d-inline-block" style="color:green">₹
                                    {{ Session::get('days')* $vehicle->offer_price }}
                                </span>
                            </p>
                        @else
                            <p class="text-secondary fw-semibold" style="font-size:14px;">Total
                                Rate for
                                {{ Session::get('hours') }} Hours
                                <span class="h6 mb-0 d-inline-block" style="color:green">₹
                                    {{ Session::get('days')* $vehicle->rate_24 }}
                                </span>
                            </p>
                        @endif
                    @elseif (Session::get('hours') > 24)
                        @if (Session::get('extrahours') <= 3)
                            @if ($vehicle->offer_price != null)
                                <p class="text-secondary fw-semibold" style="font-size:14px;">
                                    Rate for
                                    {{ Session::get('hours')-Session::get('extrahours') }} Hours
                                    <span class="h6 mb-0 d-inline-block" style="color:green">₹
                                        {{ Session::get('days')*$vehicle->offer_price }}
                                    </span>
                                    @if (Session::get('extrahours')<=3)
                                    <p class="text-secondary fw-semibold" style="font-size:14px;">
                                        Rate for Extra {{ Session::get('extrahours') }}
                                        Hours
                                        <span class="h6 mb-0 d-inline-block" style="color:green">₹
                                            {{ Session::get('extrahours') * intval($vehicle->extra_hours) }}</span>
                                    </p>
                                    <p class="text-secondary fw-semibold" style="font-size:14px;">Total
                                        Rate for
                                        {{ Session::get('hours') }} Hours
                                        <span class="h6 mb-0 d-inline-block" style="color:green">₹
                                            {{ Session::get('days')*$vehicle->offer_price +Session::get('extrahours') * intval($vehicle->extra_hours) }}
                                        </span>
                                    </p>
                                        
                                    @endif
                                </p>
                                
                            @else
                                <p class="text-secondary fw-semibold" style="font-size:14px;">
                                    Rate for
                                    {{ Session::get('hours')-Session::get('extrahours') }} Hours
                                    <span class="h6 mb-0 d-inline-block" style="color:green">₹
                                        {{ Session::get('days')*$vehicle->rate_24 }}
                                    </span>
                                    @if (Session::get('extrahours')<=3)
                                    <p class="text-secondary fw-semibold"
                                                style="font-size:14px;">
                                                Rate for Extra {{ Session::get('extrahours') }}
                                                Hours
                                                <span class="h6 mb-0 d-inline-block"
                                                    style="color:green">₹
                                                    {{ Session::get('extrahours') * intval($vehicle->extra_hours) }}</span>
                                </p>
                                <p class="text-secondary fw-semibold" style="font-size:14px;">Total
                                    Rate for
                                    {{ Session::get('hours') }} Hours
                                    <span class="h6 mb-0 d-inline-block" style="color:green">₹
                                        {{ Session::get('days')*$vehicle->rate_24 +Session::get('extrahours') * intval($vehicle->extra_hours)}}
                                    </span>
                                </p>
                                        
                                    @endif
                                </p>
                                
                            @endif
                        @elseif (Session::get('extrahours') > 3 && Session::get('extrahours') <=12)
                        @if ($vehicle->offer_price != null)
                                <p class="text-secondary fw-semibold" style="font-size:14px;">
                                    Rate for
                                    {{ Session::get('hours')-Session::get('extrahours') }} Hours
                                    <span class="h6 mb-0 d-inline-block" style="color:green">₹
                                        {{ Session::get('days')*$vehicle->offer_price }}
                                    </span>
                                </p>
                                <p class="text-secondary fw-semibold" style="font-size:14px;">
                                    Rate for {{ Session::get('extrahours') }}
                                    Hours
                                    <span class="h6 mb-0 d-inline-block" style="color:green">₹
                                        
                                        {{$vehicle->hours_12}}
                                    </span>
                                </p>
                                <p class="text-secondary fw-semibold" style="font-size:14px;">Total
                                    Rate for
                                    {{ Session::get('hours') }} Hours
                                    <span class="h6 mb-0 d-inline-block" style="color:green">₹
                                        {{ Session::get('days')*$vehicle->offer_price + $vehicle->hours_12}}
                                    </span>
                                </p>
                            @else
                                <p class="text-secondary fw-semibold" style="font-size:14px;">
                                    Rate for
                                    {{ Session::get('hours')-Session::get('extrahours') }} Hours
                                    <span class="h6 mb-0 d-inline-block" style="color:green">₹
                                        {{ Session::get('days')*$vehicle->rate_24 }}
                                    </span>
                                </p>
                                <p class="text-secondary fw-semibold"
                                                style="font-size:14px;">
                                                Rate for  {{ Session::get('extrahours') }}
                                                Hours
                                                <span class="h6 mb-0 d-inline-block"
                                                    style="color:green">₹
                                                    
                                                     {{$vehicle->hours_12}}
                                                </span>
                                </p>
                                <p class="text-secondary fw-semibold" style="font-size:14px;">Total
                                    Rate for
                                    {{ Session::get('hours') }} Hours
                                    <span class="h6 mb-0 d-inline-block" style="color:green">₹
                                        {{ Session::get('days')*$vehicle->rate_24 + $vehicle->hours_12}}
                                    </span>
                                </p>
                            @endif 
                        @elseif (Session::get('extrahours') > 12)
                        @if ($vehicle->offer_price != null)
                                <p class="text-secondary fw-semibold" style="font-size:14px;">
                                    Rate for
                                    {{ Session::get('hours')-Session::get('extrahours') }} Hours
                                    <span class="h6 mb-0 d-inline-block" style="color:green">₹
                                        {{ Session::get('days') * $vehicle->offer_price }}
                                    </span>
                                    @if (Session::get('extrahours'))
                                    <p class="text-secondary fw-semibold" style="font-size:14px;">
                                        Rate for {{ Session::get('extrahours') }}
                                        Hours
                                        <span class="h6 mb-0 d-inline-block" style="color:green">₹
                                            
                                            {{$vehicle->offer_price}}
                                        </span>
                                    </p>
                                    <p class="text-secondary fw-semibold" style="font-size:14px;">Total
                                        Rate for
                                        {{ Session::get('hours') }} Hours
                                        <span class="h6 mb-0 d-inline-block" style="color:green">₹
                                            {{ Session::get('days') * $vehicle->offer_price + $vehicle->offer_price}}
                                        </span>
                                    </p>
                                        
                                    @endif
                                </p>
                                
                            @else
                                <p class="text-secondary fw-semibold" style="font-size:14px;">
                                    Rate for
                                    {{ Session::get('hours')-Session::get('extrahours') }} Hours
                                    <span class="h6 mb-0 d-inline-block" style="color:green">₹
                                        {{ Session::get('days') * $vehicle->rate_24 }}
                                    </span>
                                    @if (Session::get('extrahours'))
                                    <p class="text-secondary fw-semibold"
                                                style="font-size:14px;">
                                                Rate for  {{ Session::get('extrahours') }}
                                                Hours
                                                <span class="h6 mb-0 d-inline-block"
                                                    style="color:green">₹
                                                    
                                                     {{$vehicle->rate_24}}
                                                </span>
                                </p>
                                <p class="text-secondary fw-semibold" style="font-size:14px;">Total
                                    Rate for
                                    {{ Session::get('hours') }} Hours
                                    <span class="h6 mb-0 d-inline-block" style="color:green">₹
                                        {{ Session::get('days') * $vehicle->rate_24 + $vehicle->rate_24}}
                                    </span>
                                </p>
                                        
                                    @endif
                                </p>
                                
                            @endif                                                          
                        @endif
                    @endif                       

                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--car info end-->

    <!--rental description-->
    <section class="rental-description pb-120">
        <div class="container">
            <div class="row">
                <div class="col-xl-8">
                    <div class="rental-feature-box bg-white rounded overflow-hidden">
                        <div class="title-wrapper d-flex mb-30">
                            <h4 class="mb-0 flex-shrink-0">Key Features</h4>
                            <span class="spacer align-self-end ms-3"></span>
                        </div>
                        <div class="row g-4">
                            <div class="col-lg-3 col-md-4 col-sm-6">
                                <div class="iv_info_item d-flex align-items-center">
                                    <span
                                        class="icon-wrapper d-inline-flex align-items-center justify-content-center border rounded flex-shrink-0">
                                        <i class="flaticon-drive"></i>
                                    </span>
                                    <div class="info_content">
                                        <span class="meta">Vehicle Name</span>
                                        <span class="title">{{ @$vehicle->name }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6">
                                <div class="iv_info_item d-flex align-items-center">
                                    <span
                                        class="icon-wrapper d-inline-flex align-items-center justify-content-center border rounded flex-shrink-0">
                                        <i class="flaticon-drive"></i>
                                    </span>
                                    <div class="info_content">
                                        <span class="meta">Vehicle Type</span>
                                        <span class="title">{{ @$vehicle->vehicletype->name }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-4 col-sm-6">
                                <div class="iv_info_item d-flex align-items-center">
                                    <span
                                        class="icon-wrapper d-inline-flex align-items-center justify-content-center border rounded flex-shrink-0">
                                        <i class="flaticon-new-year"></i>
                                    </span>
                                    <div class="info_content">
                                        <span class="meta">Model</span>
                                        <span class="title">{{ @$vehicle->model }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-4 col-sm-6">
                                <div class="iv_info_item d-flex align-items-center">
                                    <span
                                        class="icon-wrapper d-inline-flex align-items-center justify-content-center border rounded flex-shrink-0">
                                        <i class="flaticon-petrol"></i>
                                    </span>
                                    <div class="info_content">
                                        <span class="meta">Fuel Type</span>
                                        <span class="title">{{ @$vehicle->fuel_type }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6">
                                <div class="iv_info_item d-flex align-items-center">
                                    <span
                                        class="icon-wrapper d-inline-flex align-items-center justify-content-center border rounded flex-shrink-0">
                                        <i class="flaticon-drive"></i>
                                    </span>
                                    <div class="info_content">
                                        <span class="meta">Color</span>
                                        <span class="title">{{ @$vehicle->color }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6">
                                <div class="iv_info_item d-flex align-items-center">
                                    <span
                                        class="icon-wrapper d-inline-flex align-items-center justify-content-center border rounded flex-shrink-0">
                                        <i class="fa fa-users"></i>
                                    </span>
                                    <div class="info_content">
                                        <span class="meta">Passenger</span>
                                        <span class="title">{{ @$vehicle->passenger }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6">
                                <div class="iv_info_item d-flex align-items-center">
                                    <span
                                        class="icon-wrapper d-inline-flex align-items-center justify-content-center border rounded flex-shrink-0">
                                        <i class="fa fa-suitcase"></i>
                                    </span>
                                    <div class="info_content">
                                        <span class="meta">Baggage</span>
                                        <span class="title">{{ @$vehicle->baggage }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6">
                                <div class="iv_info_item d-flex align-items-center">
                                    <span
                                        class="icon-wrapper d-inline-flex align-items-center justify-content-center border rounded flex-shrink-0">
                                        <i class="flaticon-car-door"></i>
                                    </span>
                                    <div class="info_content">
                                        <span class="meta">Doors</span>
                                        <span class="title">{{ @$vehicle->doors }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6">
                                <div class="iv_info_item d-flex align-items-center">
                                    <span
                                        class="icon-wrapper d-inline-flex align-items-center justify-content-center border rounded flex-shrink-0">
                                        <i class="fa fa-exchange-alt"></i>
                                    </span>
                                    <div class="info_content">
                                        <span class="meta">Way Type</span>
                                        <span class="title">
                                            <?php
                                            if (@$vehicle->way_type == 0) {
                                                echo 'One Way';
                                            } elseif (@$vehicle->way_type == 1) {
                                                echo 'Two Way';
                                            } else {
                                                echo 'Both';
                                            }
                                            
                                            ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6">
                                <div class="iv_info_item d-flex align-items-center">
                                    <span
                                        class="icon-wrapper d-inline-flex align-items-center justify-content-center border rounded flex-shrink-0">
                                        <i class="flaticon-steering-wheel-1"></i>
                                    </span>
                                    <div class="info_content">
                                        <span class="meta">AC / Non AC</span>
                                        <span class="title">{{ @$vehicle->cartype }}</span>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="title-wrapper d-flex mt-70 mb-4">
                            <h4 class="mb-0 flex-shrink-0">About this Vehicle</h4>
                            <span class="spacer align-self-end ms-3"></span>
                        </div>
                        <div class="row">
                            <div class="col-lg-5">
                                <p class="dot me-2"><b> Car Number:</b> {{ @$vehicle->car_number }}</p>
                                <p style="text-align:justify">{{ @$vehicle->description }}</p>
                            </div>
                            @if ($vehicle != null)
                                @if ($vehicle->picture != null)
                                    <div class="col-lg-3">
                                        <img src="{{ asset('storage/vehicle/' . $vehicle->picture) }}"
                                            class="banner-imgs" style="width:300px;height:150px;">
                                    </div>
                                @else
                                    <p>No picture available for this vehicle.</p>
                                @endif
                            @else
                                <p>Vehicle not found.</p>
                            @endif

                        </div>


                    </div>
                </div>
                <div class="col-xl-4">

                    <div class="sidebar-widgets-wrapper">

                        <div class="sidebar-widget reservation-widget bg-white rounded widget-padding">

                            <h4 class="mb-30">Vehicle Reservation</h4>
                            @if ($vehicle != null)
                                <input type="hidden" name="car-rental" id="car-rental" vehicle="{{ $carrental->id }}">
                                <a href="{{ URL::to('/checkout/' . $vehicle->name . '/' . $carrental->id) }}"
                                    class="btn btn-primary">Book Your Ride</a>
                            @else
                                <p>Vehicle not found.</p>
                            @endif
                        </div>
                        <div class="sidebar-widget advisor-widget bg-white rounded widget-padding mt-4">

                            <p class="mb-0 fw-semibold text-secondary">Your Rating & Review</p>
                            @if ($message = Session::get('success'))
                                <div class="alert alert-success alert-block">
                                    <button type="button" class="close" data-dismiss="alert">?</button>
                                    <strong>{{ $message }}</strong>
                                </div>
                            @endif
                            <form method="POST" action="{{ URL::to('/feedback') }}" class="review-form mt-4">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-sm-12">
                                        <div class="input-field">
                                            <input type="text" placeholder="Your Name" class="border rounded w-100"
                                                required name="name">
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="input-field">
                                            <textarea placeholder="comment" rows="5" class="border rounded w-100"
                                                name="review"></textarea required >
                                                </div>
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-primary mt-40">Post Comment</button>
                                    </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <!--rental description end-->
@endsection
