<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav">
        <li class="nav-item {{ request()->is('/') ? 'active' : '' }}">
            <a class="nav-link" href="{{ url('/') }}">
                <i class="mdi mdi-home menu-icon"></i>
                <span class="menu-title">Dashboard</span>
            </a>
        </li>
        
        <li class="nav-item {{ request()->is('blank-page') ? 'active' : '' }}">
            <a class="nav-link" href="{{ url('/blank-page') }}">
                <i class="mdi mdi-file-outline menu-icon"></i>
                <span class="menu-title">Blank Page</span>
            </a>
        </li>
        
        <li class="nav-item {{ request()->is('hewan*') ? 'active' : '' }}">
            <a class="nav-link" href="#">
                <i class="mdi mdi-paw menu-icon"></i>
                <span class="menu-title">Data Hewan</span>
            </a>
        </li>
        
        <li class="nav-item {{ request()->is('rekam-medis*') ? 'active' : '' }}">
            <a class="nav-link" href="#">
                <i class="mdi mdi-medical-bag menu-icon"></i>
                <span class="menu-title">Rekam Medis</span>
            </a>
        </li>
        
        <li class="nav-item">
            <a class="nav-link" href="#">
                <i class="mdi mdi-cog menu-icon"></i>
                <span class="menu-title">Settings</span>
            </a>
        </li>
    </ul>
</nav>
