<nav class="navbar navbar-expand navbar-light navbar-bg">
    <a class="sidebar-toggle js-sidebar-toggle">
        <i class="hamburger align-self-center"></i>
    </a>
    <a class="btn btn-primary btn-md mx-5" href="{{ route('profile.index') }}">Edit Profile</a>
    <div class="navbar-collapse collapse">
        <ul class="navbar-nav navbar-align">
            <li class="nav-item dropdown">
                <a class="nav-flag dropdown-toggle" href="#" id="languageDropdown" data-bs-toggle="dropdown">
                    <img src="https://demo.adminkit.io/img/flags/in.png" alt="English" />
                </a>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-icon pe-md-0 dropdown-toggle" href="#" data-bs-toggle="dropdown">
                    <img src="{{Auth::user()->profile_pic}}" class="avatar img-fluid rounded"
                        alt="{{Auth::user()->name}}" />
                </a>
                <div class="dropdown-menu dropdown-menu-end">
                    <a class="dropdown-item" href="{{ route('profile.index') }}"><i class="align-middle me-1"
                            data-feather="user"></i> Profile</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="{{route('get.logout')}}"><i class="align-middle me-1"
                            data-feather="log-out"></i> Log out</a>
                </div>
            </li>
        </ul>
    </div>
</nav>
