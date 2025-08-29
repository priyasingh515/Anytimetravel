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
		       <h2 class="card-header"><b> Booked Vehicles</b>&nbsp;&nbsp;<a style="font-size: 15px;color:blue" href="{{URL::to('admin/vehicle')}}">(Back to List)</a> </h2>

		     </div>
	  	<div>
	  	<div class="card-body dataTables_wrapper dt-bootstrap4" id="crudTable_wrapper">	
	    	<div class="row">
	      
	  		<div class="col-md-12">
				<table class=" table table-striped table-hover rounded  border-xs mt-2 dataTable dtr-inline collapsed has-hidden-columns" id="crudTable">
					<thead>
						<tr>
							<th>Car Name</th>
							<th>Price</th>
							<th>Start Address</th>
							<th>End Address</th>
							<th>Start Date</th>
							<th>End Date</th>
						</tr>
					</thead>
						<tbody class="table-body">

							 @foreach($booked as $key=>$detail)
							 <tr class="cell-1">
                                <td>{{$detail->carname}}</td>
                                <td>{{$detail->price}}</td>
                                <td>{{$detail->start_address}}</td>
                                <td>{{$detail->end_address}}</td>
                                <td>{{$detail->start_date}}</td>
                                <td>{{$detail->end_date}}</td>
                                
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