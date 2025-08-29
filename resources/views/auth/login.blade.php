@extends('layouts.uapp')

@section('content')
    <div class="container-fluid" style="background-color:transparent">

        <div class="row justify-content-center">

            <section class="login-section ptb-120 position-relative z-1">
                <span class="bg-primary-blur position-absolute z--1 start-50 top-0 tarnslate-middle-x"></span>
                <div class="container">
                    <div class="row">

                        <div class="col-lg-3">
                            <div class="logo-wrapper mtb-6">

                                {{-- <img src="{{ asset('/logo/1713793759.png') }}" alt="logo" style="max-width:90%;"> --}}
                            </div>
                        </div>
                        <div class="col-lg-6">

                            <div class=" card card-feature-box" style="opacity: 1">
                                <h2 class=" mt-5 text-center">Login to Anytime Travels.</h2>
                                <center><img src="{{ asset('userassets/images/anytime.jpeg') }}" alt="logo"
                                        style="max-width:30%;"></center>
                                <div class="login-form-area mt-3">
                                    <form class="login-form"action="{{ route('login') }}" method="post">
                                        @csrf
                                        <center>
                                            <div class="col-md-6">
                                                <input type="text" placeholder="Enter Mobile Number"
                                                    class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}"
                                                    name="email" value="{{ old('email') }}" required autocomplete="email"
                                                    autofocus>
                                                @error('email')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </center>
                                        <center>
                                            <div class="col-md-6 mt-4">
                                                <input id="password" type="password" placeholder="Enter Your Password"
                                                    class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}"
                                                    name="password" required>

                                                @if ($errors->has('password'))
                                                    <span class="invalid-feedback">
                                                        <strong>{{ $errors->first('password') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                        </center>
                                        <center>
                                            <div class="col-md-6 mt-4">
                                                <div
                                                    class="cookies-area d-flex align-items-center flex-wrap justify-content-between mt-3">

                                                        <a href="{{route('resets')}}" class="forgot-pass">Forgot
                                                            Password</a>
                                                </div>
                                            </div>
                                        </center>
                                        <center>
                                            <div class="col-md-6 mt-4">
                                                <div
                                                    class="login-btns d-flex align-items-center flex-wrap flex-sm-nowrap mt-40">
                                                    <button type="submit" class="btn btn-secondary">Sign in</button>

                                                </div>
                                            </div>
                                        </center>
                                        <p class="text-xl-center mt-4">Don't have an account? <a href="register">Sign Up</a>
                                        </p>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="logo-wrapper mtb-6">

                                {{-- <img src="{{ asset('/logo/1713793759.png') }}" alt="logo" style="max-width:90%;"> --}}
                            </div>
                        </div>
                        {{-- <div class="col-xl-5 col-xxl-4"></div> --}}
                    </div>
                </div>
            </section>
            <div class="card">








            </div>

        </div>
    </div>
@endsection
