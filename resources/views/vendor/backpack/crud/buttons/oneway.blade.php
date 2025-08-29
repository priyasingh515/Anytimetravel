@if ($crud->hasAccess('list'))
    <a href="{{ url($crud->route.'/oneway/') }} " class="btn btn-xs btn-info"><i class="las la-arrow-right"></i> Self Drive One Way Cars</a>
@endif