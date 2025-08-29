@if ($crud->hasAccess('list'))
    <a href="{{ url($crud->route.'/reject/') }} " class="btn btn-xs btn-danger"><i class="las la-times"></i>  Reject</a>
@endif