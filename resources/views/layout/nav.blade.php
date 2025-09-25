<!-- ======= Sidebar ======= -->
<aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

        <!-- Dashboard -->
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <i class="bi bi-grid"></i>
                <span>Dashboard</span>
            </a>
        </li>

        @auth
            @if (Auth::user()->role === 'admin')
                <!-- User -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.user.*') ? 'active' : '' }}"
                        href="{{ route('admin.user.index') }}">
                        <i class="bi bi-people"></i>
                        <span>User</span>
                    </a>
                </li>

                <!-- Member -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.member.*') ? 'active' : '' }}"
                        href="{{ route('admin.member.index') }}">
                        <i class="bi bi-person-check"></i>
                        <span>Member</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}"
                        href="{{ route('admin.orders.index') }}">
                        <i class="bi bi-cart-check"></i><span> Pesanan</span>
                    </a>
                </li>

                <!-- Barang -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.barang.*') ? 'active' : '' }}"
                        href="{{ route('admin.barang.index') }}">
                        <i class="bi bi-box"></i>
                        <span>Barang</span>
                    </a>
                </li>
            @else
                <!-- Buat Pesanan -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('users.orders.create') ? 'active' : '' }}"
                        href="{{ route('users.orders.create') }}">
                        <i class="bi bi-box-seam"></i>
                        <span>Buat Pesanan</span>
                    </a>
                </li>

                <!-- Riwayat Pesanan -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('users.orders.index') ? 'active' : '' }}"
                        href="{{ route('users.orders.index') }}">
                        <i class="bi bi-clock-history"></i>
                        <span>Riwayat Pesanan</span>
                    </a>
                </li>

                <!-- Pembayaran -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('users.orders.show') ? 'active' : '' }}"
                        href="{{ route('users.orders.index') }}">
                        <i class="bi bi-credit-card"></i>
                        <span>Pembayaran</span>
                    </a>
                </li>
            @endif
        @endauth

        <!-- Logout -->
        <li class="nav-item mt-3">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-danger w-100">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        </li>

    </ul>

</aside>
<!-- End Sidebar-->
