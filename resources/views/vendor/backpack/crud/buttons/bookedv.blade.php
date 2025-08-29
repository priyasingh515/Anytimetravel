@if ($crud->hasAccess('list'))
    <a href="{{ url($crud->route.'/booked_vehicle/') }} " class="btn btn-xs btn-success"><i class="las la-check-circle"></i>  Booked Vehicles</a>
@endif