<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>
        @hasSection('title')
            @yield('title') ·
        @endif{{ config('app.name', 'Keystone') }}
    </title>

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>

<body>
    <div class="page">

        {{-- Sidebar --}}
        <aside class="navbar navbar-vertical navbar-expand-lg bg-dark" data-bs-theme="dark">
            <div class="container-fluid">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-menu"
                    aria-controls="sidebar-menu" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <a href="{{ route('home') }}" class="navbar-brand">
                    {{ config('app.name', 'Keystone') }}
                </a>

                <div class="collapse navbar-collapse" id="sidebar-menu">
                    <ul class="navbar-nav pt-lg-3">
                        <li class="nav-item {{ request()->routeIs('home') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('home') }}">
                                <span class="nav-link-title">Dashboard</span>
                            </a>
                        </li>

                        @can('view departments')
                            <li class="nav-item {{ request()->routeIs('departments.*') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('departments.index') }}">
                                    <span class="nav-link-title">Departments</span>
                                </a>
                            </li>
                        @endcan

                        @can('manage departments')
                            <li class="nav-item {{ request()->routeIs('branches.*') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('branches.index') }}">
                                    <span class="nav-link-title">Branches</span>
                                </a>
                            </li>
                        @endcan

                        {{-- Each module has its own file in layouts/menu --}}
                        @foreach (['profile', 'employees', 'projects', 'tasks', 'attendance', 'timesheets', 'recruitment', 'internships', 'payroll', 'payslips', 'invoices', 'documents', 'events', 'announcements', 'reports', 'users'] as $menu)
                            @includeIf('layouts.menu.' . $menu)
                        @endforeach
                    </ul>
                </div>
            </div>
        </aside>

        <div class="page-wrapper">

            {{-- Top bar --}}
            <header class="navbar navbar-expand-md d-print-none">
                <div class="container-xl">
                    <div class="navbar-nav flex-row ms-auto">
                        @php($unreadCount = Auth::user()->unreadNotifications()->count())
                        <div class="nav-item me-3">
                            <a href="{{ route('notifications.index') }}" class="nav-link px-2"
                                aria-label="Notifications">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="icon" aria-hidden="true">
                                    <path
                                        d="M10 5a2 2 0 1 1 4 0a7 7 0 0 1 4 6v3a4 4 0 0 0 2 3h-16a4 4 0 0 0 2 -3v-3a7 7 0 0 1 4 -6" />
                                    <path d="M9 17v1a3 3 0 0 0 6 0v-1" />
                                </svg>
                                @if ($unreadCount > 0)
                                    <span class="badge bg-red text-red-fg ms-1">{{ $unreadCount }}</span>
                                @endif
                            </a>
                        </div>

                        <div class="nav-item dropdown">
                            <a href="#" class="nav-link d-flex lh-1 p-0 px-2" data-bs-toggle="dropdown"
                                aria-label="Open user menu">
                                <span
                                    class="avatar avatar-sm">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                                <div class="d-none d-xl-block ps-2">
                                    <div>{{ Auth::user()->name }}</div>
                                    <div class="mt-1 small text-secondary">{{ Auth::user()->email }}</div>
                                </div>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Logout</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            {{-- Page header --}}
            <div class="page-header d-print-none">
                <div class="container-xl">
                    <div class="row g-2 align-items-center">
                        <div class="col">
                            <h2 class="page-title">@yield('title')</h2>
                        </div>
                        <div class="col-auto ms-auto">
                            @yield('actions')
                        </div>
                    </div>
                </div>
            </div>

            {{-- Page body --}}
            <div class="page-body">
                <div class="container-xl">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">{{ session('status') }}</div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
                    @endif

                    @yield('content')
                </div>
            </div>

        </div>
    </div>
</body>

</html>
