@extends(backpack_view('blank'))
@section('content')
<section class="content-header">
	<div class="container-fluid">
		<div class="row mb-2">
			<div class="col-sm-6">
				<h1>Update Settlement</h1>
			</div>
			<div class="col-sm-6">
				<ol class="breadcrumb float-sm-right">
					<li class="breadcrumb-item"><a href="#">Home</a></li>
					<li class="breadcrumb-item active">Update Settlement</li>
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
						<h3 class="card-title pull-left">User Detail</h3>

						
						<a style="font-size: 15px;color:blue;margin-left:1000px" href="{{URL::to('admin/settlement')}}">(Back to List)</a>
						
					</div>
					<!-- /.card-header -->
					<div class="card-body">
						<div class="row">
							<div class="col-md-12">
								 <form action="{{ url('admin/settlement/savesettlement/'.$id) }}" method="post" enctype="multipart/form-data">
                        @csrf
                                
                                <div class="row">
                                	<h5>Update Settlement</h5>
                                    <div class=" col-md-4 mt-4">
                                        <label>Penalty</label>
                                        <input type="text" name="penalty" id="penalty" class="form-control" placeholder="Enter Penalty Fee..">
                                    </div>
                                    <div class=" col-md-4 mt-4">
                                        <label>Extra KM</label>
                                        										<input type="text" name="extra_km" id="extra_km" class="form-control" placeholder="Enter Extra KM.." value="{{ $settlement->extra_km ?? '' }}">


                                    </div>
                                    
                                    <div class=" col-md-4 mt-4">
                                        <label>Extra Hours </label>
                                        <input type="text" name="extra_hours" id="extra_hours" class="form-control" placeholder="Enter Extra Hours..">
                                    </div>
                                    <div class=" col-md-4 mt-4">
                                        <label>Fast tag Extra Amount</label>
                                        <input type="text" name="fasttag" id="fasttag" class="form-control" placeholder="Enter Fasttag Amount..">
                                    </div>
                                    <div class=" col-md-4 mt-4">
                                        <label>Extra Days</label>
                                        <input type="text" name="extra_days" id="extra_days" class="form-control" placeholder="Enter Extra Days..">
                                    </div>
                                    
                                    <div class=" col-md-4 mt-4">
                                        <label>Damages and Scratches Payment </label>
                                        <input type="text" name="damage" id="damage" class="form-control" placeholder="Enter Damage Amount..">
                                    </div>

                                    <div class="col-md-6 mt-4">
                                    	<label>Settlement Message</label>
                                    	<input type="text" name="settlement_msg" id="settlement_msg" class="form-control" placeholder="Enter Settlement Message..">
                                    </div>

                                    <div class="col-md-6 mt-4">
                                    	<label>Settlement File</label>
                                    	<input type="file" name="settlement_file" id="settlement_file" class="form-control" placeholder="Upload Settlement File..">
                                    </div>

                                    <div class="col-md-6 mt-4">
                                    	<label>Refund Message</label>
                                    	<input type="text" name="refund_msg" id="refund_msg" class="form-control" placeholder="Enter Refund Message..">
                                    </div>

                                    <div class="col-md-6 mt-4">
                                    	<label>Refund File</label>
                                    	<input type="file" name="refund_file" id="refund_file" class="form-control" placeholder="Upload Refund File..">
                                    </div>
                                    
                        </div>
                            <button type="submit" class="btn btn-primary mt-4">Save changes</button>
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
