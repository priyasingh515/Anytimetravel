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
                    <h1 class="text-white">Get In Touch</h1>
                    <ol class="breadcrumb justify-content-center">
                        <li class="breadcrumb-item text-white fw-500"><a href="{{URL::to('/')}}">Home</a></li>
                        <li class="breadcrumb-item text-white fw-500">Contact</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</section>
<!--breadcrumb section end-->

<!--contact section start-->
<section class="contact-section pt-120">
    <div class="container">
        <div class="row">
            <div class="col-xl-8">
                <div class="contact-form-area bg-white rounded">
                    <h4 class="mb-3">Need Help? Send Message</h4>
                    <!-- <p class="mb-4">Monotonectally pursue e-business sources whereas end-to-end applications. Holisticly</p> -->
                    @if ($message = Session::get('success'))  
                    <div class="alert alert-success alert-block">  
                        <button type="button" class="close" data-dismiss="alert"></button>   
                        <strong>{{ $message }}</strong>  
                    </div>  
                    @endif 
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form action="{{ URL::to('/enquiry') }}" class="ct-form-wrapper" method="POST">
                        @csrf
                        <div class="row g-4">
                            <div class="col-sm-6">
                                <div class="input-field">
                                    <label class="fw-semibold text-secondary mb-1">Name *</label>
                                    <input type="text" placeholder="Full Name" class="border w-100 rounded" name="name" required>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-field">
                                    <label class="fw-semibold text-secondary mb-1">Email</label>
                                    <input type="email" placeholder="Email" class="border w-100 rounded" name="email">
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="input-field">
                                    <label class="fw-semibold text-secondary mb-1">Phone *</label>
                                    <input type="text" placeholder="Phone Number" class="border w-100 rounded" name="mobile" required maxlength="10" pattern="\d{10}" title="Please enter a valid 10-digit phone number">
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="input-field">
                                    <label class="fw-semibold text-secondary mb-1">Which date for enquiry *</label>
                                    <input type="date" placeholder="" class="border w-100 rounded" name="enquiryDate" required>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="input-field">
                                    <label class="fw-semibold text-secondary mb-1">Message</label>
                                    <textarea placeholder="Message" class="border w-100 rounded" rows="5" name="message"></textarea>
                                </div>
                            </div>
                        </div>
                        <button class="btn btn-primary btn-md mt-4" type="submit">Get in Touch</button>
                    </form>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="contact-sidebar-widget py-5 px-4 bg-white rounded mt-5 mt-xl-0">
                <h4 class="mb-4">Contact Details</h4>
                <ul class="fs-md">
                    <li class="fw-500"><strong class="fw-bold text-secondary">{{@$setting->address1_title}}: </strong>{{@$setting->address1}}</li>
                    <li class="mt-30 fw-500"><strong class="fw-bold text-secondary">{{@$setting->address2_title}} : </strong>{{@$setting->address2}}</li>
                    @if(@$setting->address3_title)
                    <li class="mt-30 fw-500"><strong class="fw-bold text-secondary">{{@$setting->address3_title}} : </strong>{{@$setting->address3}}</li>
                    @else
                    @endif
                    @if(@$setting->address4_title)
                    <li class="mt-30 fw-500"><strong class="fw-bold text-secondary">{{@$setting->address4_title}} : </strong>{{@$setting->address4}}</li>
                    @else
                    @endif
                    @if(@$setting->address5_title)
                    <li class="mt-30 fw-500"><strong class="fw-bold text-secondary">{{@$setting->address5_title}} : </strong>{{@$setting->address5}}</li>
                     @else
                    @endif
                </ul>
                

            </div>
        </div>
    </div>
</div>
</section>
<section class="contact-section pt-20 pb-120">
    <div class="container">
        <div class="row">
        <div class="col-xl-4 pb-30">
            <div class="contact-sidebar-widget py-5 px-4 bg-white rounded mt-5 mt-xl-0">
               
                <ul class="contact-info">
                    <li class="d-flex align-items-center">
                        <span class="icon-wrapper d-flex align-items-center justify-content-center rounded bg-light-primary rounded-circle flex-shrink-0"><i class="fa-brands fa-phone"></i></span>
                        <div class="ms-3 info-content">
                            <span class="d-block">Emergency Call:</span>
                            <a href="tel:{{@$setting->phone}}">{{@$setting->phone2}}</a><br><br>
                        </div>
                    </li>
                </ul>

            </div>
        </div>
        <div class="col-xl-4 pb-30">
            <div class="contact-sidebar-widget py-5 px-4 bg-white rounded mt-5 mt-xl-0">
               
                <ul class="contact-info">
                    <li class="d-flex align-items-center">
                        <span class="icon-wrapper d-flex align-items-center justify-content-center rounded bg-light-primary rounded-circle flex-shrink-0"><i class="fa-regular fa-clock"></i></span>
                        <div class="ms-3 info-content">
                            <span class="d-block">Opening time</span>
                            <a href="#">{{@$setting->open_days}}</a><br>
                            <a href="#">{{@$setting->close_days}}</a>
                        </div>
                    </li>
                </ul>

            </div>
        </div>
         <div class="col-xl-4 pb-30">
            <div class="contact-sidebar-widget py-5 px-4 bg-white rounded mt-5 mt-xl-0">
               
                <h6 class="mb-3">Social Share</h6>
                <div class="contact-social">
                    <a href="{{@$setting->facebook}}"><i class="fab fa-facebook-f"></i></a>
                    <a href="{{@$setting->instagram}}"><i class="fab fa-instagram"></i></a>
                    <a href="{{@$setting->twitter}}"><i class="fab fa-twitter"></i></a>
                    <a href="{{@$setting->whatsapp}}"><i class="fab fa-whatsapp "></i></a>
                </div>

            </div>
        </div>
    </div>
</div>
</section>
<!--contact section end-->
@endsection