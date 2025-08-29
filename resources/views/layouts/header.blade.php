<!--header area start-->
        <header class="header-style-one header-sticky">
            <!-- <div class="at_topbar d-none d-sm-block bg-white">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-xl-4 col-lg-5 col-8">
                            <div class="tp-info">
                                <p class="mb-0">Welcome!... Proof of Quality Is On the Aapnicar</p>
                            </div>
                        </div>
                        <div class="col-xl-8 col-lg-7 col-4">
                            <div class="tp-info-wrapper d-flex align-items-center justify-content-end">
                                <div class="d-none tp-info d-xl-inline-flex align-items-center">
                                    <span class="icon-wrapper me-2">
                                      <i class="flaticon-location"></i>
                                  </span>
                                    <p class="mb-0">{{@$setting->address}}</p>
                                </div>
                                <div class="tp-info d-inline-flex align-items-center">
                                    <span class="icon-wrapper me-2">
                                      <i class="flaticon-phone-call"></i>
                                  </span>
                                    <p class="mb-0">{{@$setting->phone}}</p>
                                </div>
                                <div class="d-none tp-info d-xl-inline-flex align-items-center">
                                    <span class="icon-wrapper me-2">
                                      <i class="flaticon-email"></i>
                                  </span>
                                    <p class="mb-0">{{@$setting->email}}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> -->
            <div class="at_header_nav">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-6 col-lg-3">
                            <div class="logo-wrapper">
                                <a href="{{URL::to('/')}}"><img src="{{asset('/logo/' . @$setting->logo)}}" alt="logo" style="width:80px; height: 70px;"></a>
                            </div>
                        </div>
                        <div class="col-6 col-lg-9">
                            <div class="at_header_right d-flex align-items-center justify-content-end">
                                <nav class="at_nav_menu d-none d-lg-block">
                                    <ul>
                                         <li><a href="{{URL::to('/')}}">Home</a></li>
                                         <li><a href="{{URL::to('/bookride')}}">Cars</a></li>
                                          <li><a href="{{URL::to('/about')}}">About</a></li>
                                       <!--  <li class="has-submenu"><a href="#">Home</a>
                                            <ul class="submenu-wrapper">
                                                <li><a href="index.html">Car Dealership</a></li>
                                                <li><a href="car-dealership-2.html">Car Dealership V2</a></li>
                                                <li class="has-submenu"><a href="index-2.html">Rent Home</a>
                                                    <ul class="submenu-wrapper">
                                                        <li><a href="#">Third Label 1</a></li>
                                                        <li><a href="#">Third Label 2</a></li>
                                                        <li><a href="#">Third Label 3</a></li>
                                                    </ul>
                                                </li>
                                                <li><a href="index-3.html">Rent Home v2</a></li>
                                                <li><a href="index-4.html">Auto parts Home </a></li>
                                                <li><a href="index-5.html">Motor Dealership </a></li>
                                                <li><a href="index-6.html">Electric Car Home <span class="badge bg-primary ms-3">New</span></a></li>
                                                <li><a href="index-7.html">Equipment Home <span class="badge bg-primary ms-3">New</span></a></li>
                                                <li><a href="index-8.html">BiCycle Home <span class="badge bg-primary ms-3">New</span></a></li>
                                                <li><a href="index-9.html">Multipurpose Landing <span class="badge bg-primary ms-3">New</span></a></li>
                                            </ul>
                                        </li>
                                        <li class="has-submenu"><a href="#">Listing</a>
                                            <ul class="submenu-wrapper">
                                                <li><a href="inventory-listing.html">Inventory Listing</a></li>
                                                <li><a href="inventory-listing-2.html">Inventory Listing v2</a></li>
                                                <li><a href="car-listing.html">Car Listing</a></li>
                                                <li><a href="inventory-details.html">Listing Details</a></li>
                                                <li><a href="bike-listing.html">Bike Listing <span class="badge bg-primary ms-3">New</span></a></li>
                                                <li><a href="bike-listing-details.html">Bike Listing Details<span class="badge bg-primary ms-3">New</span></a></li>
                                                <li><a href="equipment-listing.html">Equipment Listing<span class="badge bg-primary ms-3">New</span></a></li>
                                                <li><a href="equipment-details.html">Equipment Details<span class="badge bg-primary ms-3">New</span></a></li>
                                                <li><a href="cycle-listing.html">Bicycle Listing<span class="badge bg-primary ms-3">New</span></a></li>
                                                <li><a href="cycle-details.html">Bicycle Details<span class="badge bg-primary ms-3">New</span></a></li>
                                            </ul>
                                        </li> -->
                                        <li><a href="{{URL::to('/terms')}}">T&C</a></li>
                                        <li><a href="{{URL::to('/contact')}}">Contact</a></li>
                                         @auth
                                                 <!-- Dashboard button -->
                                                {{-- <li><a href="{{URL::to('/adminDash') }}">Dashboard</a></li> --}}

                                                <li class="nav-item dropdown">
                                                    <a href="{{URL::to('/home') }}" dropdown-item>Dashboard</a>

                                                   
                    
                                                    
                                                </li>
                                                
                                              
                                            @else
                                                <!-- Login button -->
                                                {{-- <a href="{{ URL::to('/login') }}">Login</a> --}}
                                                <li><a href="{{URL::to('/login')}}">Login/Registration</a></li>
                                            @endauth
                                       <!--  <li class="has-submenu"><a href="#">Blog</a>
                                            <ul class="submenu-wrapper">
                                                <li><a href="blog-list.html">Blog List</a></li>
                                                <li><a href="blog-grid.html">Blog Grid</a></li>
                                                <li><a href="blog-single.html">Blog Details</a></li>
                                            </ul>
                                        </li> -->
                                       <!--  <li class="has-submenu"><a href="#">Pages</a>
                                            <div class="at_megamenu_style_1">
                                                <div class="row">
                                                    <div class="col-6">
                                                        <ul class="megamenu_nav">
                                                            <li><a href="car-rental.html">Car Rental</a></li>
                                                            <li><a href="dealers.html">Dealers List</a></li>
                                                            <li><a href="dealer-single.html">Dealer Single</a></li>
                                                            <li><a href="promotion.html">Promotion</a></li>
                                                            <li><a href="contact.html">Contact</a></li>
                                                            <li><a href="shop-grid.html">Shop Grid</a></li>
                                                            <li><a href="electric-car-details.html">Electric Car Details <span class="badge bg-primary ms-3">New</span></a></li>
                                                        </ul>
                                                    </div>
                                                    <div class="col-6">
                                                        <ul class="megamenu_nav">
                                                            <li><a href="product-details.html">Product Details</a></li>
                                                            <li><a href="wishlist.html">Wishlist</a></li>
                                                            <li><a href="cart.html">cart</a></li>
                                                            <li><a href="checkout.html">Checkout</a></li>
                                                            <li><a href="login.html">Login</a></li>
                                                            <li><a href="signup.html">Signup</a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </li> -->
                                    </ul>
                                </nav>
                                <!-- <a href="car-listing.html" class="listing-btn text-white ms-4 d-none d-sm-block"><span class="icon-wrapper d-inline-flex align-items-center justify-content-center rounded-circle text-white me-2"><i class="fa-solid fa-plus"></i></span>Add Listing</a> -->
                               <!--  <button class="ofcanvus-toggle header-toggle-btn ms-4 d-none d-lg-block">
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                </button> -->
                                <button class="mobile-menu-toggle header-toggle-btn ms-4 d-lg-none">
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <!--header area end-->

        <!--mobile menu start-->
        <div class="mobile-menu position-fixed bg-white deep-shadow">
            <button class="close-menu position-absolute"><i class="fa-solid fa-xmark"></i></button>
            <a href="{{URL::to('/')}}" class="logo-wrapper bg-secondary d-block mt-4 p-3 rounded-1 text-center"><img src="{{asset('/logo/' . @$setting->logo)}}" alt="logo" class="img-fluid"></a>
            <nav class="mobile-menu-wrapper mt-40">
                <ul>
                    <!-- <li class="has-submenu"><a href="#">Home</a>
                        <ul class="submenu-wrapper">
                            <li><a href="index.html">Car Dealership</a></li>
                            <li><a href="car-dealership-2.html">Car Dealership V2</a></li>
                            <li><a href="index-2.html">Rent Home</a></li>
                            <li><a href="index-3.html">Rent Home v2</a></li>
                            <li><a href="index-4.html">Auto parts Home </a></li>
                            <li><a href="index-5.html">Motor Dealership </a></li>
                            <li><a href="index-6.html">Electric Car Home <span class="badge bg-primary ms-3">New</span></a></li>
                            <li><a href="index-7.html">Equipment Home <span class="badge bg-primary ms-3">New</span></a></li>
                            <li><a href="index-8.html">BiCycle Home <span class="badge bg-primary ms-3">New</span></a></li>
                        </ul>
                    </li> -->
                   <!--  <li class="has-submenu"><a href="#">Listing</a>
                        <ul class="submenu-wrapper">
                            <li><a href="inventory-listing.html">Inventory Listing</a></li>
                            <li><a href="inventory-listing-2.html">Inventory Listing v2</a></li>
                            <li><a href="car-listing.html">Car Listing</a></li>
                            <li><a href="inventory-details.html">Listing Details</a></li>
                            <li><a href="bike-listing.html">Bike Listing <span class="badge bg-primary ms-3">New</span></a></li>
                            <li><a href="bike-listing-details.html">Bike Listing Details <span class="badge bg-primary ms-3">New</span></a></li>
                            <li><a href="equipment-listing.html">Equipment Listing<span class="badge bg-primary ms-3">New</span></a></li>
                            <li><a href="equipment-details.html">Equipment Details<span class="badge bg-primary ms-3">New</span></a></li>
                            <li><a href="cycle-listing.html">Bicycle Listing<span class="badge bg-primary ms-3">New</span></a></li>
                            <li><a href="cycle-details.html">Bicycle Details<span class="badge bg-primary ms-3">New</span></a></li>
                        </ul>
                    </li> -->
                    <li><a href="{{URL::to('/')}}">Home</a></li>
                    <li><a href="{{URL::to('/about')}}">About</a></li>
                    <li><a href="{{URL::to('/bookride')}}">Cars</a></li>
                    <li><a href="{{URL::to('/contact')}}">Contact</a></li>
                    <li><a href="{{URL::to('/terms')}}">Terms</a></li>
                    <li><a href="{{URL::to('/login') }}">Login/Registration</a></li>
                   <!--  <li class="has-submenu"><a href="#">Blog</a>
                        <ul class="submenu-wrapper">
                            <li><a href="blog-list.html">Blog List</a></li>
                            <li><a href="blog-grid.html">Blog Grid</a></li>
                            <li><a href="blog-single.html">Blog Details</a></li>
                        </ul>
                    </li> -->
                   <!--  <li class="has-submenu"><a href="#">Pages</a>
                        <ul class="submenu-wrapper">
                            <li><a href="car-rental.html">Car Rental</a></li>
                            <li><a href="dealers.html">Dealers List</a></li>
                            <li><a href="dealer-single.html">Dealer Single</a></li>
                            <li><a href="electric-car-details.html">Electric Car Details<span class="badge bg-primary ms-3"></span></a></li>
                            <li><a href="promotion.html">Promotion</a></li>
                            <li><a href="contact.html">Contact</a></li>
                            <li><a href="shop-grid.html">Shop Grid</a></li>
                            <li><a href="product-details.html">Product Details</a></li>
                            <li><a href="wishlist.html">Wishlist</a></li>
                            <li><a href="cart.html">cart</a></li>
                            <li><a href="checkout.html">Checkout</a></li>
                            <li><a href="login.html">Login</a></li>
                            <li><a href="signup.html">Signup</a></li>
                        </ul>
                    </li> -->
                </ul>
            </nav>
            <div class="contact-info mt-60">
                <h4 class="mb-20">Contact Info</h4>
                <p>{{@$setting->address}}</p>
                <p>{{@$setting->phone}}</p>
                <p>{{@$setting->email}}</p>
                <div class="social-contact">
                    <a href="{{@$setting->fcacebook}}"><i class="fab fa-facebook-f"></i></a>
                    <a href="{{@$setting->twitter}}"><i class="fab fa-twitter"></i></a>
                    <a href="{{@$setting->instagram}}"><i class="fab fa-instagram"></i></a>
                    <a href="{{@$setting->whatsapp}}"><i class="fab fa-whatsapp "></i></a>
                </div>
            </div>
        </div>
        <!--mobile menu end-->