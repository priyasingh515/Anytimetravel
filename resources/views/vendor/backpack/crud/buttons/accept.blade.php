@if ($crud->hasAccess('list'))
   
    <a href="{{ url($crud->route.'/awaitedrequest/'.$entry->getKey()) }} " class="btn btn-xs btn-secondary"><i class="las la-eye"></i> View Awaited Request</a>
   
@endif


