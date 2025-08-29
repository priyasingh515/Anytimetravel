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
<div class="row card">
		<div class="col-md-12 text-left">
		    <div style="margin-top:15px;">
		       <h2 class="card-header"><b>All Booked Vehicle List</b> </h2>

		     </div>
	  	<div>
	  	<div class="card-body dataTables_wrapper dt-bootstrap4" id="crudTable_wrapper">	
	    	<div class="row">
	      
	  		<div class="col-md-12">
				<table class=" table table-striped table-hover rounded  border-xs mt-2 dataTable dtr-inline collapsed has-hidden-columns" id="crudTable">
					<thead>
						<tr>
							<th>ID</th>
							<th>Vehicle Name</th>
							<th>Pickup Date</th>
							<th>Drop Date</th>
							<th>Action</th>
						</tr>
					</thead>
						<tbody class="table-body">
							@foreach($vehicle as $value)
								<tr>
									<td>{{$value->id}}</td> 
									<td>{{$value->name}}</td>
									<td>{{$value->start_date}} {{$value->start_time}}</td>
									<td>{{$value->end_date}} {{$value->end_time}}</td>
									<td>
										<a href="{{ backpack_url('/viewvehicleavaibility/'.$value->id) }}" class="btn btn-primary btn-sm fw-bold"><i class="las la-edit la-2x"></i> Change Status</a>
										<a href="{{ backpack_url('/viewdate/'.$value->id) }}" class="btn btn-primary btn-sm fw-bold"><i class="las la-calendar la-2x"></i> Change Date</a>
									</td>
								</tr>
							@endforeach
							
					</tbody>
				</table>
			</div>
		</div>
</div>
<script type="text/javascript">
	$('#datatable').DataTable({
		"searching":false,
	     "pagelength":10,
	     "dom": 'Bfrtip',
	     "ordering":false
	});
</script>
@endsection