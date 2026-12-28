@can('manage recruitment')
    <li class="nav-item {{ request()->routeIs('job-openings.*', 'job-applications.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('job-openings.index') }}">
            <span class="nav-link-title">Job openings</span>
        </a>
    </li>
@endcan
