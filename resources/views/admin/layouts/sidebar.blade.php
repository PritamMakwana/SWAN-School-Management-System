<nav id="sidebar" class="sidebar js-sidebar">
    <div class="sidebar-content js-simplebar">
        <a class="sidebar-brand" href="{{ url('/dashboard') }}">
            <span class="sidebar-brand-text align-middle">
                {{ getConfig('config_app_name') ?? '' }}
            </span>
            <svg class="sidebar-brand-icon align-middle" width="32px" height="32px" viewBox="0 0 24 24" fill="none"
                stroke="#FFFFFF" stroke-width="1.5" stroke-linecap="square" stroke-linejoin="miter" color="#FFFFFF"
                style="margin-left: -3px">
                <path d="M12 4L20 8.00004L12 12L4 8.00004L12 4Z"></path>
                <path d="M20 12L12 16L4 12"></path>
                <path d="M20 16L12 20L4 16"></path>
            </svg>
        </a>

        <div class="sidebar-user">
            <div class="d-flex justify-content-center">
                <div class="flex-shrink-0">
                    <img src="{{ Auth::user()->profile_pic }}" class="avatar img-fluid rounded me-1"
                        alt="{{ Auth::user()->name }}" />
                </div>
                <div class="flex-grow-1 ps-2">
                    <a class="sidebar-user-title dropdown-toggle" href="#" data-bs-toggle="dropdown"
                        style="text-wrap: balance;">
                        {{ Auth::user()->name }}
                    </a>
                    <div class="dropdown-menu dropdown-menu-start">
                        <a class="dropdown-item" href="{{ route('profile.index') }}"><i class="align-middle me-1"
                                data-feather="user"></i>
                            Profile</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="{{ route('get.logout') }}">Log out</a>
                    </div>

                </div>
            </div>
        </div>

        <ul class="sidebar-nav">
            <li class="sidebar-item {{ isActive('dashboard') }}">
                <a class="sidebar-link" href="{{ route('dashboard') }}">
                    <i class="align-middle" data-feather="home"></i>
                    <span class="align-middle">Dashboard</span>
                </a>
            </li>
            <li
                class="sidebar-item {{ request()->is('home-slider/*') || request()->is('home-slider/') ? 'active' : '' }}">
                <a data-bs-target="#home" data-bs-toggle="collapse"
                    class="sidebar-link {{ request()->is('home-slider/*') || request()->is('home-slider/') ? '' : 'collapsed' }}"
                    aria-expanded="{{ request()->is('master/group/*') || request()->is('master/unit/*') ? 'true' : 'false' }}">
                    <i class="align-middle" data-feather="file-text"></i>
                    <span class="align-middle">Home</span>
                </a>
                <ul id="home"
                    class="sidebar-dropdown list-unstyled collapse {{ request()->is('home-slider/*') || request()->is('home-slider/') ? '' : 'collapsed' }} {{ request()->is('home-slider/*') || request()->is('home-slider/') ? 'show' : '' }}"
                    data-bs-parent="#sidebar">
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ route('home.sliders.index') }}">Home Slider</a>
                    </li>
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ route('features.index') }}">Features</a>
                    </li>
                </ul>
            </li>
            <li class="sidebar-item {{ request()->is('video/*') || request()->is('video/') ? 'active' : '' }}">
                <a data-bs-target="#video" data-bs-toggle="collapse"
                    class="sidebar-link {{ request()->is('video/*') || request()->is('video/') ? '' : 'collapsed' }}"
                    aria-expanded="{{ request()->is('video/*') || request()->is('video/*') ? 'true' : 'false' }}">
                    <i class="align-middle" data-feather="video"></i>
                    <span class="align-middle">Manage Video</span>
                </a>
                <ul id="video"
                    class="sidebar-dropdown list-unstyled collapse {{ request()->is('video/*') || request()->is('video/') ? '' : 'collapsed' }} {{ request()->is('video/*') || request()->is('video/') ? 'show' : '' }}"
                    data-bs-parent="#sidebar">
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ route('video.index') }}">Video</a>
                    </li>
                </ul>
            </li>

            <li class="sidebar-item {{ request()->is('users/*') || request()->is('users/') ? 'active' : '' }}">
                <a data-bs-target="#users" data-bs-toggle="collapse"
                    class="sidebar-link {{ request()->is('users/*') || request()->is('users/') ? '' : 'collapsed' }}"
                    aria-expanded="{{ request()->is('users/*') || request()->is('users/*') ? 'true' : 'false' }}">
                    <i class="align-middle" data-feather="users"></i>
                    <span class="align-middle">Manage Users</span>
                </a>
                <ul id="users"
                    class="sidebar-dropdown list-unstyled collapse {{ request()->is('users/*') || request()->is('users/') ? '' : 'collapsed' }} {{ request()->is('users/*') || request()->is('users/') ? 'show' : '' }}"
                    data-bs-parent="#sidebar">
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ route('user.index', ['type' => 'parents']) }}">Parents</a>
                    </li>
                </ul>

                <ul id="users"
                    class="sidebar-dropdown list-unstyled collapse {{ request()->is('users/*') || request()->is('users/') ? '' : 'collapsed' }} {{ request()->is('users/*') || request()->is('users/') ? 'show' : '' }}"
                    data-bs-parent="#sidebar">
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ route('user.index', ['type' => 'teachers']) }}">Teachers</a>
                    </li>
                </ul>
            <li class="sidebar-item {{ request()->is('school/') ? 'active' : '' }}">
                <a class="sidebar-link" href="{{ route('school.index') }}">
                    <i class="align-middle" data-feather="book-open"></i>
                    <span class="align-middle">School</span>
                </a>
            </li>

            <li class="sidebar-item {{ request()->is('avatar/') ? 'active' : '' }}">
                <a class="sidebar-link" href="{{ route('admin.avatar') }}">
                    <i class="align-middle" data-feather="smile"></i>
                    <span class="align-middle">Avatar</span>
                </a>
            </li>
            <li class="sidebar-item {{ request()->is('notification/') ? 'active' : '' }}">
                <a class="sidebar-link" href="{{ route('admin.notification') }}">
                    <i class="align-middle" data-feather="bell"></i>
                    <span class="align-middle">Notification</span>
                </a>
            </li>
            <li class="sidebar-item {{ request()->is('pages/') ? 'active' : '' }}">
                <a class="sidebar-link" href="{{ route('pages.index') }}">
                    <i class="align-middle" data-feather="layout"></i>
                    <span class="align-middle">Pages</span>
                </a>
            </li>

        </ul>
    </div>
</nav>
