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
                    <h1 class="text-white">About Anytime Travels</h1>
                    <ol class="breadcrumb justify-content-center">
                        <li class="breadcrumb-item text-white fw-500"><a href="{{URL::to('/')}}">Home</a></li>
                        <li class="breadcrumb-item text-white fw-500">About</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</section>
<!--breadcrumb section end-->

<!--progress section start-->
<section class="h3-progress ptb-50">
    <div class="container">
        <div class="row align-items-center">
            {{-- <div class="col-xl-6">
                <div class="sidebar-widget reservation-widget bg-white rounded widget-padding">
                            <h4 class="mb-30 text-primary">Self Drive One Way</h4>
                            <form action="{{URL::to('/carlisting')}}">
                                <div class="row">
                                    <div class="col-xl-12">
                                        <div class="input-field">
                                            <label class="fw-semibold text-secondary mb-2">Pickup Location*</label>
                                            <select class="form-select select2" name="pickup_location" id="pickup_location">
                                                <option>Choose Office</option>
                                            @foreach($location as $locations)
                                            <option>{{$locations->city}}</option>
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
                                    </div>
                                    <div class="col-xl-12">
                                        <div class="input-field mt-4">
                                            <label class="fw-semibold text-secondary mb-2">Pick Up Date*</label>
                                            <input type="text" name="pickup_date" class="theme-date-input border form-control" placeholder="Select Pickup Date and Time ">
                                        </div>
                                    </div>
                                    <div class="col-xl-12">
                                        <div class="input-field mt-4">
                                            <label class="fw-semibold text-secondary mb-2">Return Location*</label>
                                            <select class="form-select" name="drop_location" id="drop_location">
                                                <option>Choose Office</option>
                                            @foreach($location as $locations)
                                            <option>{{$locations->city}}</option>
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
                                    </div>
                                    <div class="col-xl-12">
                                        <div class="input-field mt-4">
                                            <label class="fw-semibold text-secondary mb-2">Return Date</label>
                                            <input type="text" name="drop_date" class="border form-control theme-date-input" placeholder="Select Return Date and Time">
                                        </div>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-secondary w-100 mt-40">Search For Vehicle</button>
                            </form>
                        </div>
            </div> --}}
            <div class="col-xl-12">
                <div class="sidebar-widget reservation-widget bg-white rounded widget-padding">
                            <h4 class="mb-30 text-primary">Self Drive Car</h4>
                            <form action="{{URL::to('/carlisting')}}">
                                <div class="row">
                                    <div class="col-xl-12">
                                        <div class="input-field">
                                            <label class="fw-semibold text-secondary mb-2">Pickup Location*</label>
                                            <select class="form-select select2" name="pickup_location" id="pickup_location1">
                                                <option>Choose Office</option>
                                            @foreach($location as $locations)
                                            <option>{{$locations->city}}</option>
                                            @endforeach
                                        </select>
                                        <div class="input-group mb-3 mt-4" id="addtextvalue1">
                                            Address of Pickup:
                                            <div class="input-group">
                                                <input type="text" id="auto" name="pickup_location_other"
                                                    class="search-outer form-control as-input"
                                                    placeholder="Add Your Pickup Address" spellcheck="false">
    
                                            </div>
                                        </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-12">
                                        <div class="input-field mt-4">
                                            <label class="fw-semibold text-secondary mb-2">Pick Up Date*</label>
                                            <input type="text" name="pickup_date" class="theme-date-input border form-control" placeholder="Select Pickup Date and Time">
                                        </div>
                                    </div>
                                    <div class="col-xl-12">
                                        <div class="input-field mt-4">
                                            <label class="fw-semibold text-secondary mb-2">Return Location*</label>
                                            <select class="form-select" name="drop_location_other" id="drop_location1">
                                                <option>Choose Office</option>
                                            @foreach($location as $locations)
                                            <option>{{$locations->city}}</option>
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
                                    </div>
                                    <div class="col-xl-12">
                                        <div class="input-field mt-4">
                                            <label class="fw-semibold text-secondary mb-2">Return Date</label>
                                            <input type="text" name="drop_date" class="border theme-date-input form-control" placeholder="Select Return Date and Time">
                                        </div>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-secondary w-100 mt-40">Search For Vehicle</button>
                            </form>
                        </div>
            </div>
        </div>
    </div>
</section>
<!--progress section end-->
<!--feedback section end-->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://apis.mapmyindia.com/advancedmaps/v1/77f47d39f3b405558b5d171290dcd8b2/map_load?v=1.3"></script>
<script src="https://apis.mapmyindia.com/advancedmaps/v1/mapmyindia.js"></script>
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