@if ($crud->hasAccess('list'))
    <a href="{{ url($crud->route.'/twoway/') }} " class="btn btn-xs btn-danger"><i class="las la-exchange-alt"></i> Self Drive Two Way Cars</a>
@endif