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
                        <h1 class="text-white">Checkout </h1>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--breadcrumb section end-->

    <!--inventory details-->
    <section class="inventory-details-area ptb-120">
        <div class="container">
            <form action="{{ URL::to('/order/' . $vehicle->name . '/' . $carrentals->id) }}" method="POST"
                id="vehicledetails">
                @csrf
                <div class="row">
                    <div class="col-xl-6">
                        <div class="inventory-details">
                            <div class="product_details widget-padding bg-white rounded">
                                <h3 class="mt-2">Car Detail</h3>
                                <div class="mt-30">
                                    <img src="{{ asset('storage/vehicle/' . $vehicle->picture) }}" alt="car"
                                        class="img-fluid" width="400px">
                                </div>
                                <div class="product_info bg-white rounded  mt-30">
                                    <div class="info_content">
                                        <table class="table table-stripped ">
                                            <tr>
                                                <th>Car Name : <input type="text" name="name" id="name"
                                                        style="border:none;background-color:transparent;color: black;"
                                                        value="{{ $vehicle->name }}"> </th>

                                            </tr>
                                            <tr>
                                                <th>Car Name : <input type="text" name="name" id="name"
                                                        style="border:none;background-color:transparent;color: black;"
                                                        value="{{ $vehicle->name }}"> </th>
                                                <th>Car Number: <input type="text" name="car_number" id="car_number"
                                                        style="border:none;background-color:transparent;color: black;"
                                                        disabled value={{ @$vehicle->car_number }}>
                                                </th>
                                            </tr>
                                            <tr>
                                                <th>Color</th>
                                                <td><input type="text" name="color" id="color"
                                                        style="border:none;background-color:transparent;color: black;"
                                                        disabled value={{ @$vehicle->color }}></td>
                                            </tr>
                                            <tr>
                                                <th>Passenger</th>
                                                <td><input type="text" name="passenger" id="passenger"
                                                        style="border:none;background-color:transparent;color: black;"
                                                        disabled value={{ @$vehicle->passenger }}></td>
                                            </tr>
                                            <tr>
                                                <th>Baggage</th>
                                                <td><input type="text" name="baggage" id="baggage"
                                                        style="border:none;background-color:transparent;color: black;"
                                                        disabled value={{ @$vehicle->baggage }}></td>
                                            </tr>
                                            <tr>
                                                <th>AC / NonAC</th>
                                                <td><input type="text" name="cartype" id="cartype"
                                                        style="border:none;background-color:transparent;color: black;"
                                                        disabled value={{ @$vehicle->cartype }}></td>
                                            </tr>
                                            <tr>
                                                <th>Fuel Type</th>
                                                <td><input type="text" name="fuel_type" id="fuel_type"
                                                        style="border:none;background-color:transparent;color: black;"
                                                        disabled value={{ @$vehicle->fuel_type }}></td>
                                            </tr>
                                            <tr>
                                                <th>Free KM</th>
                                                <td><input type="text" name="free_km" id="free_km"
                                                        style="border:none;background-color:transparent;color: black;"
                                                        disabled
                                                        value=
                                                        @if (Session::get('hours') > 0 && Session::get('hours') <= 12)
                                                         {{ $vehicle->km_free1 }}Km
                                                        @elseif(Session::get('hours') > 12 && Session::get('hours') <= 24)
                                                        {{ $vehicle->free_km_without_fuel  }}Km
                                                        @elseif(Session::get('hours') > 24)
                                                        @if (Session::get('extrahours') > 0 && Session::get('extrahours') <= 6)                                                          
                                                        {{ Session::get('days') * $vehicle->free_km_without_fuel}}Km
                                                        @elseif (Session::get('extrahours') > 6 && Session::get('extrahours') <= 12)                                                          
                                                        {{ Session::get('days') * $vehicle->free_km_without_fuel + $vehicle->km_free1  }}Km
                                                        @elseif (Session::get('extrahours') >12 && Session::get('extrahours')<=24)
                                                        {{Session::get('days') * $vehicle->free_km_without_fuel + $vehicle->free_km_without_fuel  }}Km 
                                                        @elseif (Session::get('extrahours') > 24)
                                                        {{Session::get('days') * $vehicle->free_km_without_fuel  }}Km 
                                                        @else
                                                        {{Session::get('days') * $vehicle->free_km_without_fuel }}Km         
                                                       @endif                                                        
                                                        @endif
                                                        >
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>Rent</th>
                                                 <td><input type="text" name="rate_24" id="rate_24"
                                                        style="border:none;background-color:transparent;color: black;"
                                                        disabled
                                                        value=@if (Session::get('hours')>0 && Session::get('hours')<=12)
                                                            @if (Session::has('rate_type') && Session::get('rate_type') <= '12_hours_price')
                                                                {{$vehicle->hours_12}}
                                                            @elseif (Session::has('rate_type') && Session::get('rate_type') <= '24_hours_price')
                                                                @if ($vehicle->offer_price != null)
                                                                    {{$vehicle->offer_price}}
                                                                @else
                                                                    {{$vehicle->rate_24}}                                                            
                                                        @endif
                                                            
                                                        @endif

                                                         @elseif (Session::get('hours') > 12)   
                                                         @if ($vehicle->offer_price != null)
                                                                    {{Session::get('days') * $vehicle->offer_price}}
                                                                @else
                                                                    {{Session::get('days') * $vehicle->rate_24}}                                                            
                                                        @endif
                                                        @endif                                                 
                                                        
                                                    >
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="inventory-details">
                            <div class="product_details widget-padding bg-white rounded">
                                <h3 class="mt-2">Billing Detail</h3>
                                <div class="product_info bg-white rounded  mt-30">
                                    <div class="info_content">
                                        <table class="table table-stripped">
                                            <thead style="border-bottom: black solid 2px;">
                                                <tr>
                                                    <th>Detail</th>
                                                    <th></th>
                                                    <th>Price</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td colspan="2">No of Hours/ Free KM</td>
                                                    <td>
                                                        <input type="text" name="nod" id="nod"
                                                            style="border:none;background-color:transparent;color: black;"
                                                            disabled
                                                            value=@if (Session::get('hours') > 0 && Session::get('hours') <= 12) 
                                                            {{ Session::get('hours') }}Hours/{{ $vehicle->km_free1 }}Km
                                                        @elseif(Session::get('hours') > 12 && Session::get('hours') <= 24)
                                                        {{ Session::get('hours') }}Hours/{{ $vehicle->free_km_without_fuel  }}Km
                                                        @elseif(Session::get('hours') > 24)   
                                                        @if(Session::get('extrahours') > 0 && Session::get('extrahours') <= 6)
                                                        {{ Session::get('hours') }}Hours/{{ Session::get('days') * $vehicle->free_km_without_fuel}}Km                                                      
                                                        @elseif (Session::get('extrahours') > 6 && Session::get('extrahours') <= 12)                                                          
                                                        {{ Session::get('hours') }}Hours/{{ Session::get('days') * $vehicle->free_km_without_fuel + $vehicle->km_free1 }}Km
                                                        @elseif (Session::get('extrahours') >12 && Session::get('extrahours')<=24)
                                                        {{ Session::get('hours') }}Hours/{{Session::get('days') * $vehicle->free_km_without_fuel + $vehicle->free_km_without_fuel }}Km 
                                                        @elseif (Session::get('extrahours') > 24)
                                                        {{ Session::get('hours') }}Hours/{{Session::get('days') * $vehicle->free_km_without_fuel  }}Km 
                                                        @else
                                                        {{ Session::get('hours') }}Hours/{{Session::get('days') * $vehicle->free_km_without_fuel }}Km
                                                        @endif
                                                         @endif>
                                                        
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2">Security Deposite</td>
                                                    <td>₹<input type="text" name="sd" id="sd"
                                                            style="border:none;background-color:transparent;color: black;"
                                                            disabled value={{ $vehicle->sd }}></td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2">Fast-tag
                                                        <a href="#" data-toggle="popover"
                                                            title="If not used this is refundable"
                                                            data-content="Refundable if not used"><i
                                                                class="fas fa-info-circle"></i></a>
                                                    </td>
                                                    <td>₹<input type="text" name="fasttag" id="fasttag"
                                                            style="border:none;background-color:transparent;color: black;"
                                                            disabled value={{ $vehicle->fasttag_price }}></td>
                                                </tr>

                                                 <td colspan="2">Airport Extra Charge
                                                    <a href="#" data-toggle="popover"
                                                        title=""
                                                        data-content="Refundable if not used">
                                                        <i class="fas fa-info-circle"></i>
                                                    </a>
                                                </td>

                                               
                                                @if ($carrentals->id)
                                                    @if (Str::contains($carrentals->pick_up_location, 'Raipur Airport 500 Charges one Side Drop') &&
                                                            Str::contains($carrentals->drop_off_location, 'Raipur Airport 500 Charges one Side Drop'))
                                                        <td>₹<input type="text"class="border-none"
                                                                name="airport_charge" id="airport_charge"
                                                                style="border:none;background-color:transparent;color: black;"
                                                                class="form-control-plaintext" disabled value="1000">
                                                        </td>
                                                    @elseif (Str::contains($carrentals->pick_up_location, 'Raipur Airport 500 Charges one Side Drop') ||
                                                            Str::contains($carrentals->drop_off_location, 'Raipur Airport 500 Charges one Side Drop'))
                                                        <td>₹<input type="text"class="border-none"
                                                                name="airport_charge" id="airport_charge"
                                                                style="border:none;background-color:transparent;color: black;"
                                                                class="form-control-plaintext" disabled value="500">
                                                        </td>
                                                    @else
                                                        <td>₹<input type="text" class= "border-none"
                                                                name="airport_charge" id="airport_charge"
                                                                style="border:none;background-color:transparent;color: black;"
                                                                class="form-control-plaintext" disabled value="0">
                                                        </td>
                                                    @endif
                                                @else 
                                                    {{ 0 }}
                                                @endif
                                                </tr>
                                                <tr>
                                                    <td colspan="2">Others Location Charge
                                                        <a href="#" data-toggle="popover"
                                                            title=""
                                                            data-content="Refundable if not used">
                                                            <i class="fas fa-info-circle"></i>
                                                        </a>
                                                    </td>
                                                    @if( Session::get('pickup_location') == 'Others' and Session::get('drop_location') == 'Others' )
                                                    <td>₹<input type="text"class="border-none"
                                                        name="other_charge" id="other_charge"
                                                        style="border:none;background-color:transparent;color: black;"
                                                        class="form-control-plaintext" disabled value="400">
                                                   </td>
                                                    @elseif(  Session::get('pickup_location') == 'Others' or Session::get('drop_location') == 'Others' ) 
                                                    <td>₹<input type="text"class="border-none"
                                                        name="other_charge" id="other_charge"
                                                        style="border:none;background-color:transparent;color: black;"
                                                        class="form-control-plaintext" disabled value="200">
                                                    </td>
                                                    @else
                                                    <td>₹<input type="text"class="border-none"
                                                        name="other_charge" id="other_charge"
                                                        style="border:none;background-color:transparent;color: black;"
                                                        class="form-control-plaintext" disabled value="0">
                                                    </td>

                                                    @endif
                                                   

                                                </tr>
                                                
                                                @if ((Session::get('hours') > 0 && Session::get('hours') <= 12))
                                                @if (Session::has('rate_type') && Session::get('rate_type') <= '12_hours_price')
                                                <tr>
                                                    <td colspan="2">Rent
                                                        @if (Session::get('hours') > 0 && Session::get('hours') <= 12)
                                                            {{ Session::get('hours') }}Hours
                                                        @else
                                                            {{ Session::get('hours') }} Hours
                                                        @endif
                                                    </td>
                                                    <td>₹<input type="text" name="rent" id="rent"
                                                            style="border:none;background-color:transparent;color: black;"
                                                            disabled value="{{ $vehicle->hours_12  }}">
                                                    </td>
                                                </tr>
                                                <tr style="display: none">
                                                    <td colspan="2">Rate for 6
                                                        Hours </td>
                                                    <td>₹<input type="text" name="rate_6_12_24" id="rate_6_12_24"
                                                            style="border:none;background-color:transparent;color: black;"
                                                            disabled
                                                            value=@if (Session::get('extrahours')) {{ 0 }}                                                            
                                        @else
                                            {{ 0 }} @endif>
                                                    </td>
                                                </tr>

                                                <tr style="display: none">
                                                    <td colspan="2">Extra {{ Session::get('extrahours') }} Hours
                                                        Price</td>
                                                    <td>₹<input type="text" name="charge" id="charge"
                                                            style="border:none;background-color:transparent;color: black;"
                                                            disabled
                                                            value=@if (Session::get('hours') > 12 && Session::get('hours') <= 15)
                                                            {{ Session::get('extrahours') * intval($vehicle->extra_hours) }}
                                                     
                                                 @elseif(Session::get('hours') > 24)                                                     
                                                  @if (Session::get('extrahours'))
                                                    @if (Session::get('extrahours') <= 3)
                                                      {{ Session::get('extrahours') * intval($vehicle->extra_hours) }}
                                                      @else
                                                      {{ 0 }} @endif
                                                        @else {{ 0 }} @endif
                                                    @else
                                                        {{ 0 }}
                                            @endif>
                                            </td>
                                            </tr>
                                            @elseif(Session::has('rate_type') && Session::get('rate_type') <= '24_hours_price')
                                                <tr>
                                                    <td colspan="2">Rent
                                                        @if (Session::get('hours') > 0 && Session::get('hours') <= 12)
                                                            {{ Session::get('hours') }}Hours
                                                        @else
                                                            {{ Session::get('hours') }} Hours
                                                        @endif
                                                    </td>
                                                    <td>₹<input type="text" name="rent" id="rent"
                                                            style="border:none;background-color:transparent;color: black;"
                                                            disabled
                                                            value="@if ($vehicle->offer_price != null) {{ $vehicle->offer_price }} 
                                                            @else 
                                                           {{ $vehicle->rate_24 }} @endif">
                                                    </td>
                                                </tr>
                                                <tr style="display: none">
                                                    <td colspan="2">Rate for 6
                                                        Hours </td>
                                                    <td>₹<input type="text" name="rate_6_12_24" id="rate_6_12_24"
                                                            style="border:none;background-color:transparent;color: black;"
                                                            disabled
                                                            value=@if (Session::get('extrahours')) {{ 0 }}                                                            
                                        @else
                                            {{ 0 }} @endif>
                                                    </td>
                                                </tr>

                                                <tr style="display: none">
                                                    <td colspan="2">Extra {{ Session::get('extrahours') }} Hours
                                                        Price</td>
                                                    <td>₹<input type="text" name="charge" id="charge"
                                                            style="border:none;background-color:transparent;color: black;"
                                                            disabled
                                                            value=@if (Session::get('hours') > 12 && Session::get('hours') <= 15)
                                                            {{ Session::get('extrahours') * intval($vehicle->extra_hours) }}
                                                     
                                                 @elseif(Session::get('hours') > 24)                                                     
                                                  @if (Session::get('extrahours'))
                                                    @if (Session::get('extrahours') <= 3)
                                                      {{ Session::get('extrahours') * intval($vehicle->extra_hours) }}
                                                      @else
                                                      {{ 0 }} @endif
                                                        @else {{ 0 }} @endif
                                                    @else
                                                        {{ 0 }}
                                            @endif>
                                            </td>
                                            </tr>
                                                
                                            @endif

                                            @elseif (Session::get('hours')>12 && Session::get('hours')<=24)
                                            <tr>
                                                <td colspan="2">Rent                                                    
                                                    @if (Session::get('hours') > 12 && Session::get('hours') <= 24)
                                                        {{ Session::get('hours')  }}
                                                        Hours                                                    
                                                    @else
                                                        {{ Session::get('hours') }} Hours
                                                    @endif
                                                </td>
                                                <td>₹<input type="text" name="rent" id="rent"
                                                        style="border:none;background-color:transparent;color: black;"
                                                        disabled
                                                        value=
                                                    @if (Session::get('hours') > 12 && Session::get('hours') <= 24)
                                                        @if ($vehicle->offer_price != null) 
                                                        {{ $vehicle->offer_price }}
                                                        @else                                                  
                                                        {{ $vehicle->rate_24 }}
                                                         @endif
                                                    @else {{ $vehicle->hours_12 }} 
                                                    @endif
                                                    >

                                                </td>
                                            </tr>
                                            <tr style="display: none">
                                                <td colspan="2">Rate for 6
                                                    Hours </td>
                                                <td>₹<input type="text" name="rate_6_12_24" id="rate_6_12_24"
                                                        style="border:none;background-color:transparent;color: black;"
                                                        disabled
                                                        value=@if (Session::get('extrahours')) {{ 0 }}                                                            
                                    @else
                                        {{ 0 }} @endif>
                                                </td>
                                            </tr>

                                            <tr style="display: none">
                                                <td colspan="2">Extra {{ Session::get('extrahours') }} Hours
                                                    Price</td>
                                                <td>₹<input type="text" name="charge" id="charge"
                                                        style="border:none;background-color:transparent;color: black;"
                                                        disabled
                                                        value=@if (Session::get('hours') > 12 && Session::get('hours') <= 15) {{ Session::get('extrahours') * intval($vehicle->extra_hours) }}
                                                 
                                             @elseif(Session::get('hours') > 24)                                                     
                                              @if (Session::get('extrahours'))
                                                @if (Session::get('extrahours') <= 3)
                                                  {{ Session::get('extrahours') * intval($vehicle->extra_hours) }}
                                                  @else
                                                  {{ 0 }} @endif
                                                    @else {{ 0 }} @endif
                                                @else
                                                    {{ 0 }}
                                        @endif>
                                        </td>
                                        </tr>    
                                            {{-- @endif --}}

                                            @elseif (Session::get('hours') > 24 )
                                            <tr>
                                                <td colspan="2">Rent                                                    
                                                    @if (Session::get('hours') > 24)
                                                        {{ Session::get('hours') - Session::get('extrahours') }}
                                                        Hours                                                    
                                                    @else
                                                        {{ Session::get('hours') * Session::get('days') }} Hours
                                                    @endif
                                                </td>
                                                <td>₹<input type="text" name="rent" id="rent"
                                                        style="border:none;background-color:transparent;color: black;"
                                                        disabled
                                                        value=
                                                    @if (Session::get('hours') > 24)
                                                        @if ($vehicle->offer_price != null) 
                                                        {{ $vehicle->offer_price * Session::get('days')}}
                                                        @else                                                  
                                                        {{ $vehicle->rate_24 * session::get('days')}}
                                                         @endif
                                                    @else {{ $vehicle->hours_12 }} 
                                                    @endif
                                                    >
                                                </td>
                                            </tr>
                                            <tr style="display: none">
                                                <td colspan="2">Rate for 12
                                                    Hours </td>
                                                <td>₹<input type="text" name="rate_6_12_24" id="rate_6_12_24"
                                                        style="border:none;background-color:transparent;color: black;"
                                                        disabled
                                                        value=@if (Session::get('extrahours'))
                                                        {{ 0 }}                                                            
                                    @else
                                        {{ 0 }} @endif>
                                                </td>
                                            </tr>

                                         
                                            <tr style="">
                                                <td colspan="2">Extra {{ Session::get('extrahours') }} Hours
                                                    Price</td>
                                                <td>₹<input type="text" name="charge" id="charge"
                                                        style="border:none;background-color:transparent;color: black;"
                                                        disabled
                                                        value=                                                     
                                             @if (Session::get('hours') > 24)                                                     
                                              @if (Session::get('extrahours'))
                                                @if (Session::get('extrahours') <= 3)
                                                  {{ Session::get('extrahours') * intval($vehicle->extra_hours) }}                                                  
                                                  @elseif (Session::get('extrahours') > 3 && Session::get('extrahours')<=12)
                                                  {{ $vehicle->hours_12 }}
                                                  @else
                                                  @if ($vehicle->offer_price != null) 
                                                  {{ $vehicle->offer_price }}
                                                  @else                                                  
                                                  {{ $vehicle->rate_24}}
                                                   @endif                                                  
                                                  @endif                                             
                                                    @else {{ 0 }} 
                                                    @endif
                                                @else
                                                    {{ 0 }}
                                        @endif 
                                        >
                                        </td>
                                        </tr>         
                                                @endif                                                

                                                <td colspan="2">GST Amount</td>
                                                <td>₹<input type="text" name="gst" id="gst"
                                                        style="border:none;background-color:transparent;color: black;"
                                                        disabled
                                                        value=@if (Session::get('hours') <= 12) {{ $vehicle->hours_12 * ($vehicle->gst / 100) }} @endif
                                                        @if (Session::get('hours') > 12 && Session::get('hours') <= 15) @if (Session::get('extrahours'))
                                                            {{ (Session::get('extrahours') * $vehicle->extra_hours + $vehicle->hours_12) * ($vehicle->gst / 100) }} @endif
                                                        @endif
                                                    @if (Session::get('hours') > 15 && Session::get('hours') <= 24) @if ($vehicle->offer_price != null)
                                                            {{ $vehicle->offer_price * ($vehicle->gst / 100) }}
                                                        @else
                                                            {{ $vehicle->rate_24 * ($vehicle->gst / 100) }} @endif
                                                    @endif
                                                    @if (Session::get('hours') > 24) @if ($vehicle->offer_price != null)
                                                            {{ (Session::get('extrahours') * $vehicle->extra_hours + Session::get('days') * $vehicle->offer_price) * ($vehicle->gst / 100) }}
                                                        @else
                                                            {{ (Session::get('extrahours') * $vehicle->extra_hours + Session::get('days') * $vehicle->rate_24) * ($vehicle->gst / 100) }} @endif
                                                    @endif
                                                    >

                                                </td>
                                                </tr>
                                                <tr class="table-active">
                                                    <td class="fw-bold" colspan="2">Total Price</td>
                                                    <td>
                                                        ₹<input type="text" name="eprice" id="eprice"
                                                            style="border:none;background-color:transparent;color: black;"
                                                            disabled value="">
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2">
                                                        <input type="text" id="coupon" name="coupon"
                                                            placeholder="Enter coupon code">
                                                        <input type="hidden" id="discount" name="discount"
                                                            value="{{ $coupon }}">
                                                        <input type="hidden" id="coupon_code" name="coupon_code"
                                                            value="{{ $coupon_code }}">
                                                    </td>
                                                    <td><button class="btn btn-secondary" id="couponbtn"
                                                            type="button">Apply</button> </td>

                                                </tr>
                                                <tr class="table-active">
                                                    <td colspan="2">Estimated Total</td>
                                                    <td>₹<input type="text" name="price" id="price"
                                                            style="border:none;background-color:transparent;color: black;"
                                                            disabled>
                                                    </td>
                                                    <input type="hidden" name="hprice" id="hprice"
                                                        style="border:none;background-color:transparent;">

                                                </tr>

                                            </tbody>
                                        </table>
                                        <div class="middlebutton">
                                            <center><button type="submit" class="btn btn-lg btn-secondary">Continue
                                                    Booking</button></center>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

        </div>
    </section>
    <!--inventory details end-->
    <script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

    <script>
        $(document).ready(function() {
            $('[data-toggle="popover"]').popover({
                trigger: 'hover',
                placement: 'top'
            });
        });
        $(document).ready(function() {
            console.log('hi')
            var sd = parseFloat($('#sd').val());
            console.log(sd);
            var fasttag = parseFloat($('#fasttag').val());
            console.log(fasttag);
            var airport_charge = parseFloat($('#airport_charge').val());
            console.log(airport_charge);
            var rent = parseFloat($('#rent').val());
            console.log(rent);
            var rate_6_12_24 = parseFloat($('#rate_6_12_24').val());
            console.log(rate_6_12_24);
            var charge = parseFloat($('#charge').val());
            console.log(charge);
            var gst = parseFloat($('#gst').val());
            console.log(gst);
            
            var other_charge = parseFloat($('#other_charge').val());
            console.log(other_charge);
            // if(charge == null){
            //     var eprice = sd +fasttag + rent + gst;
            // }
            // else{
            //     var eprice = sd + fasttag + rent  + charge + gst;
            // }


            var eprice = sd + fasttag + airport_charge + rent + rate_6_12_24 + charge + gst + other_charge;
            var dprice = rent + charge + gst;
            console.log(eprice);
            $('#eprice').val(eprice);
            $('#price').val(eprice);
            $('#hprice').val(eprice);
            $("#couponbtn").click(function() {
                var coupon = ($('#coupon').val());
                var discount = ($('#discount').val());
                var coupon_code = ($('#coupon_code').val());
                //console.log(count);  
                if (coupon == coupon_code) {
                    var price = eprice - ((dprice * discount) / 100);
                    console.log(price);
                    var count = (price.toFixed(2));
                    $('#price').val(count);
                    $('#hprice').val(count);
                    console.log(count);
                    console.log(dprice);
                } else {
                    $('#price').val(eprice);
                    $('#hprice').val(eprice);
                    alert(' Invalid Coupon..! ');
                }

            });

        });
    </script>
@endsection
@section('script')
@endsection
