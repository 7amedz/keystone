@can('manage users')
    <li class="nav-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('users.index') }}">
            <span class="nav-link-title">Users</span>
        </a>
    </li>
@endcan
