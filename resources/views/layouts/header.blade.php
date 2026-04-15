@php
    $admin = Auth::guard('admin')->user();
@endphp
<div class="main-header">
    <div class="logo-header">
        <a href="#" class="logo">Mock Trader</a>
        <button class="navbar-toggler sidenav-toggler ml-auto" type="button" data-toggle="collapse" data-target="collapse"
            aria-controls="sidebar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <button class="topbar-toggler more"><i class="la la-ellipsis-v"></i></button>
    </div>
    <nav class="navbar navbar-header navbar-expand-lg">
        <div class="container-fluid">
            <ul class="navbar-nav topbar-nav ml-md-auto align-items-center">
                <!--<li class="nav-item dropdown hidden-caret">-->
                <!--    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"-->
                <!--        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">-->
                <!--        <i class="la la-bell"></i>-->
                <!--        <span class="notification">3</span>-->
                <!--    </a>-->
                <!--    <ul class="dropdown-menu notif-box" aria-labelledby="navbarDropdown">-->
                <!--        <li>-->
                <!--            <div class="dropdown-title">You have 4 new notification</div>-->
                <!--        </li>-->
                <!--        <li>-->
                <!--            <div class="notif-center">-->
                <!--                <a href="#">-->
                <!--                    <div class="notif-icon notif-primary"> <i class="la la-user-plus"></i>-->
                <!--                    </div>-->
                <!--                    <div class="notif-content">-->
                <!--                        <span class="block">-->
                <!--                            New user registered-->
                <!--                        </span>-->
                <!--                        <span class="time">5 minutes ago</span>-->
                <!--                    </div>-->
                <!--                </a>-->
                <!--                <a href="#">-->
                <!--                    <div class="notif-icon notif-success"> <i class="la la-comment"></i> </div>-->
                <!--                    <div class="notif-content">-->
                <!--                        <span class="block">-->
                <!--                            Rahmad commented on Admin-->
                <!--                        </span>-->
                <!--                        <span class="time">12 minutes ago</span>-->
                <!--                    </div>-->
                <!--                </a>-->
                <!--                <a href="#">-->
                <!--                    <div class="notif-img">-->
                <!--                        <img src="{{ asset('admin/img/profile2.jpg') }}" alt="Img Profile">-->
                <!--                    </div>-->
                <!--                    <div class="notif-content">-->
                <!--                        <span class="block">-->
                <!--                            Reza send messages to you-->
                <!--                        </span>-->
                <!--                        <span class="time">12 minutes ago</span>-->
                <!--                    </div>-->
                <!--                </a>-->
                <!--                <a href="#">-->
                <!--                    <div class="notif-icon notif-danger"> <i class="la la-heart"></i> </div>-->
                <!--                    <div class="notif-content">-->
                <!--                        <span class="block">-->
                <!--                            Farrah liked Admin-->
                <!--                        </span>-->
                <!--                        <span class="time">17 minutes ago</span>-->
                <!--                    </div>-->
                <!--                </a>-->
                <!--            </div>-->
                <!--        </li>-->
                <!--        <li>-->
                <!--            <a class="see-all" href="javascript:void(0);"> <strong>See all-->
                <!--                    notifications</strong> <i class="la la-angle-right"></i> </a>-->
                <!--        </li>-->
                <!--    </ul>-->
                <!--</li>-->
                <li class="nav-item dropdown">
                    <a class="dropdown-toggle profile-pic" data-toggle="dropdown" href="#" aria-expanded="false">
                        <img src="{{ $admin->image ? asset($admin->image) : asset('admin/img/profile.jpg') }}"
                            alt="user-img" width="36" class="img-circle"><span>{{ $admin->name }}</span></span>
                    </a>
                    <ul class="dropdown-menu dropdown-user">
                        <li>
                            <div class="user-box">
                                <div class="u-img"><img
                                        src="{{ $admin->image ? asset($admin->image) : asset('admin/img/profile.jpg') }}"
                                        alt="user"></div>
                                <div class="u-text">
                                    <h4>{{ $admin->name }}</h4>
                                    <p class="text-muted">{{ $admin->email }}</p>
                                    <a href="{{ route('admin.profile') }}"
                                        class="btn btn-rounded btn-danger btn-sm">View Profile</a>
                                </div>
                            </div>
                        </li>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="{{ route('admin.privacy.policy') }}">
                            <i class="la la-shield"></i>
                            Privacy Policy
                        </a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="{{ route('admin.terms.and.conditions') }}">
                            <i class="la la-file-text"></i>
                            Terms & Conditions
                        </a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="{{ route('admin.logout') }}"><i class="fa fa-power-off"></i>
                            Logout</a>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>
</div>
<div class="sidebar">
    <div class="scrollbar-inner sidebar-wrapper">
        <ul class="nav">
            <li class="nav-item {{ Request::is('admin/dashboard') ? 'active' : '' }}">
                <a href="{{ route('admin.dashboard') }}">
                    <i class="la la-dashboard"></i>
                    <p>Dashboard</p>
                </a>
            </li>
            <li class="nav-item {{ Request::is('admin/profile') ? 'active' : '' }}">
                <a href="{{ route('admin.profile') }}">
                    <i class="la la-user-secret"></i>
                    <p>Profile</p>
                </a>
            </li>
            <li class="nav-item {{ Request::is('admin/user-list') ? 'active' : '' }}">
                <a href="{{ route('admin.user.list') }}">
                    <i class="la la-user"></i>
                    <p>User Management</p>
                </a>
            </li>
            <li
                class="nav-item {{ Request::is('admin/trade-list') || Request::is('admin/holding-details/*') || Request::is('admin/holding-list/*') ? 'active' : '' }}">
                <a href="{{ route('admin.trade.list') }}">
                    <i class="la la-bar-chart-o"></i>
                    <p>Trade Details</p>
                </a>
            </li>
        </ul>
    </div>
</div>
