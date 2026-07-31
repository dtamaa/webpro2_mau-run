<x-app-layout>
    <div class="bg-canvas">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 py-section">
            <div class="mb-12">
                <h1 class="text-display-lg text-ink font-haas font-normal tracking-tight">
                    Welcome back, {{ Auth::user()->name }}
                </h1>
                <p class="text-body-md text-body mt-4 max-w-2xl">
                    Manage your running events from one place.
                </p>
            </div>

            @if(Auth::user()->isAdmin())
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-16">
                    <div class="bg-surface-soft rounded-lg p-8 border border-hairline">
                        <p class="text-label-md text-muted uppercase tracking-wider mb-2">Total Events</p>
                        <p class="text-display-md text-ink font-haas">{{ $events->count() }}</p>
                    </div>
                    <div class="bg-surface-soft rounded-lg p-8 border border-hairline">
                        <p class="text-label-md text-muted uppercase tracking-wider mb-2">Published</p>
                        <p class="text-display-md text-ink font-haas">{{ $events->where('status', 'published')->count() }}</p>
                    </div>
                    <div class="bg-surface-soft rounded-lg p-8 border border-hairline">
                        <p class="text-label-md text-muted uppercase tracking-wider mb-2">Drafts</p>
                        <p class="text-display-md text-ink font-haas">{{ $events->where('status', 'draft')->count() }}</p>
                    </div>
                </div>

                <div class="flex items-center justify-between mb-8">
                    <h2 class="text-title-lg text-ink font-haas">Your Events</h2>
                    <a href="{{ route('events.create') }}" class="bg-primary text-on-primary px-6 py-3 rounded-lg text-button font-haas hover:bg-primary-active transition-colors">
                        Create Event
                    </a>
                </div>

                @if($events->isEmpty())
                    <div class="bg-surface-soft rounded-lg p-16 text-center border border-hairline">
                        <p class="text-body-md text-muted mb-4">No events yet.</p>
                        <a href="{{ route('events.create') }}" class="bg-primary text-on-primary px-6 py-3 rounded-lg text-button font-haas hover:bg-primary-active transition-colors inline-block">
                            Create Your First Event
                        </a>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($events as $event)
                            <div class="bg-canvas rounded-lg border border-hairline overflow-hidden hover:shadow-md transition-shadow">
                                @if($event->poster)
                                    <img src="{{ Storage::url($event->poster) }}" alt="{{ $event->name }}" class="w-full h-48 object-cover">
                                @else
                                    <div class="w-full h-48 bg-gradient-to-br from-signature-coral to-signature-forest flex items-center justify-center">
                                        <span class="text-on-primary text-title-md font-haas">{{ $event->name[0] }}</span>
                                    </div>
                                @endif
                                <div class="p-6">
                                    <div class="flex items-center gap-2 mb-3">
                                        <span class="text-caption text-muted uppercase tracking-wider">{{ $event->date->format('M d, Y') }}</span>
                                        <span class="px-2 py-0.5 rounded-full text-caption font-medium
                                            @if($event->status === 'published') bg-green-100 text-green-800
                                            @elseif($event->status === 'draft') bg-yellow-100 text-yellow-800
                                            @else bg-gray-100 text-gray-800 @endif">
                                            {{ ucfirst($event->status) }}
                                        </span>
                                    </div>
                                    <h3 class="text-title-sm text-ink font-haas mb-2">{{ $event->name }}</h3>
                                    <p class="text-body-md text-body mb-4 line-clamp-2">{{ $event->description }}</p>
                                    <div class="flex items-center justify-between">
                                        <span class="text-body-md text-body">{{ $event->location }}</span>
                                        <div class="flex gap-2">
                                            <a href="{{ route('events.edit', $event) }}" class="text-body-md text-link hover:underline">Edit</a>
                                            <form action="{{ route('events.destroy', $event) }}" method="POST" class="inline" onsubmit="return confirm('Delete this event?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="text-body-md text-red-600 hover:underline">Delete</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            @else
                @if(file_exists(public_path('assets/banner.png')))
                <section class="relative h-[400px] overflow-hidden rounded-lg mb-16">
                    <img src="{{ asset('assets/banner.png') }}" alt="MauRun Banner" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-r from-black/60 to-transparent"></div>
                    <div class="absolute inset-0 flex items-center">
                        <div class="px-8 lg:px-12 w-full">
                            <div class="max-w-2xl">
                                <h2 class="text-display-md text-on-primary font-haas mb-4">Welcome to MauRun</h2>
                                <p class="text-body-md text-on-primary/80 max-w-xl">
                                    Browse and register for upcoming running events.
                                </p>
                            </div>
                        </div>
                    </div>
                </section>
                @endif

                @if($events->isNotEmpty())
                    <div class="mt-16">
                        <h2 class="text-title-lg text-ink font-haas mb-8">Upcoming Events</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($events as $event)
                                <a href="{{ route('events.show', $event) }}" class="bg-canvas rounded-lg border border-hairline overflow-hidden hover:shadow-md transition-shadow block">
                                    @if($event->poster)
                                        <img src="{{ Storage::url($event->poster) }}" alt="{{ $event->name }}" class="w-full h-40 object-cover">
                                    @else
                                        <div class="w-full h-40 bg-gradient-to-br from-signature-coral to-signature-forest flex items-center justify-center">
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
                @endif

                <footer class="border-t border-hairline pt-12 mt-16">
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
                    </div>
                </footer>
            @endif
        </div>
    </div>
</x-app-layout>