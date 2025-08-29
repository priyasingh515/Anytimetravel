<!--@if ($crud->hasAccess('list'))-->

<a href="{{ url('/admin/bookingdetail/custom-action/' . $entry->id) }}" class="btn btn-xs btn-secondary">
    <i class="las la-eye"></i> View Awaited Request
</a>
<!--@endif-->