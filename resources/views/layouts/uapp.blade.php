<!DOCTYPE html>
<html lang="en">

<head>
    <!--required meta tags-->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!--twitter og-->
    <meta name="twitter:site" content="@themetags" />
    <meta name="twitter:creator" content="@themetags" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="Anytime Travels" />
    <meta name="twitter:description" content="Book Anytime/Anywhere/Anydistance." />
    <meta name="twitter:image" content="#" />

    <!--facebook og-->
    <meta property="og:url" content="#" />
    <meta name="twitter:title" content="Anytime Travels" />
    <meta property="og:description" content="Book Anytime/Anywhere/Anydistance." />
    <meta property="og:image" content="#" />
    <meta property="og:image:secure_url" content="#" />
    <meta property="og:image:type" content="image/png" />
    <meta property="og:image:width" content="1200" />
    <meta property="og:image:height" content="600" />

    <!--meta-->
    <meta name="description" content="Book Anytime/Anywhere/Anydistance." />
    <meta name="author" content="ThemeTags" />

    <!--favicon icon-->
    <link rel="shortcut icon" href="{{ asset('userassets/images/anytime.jpeg') }}">

    <!--title-->
    <title>{{@$setting->title}}</title>

    <!--build:css-->
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}" />
    <!-- endbuild -->

    <!--custom css-->
    <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}" />

</head>

<body>

   

    <!--main content wrapper start-->
    <div class="main-wrapper">

        
    

       

        <!-- /Header -->
        @yield('content')
        <!-- Footer -->


    </div>
    <!-- main content wrapper ends -->


  
    <!--scrolltop button-->
    <button class="theme-scrolltop-btn"><i class="fa-regular fa-hand-pointer"></i></button>
    <!--scrolltop button end-->

    <!--build:js-->
    <script src="{{asset('assets/js/vendors/jquery.min.js')}}"></script>
    <script src="{{asset('assets/js/vendors/jquery-ui.min.js')}}"></script>
    <script src="{{asset('assets/js/vendors/appear.js')}}"></script>
    <script src="{{asset('assets/js/vendors/popper.min.js')}}"></script>
    <script src="{{asset('assets/js/vendors/bootstrap.min.js')}}"></script>
    <script src="{{asset('assets/js/vendors/easing.min.js')}}"></script>
    <script src="{{asset('assets/js/vendors/swiper.min.js')}}"></script>
    <script src="{{asset('assets/js/vendors/massonry.min.js')}}"></script>
    <script src="{{asset('assets/js/vendors/bootstrap-slider.js')}}"></script>
    <script src="{{asset('assets/js/vendors/magnific-popup.js')}}"></script>
    <script src="{{asset('assets/js/vendors/waypoints.js')}}"></script>
    <script src="{{asset('assets/js/vendors/counterup.js')}}"></script>
    <script src="{{asset('assets/js/vendors/isotop.pkgd.min.js')}}"></script>
    <script src="{{asset('assets/js/vendors/moment.min.js')}}"></script>
    <script src="{{asset('assets/js/vendors/date-picker.min.js')}}"></script>
    <script src="{{asset('assets/js/vendors/progressbar.js')}}"></script>
    <script src="{{asset('assets/js/vendors/slick.js')}}"></script>
    <script src="{{asset('assets/js/vendors/countdown.min.js')}}"></script>
    <script src="{{asset('assets/js/vendors/custom-scrollbar.js')}}"></script>
    <script src="{{asset('assets/js/vendors/price-range.js')}}"></script>
    <script src="{{asset('assets/js/vendors/image-rotate.min.js')}}"></script>
    <script src="{{asset('assets/js/vendors/typeit.js')}}"></script>
    <script src="{{asset('assets/js/app.js')}}"></script>
    <!--endbuild-->
</body>

</html>