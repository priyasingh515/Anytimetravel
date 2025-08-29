@extends('layouts.app')
@section('content')
	 <!--breadcrumb section start-->
        <section class="breadcrumb-section position-relative z-2 overflow-hidden mt--75">
            <img src="{{ asset('assets/img/shapes/tire-print-left.png')}}" alt="tire print" class="position-absolute start-0 z-1 tire-print">
            <img src="{{ asset('assets/img/shapes/tire-print-right.png')}}" alt="tire print" class="position-absolute end-0 z-1 tire-print">
            <div class="container">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="breadcrumb-content-wrapper text-center position-relative z-3">
                            <h1 class="text-white">SELECT VEHICLE/ADD-ONS</h1>
                            <ol class="breadcrumb justify-content-center">
                                <li class="breadcrumb-item text-white fw-500"><a href="{{URL::to('/')}}">Home</a></li>
                                <li class="breadcrumb-item text-white fw-500">One ways</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--breadcrumb section end-->

        <!--inventory details-->
        <section class="inventory-details-area ptb-120">
            <div class="container">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="iv_listing mt-5 mt-xl-0">
                            <div class="row g-4">
                            	 @foreach($vehicle as $value)
                    <div class="col-xl-4 col-lg-6 col-md-6">
                        <div class="car-card">
                            <div class="feature-img overflow-hidden">
                                <img src="{{('storage/vehicle/'.$value->picture)}}" alt="car" class="img-fluid" style="height:300px;">
                            </div>
                            <div class="card-content bg-white position-relative">
                                <a href="car-rental.html">
                                    <h5>{{$value->name}}</h5>
                                </a>
                                <div class="pricing-info d-flex align-items-center">
                                    
                                    <div class="info-left">
                                        @if($value->offer_percent)
                                        <span><strong class="text-primary fw-bold" style="text-decoration: line-through;">{{$value->actual_price}}</strong> /Day ({{$value->offer_percent}})</span>
                                         @else
                                         <span><strong class="text-primary fw-bold">{{$value->actual_price}}</strong> /Day</span>
                                          @endif
                                    </div>
                                   <div class="info-right ms-4">
                                        <span class="text-secondary"><strong class="fw-bold">{{$value->offer_price}}</strong> /Day</span>
                                    </div>
                                </div>
                                <ul class="car-info mt-3">
                                    <li><span class="me-2"><i class="flaticon-drive"></i></span>Passengers: {{$value->passenger}}</li>
                                    <li><span class="me-2"><i class="flaticon-suitcase"></i></span>Suitcase: {{$value->baggage}}</li>
                                    <li><span class="me-2"><i class="flaticon-car-door"></i></span>Doors: {{$value->doors}}</li>
                                </ul>
                                <div class="card-btns mt-4">
                                    <a href="{{URL::to('/checkout/'.$value->id)}}" class="btn btn-secondary btn-sm">Booking Now</a>
                                    <a href="{{URL::to('/cardetail/'.$value->id)}}" class="btn btn-sm ms-2 border">View Details</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                            </div>
                            <div class="template-pagination mt-5 pg-style-2">
                                <ul class="d-flex align-items-center justify-content-center">
                                    <li><a href="#"><i class="fa-solid fa-angles-left"></i></a></li>
                                    <li><a href="#">1</a></li>
                                    <li><a href="#" class="active">2</a></li>
                                    <li><a href="#">3</a></li>
                                    <li><a href="#">4</a></li>
                                    <li><a href="#"><i class="fa-solid fa-angles-right"></i></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--inventory details end-->
@endsection