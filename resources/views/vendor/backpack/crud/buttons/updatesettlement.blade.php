@if ($crud->hasAccess('list'))
    <a href="{{ url($crud->route.'/updatesettlement/'.$entry->getKey()) }} " class="btn btn-xs btn-success"><i class="las la-plus"></i>&nbsp; Update Settlement</a>
@endif