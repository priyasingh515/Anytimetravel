<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('userassets/vendors/simple-line-icons/css/simple-line-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('userassets/vendors/flag-icon-css/css/flag-icon.min.css') }}">
    <link rel="stylesheet" href="{{ asset('userassets/vendors/css/vendor.bundle.base.css') }}">
    <!-- endinject -->
    <!-- Plugin css for this page -->
    <link rel="stylesheet" href="{{ asset('userassets/vendors/daterangepicker/daterangepicker.css') }}">
    <!-- <link rel="stylesheet" href="{{ asset('userassets/vendors/chartist/chartist.min.css') }}"> -->
    <!-- End plugin css for this page -->
    <!-- inject:css -->
    <!-- endinject -->
    <!-- Layout styles -->
    <link rel="stylesheet" href="{{ asset('userassets/css/style.css') }}">
    <!-- End layout styles -->
    <link rel="shortcut icon" href="{{ asset('userassets/images/aapnicar1.png') }}">


   
</head>
<body>
    <div id="app">

    @yield('content')
        
    </div>
    <script src="{{ asset('userassets/vendors/js/vendor.bundle.base.js') }}"></script>
    <!-- endinject -->
    <!-- Plugin js for this page -->
    <!-- <script src="{{ asset('userassets/vendors/chart.js/Chart.min.js') }}"></script> -->
    <script src="{{ asset('userassets/vendors/moment/moment.min.js') }}"></script>
    <script src="{{ asset('userassets/vendors/daterangepicker/daterangepicker.js') }}"></script>
    <!-- <script src="{{ asset('userassets/vendors/chartist/chartist.min.js') }}"></script> -->
   
    <!-- End plugin js for this page -->
    <!-- inject:js -->
    <script src="{{ asset('userassets/js/misc.js') }}"></script>
    
    <script src="{{ asset('userassets/js/off-canvas.js') }}"></script>
    <!-- endinject -->
    <!-- Custom js for this page -->
    <script src="{{ asset('userassets/js/dashboard.js') }}"></script>
     <!-- <script src="{{ asset('userassets/js/jquery.cookie.js" type="text/javascript') }}"></script> -->
</body>
</html>
