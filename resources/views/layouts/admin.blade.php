<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>@yield('title', 'Admin') - {{ config('app.name') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <nav class="navbar navbar-expand-lg navbar-vintage">
            <div class="container-fluid px-4">
                <a class="navbar-brand fw-bold" href="{{ route('admin.dashboard') }}">Store Admin</a>
                <div class="ms-auto d-flex align-items-center gap-3">
                    <a href="{{ route('home') }}">Storefront</a>
                    <div class="dropdown">
                        <a class="profile-toggle dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="profile-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                            <span>{{ auth()->user()->name }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            @if(\App\Models\FeatureFlag::enabled('profile_update'))
                                <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a></li>
                                <li><a class="dropdown-item" href="{{ route('profile.edit') }}#update-password">Change Password</a></li>
                            @endif
                            <li><a class="dropdown-item" href="{{ route('admin.orders.index') }}">Orders</a></li>
                            @if(\App\Models\FeatureFlag::enabled('coupons'))
                                <li><a class="dropdown-item" href="{{ route('admin.coupons.index') }}">Coupons</a></li>
                            @endif
                            <li><a class="dropdown-item" href="{{ route('admin.features.index') }}">Feature Settings</a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.footer.edit') }}">Footer</a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.settings.edit') }}">Settings</a></li>
                            @if(auth()->user()->isSuperAdmin())
                                <li><a class="dropdown-item" href="{{ route('admin.users.index') }}">Users</a></li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>
        <div class="container-fluid">
            <div class="row">
                <aside class="col-lg-2 sidebar-vintage p-3">
                    <div class="sidebar-brand mb-3">
                        <div class="kicker">Admin Panel</div>
                        <div class="fw-bold">Management</div>
                    </div>
                    <nav class="admin-sidebar-nav">
                        <div class="sidebar-section-label">Overview</div>
                        <a class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a>

                        <div class="sidebar-section-label">Catalog</div>
                        <a class="sidebar-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">Categories</a>
                        <a class="sidebar-link {{ request()->routeIs('admin.brands.*') ? 'active' : '' }}" href="{{ route('admin.brands.index') }}">Brands</a>
                        <a class="sidebar-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}">Products</a>
                        <a class="sidebar-link {{ request()->routeIs('admin.hero.*') ? 'active' : '' }}" href="{{ route('admin.hero.edit') }}">Homepage Hero</a>
                        <a class="sidebar-link {{ request()->routeIs('admin.advertisement.*') ? 'active' : '' }}" href="{{ route('admin.advertisement.edit') }}">Advertisement Bar</a>

                        <div class="sidebar-section-label">Sales</div>
                        <a class="sidebar-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}">Orders</a>
                        @if(\App\Models\FeatureFlag::enabled('coupons'))
                            <a class="sidebar-link {{ request()->routeIs('admin.coupons.*') ? 'active' : '' }}" href="{{ route('admin.coupons.index') }}">Coupons</a>
                        @endif
                        @if(\App\Models\FeatureFlag::enabled('reports'))
                            <a class="sidebar-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" href="{{ route('admin.reports.index') }}">Reports</a>
                        @endif

                        <div class="sidebar-section-label">System</div>
                        @if(auth()->user()->isSuperAdmin())
                            <a class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">Users</a>
                        @endif
                        <a class="sidebar-link {{ request()->routeIs('admin.features.*') ? 'active' : '' }}" href="{{ route('admin.features.index') }}">Features</a>
                        <a class="sidebar-link {{ request()->routeIs('admin.footer.*') ? 'active' : '' }}" href="{{ route('admin.footer.edit') }}">Footer</a>
                        <a class="sidebar-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}" href="{{ route('admin.settings.edit') }}">Settings</a>
                    </nav>
                </aside>
                <main class="col-lg-10 p-4">
                    @if(session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
                    @yield('content')
                </main>
            </div>
        </div>
    </body>
</html>
