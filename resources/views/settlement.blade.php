@extends(backpack_view('blank'))
@section('content')
<section class="content-header">
	<div class="container-fluid">
		<div class="row mb-2">
			<div class="col-sm-6">
				<h1>Settlement</h1>
			</div>
			<div class="col-sm-6">
				<ol class="breadcrumb float-sm-right">
					<li class="breadcrumb-item"><a href="#">Home</a></li>
					<li class="breadcrumb-item active">Settlement</li>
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
							<div class="col-md-6">
								 <p>order_id: {{$user[0]->order_id}}</p>
                                            <p>Name     :	{{$user[0]->name}}</p>
                                            <p>Email    :	{{$user[0]->email}}</p>
                                            <p>Mobile   :   {{$user[0]->mobile}}</p>
                                            <p>Start address     :	{{$user[0]->startaddress}}</p>
                                            <p>End address    :	{{$user[0]->endaddress}}</p>
                                            <p>Pickup date   :   {{$user[0]->start_date}}</p>
                                            <p>Drop date  :	{{$user[0]->end_date}}</p>
                                            <p>Price: {{$user[0]->price}}</p>
							</div>
							<div class="col-md-6">
								 @if(empty($settlement->order_id))
                                        <div class="col-md-6">
                                            <p>Penalty    :	</p>
                                            <p>Extra Km   :   </p>
                                            <p>Extra Hours  :	</p>
                                            <p>Fast tag    :	</p>
                                            <p>Extra Days   :  </p>
                                            <p>Damage and Scratches charges  :</p>
                                            <form action="{{ url('admin/settlement/generate-pdf/'.$user[0]->id )}}" method="get">
                                                <button type="submit" class="btn btn-primary">Generate PDF Bill</button>
                                            </form>
                                        </div>
                                        
                                        @else 
                                        <div class="col-md-6">
                                            <p>Penalty    :	{{$settlement->penalty}}</p>
                                            <p>Extra Km   :   {{ @$settlement->extra_km }}</p>
                                            <p>Extra Hours  :	{{$settlement->extra_hours}}</p>
                                            <p>Fast tag    :	{{$settlement->fasttag}}</p>
                                            <p>Extra Days   :   {{$settlement->extra_days}}</p>
                                            <p>Damage and Scratches charges  :	{{$settlement->damage}}</p>
                                            <form action="{{ url('admin/settlement/generate-pdf/'.$user[0]->id )}}" method="get">
                                                <button type="submit" class="btn btn-primary">Generate PDF Bill</button>
                                            </form>
                                        </div>
                                        @endif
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
