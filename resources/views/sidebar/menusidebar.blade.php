<div class="sidebar" id="sidebar">
    <div class="sidebar-inner slimscroll">
        <div id="sidebar-menu" class="sidebar-menu">
            <ul>

                {{-- Dashboard --}}
                <li class="{{ request()->routeIs('home') ? 'active' : '' }}">
                    <a href="{{ route('home') }}">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li class="list-divider"></li>

                {{-- Booking --}}
                @php
                    $bookingActive = request()->routeIs('form/allbooking') ||
                                     request()->routeIs('form/booking/add') ||
                                     request()->is('form/booking/edit/*');
                @endphp
                <li class="submenu {{ $bookingActive ? 'active' : '' }}">
                    <a href="#">
                        <i class="fas fa-suitcase"></i>
                        <span> Booking </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <ul class="submenu_class" style="{{ $bookingActive ? 'display:block;' : 'display:none;' }}">
                        <li>
                            <a class="{{ request()->routeIs('form/allbooking') ? 'active' : '' }}"
                               href="{{ route('form/allbooking') }}">All Booking</a>
                        </li>
                        <li>
                            <a class="{{ request()->is('form/booking/edit/*') ? 'active' : '' }}">
                                Edit Booking
                            </a>
                        </li>
                        <li>
                            <a class="{{ request()->routeIs('form/booking/add') ? 'active' : '' }}"
                               href="{{ route('form/booking/add') }}">Add Booking</a>
                        </li>
                    </ul>
                </li>

                {{-- Customers --}}
                @php
                    $customerActive = request()->routeIs('form/allcustomers/page') ||
                                      request()->routeIs('form/addcustomer/page') ||
                                      request()->is('form/customer/edit/*');
                @endphp
                <li class="submenu {{ $customerActive ? 'active' : '' }}">
                    <a href="#">
                        <i class="fas fa-user"></i>
                        <span> Customers </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <ul class="submenu_class" style="{{ $customerActive ? 'display:block;' : 'display:none;' }}">
                        <li>
                            <a class="{{ request()->routeIs('form/allcustomers/page') ? 'active' : '' }}"
                               href="{{ route('form/allcustomers/page') }}">All Customers</a>
                        </li>
                        <li>
                            <a class="{{ request()->is('form/customer/edit/*') ? 'active' : '' }}}">Edit Customer</a>
                        </li>
                        <li>
                            <a class="{{ request()->routeIs('form/addcustomer/page') ? 'active' : '' }}"
                               href="{{ route('form/addcustomer/page') }}">Add Customer</a>
                        </li>
                    </ul>
                </li>

                {{-- Rooms --}}
                @php
                    $roomActive = request()->routeIs('form/allrooms/page') ||
                                  request()->routeIs('form/addroom/page') ||
                                  request()->is('form/room/edit/*');
                @endphp
                <li class="submenu {{ $roomActive ? 'active' : '' }}">
                    <a href="#">
                        <i class="fas fa-key"></i>
                        <span> Rooms </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <ul class="submenu_class" style="{{ $roomActive ? 'display:block;' : 'display:none;' }}">
                        <li>
                            <a class="{{ request()->routeIs('form/allrooms/page') ? 'active' : '' }}"
                               href="{{ route('form/allrooms/page') }}">All Rooms</a>
                        </li>
                        <li>
                            <a class="{{ request()->is('form/room/edit/*') ? 'active' : '' }}">Edit Rooms</a>
                        </li>
                        <li>
                            <a class="{{ request()->routeIs('form/addroom/page') ? 'active' : '' }}"
                               href="{{ route('form/addroom/page') }}">Add Rooms</a>
                        </li>
                    </ul>
                </li>

                {{-- Employees --}}
                @php
                    $employeeActive = request()->routeIs('form/emplyee/list') ||
                                      request()->routeIs('form/employee/add') ||
                                      request()->routeIs('form/leaves/page');
                @endphp
                <li class="submenu {{ $employeeActive ? 'active' : '' }}">
                    <a href="#">
                        <i class="fas fa-user"></i>
                        <span> Employees </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <ul class="submenu_class" style="{{ $employeeActive ? 'display:block;' : 'display:none;' }}">
                        <li>
                            <a class="{{ request()->routeIs('employee.index') ? 'active' : '' }}"
                               href="{{ route('employee.index') }}">Employees List</a>
                        </li>
                        <li>
                            <a class="{{ request()->routeIs('employee.create') ? 'active' : '' }}"
                               href="{{ route('employee.create') }}">Employees Add</a>
                        </li>
                        <li>
                            <a class="{{ request()->routeIs('leave.index') ? 'active' : '' }}"
                               href="{{ route('leave.create') }}">Leaves add </a>
                        </li>
                        <li>
            <a class="{{ request()->routeIs('attendance.index') ? 'active' : '' }}"
               href="{{ route('leave.index') }}">Attendance</a>
        </li>
                        
                    </ul>
                </li>

                {{-- User Management --}}
                @php
                    $userActive = request()->routeIs('users/add/new') ||
                                  request()->routeIs('users/list/page') ||
                                  request()->is('users/add/edit');
                @endphp
                <li class="submenu {{ $userActive ? 'active' : '' }}">
                    <a href="#">
                        <i class="fa fa-user-plus"></i>
                        <span> User Management </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <ul class="submenu_class" style="{{ $userActive ? 'display:block;' : 'display:none;' }}">
                        <li>
                            <a class="{{ request()->routeIs('users/add/new') ? 'active' : '' }}"
                               href="{{ route('users/add/new') }}">Add User</a>
                        </li>
                        <li>
                            <a class="{{ request()->routeIs('users/list/page') ? 'active' : '' }}"
                               href="{{ route('users/list/page') }}">All User</a>
                        </li>
                        <li>
                            <a class="{{ request()->is('users/add/edit/*') ? 'active' : '' }}">Edit User</a>
                        </li>
                    </ul>
                </li>
                {{-- Payments --}}
@php
    $paymentActive = request()->routeIs('payments.index') ||
                     request()->routeIs('payments.create') ||
                     request()->routeIs('payments.create-from-booking') ||
                     request()->routeIs('payments.success');
@endphp
<li class="submenu {{ $paymentActive ? 'active' : '' }}">
    <a href="#">
        <i class="fas fa-money-bill-wave"></i>
        <span> Payments </span>
        <span class="menu-arrow"></span>
    </a>
    <ul class="submenu_class" style="{{ $paymentActive ? 'display:block;' : 'display:none;' }}">
        <li>
            <a class="{{ request()->routeIs('payments.index') ? 'active' : '' }}"
               href="{{ route('payments.index') }}">All Payments</a>
        </li>
       
    </ul>
</li>
            </ul>
        </div>
    </div>
</div>
