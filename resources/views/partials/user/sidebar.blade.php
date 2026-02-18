<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <!-- Logo -->
    <div class="sidebar-logo active">
        <a href="index.html" class="logo logo-normal">
            <img src="{{ asset('assets/img/logo.png') }}" alt="Logo">
        </a>
        <a href="index.html" class="logo logo-white">
            <img src="{{ asset('assets/img/logo.png') }}" alt="Logo">
        </a>
        {{-- <a href="index.html" class="logo-small">
            <img src="{{ asset('assets/img/logo-small.png') }}" alt="Img">
        </a> --}}


        <a id="toggle_btn" href="javascript:void(0);">
            <i data-feather="chevrons-left" class="feather-16"></i>
        </a>
    </div>
    <!-- /Logo -->
    {{-- <div class="modern-profile p-3 pb-0">
        <div class="text-center rounded bg-light p-3 mb-4 user-profile">
            <div class="avatar avatar-lg online mb-3">
                <img src="{{ asset('assets/img/customer/customer15.jpg') }}" alt="Img"
                    class="img-fluid rounded-circle">
            </div>
            <h6 class="fs-14 fw-bold mb-1">Adrian Herman</h6>
            <p class="fs-12 mb-0">System Admin</p>
        </div>
        <div class="sidebar-nav mb-3">
            <ul class="nav nav-tabs nav-tabs-solid nav-tabs-rounded nav-justified bg-transparent" role="tablist">
                <li class="nav-item"><a class="nav-link active border-0" href="#">Menu</a></li>
                <li class="nav-item"><a class="nav-link border-0" href="chat.html">Chats</a></li>
                <li class="nav-item"><a class="nav-link border-0" href="email.html">Inbox</a></li>
            </ul>
        </div>
    </div> --}}

    <div class="sidebar-inner slimscroll">
        <div id="sidebar-menu" class="sidebar-menu">
            <ul>
                <li class="submenu-open">
                    <h6 class="submenu-hdr">Main</h6>
                    <ul>
                        <li class="submenu">
                            <a href="javascript:void(0);" class="subdrop active"><i
                                    class="ti ti-layout-grid fs-16 me-2"></i><span>Dashboard</span><span
                                    class="menu-arrow"></span></a>
                            <ul>
                                <li><a href="{{ route('user.dashboard') }}" class="active">Dashboard</a></li>
                            </ul>
                        </li>

                        <li class="submenu">
                            <a href="javascript:void(0);">
                                <i class="ti ti-ticket fs-16 me-2"></i>
                                <span>E-Pins</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="{{ route('user.pins.index') }}">Buy E-Pins</a></li>
                                <li><a href="{{ route('user.pins.history') }}">Print Vouchers</a></li>
                                <li><a href="{{ route('user.pins.transactions') }}">Pin History</a></li>
                            </ul>
                        </li>

                        <li class="submenu">
                            <a href="javascript:void(0);">
                                <i class="ti ti-wallet fs-16 me-2"></i>
                                <span>Wallet</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="">Fund Wallet</a></li>
                                <li><a href="">Funding History</a></li>
                            </ul>
                        </li>


                        <li>
                            <a href="{{ route('user.transactions.index') }}">
                                <i class="ti ti-receipt fs-16 me-2"></i>
                                <span>All Transactions</span>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="submenu-open">
                    <h6 class="submenu-hdr">Guide</h6>
                    <ul>
                        <li>
                            <a href="https://youtu.be/hMz5-n69wVc" target="_blank">
                                <i class="ti ti-info-circle fs-16 me-2"></i>
                                <span>User Guide</span>
                            </a>
                        </li>

                    </ul>
                </li>
                <li class="submenu-open">
                    <h6 class="submenu-hdr">Settings</h6>
                    <ul>
                        <li class="submenu">
                            <a href="javascript:void(0);"><i
                                    class="ti ti-layout-grid fs-16 me-2"></i><span>Settings</span><span
                                    class="menu-arrow"></span></a>
                            <ul>
                                <li><a href="{{ route('user.profile') }}">Profile Setting</a></li>
                            </ul>
                        </li>


                        <li class="mb-1">
                            <a href="javascript:void(0)" onclick="document.getElementById('logout-form').submit();">
                                <i class="ti ti-logout fs-16 me-2"></i>
                                <span>Logout</span>
                            </a>
                        </li>

                        <form action="{{ route('logout') }}" method="POST" id="logout-form">
                            @csrf
                        </form>
                    </ul>
                </li>

            </ul>
        </div>
    </div>
</div>
<!-- /Sidebar -->
