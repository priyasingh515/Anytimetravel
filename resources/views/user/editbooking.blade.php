@extends('layouts.userapp')

@section('content')
    <div class="container-scroller">


        <nav class="navbar default-layout-navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
            <div class="navbar-brand-wrapper d-flex align-items-center">
                <a class="navbar-brand brand-logo" href="/">

                    <img src="{{ asset('/logo/' . @$setting->logo) }}" alt="logo" class="logo-dark">



                </a>
                <a class="navbar-brand brand-logo-mini" href="/"><img src="{{ asset('/logo/' . @$setting->logo) }}"
                        alt="logo"></a>
            </div>
            <div class="navbar-menu-wrapper d-flex align-items-center flex-grow-1">
                <h5 class="mb-0 font-weight-medium d-none d-lg-flex">Welcome Anytime Travels</h5>
                <ul class="navbar-nav navbar-nav-right ml-auto">



                    <li class="nav-item dropdown d-none d-xl-inline-flex user-dropdown">
                        <a class="nav-link dropdown-toggle" id="UserDropdown" href="#" data-toggle="dropdown"
                            aria-expanded="false">
                            <img class="img-xs rounded-circle ml-2"
                                src="{{ URL::to('/storage/' . Auth::user()->profile_image) }}" alt="Profile image"> <span
                                class="font-weight-normal"> {{ Auth::user()->name }} </span></a>
                        <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="UserDropdown">
                            <div class="dropdown-header text-center">
                                <img class="img-md rounded-circle"
                                    src="{{ URL::to('/storage/' . Auth::user()->profile_image) }}"
                                    width="50px"alt="Profile image">
                                <p class="mb-1 mt-3">{{ Auth::user()->name }}</p>
                                <p class="font-weight-light text-muted mb-0">{{ Auth::user()->email }}</p>
                            </div>
                            <a href="/EditProfile"class="dropdown-item"><i
                                    class="dropdown-item-icon icon-user text-primary"></i> Edit Profile</a>

                            <a href="{{ route('logout') }}"class="dropdown-item"
                                onclick="event.preventDefault();
                     document.getElementById('logout-form').submit();">
                                <i class="dropdown-item-icon icon-power text-primary"></i>{{ __('Logout') }}
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </div>
                    </li>
                </ul>
                <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button"
                    data-toggle="offcanvas">
                    <span class="icon-menu"></span>
                </button>
            </div>
        </nav>


        <div class="page-body-wrapper">
            <!-- partial:partials/_sidebar.html -->
            <nav class="sidebar sidebar-offcanvas sidebar-horizontal" id="sidebar">
                <ul class="nav">
                    <li class="nav-item mt-3">
                        <a class="nav-link" href="/home">
                            <span class="menu-title">Dashboard</span>
                            <i class="icon-screen-desktop menu-icon"></i>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ URL::to('/bookride') }}" target="_blank">
                            <span class="menu-title">Search Vehicle</span>
                            <i class="icon-layers menu-icon"></i>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ URL::to('/book') }}">
                            <span class="menu-title">Booking History</span>
                            <i class="icon-layers menu-icon"></i>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ URL::to('/refundstatus') }}">
                            <span class="menu-title">Refund</span>
                            <i class="icon-globe menu-icon"></i>
                        </a>
                    </li>
                    <li class="nav-item hidden-md hidden-lg">
                        <a class="nav-link" href="{{ URL::to('/EditProfile') }}">
                            <span class="menu-title">Edit Profile</span>
                            <i class="icon-globe menu-icon"></i>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ URL::to('/logout') }}">
                            <span class="menu-title">Logout</span>
                            <i class="icon-globe menu-icon"></i>
                        </a>
                    </li>




                </ul>
            </nav>
            <!-- partial -->
            <div class="main-panel">
                <div class="content-wrapper">
                    <div class="col-12 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Update Extra Hours</h4>
                                <form class="forms-sample"action="{{ Route('updateEdit', $bookingtype->id) }}"
                                    method="post">
                                    @csrf
                                    <div class="form-group">
                                        <label for="exampleInputEmail3">Vehical Name</label>
                                        <input type="text" name="vehicle_id"
                                            class="form-control"value="{{ $bookingtype->carname }}" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleInputPassword4">Pickup Location</label>
                                        <input type="text"name="pick_up_location"
                                            class="form-control"value="{{ $bookingtype->start_address }}" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleInputPassword4">Drop Off Location</label>
                                        <input type="text"name="drop_off_location"
                                            class="form-control"value="{{ $bookingtype->end_address }}" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleInputPassword4">Start Date</label>
                                        <input type="text"name="start_date"
                                            class="form-control"value="{{ $bookingtype->start_date }}" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleInputPassword4">Return Date & Time</label>
                                        <input type="text"name="end_date"
                                            class="form-control"value="{{ $bookingtype->end_date }}" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleInputPassword4">Start Time</label>
                                        <input type="text"name="start_time"
                                            class="form-control"value="{{ $bookingtype->start_time }}" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleInputPassword4">End Time</label>
                                        <input type="text"name="end_time"
                                            class="form-control"value="{{ $bookingtype->end_time }}" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleInputPassword4">Total Price</label>
                                        <input type="text"name="remark"
                                            class="form-control"value="{{ $bookingtype->price }}" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleInputPassword4">Extra Hour</label>
                                        <input type="text"name="extra_km" required class="form-control"
                                            placeholder="Enter Extra KM">
                                    </div>

                                    <button type="submit" class="btn btn-primary mr-2">Submit</button>

                                </form>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- content-wrapper ends -->
                <!-- partial:partials/_footer.html -->
                <footer class="footer">
                    <div class="d-sm-flex justify-content-center justify-content-sm-between">
                        <span class="text-muted d-block text-center text-sm-left d-sm-inline-block">Copyright © raysit.com
                            2020</span>
                        {{-- <span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center"> Free <a href="https://www.bootstrapdash.com/bootstrap-admin-template/" target="_blank">Bootstrap admin template</a> from Bootstrapdash.com</span> --}}
                    </div>
                </footer>
                <!-- partial -->
            </div>
            <!-- main-panel ends -->
        </div>
    </div>
@endsection
