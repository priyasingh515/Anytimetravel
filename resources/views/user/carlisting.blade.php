@extends('layouts.app')
@section('content')
    <!--breadcrumb section start-->
    <section class="breadcrumb-section position-relative z-2 overflow-hidden mt--75">
        <img src="{{ asset('assets/img/shapes/tire-print-left.png') }}" alt="tire print"
            class="position-absolute start-0 z-1 tire-print">
        <img src="{{ asset('assets/img/shapes/tire-print-right.png') }}" alt="tire print"
            class="position-absolute end-0 z-1 tire-print">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <div class="breadcrumb-content-wrapper text-center position-relative z-3">
                        <h1 class="text-white">SELECT VEHICLE/ADD-ONS</h1>
                        <ol class="breadcrumb justify-content-center">
                            <li class="breadcrumb-item text-white fw-500"><a href="{{ URL::to('/') }}">Home</a></li>
                            <li class="breadcrumb-item text-white fw-500">Cars</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--breadcrumb section end-->

    <!--inventory details-->
    <section class="inventory-details-area ptb-120">
        <input type="hidden" name="car-rental" id="car-rental" value="{{ @$carrental->id }}">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="iv_listing mt-5 mt-xl-0">
                        <div class="row g-4">
                            @foreach ($vehicle as $value)
                                <div class="col-xl-4 col-lg-6 col-md-6">
                                    <div class="h3-car-card bg-white rounded">
                                        <div class="feature-img position-relative overflow-hidden">
                                            <img src="{{ 'storage/vehicle/' . $value->picture }}" alt="car"
                                                class="img-fluid" style="height:150px;max-width:80%">
                                        </div>
                                        <div class="h3-blog-card-content mt-30">
                                            <a href="car-rental.html">
                                                <h4>{{ $value->name }}</h4>
                                                <p style="font-size: 12px; marging-top:5px;text-transform: lowercase;color:red"
                                                    class="mt-3">Offer available for more than 24 hours </p>
                                            </a>
                                            <div class="pricing-info d-flex align-items-center mt-4">
                                                @if ($value->offer_price != null)
                                                    <div class="info-left">
                                                        <span class="text-secondary fw-semibold"
                                                            style="font-size: 13px;text-decoration:line-through">Actual
                                                            Price : <span class="text-primary mb-0 d-inline-block"
                                                                style="text-decoration:line-through;font-size:15px;">{{ $value->rate_24 }}</span>
                                                            /24 Hr</span>&nbsp; &nbsp;&nbsp; &nbsp;&nbsp; &nbsp;&nbsp;
                                                        &nbsp;
                                                        <span class="text-secondary fw-semibold"
                                                            style="font-size: 13px;">Offer Price: <span
                                                                class="mb-0 d-inline-block"
                                                                style="color:green;font-size:15px;">
                                                                {{ $value->offer_price }}</span> /24 Hr
                                                        </span>
                                                    </div>
                                                @else
                                                    <div class="info-left">
                                                        <span class="text-secondary fw-semibold"><span
                                                                class="h6 text-primary mb-0 d-inline-block">{{ $value->rate_24 }}</span>
                                                            /Day
                                                        </span>
                                                    </div>
                                                @endif
                                            </div><br>

                                            @if (Session::get('hours') > 0 && Session::get('hours') <= 12)
                                                @if (Session::has('rate_type') && Session::get('rate_type') <= '12_hours_price')
                                                    <p class="text-secondary fw-semibold" style="font-size:14px;">Total
                                                        Rate for
                                                        {{ Session::get('hours') }} Hours
                                                        <span class="h6 mb-0 d-inline-block" style="color:green">₹
                                                            {{ $value->hours_12 }}
                                                        </span>
                                                    </p>
                                                @elseif(Session::has('rate_type') && Session::get('rate_type') <= '24_hours_price')
                                                    @if ($value->offer_price != null)
                                                        <p class="text-secondary fw-semibold" style="font-size:14px;">Total
                                                            Rate for
                                                            {{ Session::get('hours') }} Hours
                                                            <span class="h6 mb-0 d-inline-block" style="color:green">₹
                                                                {{ $value->offer_price }}
                                                            </span>
                                                        </p>
                                                    @else
                                                        <p class="text-secondary fw-semibold" style="font-size:14px;">Total
                                                            Rate for
                                                            {{ Session::get('hours') }} Hours
                                                            <span class="h6 mb-0 d-inline-block" style="color:green">₹
                                                                {{ $value->rate_24 }}
                                                            </span>
                                                        </p>
                                                    @endif
                                                @endif
                                            @elseif (Session::get('hours') > 12 && Session::get('hours') <= 24)
                                                @if ($value->offer_price != null)
                                                    <p class="text-secondary fw-semibold" style="font-size:14px;">Total
                                                        Rate for
                                                        {{ Session::get('hours') }} Hours
                                                        <span class="h6 mb-0 d-inline-block" style="color:green">₹
                                                            {{ Session::get('days')* $value->offer_price }}
                                                        </span>
                                                    </p>
                                                @else
                                                    <p class="text-secondary fw-semibold" style="font-size:14px;">Total
                                                        Rate for
                                                        {{ Session::get('hours') }} Hours
                                                        <span class="h6 mb-0 d-inline-block" style="color:green">₹
                                                            {{ Session::get('days')* $value->rate_24 }}
                                                        </span>
                                                    </p>
                                                @endif
                                            @elseif (Session::get('hours') > 24)
                                                @if (Session::get('extrahours') <= 3)
                                                    @if ($value->offer_price != null)
                                                        <p class="text-secondary fw-semibold" style="font-size:14px;">
                                                            Rate for
                                                            {{ Session::get('hours')-Session::get('extrahours') }} Hours
                                                            <span class="h6 mb-0 d-inline-block" style="color:green">₹
                                                                {{ Session::get('days')*$value->offer_price }}
                                                            </span>
                                                            @if (Session::get('extrahours')<=3)
                                                            <p class="text-secondary fw-semibold" style="font-size:14px;">
                                                                Rate for Extra {{ Session::get('extrahours') }}
                                                                Hours
                                                                <span class="h6 mb-0 d-inline-block" style="color:green">₹
                                                                    {{ Session::get('extrahours') * intval($value->extra_hours) }}</span>
                                                            </p>
                                                            <p class="text-secondary fw-semibold" style="font-size:14px;">Total
                                                                Rate for
                                                                {{ Session::get('hours') }} Hours
                                                                <span class="h6 mb-0 d-inline-block" style="color:green">₹
                                                                    {{ Session::get('days')*$value->offer_price +Session::get('extrahours') * intval($value->extra_hours) }}
                                                                </span>
                                                            </p>
                                                                
                                                            @endif
                                                        </p>
                                                        
                                                    @else
                                                        <p class="text-secondary fw-semibold" style="font-size:14px;">
                                                            Rate for
                                                            {{ Session::get('hours')-Session::get('extrahours') }} Hours
                                                            <span class="h6 mb-0 d-inline-block" style="color:green">₹
                                                                {{ Session::get('days')*$value->rate_24 }}
                                                            </span>
                                                            @if (Session::get('extrahours')<=3)
                                                            <p class="text-secondary fw-semibold"
                                                                        style="font-size:14px;">
                                                                        Rate for Extra {{ Session::get('extrahours') }}
                                                                        Hours
                                                                        <span class="h6 mb-0 d-inline-block"
                                                                            style="color:green">₹
                                                                            {{ Session::get('extrahours') * intval($value->extra_hours) }}</span>
                                                        </p>
                                                        <p class="text-secondary fw-semibold" style="font-size:14px;">Total
                                                            Rate for
                                                            {{ Session::get('hours') }} Hours
                                                            <span class="h6 mb-0 d-inline-block" style="color:green">₹
                                                                {{ Session::get('days')*$value->rate_24 +Session::get('extrahours') * intval($value->extra_hours)}}
                                                            </span>
                                                        </p>
                                                                
                                                            @endif
                                                        </p>
                                                        
                                                    @endif
                                                @elseif (Session::get('extrahours') > 3 && Session::get('extrahours') <=12)
                                                @if ($value->offer_price != null)
                                                        <p class="text-secondary fw-semibold" style="font-size:14px;">
                                                            Rate for
                                                            {{ Session::get('hours')-Session::get('extrahours') }} Hours
                                                            <span class="h6 mb-0 d-inline-block" style="color:green">₹
                                                                {{ Session::get('days')*$value->offer_price }}
                                                            </span>
                                                        </p>
                                                        <p class="text-secondary fw-semibold" style="font-size:14px;">
                                                            Rate for {{ Session::get('extrahours') }}
                                                            Hours
                                                            <span class="h6 mb-0 d-inline-block" style="color:green">₹
                                                                
                                                                {{$value->hours_12}}
                                                            </span>
                                                        </p>
                                                        <p class="text-secondary fw-semibold" style="font-size:14px;">Total
                                                            Rate for
                                                            {{ Session::get('hours') }} Hours
                                                            <span class="h6 mb-0 d-inline-block" style="color:green">₹
                                                                {{ Session::get('days')*$value->offer_price + $value->hours_12}}
                                                            </span>
                                                        </p>
                                                    @else
                                                        <p class="text-secondary fw-semibold" style="font-size:14px;">
                                                            Rate for
                                                            {{ Session::get('hours')-Session::get('extrahours') }} Hours
                                                            <span class="h6 mb-0 d-inline-block" style="color:green">₹
                                                                {{ Session::get('days')*$value->rate_24 }}
                                                            </span>
                                                        </p>
                                                        <p class="text-secondary fw-semibold"
                                                                        style="font-size:14px;">
                                                                        Rate for  {{ Session::get('extrahours') }}
                                                                        Hours
                                                                        <span class="h6 mb-0 d-inline-block"
                                                                            style="color:green">₹
                                                                            
                                                                             {{$value->hours_12}}
                                                                        </span>
                                                        </p>
                                                        <p class="text-secondary fw-semibold" style="font-size:14px;">Total
                                                            Rate for
                                                            {{ Session::get('hours') }} Hours
                                                            <span class="h6 mb-0 d-inline-block" style="color:green">₹
                                                                {{ Session::get('days')*$value->rate_24 + $value->hours_12}}
                                                            </span>
                                                        </p>
                                                    @endif 
                                                @elseif (Session::get('extrahours') > 12)
                                                @if ($value->offer_price != null)
                                                        <p class="text-secondary fw-semibold" style="font-size:14px;">
                                                            Rate for
                                                            {{ Session::get('hours')-Session::get('extrahours') }} Hours
                                                            <span class="h6 mb-0 d-inline-block" style="color:green">₹
                                                                {{ Session::get('days') * $value->offer_price }}
                                                            </span>
                                                            @if (Session::get('extrahours'))
                                                            <p class="text-secondary fw-semibold" style="font-size:14px;">
                                                                Rate for {{ Session::get('extrahours') }}
                                                                Hours
                                                                <span class="h6 mb-0 d-inline-block" style="color:green">₹
                                                                    
                                                                    {{$value->offer_price}}
                                                                </span>
                                                            </p>
                                                            <p class="text-secondary fw-semibold" style="font-size:14px;">Total
                                                                Rate for
                                                                {{ Session::get('hours') }} Hours
                                                                <span class="h6 mb-0 d-inline-block" style="color:green">₹
                                                                    {{ Session::get('days') * $value->offer_price + $value->offer_price}}
                                                                </span>
                                                            </p>
                                                                
                                                            @endif
                                                        </p>
                                                        
                                                    @else
                                                        <p class="text-secondary fw-semibold" style="font-size:14px;">
                                                            Rate for
                                                            {{ Session::get('hours')-Session::get('extrahours') }} Hours
                                                            <span class="h6 mb-0 d-inline-block" style="color:green">₹
                                                                {{ Session::get('days') * $value->rate_24 }}
                                                            </span>
                                                            @if (Session::get('extrahours'))
                                                            <p class="text-secondary fw-semibold"
                                                                        style="font-size:14px;">
                                                                        Rate for  {{ Session::get('extrahours') }}
                                                                        Hours
                                                                        <span class="h6 mb-0 d-inline-block"
                                                                            style="color:green">₹
                                                                            
                                                                             {{$value->rate_24}}
                                                                        </span>
                                                        </p>
                                                        <p class="text-secondary fw-semibold" style="font-size:14px;">Total
                                                            Rate for
                                                            {{ Session::get('hours') }} Hours
                                                            <span class="h6 mb-0 d-inline-block" style="color:green">₹
                                                                {{ Session::get('days') * $value->rate_24 + $value->rate_24}}
                                                            </span>
                                                        </p>
                                                                
                                                            @endif
                                                        </p>
                                                        
                                                    @endif                                                          
                                                @endif
                                            @endif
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
                                                <a href="{{ URL::to('/cardetail/' . $value->name . '/' . $carrental->id) }}"
                                                    class="btn outline-btn d-block btn-md btn-secondary text-white">Book Now</a>
                                            @else
                                                <a href="#" class="btn outline-btn d-block btn-md btn-secondary text-white disabled">Booked</a>                         
                                                @if(!empty($value->dropupdate)) <!-- Check if dropupdate is available -->
                                                    <p class="text-info d-block">
                                                        <i class="fa fa-bell"></i> Available from - 
                                                        {{ \Carbon\Carbon::parse($value->dropupdate)->format('d M Y h:i A') }} <!-- Format date to 12-hour format with AM/PM -->
                                                    </p>
                                                @endif
                                            @endif

                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--inventory details end-->
@endsection
