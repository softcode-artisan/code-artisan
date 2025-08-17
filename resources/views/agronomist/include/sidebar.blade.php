            <div class="main-sidebar sidebar-style-2">
                <aside id="sidebar-wrapper">
                <div class="sidebar-brand">
                    <a href="{{ url('agronomist/dashboard') }}"> <img alt="image" src="{{asset('static/assets/img/logo.png')}}" class="header-logo" /> <span
                        class="logo-name">AGROVET</span>
                    </a>
                </div>
                <ul class="sidebar-menu">
                    <li class="menu-header">Main</li>

                    <li class="dropdown active">
                    <a href="{{ url('agronomist/dashboard') }}" class="nav-link"><i data-feather="monitor"></i><span>Dashboard</span></a>
                    </li>
                    <li><a class="nav-link" href="{{ url('categories') }}"><i data-feather="git-pull-request"></i><span>categories</span></a></li>
                    <li><a class="nav-link" href="{{ url('products') }}"><i data-feather="slack"></i><span>Products</span></a></li>
                    <li><a class="nav-link" href="{{ url('sales') }}"><i data-feather="dollar-sign"></i><span>Sales</span></a></li>

                    <li class="menu-header">Product Reports</li>
                    <li class="dropdown">
                    <a href="#" class="menu-toggle nav-link has-dropdown"><i
                        data-feather="file"></i><span>Product Reports</span></a>
                    <ul class="dropdown-menu">
                        <li><a class="nav-link" href="{{ url('reports/products') }}">All Product</a></li>
                        <li><a class="nav-link" href="{{ url('reports/out-of-stock-products') }}">Out of Stock</a></li>
                        <li><a class="nav-link" href="{{ url('products/expired') }}">Product Expired</a></li>
                    </ul>
                    </li>
                
                    <li class="menu-header">Sale Reports</li>
                    <li class="dropdown">
                    <a href="#" class="menu-toggle nav-link has-dropdown"><i
                        data-feather="file"></i><span>Sale Reports</span></a>
                    <ul class="dropdown-menu">
                        <li><a class="nav-link" href="{{ url('reports/sales') }}">All Sale</a></li>
                        <li><a class="nav-link" href="{{ url('products/top-sale') }}">Top Sale</a></li>
                        {{-- <li><a class="nav-link" href="{{ url('reports/products') }}">Data Widgets</a></li> --}}
                    </ul>
                    </li>
                    <li class="menu-header">Charts</li>

                    <li class="dropdown">
                    <a href="#" class="menu-toggle nav-link has-dropdown"><i
                        data-feather="pie-chart"></i><span>Charts</span></a>
                    <ul class="dropdown-menu">
                        <li><a class="nav-link" href="{{ url('products/top') }}">Top Product</a></li>
                    </ul>
                    </li>

                    <li class="menu-header">Session</li>

                    <li>
                        <a href="{{ url('logout') }}" class="nav-link has-icon text-danger"> <i class="fas fa-sign-out-alt"></i>
                        Logout
                        </a>
                    </li>
                </ul>
                </aside>
            </div>