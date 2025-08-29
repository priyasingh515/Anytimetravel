

{{-- Dashboard --}}
<li class="nav-item">
    <a class="nav-link" href="{{ backpack_url('dashboard') }}" style="font-size:18px;">
        <i class="la la-home nav-icon"></i> {{ trans('backpack::base.dashboard') }}
    </a>
</li>

{{-- Users --}}
<li class="nav-item">
    <a class="nav-link" href="{{ backpack_url('user') }}" style="font-size:18px;">
        <i class="la la-users"></i> Users
    </a>
</li>

{{-- Locations --}}
<li class="nav-item">
    <a class="nav-link" href="{{ backpack_url('location') }}" style="font-size:18px;">
        <i class="la la-route"></i> Locations
    </a>
</li>

{{-- Sliders --}}
<li class="nav-item">
    <a class="nav-link" href="{{ backpack_url('slider') }}" style="font-size:18px;">
        <i class="la la-images"></i> Sliders
    </a>
</li>

{{-- Vehicle Settings (Dropdown) --}}
<li class="nav-item nav-dropdown">
    <a class="nav-link nav-dropdown-toggle" href="#" style="font-size:18px;">
        <i class="la la-car"></i> Vehicle Settings
    </a>
    <ul class="nav-dropdown-items">
        <li class="nav-item">
            <a class="nav-link" href="{{ backpack_url('vehicle') }}" style="font-size:18px;">
                <i class="la la-taxi"></i> Vehicles
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ backpack_url('vehicle-type') }}" style="font-size:18px;">
                <i class="la la-car-side"></i> Vehicle Types
            </a>
        </li>
    </ul>
</li>

{{-- Vehicle Availability --}}
<li class="nav-item">
    <a class="nav-link" href="{{ backpack_url('viewavaibility') }}" style="font-size:18px;">
        <i class="las la-clipboard"></i> Vehicle Availability
    </a>
</li>

{{-- Coupons --}}
<li class="nav-item">
    <a class="nav-link" href="{{ backpack_url('coupon') }}" style="font-size:18px;">
        <i class="la la-ticket-alt"></i> Coupons
    </a>
</li>

{{-- Popups --}}
<li class="nav-item">
    <a class="nav-link" href="{{ backpack_url('popup') }}" style="font-size:18px;">
        <i class="la la-box"></i> Popups
    </a>
</li>

{{-- Enquiries --}}
<li class="nav-item">
    <a class="nav-link" href="{{ backpack_url('enquiry') }}" style="font-size:18px;">
        <i class="la la-info-circle"></i> Enquiries
    </a>
</li>

{{-- Awaited Request --}}
<li class="nav-item">
    <a class="nav-link" href="{{ backpack_url('bookingdetail') }}" style="font-size:18px;">
        <i class="la la-taxi"></i> Awaited Request
    </a>
</li>

{{-- Orders --}}
<li class="nav-item">
    <a class="nav-link" href="{{ backpack_url('orders') }}" style="font-size:18px;">
        <i class="la la-shopping-cart"></i> Orders
    </a>
</li>

{{-- General Settings --}}
<li class="nav-item">
    <a class="nav-link" href="{{ backpack_url('generalsetting') }}" style="font-size:18px;">
        <i class="la la-cog"></i> General Settings
    </a>
</li>

{{-- Settlements --}}
<li class="nav-item">
    <a class="nav-link" href="{{ backpack_url('settlement') }}" style="font-size:18px;">
        <i class="la la-file"></i> Settlements
    </a>
</li>

{{-- Terms --}}
<li class="nav-item">
    <a class="nav-link" href="{{ backpack_url('terms') }}" style="font-size:18px;">
        <i class="las la-clipboard"></i> Terms
    </a>
</li>
