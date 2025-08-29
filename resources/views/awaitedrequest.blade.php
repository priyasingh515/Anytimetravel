@extends(backpack_view('blank'))
@section('content')
<section class="content-header">
	<div class="container-fluid">
		<div class="row mb-2">
			<div class="col-sm-6">
				<h1>Awaited Request</h1>
			</div>
			<div class="col-sm-6">
				<ol class="breadcrumb float-sm-right">
					<li class="breadcrumb-item"><a href="#">Home</a></li>
					<li class="breadcrumb-item active">Awaited Request</li>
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
					<div class="card-header">
						<h3 class="card-title">User Detail</h3>

						&nbsp;&nbsp;
						<a style="font-size: 15px;color:blue" href="{{URL::to('admin/bookingdetail')}}">(Back to List)</a>
					</div>
					<!-- /.card-header -->
					<div class="card-body">
						<div class="row">
							<div class="col-md-4">
								<p>Name     :	{{@$user[0]->name}}</p>
								<p>Email    :	{{@$user[0]->email}}</p>
								<p>Mobile   :   {{@$user[0]->phone}}</p>
								<p>Emergency contact :	{{@$user[0]->emergency_contact}}</p>
							</div>
							<div class="col-md-4">
								<p>Driving License:	{{@$user[0]->driving_license_number}}</p>
								<p>Occupation:	{{@$user[0]->occupation}}</p>
								<p>Aadhar Number    :	{{@$user[0]->aadhar_number}}</p>
							</div>
							<div class="col-md-4">
								<p>Profile Image:</p>
								<img class="thumb" id="geeks" onmouseclick="zoomin()" src="{{asset('storage/' .@$user[0]->profile_image)}}">
							</div>
						</div>
					</div>
					<div class="card-body">
						<div class="row">
							<div class="col-md-4">
								<p>Aadhar front Image:	</p>
								<a download="{{@$user[0]->aadhar_image_front}}" href="{{asset('storage/' .@$user[0]->aadhar_image_front)}}" target="_blank">
									<img class="preview-thumbnail" src="{{asset('storage/' .@$user[0]->aadhar_image_front)}}">
									<i class="fas fa-cloud-download-alt fa-3x" ></i>
								</a>

							</div>
							<div class="col-md-4">
								<p>Aadhar back Image:	</p>
								<a download="{{@$user[0]->aadhar_image_front}}" href="{{asset('storage/' .@$user[0]->aadhar_image_front)}}" target="_blank">
									<img class="" src="{{asset('storage/' .@$user[0]->aadhar_image_back)}}">
									<i class="fas fa-cloud-download-alt fa-3x" ></i>
								</a>
							</div>
							<div class="col-md-4">
								<p>Driving License Image:	</p>
								<a download="{{@$user[0]->driving_license_image}}" href="{{asset('storage/' .@$user[0]->driving_license_image)}}" target="_blank">
									<img class="" src="{{asset('storage/' .@$user[0]->driving_license_image)}}">
									<i class="fas fa-cloud-download-alt fa-3x" ></i>
								</a>
							</div>
						</div>
					</div>

					<!-- /.card-body -->

				</div>
				<!-- /.card -->
			</div>
		</div>
	</div>

</section>
<section class="content" id="viewapproval" style="margin-top:10px;">
	<div class="container-fluid">
		<div class="row">
			<div class="col-md-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title">Vehicle Detail</h3>
					</div>
					<!-- /.card-header -->
					<div class="card-body">
						<div class="row">
							<div class="col-md-4">
								<p>Phone Number     :	{{@$user[0]->mobile}}</p>
								<p>Pickup Address    :	{{@$user[0]->start_address}}</p>
								<p>Return Address    :   {{@$user[0]->end_address}}</p>
								<p>Price :	{{@$user[0]->price}}</p>
								<p>Car Name :	{{@$user[0]->carname}}</p>

							</div>
							<div class="col-md-4">
								<p>Start Date:	{{@$user[0]->start_date}}</p>
								<p>End Date:	{{@$user[0]->end_date}}</p>
								<!--<p>Start Time    :	{{@$user[0]->start_time}}</p>-->
								<!--<p>End Time    :	{{@$user[0]->end_time}}</p>-->
								<p>Start Time: {{ \Carbon\Carbon::parse(@$user[0]->start_time)->format('h:i A') }}</p>
                                <p>End Time: {{ \Carbon\Carbon::parse(@$user[0]->end_time)->format('h:i A') }}</p>
								<p>Order Id :	{{@$user[0]->order_id}}</p>
							</div>
						</div>
						<a href="{{ URL::to('admin/bookingdetail/'.@$user[0]->id.'/edit') }}" class="btn btn-xs btn-primary"><i class="las la-eye"></i> Edit</a>

                        <a href="" class="btn btn-sm btn-link">
                            <span><i class="la la-edit"></i> Delete</span>
                        </a>
					</div>
				</div>
			</div>
		</div>
	</div>

</section>
@endsection
@section('scripts')
<script type="text/javascript">
	$(document).ready(function(){
		$("#in").click(function(){
			$("img").width($("img").width()+300);
			$("img").height($("img").height()+200);
		});
		$("#out").click(function(){
			$("img").width($("img").width()-100);
			$("img").height($("img").height()-100);
		});
	});
</script>
@endsection