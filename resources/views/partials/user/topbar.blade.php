<!-- Header -->
<div class="header">
    <div class="main-header">
        <!-- Logo -->
        <div class="header-left active">
            <a href="/" class="logo logo-normal">
                <img src="{{ asset('assets/img/logo.png') }}" alt="Img">
            </a>
            <a href="/" class="logo logo-white">
                <img src="{{ asset('assets/img/logo.png') }}" alt="Img">
            </a>
            <a href="/" class="logo-small">
                <img src="{{ asset('assets/img/logo.png') }}" alt="Img">
            </a>
        </div>
        <!-- /Logo -->
        <a id="mobile_btn" class="mobile_btn" href="#sidebar">
            <span class="bar-icon">
                <span></span>
                <span></span>
                <span></span>
            </span>
        </a>

        <!-- Header Menu -->
        <ul class="nav user-menu">

            <!-- Search -->
            <li class="nav-item nav-searchinputs">
                <div class="top-nav-search">
                    <a href="javascript:void(0);" class="responsive-search">
                        <i class="fa fa-search"></i>
                    </a>
                </div>
            </li>
            <!-- /Search -->



            <li class="nav-item nav-item-box">
                <a href="javascript:void(0);" id="btnFullscreen">
                    <i class="ti ti-maximize"></i>
                </a>
            </li>
            <!-- Notifications -->
            <li class="nav-item dropdown nav-item-box">
                <a href="javascript:void(0);" class="dropdown-toggle nav-link" data-bs-toggle="dropdown">
                    <i class="ti ti-bell"></i>
                </a>
                {{-- <div class="dropdown-menu notifications">
                    <div class="topnav-dropdown-header">
                        <h5 class="notification-title">Notifications</h5>
                        <a href="javascript:void(0)" class="clear-noti">Mark all as read</a>
                    </div>
                    <div class="noti-content">
                        <ul class="notification-list">
                            <li class="notification-message">
                                <a href="activities.html">
                                    <div class="media d-flex">
                                        <span class="avatar flex-shrink-0">
                                            <img alt="Img" src="{{ asset('assets/img/profiles/avatar-13.jpg') }}">
                                        </span>
                                        <div class="flex-grow-1">
                                            <p class="noti-details"><span class="noti-title">James Kirwin</span>
                                                confirmed his order. Order No: #78901.Estimated delivery: 2 days</p>
                                            <p class="noti-time">4 mins ago</p>
                                        </div>
                                    </div>
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="topnav-dropdown-footer d-flex align-items-center gap-3">
                        <a href="#" class="btn btn-secondary btn-md w-100">Cancel</a>
                        <a href="activities.html" class="btn btn-primary btn-md w-100">View all</a>
                    </div>
                </div> --}}
            </li>
            <!-- /Notifications -->

            {{-- <li class="nav-item nav-item-box">
                <a href="general-settings.html"><i class="ti ti-settings"></i></a>
            </li> --}}
            <li class="nav-item dropdown has-arrow main-drop profile-nav">
                <a href="javascript:void(0);" class="nav-link userset" data-bs-toggle="dropdown">
                    <span class="user-info p-0">
                        <span class="user-letter" style="overflow: hidden; border-radius: 1px;">
                            <img src="{{ auth()->user()->profileImageUrl() }}" alt="Img" tyle="width: 100%; height: 100%; object-fit: cover;" alt="Img" class="img-fluid">
                        </span>
                    </span>

                </a>
                <div class="dropdown-menu menu-drop-user">
                    <div class="profileset d-flex align-items-center">
                        <div>
                            <h6 class="fw-medium">{{ ucfirst(auth()->user()->username) }}</h6>
                            <p>{{ auth()->user()->email }}</p>
                        </div>
                    </div>
                    <a class="dropdown-item" href="{{ route('user.profile') }}"><i class="ti ti-user-circle me-2"></i>Profile</a>

                    <hr class="my-2">
                    <a class="dropdown-item logout pb-0" href="javascript:void(0)"
                        onclick="document.getElementById('logout-form').submit();"><i
                            class="ti ti-logout me-2"></i>Logout</a>
                    <form action="{{ route('logout') }}" method="POST" id="logout-form">
                        @csrf
                    </form>
                </div>
            </li>
        </ul>
        <!-- /Header Menu -->

        <!-- Mobile Menu -->
        <div class="dropdown mobile-user-menu " style=" padding-right: 50px !important;">
            <a href="javascript:void(0);" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"
                aria-expanded="false">
               <div class="user-letter" style="overflow: hidden; border-radius: 1px; width: 40px; height: 40px; margin-top: 10px;">
                         <img src="{{ auth()->user()->profileImageUrl() }}" style="width: 100%; height: 100%; object-fit: cover;" alt="Profile"
                             class="img-fluid rounded-circle">
                     </div>
            </a>
            <div class="dropdown-menu dropdown-menu-right">
                <a class="dropdown-item" href="{{ route('user.profile') }}">My Profile</a>
                <a class="dropdown-item" href="">Settings</a>
               <a class="dropdown-item text-white" href="javascript:void(0)"
                     onclick="document.getElementById('logout-form').submit();">
                     <i class="fas fa-sign-out-alt me-2"></i>Logout
                 </a>
            </div>
        </div>
        <!-- /Mobile Menu -->
    </div>
</div>
<!-- /Header -->
