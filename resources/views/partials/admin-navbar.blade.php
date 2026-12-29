
<nav class="app-header navbar navbar-expand bg-body">

    <div class="container-fluid">

        {{-- Left Navbar --}}
        <ul class="navbar-nav">

            <li class="nav-item">
                <a class="nav-link"
                   data-lte-toggle="sidebar"
                   href="#"
                   role="button">
                    <i class="bi bi-list"></i>
                </a>
            </li>

            <li class="nav-item d-none d-md-block">
                <a href="{{ route('admin.dashboard') }}" class="nav-link">
                    Dashboard
                </a>
            </li>

        </ul>

        {{-- Search --}}
        <form class="navbar-search d-none d-xl-block ms-3">
            <div class="navbar-search-field">
                <input type="search"
                       class="form-control"
                       placeholder="Search...">

                <button class="navbar-search-submit" type="submit">
                    <i class="bi bi-search"></i>
                </button>
            </div>
        </form>

        {{-- Right Navbar --}}
        <ul class="navbar-nav ms-auto">

            {{-- Notifications --}}
            <li class="nav-item dropdown">
                <a class="nav-link"
                   data-bs-toggle="dropdown"
                   href="#">
                    <i class="bi bi-bell-fill"></i>
                    <span class="navbar-badge badge text-bg-warning">15</span>
                </a>

                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                    <span class="dropdown-item dropdown-header">
                        15 Notifications
                    </span>
                    <div class="dropdown-divider"></div>

                    <a href="#" class="dropdown-item">
                        <i class="bi bi-envelope me-2"></i>
                        New messages
                    </a>
                </div>
            </li>

            {{-- Fullscreen --}}
            <li class="nav-item">
                <a class="nav-link"
                   href="#"
                   data-lte-toggle="fullscreen">
                    <i data-lte-icon="maximize"
                       class="bi bi-arrows-fullscreen"></i>

                    <i data-lte-icon="minimize"
                       class="bi bi-fullscreen-exit d-none"></i>
                </a>
            </li>

            {{-- Theme --}}
            <li class="nav-item dropdown">
                <a class="nav-link"
                   href="#"
                   data-bs-toggle="dropdown">
                    <i class="bi bi-sun-fill"
                       data-lte-theme-icon="light"></i>
                    <i class="bi bi-moon-fill d-none"
                       data-lte-theme-icon="dark"></i>
                    <i class="bi bi-circle-half d-none"
                       data-lte-theme-icon="auto"></i>
                </a>

                <ul class="dropdown-menu dropdown-menu-end">

                    <li>
                        <button class="dropdown-item"
                                data-bs-theme-value="light">
                            Light
                        </button>
                    </li>

                    <li>
                        <button class="dropdown-item"
                                data-bs-theme-value="dark">
                            Dark
                        </button>
                    </li>

                    <li>
                        <button class="dropdown-item"
                                data-bs-theme-value="auto">
                            Auto
                        </button>
                    </li>

                </ul>
            </li>

            {{-- User Menu --}}
            <li class="nav-item dropdown user-menu">

                <a href="#"
                   class="nav-link dropdown-toggle"
                   data-bs-toggle="dropdown">

                    <img src="{{ asset('assets/img/user2-160x160.jpg') }}"
                         class="user-image rounded-circle shadow"
                         alt="User">

                    <span class="d-none d-xl-inline">
                        {{ Auth::user()->name }}
                    </span>

                </a>

                <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">

                    <li class="user-header text-bg-primary">

                        <img src="{{ asset('assets/img/user2-160x160.jpg') }}"
                             class="rounded-circle shadow"
                             alt="User">

                        <p>
                            {{ Auth::user()->email }}
                        </p>

                    </li>

                    <li class="user-footer d-flex justify-content-between align-items-center">
                        <a href="#" class="btn btn-outline-secondary">
                            Profile
                        </a>

                        <form method="POST" action="{{ route('logout') }}" class="m-0">
                            @csrf

                            <button type="submit"
                                    class="btn btn-outline-danger float-end">
                                Sign out
                            </button>
                        </form>
                    </li>

                </ul>

            </li>

        </ul>

    </div>
</nav>
