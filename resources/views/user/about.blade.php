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
				<div class="col-xl-6">
					<div class="h3-progress-left position-relative pe-0 pe-lg-4">
						<img src="{{ asset('assets/img/travel2.jpg')}}" alt="man" class="img-fluid">
						<div class="progress-counter-box position-absolute end-0 top-0 text-end pe-4">
							<h2 class="counter-text text-primary">6<sup>+</sup></h2>
							<span>Year'r Experience Car <br>Rental Service</span>
						</div>
					</div>
				</div>
				<div class="col-xl-6">
					<div class="h3-progress-right mt-50 mt-xl-0">
						<div class="at-section-title">
							<span class="at-subtitle lead text-secondary shape-primary position-relative">About our <mark class="bg-transparent text-primary p-0">Anytime Travels</mark></span>
							<h2 class="h1 mt-3 mb-3">We are Providing Best Car Rental Services</h2>
							<p>We understand how painful it is for you to travel in an escort-driven car, thus we came up with the intriguing idea of Anytime Travels: Anytime, Anywhere, Anydistance.<br>
								You are in a privileged position if you must drive yourself and require comfort and luxury at a price that fits your budget!<br>
								We offer a car for every event at a reasonable cost, whether it's a date, a week-end getaway, a family gathering, or simply picking up or dropping off your loved ones from the train station, airport, or transportation terminal.<br>
								Of course, you'll also have more space and safety to enjoy, explore, and enhance your trip!<br>
								Additionally, we have offices where clients can rent a driver-driven vehicle if they only need to relax by seating backwards. So there's no need to worry!<br>

								We provide a vast array of automobiles, ranging from Hondas and BMWs to Maruti Swifts. In addition to providing a more tranquil car rental experience, we promise to better manage each customer's requirements and needs.<br>

								Each of our cars has a built-in audio system and cell phone charger so you can travel without any issues.
                                Your interaction with Anytime Travels will be more friendly and straightforward thanks to our convenient online installment plans.<br>

								{{-- Our simple online installments will make your involvement with Anytime Travels all the more cordial and easy.<br>

								The vehicles we give are all around reviewed to tidiness, wellbeing, and solace.<br> --}}

							{{-- Our drivers are all around prepared and completely reliable. So what are you holding up for? Book a Car Now and get moment affirmations! --}}
                        </p>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!--progress section end-->

	 <!--feature section start-->
        <section class="dl2-feature pb-70 position-relative z-1 overflow-hidden">
            {{-- <div class="apps-section pb-50">
                <div class="container">
                    <div class="apps-content-wrapper position-relative z-1 overflow-hidden rounded">
                        <img src="{{ asset('assets/img/shapes/apps-bg-shape.png')}}" alt="not found" class="position-absolute z--1 end-0 top-0">
                        <div class="row">
                            <div class="col-xxl-5 col-xl-6">
                                <div class="apps-left">
                                    <h2 class="h1 mb-3">Aapnicar User Friendly App Available</h2>
                                    <p class="mb-0">Appropriately monetize one-to-one interfaces rather than cutting-edge Competently disinte rmediate backward.</p>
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
                                    <button class="bg-white wallet-btn shadow rounded-circle text-primary position-absolute"><i class="fa-solid fa-wallet"></i></button>
                                    <button class="bg-white heart-btn shadow rounded-circle text-primary position-absolute"><i class="fa-solid fa-heart"></i></button>
                                    <div class="download-countdown d-inline-flex align-items-center rounded bg-white shadow position-absolute">
                                        <img src="{{ asset('assets/img/home1/author-1.png')}}" alt="author" class="rounded-cricle flex-shrink-0">
                                        <div class="download-countdown-content ms-3">
                                            <span>Download App</span>
                                            <h5 class="mb-0"><span>5</span><span>k+</span></h5>
                                        </div>
                                    </div>
                                    <img src="{{ asset('assets/img/home1/apps-bg.png')}}" alt="car" class="img-fluid">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> --}}
            <img src="{{ asset('assets/img/shapes/dl2-dot-shape.png')}}" alt="not found" class="position-absolute z--1 top-0 end-0">
            <div class="container position-relative z-1">
                <img src="{{ asset('assets/img/shapes/net.png')}}" alt="not found" class="position-absolute start-0 top-0 z--1">
                <div class="row justify-content-center">
                    <div class="col-xl-6 col-lg-8">
                        <div class="section-title text-center">
                            <h2 class="h1 mb-0">We're Are Ensuring The Best Customer Experience</h2>
                        </div>
                    </div>
                </div>
                <div class="mt-5">
                    <div class="row justify-content-between align-items-center">
                        <div class="col-xl-4 col-lg-6">
                            <div class="dl2-feature-content">
                                <ul class="dl2-feature-list">
                                    <li class="d-flex align-items-center">
                                        <div class="list-content text-xl-end order-2 order-xl-1 ms-4 ms-xl-0">
                                            <h5 class="mb-1">Inconvenience Free Process for Car Rentals</h5>
                                            <p class="mb-0">
                                                We provide reservations in Raipur, Chhattisgarh, via the application, email, website, or phone. 
                                            </p>
                                        </div>
                                        <span class="icon-wrapper order-1 order-xl-2 d-inline-flex align-items-center justify-content-center rounded-3 bg-white text-primary ms-xl-4">
                                          <i class="flaticon-credit-card"></i>
                                      </span>
                                    </li>
                                    <li class="d-flex align-items-center">
                                        <div class="list-content text-xl-end order-2 order-xl-1 ms-4 ms-xl-0">
                                            <h5 class="mb-1">Clean Cars</h5>
                                            <p class="mb-0">
                                                We provide flawless, well-maintained cars. After every journey, we make an effort to keep our cars clean.
                                            </p>
                                        </div>
                                        <span class="icon-wrapper order-1 order-xl-2 d-inline-flex align-items-center justify-content-center rounded-3 bg-white text-primary ms-xl-4">
                                          <i class="flaticon-credit-card"></i>
                                      </span>
                                    </li>
                                    <li class="d-flex align-items-center">
                                        <div class="list-content text-xl-end order-2 order-xl-1 ms-4 ms-xl-0">
                                            <h5 class="mb-1">Maintenance</h5>
                                            <p class="mb-0">
                                                We take great care of all our vehicles. All cars are inspected by our carport chiefs before being sent on any journey. 
                                            </p>
                                        </div>
                                        <span class="icon-wrapper order-1 order-xl-2 d-inline-flex align-items-center justify-content-center rounded-3 bg-white text-primary ms-xl-4">
                                          <i class="flaticon-credit-card"></i>
                                      </span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-xxl-3 col-xl-4 d-none d-xl-block">
                            <div class="text-center">
                                <img src="{{ asset('assets/img/travel4.jpg')}}" alt="car" class="" height="400px" width="400">
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-6">
                            <div class="dl2-feature-content mt-60 mt-lg-0">
                                <ul class="dl2-feature-list">
                                    <li class="d-flex align-items-center">
                                        <span class="icon-wrapper d-inline-flex align-items-center justify-content-center rounded-3 bg-white text-primary me-4">
                                          <i class="flaticon-drive"></i>
                                      </span>
                                        <div class="list-content">
                                            <h5 class="mb-1">Transparent Charges</h5>
                                            <p class="mb-0">
                                                The prices we charge are quite transparent, and the bills are based on the agreement you made when making the reservation. There are absolutely no surprises that were hidden a minute ago. 
                                            </p>
                                        </div>
                                    </li>
                                    <li class="d-flex align-items-center">
                                        <span class="icon-wrapper d-inline-flex align-items-center justify-content-center rounded-3 bg-white text-primary me-4">
                                          <i class="flaticon-staff"></i>
                                      </span>
                                        <div class="list-content">
                                            <h5 class="mb-1">Myriad Variety</h5>
                                            <p class="mb-0">
                                                Automobiles with air conditioning are available in every class, from luxury to economy, including BMW. 
                                            </p>
                                        </div>
                                    </li>
                                    <li class="d-flex align-items-center">
                                        <span class="icon-wrapper d-inline-flex align-items-center justify-content-center rounded-3 bg-white text-primary me-4">
                                          <i class="flaticon-speedometer-2"></i>
                                      </span>
                                        <div class="list-content">
                                            <h5 class="mb-1">Multiple Payment Options</h5>
                                            <p class="mb-0">
                                                You can pay whenever it's most convenient for you with our several installment options. 

                                            </p>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--feature section end-->

          <!--rental deals-->
        <section class="rental-deals ptb-120">
            <div class="container">
                <div class="row justify-content-between">
                    <div class="col-xxl-6 col-xl-6 col-lg-7 order-2 order-lg-1">
                        <div class="deals-left pe-sm-3 mt-5 mt-lg-0">
                            <div class="title-style-2">
                                <span class="subtitle lead d-block mb-20 text-primary">Core <mark class="bg-transparent text-secondary p-0">Values</mark></span>
                                <h2 class="h1">Feel the Best Experience With our Rental Deals</h2>
                            </div>
                            <ul class="deals-list-info mt-40">
                                <li class="d-flex">
                                    <span class="icon-wrapper d-flex align-items-center justify-content-center text-white bg-primary rounded-1 flex-shrink-0"><i class="flaticon-budget"></i></span>
                                    <div class="ms-4">
                                        <h5 class="mb-1">Mission</h5>
                                        <p class="mb-0">
                                            Our goal is to provide our clients with hassle-free, guaranteed self-drive car rental services at competitive prices.
                                        </p>
                                    </div>
                                </li>
                                <li class="d-flex mt-30">
                                    <span class="icon-wrapper d-flex align-items-center justify-content-center text-white bg-primary rounded-1 flex-shrink-0"><i class="fas fa-handshake"></i></span>
                                    <div class="ms-4">
                                        <h5 class="mb-1">Commitment</h5>
                                        <p class="mb-0">
                                            We are dedicated to providing excellent and hassle-free car rental assistance to all of our clients who rely on us.
                                        </p>
                                    </div>
                                </li>
                                <li class="d-flex mt-30">
                                    <span class="icon-wrapper d-flex align-items-center justify-content-center text-white bg-primary rounded-1 flex-shrink-0"><i class="fas fa-globe"></i></span>
                                    <div class="ms-4">
                                        <h5 class="mb-1">Integrity</h5>
                                        <p class="mb-0">
                                            Every aspect of our organization, from the services we provide to the professional relationships we maintain with our clients, demonstrates integrity. We firmly believe that our relationships with our customers should be transparent, legal, and reasonable.
                                        </p>
                                    </div>
                                </li>
                                <li class="d-flex mt-30">
                                    <span class="icon-wrapper d-flex align-items-center justify-content-center text-white bg-primary rounded-1 flex-shrink-0"><i class="flaticon-headphones"></i></span>
                                    <div class="ms-4">
                                        <h5 class="mb-1">Dedication</h5>
                                        <p class="mb-0">
                                            We put a lot of effort into all we do and everything we offer.  Our dedicated team is always ready to handle any queries or problems.
                                        </p>
                                    </div>
                                </li>
                                <li class="d-flex mt-30">
                                    <span class="icon-wrapper d-flex align-items-center justify-content-center text-white bg-primary rounded-1 flex-shrink-0"><i class="fas fa-tasks"></i></span>
                                    <div class="ms-4">
                                        <h5 class="mb-1">Responsibility</h5>
                                        <p class="mb-0">
                                            We take responsibility for our actions and strive to provide our clients with the best and most convenient service possible. We try not to allow anyone to question our accountability.
                                        </p>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 align-self-center order-1 order-lg-2">
                        <div class="deals-right">
                            <img src="{{ asset('assets/img/travel3.jpg')}}" alt="not found" height="600px"width="100%">
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--rental deals end-->
	@endsection