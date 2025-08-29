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
<script src="//code.jquery.com/jquery-3.7.0.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.js">
</script>
@section('content')
<section class="content-header">
	<div class="container-fluid">
		<div class="row mb-2">
			<div class="col-sm-6">
				<h1>Vehicle Avaibility</h1>
			</div>
			<div class="col-sm-6">
				<ol class="breadcrumb float-sm-right">
					<li class="breadcrumb-item"><a href="#">Dashboard</a></li>
					<li class="breadcrumb-item active">Vehicle Avaiility / Change Status</li>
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
						<h3 class="card-title pull-left">Change Vehicle Availability</h3>


						<a style="font-size: 15px;color:blue;margin-left:1000px" href="{{URL::to('admin/viewavaibility')}}">(Back to List)</a>

					</div>
					<!-- /.card-header -->
					<div class="card-body">

						<div class="row">
							<div class="col-md-12">
								<p style="font-size:18px;"> <span class="fw-bold">Name </span>     :		{{$vehicle->name}}</p> 
							</div>
							<div class="col-md-4"> 
								<p style="font-size:18px;"> <span class="fw-bold">End Date & Time</span>    :  {{$vehicle->drop_date}} &nbsp; {{$vehicle->drop_time}}</p>
							</div>


						</div>
					</div>
					<div class="card-body">
						<div class="row">
							<div class="col-md-12">
								<form method="POST" action="{{ backpack_url('/changeavailibility/'.$vehicle->id) }}">
									@csrf
									<input type="hidden" name="drop_date" id="drop_date" value="{{$vehicle->drop_date}}">
									<div class="row">
										<div class="col-md-4"> 
											<input type="radio"  name="status" id="status" value="1"  {{ ($vehicle->status==1)? "checked" : "" }}> Available
										</div>
										<div class="col-md-4"> 
											<input type="radio" name="status" id="status1" value="2" {{ ($vehicle->status==2)? "checked" : "" }}> Unavailable
										</div>
										<div class="col-md-4"> 
											<button type="submit" class="btn btn-primary">Save changes</button>
										</div>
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

@endsection
