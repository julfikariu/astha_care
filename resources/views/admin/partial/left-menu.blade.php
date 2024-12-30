<ul
        class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion"
        id="accordionSidebar"
>
    <!-- Sidebar - Brand -->
     <a
            class="sidebar-brand d-flex align-items-center justify-content-center"
            href="{{ route('admin.dashboard') }}"
    >
        <div class="sidebar-brand-icon ">
           {{-- <i class="fas fa-layer-group"></i> --}}
            @php
                $logo = \App\Models\Setting::first()->logo ?? '';
            @endphp
           <img class="img-fluid img-profile rounded-circle" style="height:50px; width: 50px" src="{{asset('/'.$logo)}}"/>
        </div>
        <div class="sidebar-brand-text ml-2">Astha Nursing Home Care</div>
    </a>
    <!-- Divider -->
    <hr class="sidebar-divider my-0"/>
    <!-- Nav Item - Dashboard -->

    <li class="nav-item {{ request()->is('dashboard')?'active':'' }}">
        <a class="nav-link" href="{{ route('admin.dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>
   {{-- <li class="nav-item {{ request()->is('sliders*')?'active':'' }}">
        <a class="nav-link" href="{{ route('admin.slider.index') }}">
            <i class="fas fa-2x fa-fw fa-female"></i>
            <span>Manage Sliders</span>
        </a>
    </li>--}}

    <li class="nav-item {{ request()->is('photos*')?'active':'' }}">
        <a class="nav-link" href="{{ route('admin.photo.index') }}">
            <i class="fas fa-2x fa-fw fa-female"></i>
            <span>Manage Photos</span>
        </a>
    </li>

    <li class="nav-item ">
        <a class="nav-link" href="{{ route('admin.contact.index') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Contact Us</span>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link {{ request()->is(['ambulance*','child-welfare*','pharmacy*'])?'':'collapsed' }}" href="#" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="true" aria-controls="collapseTwo">
            <i class="fas fa-fw fa-cog"></i>
            <span>Site Setting</span>
        </a>
        <div id="collapseTwo" class="collapse {{ request()->is(['ambulance*','child-welfare*','pharmacy*','bitten-by-snake'])?'show':'' }}" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item {{ request()->is(['child-welfare*'])?'active':'' }}" href="{{ route('admin.general.setting') }}">General Settings</a>
{{--                <a class="collapse-item {{ request()->is(['pharmacy*'])?'active':'' }}" href="">About Page</a>--}}
            </div>
        </div>
    </li>


    <li class="nav-item {{ request()->is('admin/user*')?'active':'' }}">
        <a class="nav-link" href="#" data-toggle="modal" data-target="#logoutModal">
            <i class="fas fa-fw fa-sign-out-alt"></i>
            <span> Logout</span>
        </a>
    </li>


    <!-- Divider -->
    <hr class="sidebar-divider"/>
    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>
</ul>
