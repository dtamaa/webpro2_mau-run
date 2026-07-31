<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'MauRun') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="font-haas antialiased bg-canvas text-ink h-full">
    <div class="min-h-full flex flex-col">
        <nav class="sticky top-0 z-50 h-16 border-b border-hairline bg-canvas">
            <div class="max-w-7xl mx-auto px-6 lg:px-8 h-full flex items-center justify-between">
                <img src="{{ asset('assets/logo.png') }}" alt="MauRun" class="h-[60px]">
                <div class="flex items-center gap-4">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="bg-primary text-on-primary px-6 py-2.5 rounded-lg text-button font-haas hover:bg-primary-active transition-colors">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="text-body-md text-body hover:text-ink transition-colors">Log in</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register.peserta') }}" class="bg-primary text-on-primary px-6 py-2.5 rounded-lg text-button font-haas hover:bg-primary-active transition-colors">
                                    Sign up
                                </a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </nav>

        <main class="flex-1">
            @if(file_exists(public_path('assets/banner.png')))
            <section class="relative h-[500px] overflow-hidden">
                <img src="{{ asset('assets/banner.png') }}" alt="MauRun Banner" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-r from-black/60 to-transparent"></div>
                <div class="absolute inset-0 flex items-center">
                    <div class="max-w-7xl mx-auto px-6 lg:px-8 w-full">
                        <div class="max-w-2xl">
                            <h1 class="text-display-lg text-white font-haas leading-tight mb-6">
                                Run Together.<br>Go Further.
                            </h1>
                            <p class="text-body-md text-white/80 max-w-xl mb-10 leading-relaxed">
                                MauRun connects runners with the best running events. Register, track, and be part of a community that moves forward together.
                            </p>
                            <div class="flex items-center gap-4">
                                @guest
                                    <a href="{{ route('register.peserta') }}" class="bg-primary text-on-primary px-8 py-3 rounded-lg text-button font-haas hover:bg-primary-active transition-colors inline-block">
                                        Get Started Free
                                    </a>
                                    <a href="{{ route('login') }}" class="border border-white/30 text-white px-8 py-3 rounded-lg text-button font-haas hover:bg-white/10 transition-colors inline-block">
                                        Log In
                                    </a>
                                @else
                                    <a href="{{ route('dashboard') }}" class="bg-primary text-on-primary px-8 py-3 rounded-lg text-button font-haas hover:bg-primary-active transition-colors inline-block">
                                        Go to Dashboard
                                    </a>
                                @endguest
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            @else
            <section class="py-section">
                <div class="max-w-7xl mx-auto px-6 lg:px-8">
                    <div class="max-w-3xl">
                        <h1 class="text-display-lg text-ink font-haas leading-tight mb-6">
                            Run Together.<br>Go Further.
                        </h1>
                        <p class="text-body-md text-body max-w-xl mb-10 leading-relaxed">
                            MauRun connects runners with the best running events. Register, track, and be part of a community that moves forward together.
                        </p>
                        <div class="flex items-center gap-4">
                            @guest
                                <a href="{{ route('register.peserta') }}" class="bg-primary text-on-primary px-8 py-3 rounded-lg text-button font-haas hover:bg-primary-active transition-colors inline-block">
                                    Get Started Free
                                </a>
                                <a href="{{ route('login') }}" class="px-8 py-3 rounded-lg border border-hairline text-ink text-button font-haas hover:bg-surface-soft transition-colors inline-block">
                                    Log In
                                </a>
                            @else
                                <a href="{{ route('dashboard') }}" class="bg-primary text-on-primary px-8 py-3 rounded-lg text-button font-haas hover:bg-primary-active transition-colors inline-block">
                                    Go to Dashboard
                                </a>
                            @endguest
                        </div>
                    </div>
                </div>
            </section>
            @endif

            @if(isset($events) && $events->isNotEmpty())
            <section class="py-section">
                <div class="max-w-7xl mx-auto px-6 lg:px-8">
                    <div class="text-center mb-16">
                        <h2 class="text-display-md text-ink font-haas mb-4">Event Tersedia</h2>
                        <p class="text-body-md text-body max-w-lg mx-auto">Daftar dan ikuti event lari terdekat.</p>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        @foreach($events as $event)
                        <a href="{{ route('events.show', $event) }}" class="bg-canvas rounded-lg border border-hairline overflow-hidden hover:shadow-md transition-shadow block">
                            @if($event->poster)
                                <img src="{{ Storage::url($event->poster) }}" alt="{{ $event->name }}" class="w-full h-36 object-cover">
                            @else
                                <div class="w-full h-36 bg-signature-coral flex items-center justify-center">
                                    <span class="text-on-primary text-title-md font-haas">{{ $event->name[0] }}</span>
                                </div>
                            @endif
                            <div class="p-5">
                                <span class="text-caption text-muted uppercase tracking-wider">{{ $event->date->format('d M Y') }}</span>
                                <h3 class="text-title-sm text-ink font-haas mt-1 mb-2">{{ $event->name }}</h3>
                                <div class="flex items-center justify-between">
                                    <span class="text-caption text-muted">{{ $event->kota }} | {{ strtoupper($event->jenis) }}</span>
                                    <span class="text-caption text-ink font-medium">Rp{{ number_format($event->registration_fee, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
            </section>
            @endif

            <section class="bg-surface-soft py-section">
                <div class="max-w-7xl mx-auto px-6 lg:px-8">
                    <div class="text-center mb-16">
                        <h2 class="text-display-md text-ink font-haas mb-4">Why MauRun</h2>
                        <p class="text-body-md text-body max-w-lg mx-auto">Everything you need to manage and join running events.</p>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="bg-canvas rounded-lg border border-hairline p-8 text-center">
                            <div class="w-12 h-12 bg-signature-coral rounded-full flex items-center justify-center mx-auto mb-4">
                                <span class="text-on-primary text-title-md font-medium">1</span>
                            </div>
                            <h3 class="text-title-sm text-ink font-haas mb-3">Create Events</h3>
                            <p class="text-body-md text-body">Easy event creation with posters, schedules, and registration management.</p>
                        </div>
                        <div class="bg-canvas rounded-lg border border-hairline p-8 text-center">
                            <div class="w-12 h-12 bg-signature-forest rounded-full flex items-center justify-center mx-auto mb-4">
                                <span class="text-on-primary text-title-md font-medium">2</span>
                            </div>
                            <h3 class="text-title-sm text-ink font-haas mb-3">Track Participants</h3>
                            <p class="text-body-md text-body">Monitor registrations and manage participant capacity in real-time.</p>
                        </div>
                        <div class="bg-canvas rounded-lg border border-hairline p-8 text-center">
                            <div class="w-12 h-12 bg-surface-dark rounded-full flex items-center justify-center mx-auto mb-4">
                                <span class="text-on-primary text-title-md font-medium">3</span>
                            </div>
                            <h3 class="text-title-sm text-ink font-haas mb-3">Join Races</h3>
                            <p class="text-body-md text-body">Discover and register for running events in your area.</p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="bg-signature-coral py-section">
                <div class="max-w-7xl mx-auto px-6 lg:px-8 text-center">
                    <h2 class="text-display-md text-on-primary font-haas mb-4">Ready to Start?</h2>
                    <p class="text-body-md text-on-primary/80 max-w-xl mx-auto mb-8">Join thousands of runners. Create your account today.</p>
                    @guest
                        <a href="{{ route('register.peserta') }}" class="bg-canvas text-ink px-8 py-3 rounded-lg text-button font-haas hover:bg-surface-soft transition-colors inline-block">
                            Sign Up Free
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}" class="bg-canvas text-ink px-8 py-3 rounded-lg text-button font-haas hover:bg-surface-soft transition-colors inline-block">
                            Go to Dashboard
                        </a>
                    @endguest
                </div>
            </section>

            <footer class="bg-canvas border-t border-hairline py-12">
                <div class="max-w-7xl mx-auto px-6 lg:px-8">
                    <div class="flex flex-col items-center gap-6">
                        <p class="text-body-md text-muted">Supported by</p>
                        <div class="flex items-center gap-8 flex-wrap justify-center">
                            @for($i = 2; $i <= 7; $i++)
                                @php $path = public_path("assets/support-by/{$i}.png"); @endphp
                                @if(file_exists($path))
                                <img src="{{ asset("assets/support-by/{$i}.png") }}" alt="Support {{ $i }}" class="h-14 transition-all">
                                @endif
                            @endfor
                        </div>
                        <p class="text-body-md text-muted mt-4">&copy; {{ date('Y') }} MauRun. All rights reserved.</p>
                    </div>
                </div>
            </footer>
        </main>
    </div>
</body>
</html>