@if ($crud->hasAccess('list'))
    <a href="{{ url($crud->route.'/viewsettlement/'.$entry->getKey()) }} " class="btn btn-xs btn-info"><i class="las la-eye"></i>&nbsp; View Settlement</a>
@endif