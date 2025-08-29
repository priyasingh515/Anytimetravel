
{{-- Testing --}}
<li class="nav-item"><a class="nav-link" href="#"><i class="la la-bug"></i> Testing Link</a></li>

<li class="nav-item"><a class="nav-link" href="#"><i class="la la-bug"></i> Testing Link</a></li>

{{-- This file is used for menu items by any Backpack v6 theme --}}
<li class="nav-item"><a class="nav-link" href="{{ backpack_url('dashboard') }}" style="font-size:18px;"><i class="la la-home nav-icon"></i> {{ trans('backpack::base.dashboard') }}</a></li>

<x-backpack::menu-item title="Users" icon="la la-users" :link="backpack_url('user')" style="font-size:18px;"/>
<!-- <x-backpack::menu-item title="Countries" icon="la la-question" :link="backpack_url('country')" />
<x-backpack::menu-item title="Cities" icon="la la-question" :link="backpack_url('city')" />
<x-backpack::menu-item title="States" icon="la la-question" :link="backpack_url('state')" /> -->
<x-backpack::menu-item title="Locations" icon="la la-route" :link="backpack_url('location')" style="font-size:18px;"/>
<x-backpack::menu-item title="Sliders" icon="la la-images" :link="backpack_url('slider')" style="font-size:18px;"/>


<x-backpack::menu-dropdown title="Vehicle Settings" icon="la la-car" style="font-size:18px;">
    <x-backpack::menu-dropdown-item title="Vehicles" icon="la la-taxi" :link="backpack_url('vehicle')" style="font-size:18px;"/>
    <x-backpack::menu-dropdown-item title="Vehicle types" icon="la la-car-side" :link="backpack_url('vehicle-type')" style="font-size:18px;"/>
     <!-- <x-backpack::menu-dropdown-item title="Oneways" icon="la la-arrow-right" :link="backpack_url('oneway')" /> -->
    <!--<x-backpack::menu-dropdown-item title="Twoways" icon="la la-exchange-alt" :link="backpack_url('twoway')" /> -->
</x-backpack::menu-dropdown>

<x-backpack::menu-item title="Vehicle Avaibility" icon="las la-clipboard" :link="backpack_url('viewavaibility')" style="font-size:18px;"/>


<x-backpack::menu-item title="Coupons" icon="la la-ticket-alt" :link="backpack_url('coupon')" style="font-size:18px;"/>
<x-backpack::menu-item title="Popups" icon="la la-box" :link="backpack_url('popup')" style="font-size:18px;"/>
<x-backpack::menu-item title="Enquiries" icon="la la-info-circle" :link="backpack_url('enquiry')" style="font-size:18px;"/>
<x-backpack::menu-item title="Awaited Request" icon="la la-taxi" :link="backpack_url('bookingdetail')" style="font-size:18px;"/>

<x-backpack::menu-item title="Orders" icon="la la-shopping-cart " :link="backpack_url('orders')" style="font-size:18px;"/>



<x-backpack::menu-item title="Generalsettings" icon="la la-cog" :link="backpack_url('generalsetting')" style="font-size:18px;"/>
<x-backpack::menu-item title="Settlements" icon="la la-file" :link="backpack_url('settlement')" style="font-size:18px;"/>
<x-backpack::menu-item title="Terms" icon="las la-clipboard" :link="backpack_url('terms')" style="font-size:18px;"/>

