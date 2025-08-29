<header class="header">
   <div class="container-fluid">
       <nav class="navbar navbar-expand-lg header-nav">
        <div class="navbar-header">
           <a id="mobile_btn" href="javascript:void(0);">
               <span class="bar-icon">
                   <span></span>
                   <span></span>
                   <span></span>
               </span>
           </a>
           <a href="{{URL::to('/')}}" class="navbar-brand logo">
            <img src="{{asset('/storage/logo/' .$setting->logo}}" class="img-fluid" alt="Logo">
           </a>
           <a href="index.htm" class="navbar-brand logo-small">
               <img src="{{URL::to('/storage/logo/').'/'.$setting->logo}}" class="img-fluid" alt="Logo">
           </a>
       </div>
       <div class="main-menu-wrapper">
           <div class="menu-header">
               <a href="index.htm" class="menu-logo">
                   <img src="{{URL::to('/storage/logo/').'/'.$setting->logo}}" class="img-fluid" alt="Logo">
               </a>
               <a id="menu_close" class="menu-close" href="javascript:void(0);"> <i class="fas fa-times"></i></a>
           </div>
           <ul class="main-nav">
               <li class="active"><a href="{{URL::to('/')}}">Home</a></li>
               <li class=""><a href="{{URL::to('about')}}">About Us</a></li>

               <!-- <li class="has-submenu ">
                   <a href="">Listings <i class="fas fa-chevron-down"></i></a>
                   <ul class="submenu">
                       <li class=""><a href="listing-grid.html">Listing Grid</a></li>
                       <li class=""><a href="listing-list.html">Listing List</a></li>
                       <li class=""><a href="listing-details.html">Listing Details</a></li>
                   </ul>
               </li> -->
               <li class="has-submenu ">
                           <a href="javascript:void(0);">Booking</a>
                           <ul class="submenu">
                               <li class=""><a href="booking-payment.html">Booking Checkout</a></li>
                               <li class=""><a href="booking.html">Booking</a></li>
                               <li class=""><a href="invoice-details.html">Invoice Details</a></li>
                           </ul>
                       </li>
                        <li class=""><a href="{{URL::to('contact')}}">Contact</a></li>
              <!--  <li class="has-submenu ">
                   <a href="">Pages <i class="fas fa-chevron-down"></i></a>
                   <ul class="submenu">
                       <li class=""><a href="about-us.html">About Us</a></li>
                       <li class="has-submenu">
                           <a href="javascript:void(0);">Authentication</a>
                           <ul class="submenu ">
                               <li class=""><a href="register.html">Signup</a></li>
                               <li class=""><a href="login.html">Signin</a></li>
                               <li class=""><a href="forgot-password.html">Forgot Password</a></li>
                               <li class=""><a href="reset-password.html">Reset Password</a></li>
                           </ul>
                       </li>
                       <li class="has-submenu ">
                           <a href="javascript:void(0);">Booking</a>
                           <ul class="submenu">
                               <li class=""><a href="booking-payment.html">Booking Checkout</a></li>
                               <li class=""><a href="booking.html">Booking</a></li>
                               <li class=""><a href="invoice-details.html">Invoice Details</a></li>
                           </ul>
                       </li>
                       <li class="has-submenu ">
                           <a href="javascript:void(0);">Error Page</a>
                           <ul class="submenu">
                               <li class=""><a href="error-404.html">404 Error</a></li>
                               <li class=""><a href="error-500.html">500 Error</a></li>
                           </ul>
                       </li>
                       <li class=""><a href="pricing.html">Pricing</a></li>
                       <li class=""><a href="faq.html">FAQ</a></li>
                       <li class=""><a href="gallery.html">Gallery</a></li>
                       <li class=""><a href="our-team.html">Our Team</a></li>
                       <li class=""><a href="testimonial.html">Testimonials</a></li>
                       <li class=""><a href="terms-condition.html">Terms & Conditions</a></li>
                       <li class=""><a href="privacy-policy.html">Privacy Policy</a></li>
                       <li class=""><a href="maintenance.html">Maintenance</a></li>
                       <li class=""><a href="coming-soon.html">Coming Soon</a></li>
                   </ul>
               </li>
               <li class="has-submenu ">
                   <a href="">Blog <i class="fas fa-chevron-down"></i></a>
                   <ul class="submenu">
                       <li class=""><a href="blog-list.html">Blog List</a></li>
                       <li class=""><a href="blog-grid.html">Blog Grid</a></li>
                       <li class=""><a href="blog-details.html">Blog Details</a></li>
                   </ul>
               </li>
              
               <li class="login-link">
                   <a href="register.html">Sign Up</a>
               </li>
               <li class="login-link">
                   <a href="login.html">Sign In</a>
               </li> -->
           </ul>
       </div>
       <ul class="nav header-navbar-rht">
           <li class="nav-item">
               <a class="nav-link header-login" href="login.html"><span><i class="fa-regular fa-user"></i></span>Sign In</a>
           </li>
           <li class="nav-item">
               <a class="nav-link header-reg" href="register.html"><span><i class="fa-solid fa-lock"></i></span>Sign Up</a>
           </li>
       </ul>
   </nav>
</div>
</header>