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
                    <div class="row">
                        <div class="col-md-12 grid-margin stretch-card">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-sm-flex align-items-center mb-4">
                                        <h4 class="card-title mb-sm-0">Refund Status</h4>
                                    </div>
                                    <div class="table-responsive border rounded p-1">
                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <th class="font-weight-bold"> Id</th>
                                                    <th class="font-weight-bold">Settlement Message</th>
                                                    <th class="font-weight-bold">Settlement Image</th>
                                                    <th class="font-weight-bold">Refunf Message</th>
                                                    <th class="font-weight-bold">Refund Image</th>
                                                    <th class="font-weight-bold">Date</th>


                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($rs as $value)
                                                    <tr>
                                                        <td>{{ $value->id }}</td>
                                                        <td>{{ $value->settlement_msg }}</td>
                                                        <td><a href="{{ '/storage/' . $value->settlement_file }}" download
                                                                target="_blank"><img
                                                                    src="{{ '/storage/' . $value->settlement_file }}"
                                                                    alt="settlement_file"></a></td>
                                                        <td>{{ $value->refund_msg }}</td>
                                                        <td><a href="{{ '/storage/' . $value->refund_file }}" download
                                                                target="_blank"><img
                                                                    src="{{ '/storage/' . $value->refund_file }}"
                                                                    alt="refund_file"></a></td>
                                                        <td>{{ $value->created_at }}</td>
                                                    </tr>
                                                @endforeach

                                            </tbody>
                                        </table>
                                    </div>
                                    {{-- <div class="d-flex mt-4 flex-wrap">
                  <p class="text-muted">Showing 1 to 10 of 57 entries</p>
                  <nav class="ml-auto">
                    <ul class="pagination separated pagination-info">
                      <li class="page-item"><a href="#" class="page-link"><i class="icon-arrow-left"></i></a></li>
                      <li class="page-item active"><a href="#" class="page-link">1</a></li>
                      <li class="page-item"><a href="#" class="page-link">2</a></li>
                      <li class="page-item"><a href="#" class="page-link">3</a></li>
                      <li class="page-item"><a href="#" class="page-link">4</a></li>
                      <li class="page-item"><a href="#" class="page-link"><i class="icon-arrow-right"></i></a></li>
                    </ul>
                  </nav>
                </div> --}}
                                </div>
                            </div>
                        </div>
                    </div>



                </div>
                <!-- content-wrapper ends -->
                <!-- partial:partials/_footer.html -->

            </div>
            <!-- main-panel ends -->
        </div>



    </div>
@endsection
