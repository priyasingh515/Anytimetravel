@extends(backpack_view('blank'))
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.css">
<style>
	.cell-1 {
		border-collapse: separate;
		border-spacing: 0 4em;
		background: #fff;
		border-bottom: 5px solid transparent;
		background-clip: padding-box;
	}
	.container {
		padding-left: 0px;
	}
	thead {
		background: #c0c4c1;
	}
</style>
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-datetimepicker/2.1.0/jquery.datetimepicker.css">



<script src="//code.jquery.com/jquery-3.7.0.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.js">
</script>
@section('content')
<section class="content-header">
	<div class="container-fluid">
		<div class="row mb-2">
			<div class="col-sm-6">
				<h1>Change Vehicle Date</h1>
			</div>
			<div class="col-sm-6">
				<ol class="breadcrumb float-sm-right">
					<li class="breadcrumb-item"><a href="#">Dashboard</a></li>
					<li class="breadcrumb-item active">Vehicle Avaiility / Change Date</li>
				</ol>
			</div>
		</div>
	</div><!-- /.container-fluid -->
</section>

<!-- Main content -->
<section class="content" id="viewapproval">
	<div class="container-fluid">
		<div class="row">
			<div class="col-md-12">
				<div class="card">
					<div class="card-header pull-left">
						<h3 class="card-title pull-left">Change Vehicle Date</h3>


						<a style="font-size: 15px;color:blue;margin-left:1000px" href="{{URL::to('admin/viewavaibility')}}">(Back to List)</a>

					</div>
					<!-- /.card-header -->
					<div class="card-body">

						<div class="row">
							<div class="col-md-12">
								<p style="font-size:18px;"> <span class="fw-bold">Name </span>     :		{{$vehicle->name}}</p> 
							</div>
							<div class="col-md-4"> 
								<p style="font-size:18px;"> <span class="fw-bold">Status</span>    : @if($vehicle->status == 1) Available @else Unavailable @endif</p>
							</div>


						</div>
					</div>
					<div class="card-body">
						<div class="row">
							<div class="col-md-12">
								<form method="POST" action="{{ backpack_url('/vehicleAvailitiesDateStore/'.$vehicle->id) }}">
                                                @csrf
                                                <div class="row">
                                                    {{-- <input type="hidden" class="form-control " value="{{$vehicle->carname}}" id="carname" name="carname"class="form-control"> --}}
                                                    <input type="hidden" class="form-control " value="{{$vehicle->id}}" id="vehicle_id" name="vehicle_id"class="form-control">
                                                    Pickup Date:  
                                                    <input type="text" class="form-control " value="{{$vehicle->start_date}} {{$vehicle->start_time}}" id="pickup_date" name="pickup_date" placeholder="&#x1F4C5;" class="form-control @error('pickup_date') is-invalid @enderror" required style="margin-top:10px">
                            
                                                        @error('pickup_date')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                        @enderror 
                                                        <br>
                                                    Drop Date:
                                                    <input type="text" class="form-control" value="{{$vehicle->end_date}} {{$vehicle->end_time}}" id="drop_date" name="drop_date" placeholder="&#x1F4C5;" class="form-control @error('drop_date') is-invalid @enderror" required style="margin-top:10px">
                                
                                                        @error('drop_date')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                        @enderror 
                                                    <button type="submit" class="btn btn-primary btn-block" style="margin-top:15px">Save changes</button>
                                                    
                                                </div>
                                        
                                </form>
							</div>
						</div>
					</div>
				</div>
				<!-- /.card -->
			</div>
		</div>
	</div>


</section>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-datetimepicker/2.1.0/jquery.datetimepicker.js"></script> 
 <script>
    jQuery('#pickup_date').datetimepicker({
       minDate: 0 
    }); 
    </script>
    
     <script>
    jQuery('#drop_date').datetimepicker({
      minDate: 0  
    }); 
    </script>
@endsection
