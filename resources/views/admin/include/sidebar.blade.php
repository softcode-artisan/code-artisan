      <div class="main-sidebar sidebar-style-2">
        <aside id="sidebar-wrapper">
          <div class="sidebar-brand">
            <a href="{{ url('admin/dashboard') }}"> <img alt="image" src="{{asset('static/assets/img/logo.png')}}" class="header-logo" /> <span
                        class="logo-name">AGROVET</span>
                    </a>
          </div>
          <ul class="sidebar-menu">
            <li class="menu-header">Main</li>

            <li class="dropdown active">
              <a href="{{ url('admin/dashboard') }}" class="nav-link"><i data-feather="monitor"></i><span>Dashboard</span></a>
            </li>
            <li><a class="nav-link" href="{{ url('users') }}"><i data-feather="users"></i><span>Users</span></a></li>

             {{-- <li class="menu-header">UI Elements</li> --}}
            {{-- <li><a class="nav-link" href="blank.html"><i data-feather="file"></i><span></span></a></li> --}}
            <li class="menu-header">Session</li>

            <li>
                <a href="{{ url('logout') }}" class="nav-link has-icon text-danger"> <i class="fas fa-sign-out-alt"></i>
                Logout
                </a>
            </li>
          </ul>
        </aside>
      </div>
