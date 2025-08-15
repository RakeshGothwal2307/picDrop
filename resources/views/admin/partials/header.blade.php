<div class="header">

    <div class="header-left">
        <a href="#" class="logo">
            <img src="{{ $setting && $setting->header_logo ? asset('storage/website/header_logo/' . $setting->header_logo) : asset('website/header_logo/header_logo.png') }}" alt="Logo">
        </a>
        <a href="#" class="logo logo-small">
            <img src="{{ $setting && $setting->favicon ? asset('storage/website/favicon/' . $setting->favicon) : asset('website/favicon/favicon.png') }}" alt="Logo" width="30" height="30">
        </a>
    </div>
    <div class="menu-toggle">
        <a href="javascript:void(0);" id="toggle_btn">
            <i class="fas fa-bars"></i>
        </a>
    </div>

    <div class="top-nav-search">
        <form>
            <input type="text" name="q" class="form-control" placeholder="Search here">
            <button class="btn" type="submit"><i class="fas fa-search"></i></button>
        </form>
    </div>
    <a class="mobile_btn" id="mobile_btn">
        <i class="fas fa-bars"></i>
    </a>

    <ul class="nav user-menu">
        @php
        $unreadCount = auth('admin')->user()->unreadNotifications->count();
        @endphp

        <li class="nav-item dropdown noti-dropdown me-2">
            <a href="#" class="dropdown-toggle nav-link header-nav-list" data-bs-toggle="dropdown">
                <i class="fa fa-bell"></i>
                @if($unreadCount > 0)
                <span class="badge bg-danger">{{ $unreadCount }}</span>
                @endif
            </a>
            <div class="dropdown-menu notifications">
                <div class="topnav-dropdown-header">
                    <span class="notification-title">Notifications</span>
                    @if($unreadCount > 0)
                    <a href="{{ route('admin.notifications.mark.all.as.read') }}" class="clear-noti">Mark All Read</a>
                    @endif
                </div>
                <div class="noti-content">
                    <ul class="notification-list">
                        @forelse(auth('admin')->user()->unreadNotifications as $notification)
                        <li class="notification-message {{ $notification->read_at ? '' : 'unread' }}">
                            <a href="{{ $notification->data['url'] ?? '#' }}" class="mark-as-read" data-id="{{ $notification->id }}">
                                <div class="media d-flex">
                                    <span class="avatar avatar-sm flex-shrink-0">
                                        <img class="avatar-img rounded-circle" alt="User Image" src="{{ asset('admin/assets/img/profiles/avatar-02.jpg')}}">
                                    </span>
                                    <div class="media-body flex-grow-1">
                                        <p class="noti-details">
                                            <span class="noti-title">{{ $notification->data['title'] ?? 'Notification' }}</span><br>
                                            {{ $notification->data['message'] ?? '' }}
                                        </p>
                                        <p class="noti-time">
                                            <span class="notification-time">{{ $notification->created_at->diffForHumans() }}</span>
                                        </p>
                                    </div>
                                </div>
                            </a>
                        </li>
                        @empty
                        <li class="notification-message text-center">No notifications</li>
                        @endforelse
                    </ul>
                </div>
                <div class="topnav-dropdown-footer">
                    <a href="{{ route('admin.notifications') }}">View all Notifications</a>
                </div>
            </div>
        </li>

        <li class="nav-item zoom-screen me-2">
            <a href="#" class="nav-link header-nav-list win-maximize">
                <i class="fa fa-expand"></i>
            </a>
        </li>

        <li class="nav-item theme-toggle me-2">
            <a href="#" class="nav-link header-nav-list" id="theme-toggle">
                <i class="fa fa-moon"></i>
            </a>
        </li>



        <li class="nav-item dropdown has-arrow new-user-menus">
            <a href="#" class="dropdown-toggle nav-link" data-bs-toggle="dropdown">
                <span class="user-img">
                    <img class="rounded-circle" src="{{ auth()->guard('admin')->user()->image ? asset('storage/admin/profile/' . auth()->guard('admin')->user()->image) : asset('/admin/profile/profile.jpg') }}" width="31" alt="Soeng Souy">
                    <div class="user-text">
                        <h6>{{ auth()->guard('admin')->user()->fullname }}</h6>
                        <p class="text-muted mb-0">Administrator</p>
                    </div>
                </span>
            </a>
            <div class="dropdown-menu">
                <div class="user-header">
                    <div class="avatar avatar-sm">
                        <img src="{{ auth()->guard('admin')->user()->image ? asset('storage/admin/profile/' . auth()->guard('admin')->user()->image) : asset('/admin/profile/profile.jpg') }}" alt="Admin Image" class="avatar-img rounded-circle">
                    </div>
                    <div class="user-text">
                        <h6>{{ auth()->guard('admin')->user()->fullname }}</h6>
                        <p class="text-muted mb-0">Administrator</p>
                    </div>
                </div>
                <a class="dropdown-item" href="{{ route('admin.edit.profile') }}">My Profile</a>
                <a class="dropdown-item confirm" message="Sign Out" title="Sign Out" href="{{ route('admin.sign.out') }}">Sign Out</a>
            </div>
        </li>

    </ul>

</div>
