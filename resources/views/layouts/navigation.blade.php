            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" 
                       href="{{ route('home') }}">Home</a>
                </li>

                {{-- Ganti menu Ruangan => Pinjaman (Pinjam Uang) --}}
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="pinjamanDropdown" data-bs-toggle="dropdown">
                        Pinjaman
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('pinjem.create') }}">Ajukan Pinjaman</a></li>
                        <li><a class="dropdown-item" href="{{ route('pinjem.status') }}">Status Pinjaman</a></li>
                    </ul>
                </li>

                {{-- Menu Rekber --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('rekber*') ? 'active' : '' }}" 
                       href="{{ route('rekber.index') }}">Rekber</a>
                </li>

                @if(Auth::user()->isAdmin())
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.dashboard') }}">Admin Dashboard</a>
                </li>
                @endif

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" 
                       href="{{ route('profile.index') }}">Profile</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('helpdesk') ? 'active' : '' }}" href="{{ route('helpdesk') }}">
                        Helpdesk
                    </a>
                </li>
            </ul>