@extends('layouts.uapp')

@section('content')


        <section class="login-section" style="background-color:transparent">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-xl-12 col-xxl-12">
                        <div class=" card card-feature-box" style="opacity: 1">
                        <div class="login-form-area">
                            <h2 class="mb-3 text-center mt-12">Signup! For New Account.</h2>
                            <center><img src="{{ asset('userassets/images/anytime.jpeg') }}" alt="logo"
                                style="max-width:20%;"></center>
                            <form class="login-form" method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
                                @csrf
                                <div class="container">
                                    <div class="row">
                                <div class="col-md-2"></div>
                                <div class="col-md-8">
                                    <div class="row">
                                         <div class="col-md-12">
    
                                        <label class="fw-semibold text-secondary mb-2">Name *</label>
                                        <input type="text" placeholder="Enter Your Name" class="form-control @error('name') is-invalid @enderror mb-2" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>
                                        @error('name')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                    <div class="col-md-12">
                                        <label class="fw-semibold text-secondary mb-2">Phone Number *</label>
                                        <input type="text"  minlength="10" maxlength="10" placeholder="Enter Your Phone Number" class="form-control @error('phone') is-invalid @enderror mb-2" name="phone" value="{{ old('phone') }}" required autocomplete="phone">
                                        @error('phone')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                    <div class="col-md-12">

                                        <label class="fw-semibold text-secondary mb-2 mt-4">Email *</label>
                                        <input type="email" placeholder="Enter Your Email" class="form-control @error('email') is-invalid @enderror mb-2" name="email" value="{{ old('email') }}" required autocomplete="email">
                                        @error('email')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                     <div class="col-md-12">

                                        <label class="fw-semibold text-secondary mb-2 mt-4">Password *</label>
                                        <input type="password" placeholder="Enter Your Password" class="form-control @error('password') is-invalid @enderror mb-2" name="password" value="{{ old('password') }}" required autocomplete="new-password">
                                        @error('password')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="col-md-12">

                                        <label class="fw-semibold text-secondary mb-2 mt-4">Confirm Password *</label>
                                        <input type="password" placeholder="Confirm Password" class="form-control mb-2" name="password_confirmation" required autocomplete="new-password" >
                                    </div>
                                    <div class="col-md-12">
                                        <label class="fw-semibold text-secondary mb-2">Address *</label>
                                        <textarea type="text" placeholder="Enter Your Address" class="form-control @error('address') is-invalid @enderror mb-2" name="address" value="{{ old('address') }}" required autocomplete="address"></textarea>
                                        @error('address')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                    <div class="col-md-12">
                                        <label class="fw-semibold text-secondary mb-2">Profile Image *</label>
                                        <input type="file"  class="form-control @error('profile_image') is-invalid @enderror mb-2"  name="profile_image" value="{{ old('profile_image') }}" required autocomplete="profile_image" accept="image/*">
                                        @error('profile_image')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    
                                   <div class="col-md-12">
                                        <label class="fw-semibold text-secondary mb-2 mt-4">Aadhar Number *</label>
                                        <input type="text" minlength="12" maxlength="12" placeholder="Enter Aadhar Number" class="form-control @error('aadhar_number') is-invalid @enderror mb-2" name="aadhar_number" value="{{ old('aadhar_number') }}" required autocomplete="aadhar_number">
                                            @error('aadhar_number')
                                              <span class="invalid-feedback" role="alert">
                                                 <strong>{{ $message }}</strong>
                                              </span>
                                            @enderror

                                    </div>
                                    <div class="col-md-12">
                                        <label class="fw-semibold text-secondary mb-2 mt-4">Aadhar Front Side *</label>
                                        <input type="file"  class="form-control @error('aadhar_image_front') is-invalid @enderror mb-2" name="aadhar_image_front" value="{{ old('aadhar_image_front') }}" required autocomplete="new-aadhar_image_front" accept=".jpg, .jpeg, .png, .pdf">
                                        @error('aadhar_image_front')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="col-md-12">
                                        <label class="fw-semibold text-secondary mb-2 mt-4">Aadhar Back Side *</label>
                                        <input type="file" class="form-control @error('aadhar_image_back') is-invalid @enderror mb-2" name="aadhar_image_back" value="{{ old('aadhar_image_back') }}" required autocomplete="aadhar_image_back" accept=".jpg, .jpeg, .png, .pdf">
                                        @error('aadhar_image_back')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror                                   
                                    </div>
                                     <div class="col-md-12">
                                        <label class="fw-semibold text-secondary mb-2 mt-4">Driving License * </label>
                                        <input type="file"  class="form-control @error('driving_license_image') is-invalid @enderror"name="driving_license_image" value="{{ old('driving_license_image') }}" required autocomplete="driving_license_image" accept=".jpg, .jpeg, .png, .pdf">
                                        @error('driving_license_image')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="col-md-12">
                                        <label class="fw-semibold text-secondary mb-2 mt-4">Driving License Number *</label>
                                        <input type="text" placeholder="Enter license Number" class="form-control @error('driving_license_number') is-invalid @enderror"name="driving_license_number" value="{{ old('driving_license_number') }}" required autocomplete="driving_license_number">
                                        @error('driving_license_number')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                     <div class="col-md-12">
                                        <label class="fw-semibold text-secondary mb-2 mt-4">Choose Your Occupation * </label>
                                       <select name="occupation" id="occupation" class="form-control ">
                                            <option value="" selected="selected">Choose Occupation </option>
                                        </select>
        
                                        @error('occupation')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                     <div class="col-md-12">
                                        <label class="fw-semibold text-secondary mb-2 mt-4">Choose Your ID Type * </label>
                                       <select name="occupation_id" id="occupation_id" class="form-control ">
                                            <option value="" selected="selected">Choose your Id</option>
                                          </select>

                                    @error('occupation_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                    </div>
                                     <div class="col-md-12">
                                        <label class="fw-semibold text-secondary mb-2 mt-4">Select an image of Occupational Document * </label>
                                        <input type="file"  class="form-control @error('occ_image') is-invalid @enderror" name="occ_image" id="occ_image" value="{{ old('occ_image') }}" required autocomplete="occ_image">
                                        @error('occ_image')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="col-md-12">
                                        <label class="fw-semibold text-secondary mb-2 mt-4">Emergency Contact *</label>
                                        <input type="text"minlength="10" maxlength="10" placeholder="Enter Emergency Contact" class="form-control @error('emergency_contact') is-invalid @enderror mb-2" name="emergency_contact" value="{{ old('emergency_contact') }}" required autocomplete="emergency_contact">
                                        @error('emergency_contact')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                    <button type="submit" class="btn btn-secondary mt-5">Sign up</button>
                                </div>
                                <p class=" mt-4"> have an account? <a href="login">Sign In</a></p>
                                    
                                    </div>

                                </div>

                                <div class="col-md-2"></div>
                            </div>
                                </div>
                               
                            </form>
                        </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
       <script>
    var subjectObject = {
      "Job": {
        "Employee Id": [ ],
        "Visiting Card": [ ],
        "Employee Portal Screenshot": [ ]    
      },
      "Business": {
        "GST": [ ],
        "Visiting Card": [ ],
        "Gomasta": [ ]
      },
      "Student": {
        "College Id": [ ],
        "Lab Card": [ ],
         "Enrollement Card": [ ]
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
