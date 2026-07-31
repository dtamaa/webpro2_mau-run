<nav x-data="{ open: false }" class="sticky top-0 z-50 bg-canvas border-b border-hairline h-16">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 h-full">
        <div class="flex justify-between items-center h-full">
            <div class="flex items-center gap-8">
                <a href="{{ auth()->check() ? route('dashboard') : url('/') }}">
                    <img src="{{ asset('assets/logo.png') }}" alt="MauRun" class="h-[60px]">
                </a>
                @auth
                <div class="hidden sm:flex items-center gap-6">
                    <a href="{{ route('dashboard') }}" class="text-body-md text-body hover:text-ink transition-colors {{ request()->routeIs('dashboard') ? 'text-ink font-medium' : '' }}">
                        Dashboard
                    </a>
                    @if(Auth::user()->isAdmin())
                        <a href="{{ route('events.index') }}" class="text-body-md text-body hover:text-ink transition-colors {{ request()->routeIs('events.index') || request()->routeIs('events.create') || request()->routeIs('events.edit') ? 'text-ink font-medium' : '' }}">
                            Events
                        </a>
                        <a href="{{ route('events.semuaPeserta') }}" class="text-body-md text-body hover:text-ink transition-colors {{ request()->routeIs('events.semuaPeserta') || request()->routeIs('events.participants') ? 'text-ink font-medium' : '' }}">
                            Peserta
                        </a>
                    @else
                        <a href="{{ route('events.daftarSaya') }}" class="text-body-md text-body hover:text-ink transition-colors {{ request()->routeIs('events.daftarSaya') ? 'text-ink font-medium' : '' }}">
                            Daftar Saya
                        </a>
                    @endif
                    <a href="{{ route('profil.index') }}" class="text-body-md text-body hover:text-ink transition-colors {{ request()->routeIs('profil.*') ? 'text-ink font-medium' : '' }}">
                        Profile
                    </a>
                </div>
                @endauth
            </div>

            @auth
            <div class="hidden sm:flex items-center gap-4">
                <span class="text-body-md text-muted">{{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="bg-primary text-on-primary px-4 py-2 rounded-lg text-button font-haas hover:bg-primary-active transition-colors">
                        Log Out
                    </button>
                </form>
            </div>
            @else
            <div class="hidden sm:flex items-center gap-4">
                <a href="{{ route('login') }}" class="text-body-md text-body hover:text-ink transition-colors">Log in</a>
                <a href="{{ route('register.peserta') }}" class="bg-primary text-on-primary px-6 py-2.5 rounded-lg text-button font-haas hover:bg-primary-active transition-colors">
                    Sign up
                </a>
            </div>
            @endauth

            <div class="sm:hidden flex items-center">
                <button @click="open = ! open" class="p-2 rounded-md text-muted hover:text-ink hover:bg-surface-soft transition-colors">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-canvas border-b border-hairline">
        @auth
        <div class="px-6 py-4 space-y-3">
            <a href="{{ route('dashboard') }}" class="block text-body-md text-body hover:text-ink transition-colors">Dashboard</a>
            @if(Auth::user()->isAdmin())
                <a href="{{ route('events.index') }}" class="block text-body-md text-body hover:text-ink transition-colors">Events</a>
                <a href="{{ route('events.semuaPeserta') }}" class="block text-body-md text-body hover:text-ink transition-colors">Peserta</a>
            @else
                <a href="{{ route('events.daftarSaya') }}" class="block text-body-md text-body hover:text-ink transition-colors">Daftar Saya</a>
            @endif
            <a href="{{ route('profil.index') }}" class="block text-body-md text-body hover:text-ink transition-colors">Profile</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-body-md text-body hover:text-ink transition-colors">Log Out</button>
            </form>
        </div>
        @else
        <div class="px-6 py-4 space-y-3">
            <a href="{{ route('login') }}" class="block text-body-md text-body hover:text-ink transition-colors">Log in</a>
            <a href="{{ route('register.peserta') }}" class="block text-body-md text-body hover:text-ink transition-colors">Sign up</a>
        </div>
        @endauth
    </div>
</nav>
