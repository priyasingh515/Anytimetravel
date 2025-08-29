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
                                src="{{ URL::to('/storage/'.Auth::user()->profile_image) }}" alt="Profile image"> <span
                                class="font-weight-normal"> {{ Auth::user()->name }} </span></a>
                        <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="UserDropdown">
                            <div class="dropdown-header text-center">
                                <img class="img-md rounded-circle"
                                    src="{{ URL::to('/storage/'.Auth::user()->profile_image) }}"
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

        <div class="container-fluid page-body-wrapper">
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



                    <div class="col-12 grid-margin">
                        <div class="card">
                            <div class="card-title mt-20" style="margin-top: 20px;">
                                <h2 style="float: left;margin-right:800px;">&nbsp;Profile Update </h2>
                                @if ($user->is_approved == 0)
                                    <button class="btn btn-warning btn-sm">Pendig For Approval</button>
                                @else
                                    <button class="btn btn-success btn-sm">Approved</button>
                                @endif
                            </div>
                            <div class="card-body">
                                @if (session('success'))
                                    <div class="alert alert-success" role="alert">
                                        {{ session('success') }}
                                    </div>
                                @endif

                                @if ($user->is_approved == 0)
                                    <form class="form-sample"action="{{ Route('updateProfile') }}" method="post"
                                        enctype="multipart/form-data">
                                        @csrf

                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group row">
                                                    <label class="col-sm-3 col-form-label">Full Name</label>
                                                    <div class="col-sm-9">
                                                        <input type="text" name="name" class="form-control"
                                                            value="{{ Auth::user()->name }}">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group row">
                                                    <label class="col-sm-3 col-form-label">Password</label>
                                                    <div class="col-sm-9">
                                                        <input type="password" name=" password"class="form-control"
                                                            placeholder="Enter Password"
                                                            value="{{ Auth::user()->password }}">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group row">
                                                    <label class="col-sm-3 col-form-label">Aadhar Number</label>
                                                    <div class="col-sm-9">
                                                        <input type="text" name="aadhar_number"class="form-control"
                                                            value="{{ Auth::user()->aadhar_number }}">

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group row">
                                                    <label class="col-sm-3 col-form-label">Email</label>
                                                    <div class="col-sm-9">
                                                        <input type="text"name="email"
                                                            class="form-control"value="{{ Auth::user()->email }}">

                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group row">
                                                    <label class="col-sm-3 col-form-label">Phone Number</label>
                                                    <div class="col-sm-9">
                                                        <input type="text" name="phone"
                                                            class="form-control"value="{{ Auth::user()->phone }}">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group row">
                                                    <label class="col-sm-3 col-form-label">Profile Image</label>
                                                    <div class="col-sm-9">
                                                        <img src="{{ URL::to('/storage/'.Auth::user()->profile_image) }}"height="100"
                                                            alt="">
                                                        <input type="file"name="profile_image" class="form-control">

                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group row">
                                                    <label class="col-sm-3 col-form-label">Occupation document</label>
                                                    <div class="col-sm-9">
                                                        <img src="{{ URL::to('/storage/'.Auth::user()->occ_image) }}"height="100"
                                                            alt="">
                                                        <input type="file"name="occ_image" class="form-control">

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group row">
                                                    <label class="col-sm-3 col-form-label">Adhar Front Side</label>
                                                    <div class="col-sm-9">
                                                        <img src="{{ URL::to('/storage/'.Auth::user()->aadhar_image_front) }}"height="100"
                                                            alt="">
                                                        <input type="file"name="aadhar_image_front"
                                                            class="form-control">

                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group row">
                                                    <label class="col-sm-3 col-form-label">Adhar Back Side</label>
                                                    <div class="col-sm-9">
                                                        <img src="{{ URL::to('/storage/'.Auth::user()->aadhar_image_back) }}"height="100"
                                                            alt="">
                                                        <input type="file"name="aadhar_image_back"
                                                            class="form-control">

                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group row">
                                                    <label class="col-sm-3 col-form-label">Driving License Image</label>
                                                    <div class="col-sm-9">
                                                        <img src="{{ URL::to('/storage/'.Auth::user()->driving_license_image) }}"height="100"
                                                            alt="">
                                                        <input type="file"name="driving_license_image"
                                                            class="form-control">

                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group row">
                                                    <label class="col-sm-3 col-form-label">Driving License number</label>
                                                    <div class="col-sm-9">
                                                        <input type="text"
                                                            name="driving_license_number"class="form-control"
                                                            value="{{ Auth::user()->driving_license_number }}">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group row">
                                                    <label class="col-sm-3 col-form-label">Occupation</label>
                                                    <div class="col-sm-9">
                                                        <input type="text" name="occupation"class="form-control"
                                                            value="{{ Auth::user()->occupation }}">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group row">
                                                    <label class="col-sm-3 col-form-label">Occupation ID</label>
                                                    <div class="col-sm-9">
                                                        <input type="text" name="occupation_id"class="form-control"
                                                            value="{{ Auth::user()->occupation_id }}">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group row">
                                                    <label class="col-sm-3 col-form-label">Emergency Contact</label>
                                                    <div class="col-sm-9">
                                                        <input type="text"name="emergency_contact"
                                                            class="form-control"value="{{ Auth::user()->emergency_contact }}">

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-primary mr-2">Update</button>

                                    </form>
                                @else
                                    <form class="form-sample"action="{{ Route('updateProfile') }}" method="post"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group row">
                                                    <label class="col-sm-3 col-form-label">Full Name</label>
                                                    <div class="col-sm-9">
                                                        <input type="text" name="name" class="form-control"
                                                            value="{{ Auth::user()->name }}">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group row">
                                                    <label class="col-sm-3 col-form-label">Password</label>
                                                    <div class="col-sm-9">
                                                        <input type="password" name=" password"class="form-control"
                                                            placeholder="Enter Password"
                                                            value="{{ Auth::user()->password }}">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group row">
                                                    <label class="col-sm-3 col-form-label">Aadhar Number</label>
                                                    <div class="col-sm-9">
                                                        @if ($user->new_aadhar_number == null)
                                                            <input type="text" name="aadhar_number"class="form-control"
                                                                value="{{ Auth::user()->aadhar_number }}">
                                                        @else
                                                            <input type="text" name="aadhar_number"class="form-control"
                                                                value="{{ Auth::user()->new_aadhar_number }}">
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group row">
                                                    <label class="col-sm-3 col-form-label">Email</label>
                                                    <div class="col-sm-9">
                                                        @if ($user->new_email == null)
                                                            <input type="text"name="email"
                                                                class="form-control"value="{{ Auth::user()->email }}">
                                                        @else
                                                            <input type="text"name="email"
                                                                class="form-control"value="{{ Auth::user()->new_email }}">
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group row">
                                                    <label class="col-sm-3 col-form-label">Phone Number</label>
                                                    <div class="col-sm-9">
                                                        @if ($user->new_phone == null)
                                                            <input type="text" name="phone"
                                                                class="form-control"value="{{ Auth::user()->phone }}">
                                                        @else
                                                            <input type="text" name="phone"
                                                                class="form-control"value="{{ Auth::user()->new_phone }}">
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group row">
                                                    <label class="col-sm-3 col-form-label">Profile Image</label>
                                                    @if ($user->new_profile_image == null)
                                                        <div class="col-sm-9">
                                                            <img src="{{ URL::to('/storage/' . Auth::user()->profile_image) }}"height="100"
                                                                alt="">
                                                            <input type="file"name="profile_image"
                                                                class="form-control">

                                                        </div>
                                                    @else
                                                        <div class="col-sm-9">
                                                            <img src="{{ URL::to('/storage/' . Auth::user()->new_profile_image) }}"height="100"
                                                                alt="">
                                                            <input type="file"name="profile_image"
                                                                class="form-control">

                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group row">
                                                    <label class="col-sm-3 col-form-label">Occupation document</label>
                                                    @if ($user->new_occ_image == null)
                                                        <div class="col-sm-9">
                                                            <img src="{{ URL::to('/storage/' . Auth::user()->occ_image) }}"height="100"
                                                                alt="">
                                                            <input type="file"name="occ_image" class="form-control">

                                                        </div>
                                                    @else
                                                        <div class="col-sm-9">
                                                            <img src="{{ URL::to('/storage/' . Auth::user()->new_occ_image) }}"height="100"
                                                                alt="">
                                                            <input type="file"name="occ_image" class="form-control">

                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group row">
                                                    <label class="col-sm-3 col-form-label">Adhar Front Side</label>
                                                    @if ($user->new_aadhar_image_front == null)
                                                        <div class="col-sm-9">
                                                            <img src="{{ URL::to('/storage/' . Auth::user()->aadhar_image_front) }}"height="100"
                                                                alt="">
                                                            <input type="file"name="aadhar_image_front"
                                                                class="form-control">

                                                        </div>
                                                    @else
                                                        <div class="col-sm-9">
                                                            <img src="{{ URL::to('/storage/' . Auth::user()->new_aadhar_image_front) }}"height="100"
                                                                alt="">
                                                            <input type="file"name="aadhar_image_front"
                                                                class="form-control">

                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group row">
                                                    <label class="col-sm-3 col-form-label">Adhar Back Side</label>
                                                    @if ($user->new_aadhar_image_back == null)
                                                        <div class="col-sm-9">
                                                            <img src="{{ URL::to('/storage/' . Auth::user()->aadhar_image_back) }}"height="100"
                                                                alt="">
                                                            <input type="file"name="aadhar_image_back"
                                                                class="form-control">

                                                        </div>
                                                    @else
                                                        <div class="col-sm-9">
                                                            <img src="{{ URL::to('/storage/' . Auth::user()->new_aadhar_image_back) }}"height="100"
                                                                alt="">
                                                            <input type="file"name="aadhar_image_back"
                                                                class="form-control">

                                                        </div>
                                                    @endif
                                                </div>
                                            </div>

                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group row">
                                                    <label class="col-sm-3 col-form-label">Driving License Image</label>
                                                    @if ($user->new_driving_license_image == null)
                                                        <div class="col-sm-9">
                                                            <img src="{{ URL::to('/storage/' . Auth::user()->driving_license_image) }}"height="100"
                                                                alt="">
                                                            <input type="file"name="driving_license_image"
                                                                class="form-control">

                                                        </div>
                                                    @else
                                                        <div class="col-sm-9">
                                                            <img src="{{ URL::to('/storage/' . Auth::user()->new_driving_license_image) }}"height="100"
                                                                alt="">
                                                            <input type="file"name="driving_license_image"
                                                                class="form-control">

                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group row">
                                                    <label class="col-sm-3 col-form-label">Driving License number</label>
                                                    @if ($user->new_driving_license_number == null)
                                                        <div class="col-sm-9">
                                                            <input type="text"
                                                                name="driving_license_number"class="form-control"
                                                                value="{{ Auth::user()->driving_license_number }}">
                                                        </div>
                                                    @else
                                                        <div class="col-sm-9">
                                                            <input type="text"
                                                                name="driving_license_number"class="form-control"
                                                                value="{{ Auth::user()->new_driving_license_number }}">
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group row">
                                                    <label class="col-sm-3 col-form-label">Occupation</label>
                                                    @if ($user->new_occupation == null)
                                                        <div class="col-sm-9">
                                                            <select name="occupation" id="occupation"
                                                                class="form-control text-dark">
                                                                <option value="{{ Auth::user()->occupation }}"
                                                                    selected="selected">{{ Auth::user()->occupation }}
                                                                </option>
                                                            </select>
                                                        </div>
                                                    @else
                                                        <div class="col-sm-9">
                                                            <select name="occupation" id="occupation"
                                                                class="form-control text-dark">
                                                                <option value="{{ Auth::user()->occupation }}"
                                                                    selected="selected">{{ Auth::user()->new_occupation }}
                                                                </option>
                                                            </select>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group row">
                                                    <label class="col-sm-3 col-form-label">Occupation ID</label>
                                                    @if ($user->new_occupation_id == null)
                                                        <div class="col-sm-9">

                                                            <select name="occupation_id" id="occupation_id"
                                                                class="form-control text-dark">
                                                                <option value="{{ Auth::user()->occupation_id }}"
                                                                    selected="selected">{{ Auth::user()->occupation_id }}
                                                                </option>
                                                            </select>
                                                        </div>
                                                    @else
                                                        <div class="col-sm-9">
                                                            <select name="occupation_id" id="occupation_id"
                                                                class="form-control text-dark">
                                                                <option value="{{ Auth::user()->new_occupation_id }}"
                                                                    selected="selected">
                                                                    {{ Auth::user()->new_occupation_id }}</option>
                                                            </select>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group row">
                                                    <label class="col-sm-3 col-form-label">Emergency Contact</label>
                                                    @if ($user->new_emergency_contact == null)
                                                        <div class="col-sm-9">
                                                            <input type="text"name="emergency_contact"
                                                                class="form-control"value="{{ Auth::user()->emergency_contact }}">

                                                        </div>
                                                    @else
                                                        <div class="col-sm-9">
                                                            <input type="text"name="emergency_contact"
                                                                class="form-control"value="{{ Auth::user()->new_emergency_contact }}">

                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-primary mr-2">Update</button>

                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>

                </div>
                <!-- content-wrapper ends -->
                <!-- partial:partials/_footer.html -->
                <footer class="footer">
                    <div class="d-sm-flex justify-content-center justify-content-sm-between">
                        {{-- <span class="text-muted d-block text-center text-sm-left d-sm-inline-block">Copyright © raysit.com 2020</span> --}}
                        {{-- <span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center"> Free <a href="https://www.bootstrapdash.com/bootstrap-admin-template/" target="_blank">Bootstrap admin template</a> from Bootstrapdash.com</span> --}}
                    </div>
                </footer>
                <!-- partial -->
            </div>
            <!-- main-panel ends -->
        </div>
    </div>
    <script>
        var subjectObject = {
            "Job": {
                "Employee Id": [],
                "Visiting Card": [],
                "Employee Portal Screenshot": []
            },
            "Business": {
                "GST": [],
                "Visiting Card": [],
                "Gomasta": []
            },
            "Student": {
                "College Id": [],
                "Lab Card": [],
                "Enrollement Card": []
            }
        }
        window.onload = function() {
            var subjectSel = document.getElementById("occupation");
            var topicSel = document.getElementById("occupation_id");
            var chapterSel = document.getElementById("chapter");
            for (var x in subjectObject) {
                subjectSel.options[subjectSel.options.length] = new Option(x, x);
            }
            subjectSel.onchange = function() {
                topicSel.length = 1;
                //display correct values
                for (var y in subjectObject[this.value]) {
                    topicSel.options[topicSel.options.length] = new Option(y, y);
                }
            }
        }
    </script>
@endsection
