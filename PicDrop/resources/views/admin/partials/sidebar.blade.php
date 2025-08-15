<div class="sidebar" id="sidebar">
    <div class="sidebar-inner slimscroll">
        <div id="sidebar-menu" class="sidebar-menu">
            <ul>
                <li class="menu-title">
                    <span>Main Menu</span>
                </li>

                <li class="{{ Route::is('admin.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('admin.dashboard') }}"><i class="feather-grid"></i><span>Dashboard</span></a>
                </li>

                <li class="{{ Route::is('admin.users') ? 'active' : '' }}">
                    <a href="{{ route('admin.users') }}"><i class="fas fa-chalkboard-teacher"></i><span>Users</span></a>
                </li>

                <li class="{{ Route::is('admin.service') ? 'active' : '' }}">
                    <a href="{{ route('admin.service') }}"><i class="fa fa-tools"></i><span>Services</span></a>
                </li>
                <li class="{{ Route::is('admin.pages') ? 'active' : '' }}">
                    <a href="{{ route('admin.pages') }}"><i class="fa fa-layer-group"></i><span>Pages</span></a>
                </li>

                <li class="{{ Route::is('admin.setting') ? 'active open' : '' }}">
                    <a href="{{ route('admin.setting') }}"><i class="fas fa-cog"></i><span>Setting</span></a>
                </li>

                <li class="submenu">
                    <a href="#"><i class="fas fa-graduation-cap"></i> <span> Level</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="#">Level</a></li>
                        <li><a href="#">Level</a></li>
                        <li><a href="#">Level</a></li>
                        <li><a href="#">Level</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</div>
