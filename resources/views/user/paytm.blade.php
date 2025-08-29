@extends('layouts.uapp')

@section('content')
<div class="container" width="500px">
    <div class="panel panel-primary" style="margin-top:110px;">
        <div class="panel-heading"><h3 class="text-center">Please pay ₹ {{Session::get("price")}} To Anytime Travels for Booking</h3></div>
        <div class="panel-body">
            <form action="{{ route('make.payment') }}" method="POST" enctype="multipart/form-data">
                {!! csrf_field() !!}

                @if($message = Session::get('message'))
                        <p>{!! $message !!}</p>
                    <?php Session::forget('success'); ?>
                @endif
                
                  <div class="jumbotron justify-content-center"> 
                <div class="row">
                    <div class="col-md-12">
                        <strong>Name:</strong>
                        <input type="text" name="name" class="form-control" placeholder="Name" required>
                    </div>
                    <div class="col-md-12">
                        <strong>Mobile No:</strong>
                        <input type="text" name="mobile" class="form-control" maxlength="10" placeholder="Mobile No." required>
                    </div>
                    <div class="col-md-12">
                        <strong>Email:</strong>
                        <input type="email" class="form-control" placeholder="Email" name="email" required>
                    </div> 
                    <div class="col-md-12 pb-120 pt-50">
                        <button type="submit" class="btn btn-success">Pay using paytm</button>
                    </div>
                </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
