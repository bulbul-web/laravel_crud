
<aside class="app-sidebar bg-body-secondary shadow"
       data-bs-theme="dark">

    {{-- Brand --}}
    <div class="sidebar-brand">

        <a href="{{ route('admin.dashboard') }}" class="brand-link">

            <img src="{{ asset('assets/img/AdminLTELogo.png') }}"
                 alt="Logo"
                 class="brand-image opacity-75 shadow">

            <span class="brand-text fw-light">
                Playvanaa Admin
            </span>

        </a>

    </div>

    {{-- Sidebar Search --}}
    <div class="sidebar-search">
        <input type="search"
               class="form-control form-control-sm"
               placeholder="Filter menu..."
               data-lte-toggle="sidebar-search"
               data-lte-target="#navigation">
    </div>

    {{-- Sidebar Menu --}}
    <div class="sidebar-wrapper">

        <nav class="mt-2">

            <ul class="nav sidebar-menu flex-column"
                data-lte-toggle="treeview"
                data-accordion="false"
                id="navigation">

                {{-- Dashboard --}}
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}"
                       class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">

                        <i class="nav-icon bi bi-speedometer"></i>

                        <p>Dashboard</p>

                    </a>
                </li>

                {{-- Users --}}
                <li class="nav-item">
                    <a href="#"
                       class="nav-link">

                        <i class="nav-icon bi bi-people"></i>

                        <p>
                            Users
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>

                    </a>

                    <ul class="nav nav-treeview">

                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>All Users</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Add User</p>
                            </a>
                        </li>

                    </ul>
                </li>

                {{-- Matches --}}
                <li class="nav-item">
                    <a href="#" class="nav-link">

                        <i class="nav-icon bi bi-trophy"></i>

                        <p>Matches</p>

                    </a>
                </li>

                {{-- Settings --}}
                <li class="nav-item">
                    <a href="#" class="nav-link">

                        <i class="nav-icon bi bi-gear"></i>

                        <p>Settings</p>

                    </a>
                </li>

            </ul>

        </nav>

    </div>

</aside>
