<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">

  
    <title>{{$setting->title}}</title>
   
    <!-- Favicon -->
    <link rel="shortcut icon" href="{{URL::to('/storage/favicon/').'/'.$setting->favicon}}">
    <link rel="stylesheer" href="{{ asset ('resources/css/app.css') }}">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">

    <!-- Fontawesome CSS -->
    <link rel="stylesheet" href="{{ asset('plugins/fontawesome/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/fontawesome/css/all.min.css') }}">

    <!-- Select2 CSS -->
    <link rel="stylesheet" href="{{ asset('plugins/select2/css/select2.min.css') }}">
    <!-- Aos CSS -->
    <link rel="stylesheet" href="{{ asset('plugins/aos/aos.css') }}">

    <!-- Datepicker CSS -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap-datetimepicker.min.css') }}">

    <!-- Owl carousel CSS -->
    <link rel="stylesheet" href="{{ asset('css/owl.carousel.min.css') }}">



    <!-- Fearther CSS -->
    <link rel="stylesheet" href="{{ asset('css/feather.css') }}">

    <!-- Main CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">


</head>

<body>
    <div class="main-wrapper">
        <!-- Header -->

        @include('layouts.header')

        <!-- /Header -->
        @yield('content')
        <!-- Footer -->
        @include('layouts.footer')
        <!-- /Footer -->

    </div>
    <!-- jQuery -->
    <script src="{{ asset('js/jquery-3.7.1.min.js') }}"></script>

    <!-- Bootstrap Core JS -->
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>

    <!-- Select2 JS -->
    <script src="{{ asset('plugins/select2/js/select2.min.js') }}"></script>
    <!-- Aos -->
    <script src="{{ asset('plugins/aos/aos.js') }}"></script>

    <!-- Top JS -->
    <script src="{{ asset('js/backToTop.js') }}"></script>

    <!-- counterup JS -->
    <script src="{{ asset('js/jquery.waypoints.js') }}"></script>
    <script src="{{ asset('js/jquery.counterup.min.js') }}"></script>
    <!-- Owl Carousel JS -->
    <script src="{{ asset('js/owl.carousel.min.js') }}"></script>

    <!-- Datepicker Core JS -->
    <script src="{{ asset('plugins/moment/moment.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap-datetimepicker.min.js') }}"></script>






    <!-- Custom JS -->
    <script src="{{ asset('js/script.js') }}"></script>

</body>

</html>
