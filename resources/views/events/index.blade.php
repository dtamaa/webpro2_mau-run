<x-app-layout>
    <div class="bg-canvas">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 py-section">
            <div class="flex items-center justify-between mb-12">
                <div>
                    <h1 class="text-display-lg text-ink font-haas">Events</h1>
                    <p class="text-body-md text-body mt-2">Manage all running events.</p>
                </div>
                <a href="{{ route('events.create') }}" class="bg-primary text-on-primary px-6 py-3 rounded-lg text-button font-haas hover:bg-primary-active transition-colors">
                    Create Event
                </a>
            </div>

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-6 py-4 rounded-lg mb-8">{{ session('success') }}</div>
            @endif

            <div class="bg-canvas rounded-lg border border-hairline overflow-hidden">
                <table class="w-full">
                    <thead>
                        <tr class="bg-surface-soft border-b border-hairline">
                            <th class="text-left px-6 py-4 text-label-md text-muted">Event</th>
                            <th class="text-left px-6 py-4 text-label-md text-muted">Tanggal</th>
                            <th class="text-left px-6 py-4 text-label-md text-muted">Kota</th>
                            <th class="text-left px-6 py-4 text-label-md text-muted">Peserta</th>
                            <th class="text-left px-6 py-4 text-label-md text-muted">Status</th>
                            <th class="text-right px-6 py-4 text-label-md text-muted">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($events as $event)
                            <tr class="border-b border-hairline hover:bg-surface-soft/50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-4">
                                        @if($event->poster && \Storage::exists($event->poster))
                                            <div class="w-14 h-14 rounded-md overflow-hidden shrink-0">
                                                <img src="{{ Storage::url($event->poster) }}" alt="" class="w-full h-full object-cover">
                                            </div>
                                        @else
                                            @php
                                                $colors = ['bg-signature-coral', 'bg-signature-forest', 'bg-surface-dark', 'bg-signature-peach', 'bg-signature-mint', 'bg-signature-mustard'];
                                                $c = $colors[crc32($event->id) % count($colors)];
                                            @endphp
                                            <div class="w-14 h-14 rounded-md {{ $c }} shrink-0 flex items-center justify-center">
                                                <span class="text-on-primary text-label-md font-haas font-medium">{{ substr($event->name, 0, 2) }}</span>
                                            </div>
                                        @endif
                                        <div>
                                            <p class="text-title-sm text-ink font-haas">{{ $event->name }}</p>
                                            <p class="text-caption text-muted">{{ strtoupper($event->jenis) }} | Rp{{ number_format($event->registration_fee) }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-body-md text-body">{{ $event->date->format('d M Y') }}</td>
                                <td class="px-6 py-4 text-body-md text-body">{{ $event->kota }}</td>
                                <td class="px-6 py-4">
                                    <span class="text-body-md text-body">{{ $event->participants->count() }}/{{ $event->max_participants }}</span>
                                    <a href="{{ route('events.participants', $event) }}" class="block text-caption text-link hover:underline">Lihat</a>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 rounded-full text-caption font-medium
                                        @if($event->status === 'published') bg-green-100 text-green-800
                                        @elseif($event->status === 'draft') bg-yellow-100 text-yellow-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        {{ ucfirst($event->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-3">
                                        <a href="{{ route('events.show', $event) }}" class="text-body-md text-link hover:underline">View</a>
                                        <a href="{{ route('events.edit', $event) }}" class="text-body-md text-link hover:underline">Edit</a>
                                        <form action="{{ route('events.destroy', $event) }}" method="POST" class="inline" onsubmit="return confirm('Delete {{ $event->name }}?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-body-md text-red-600 hover:underline">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        @if($events->isEmpty())
                            <tr>
                                <td colspan="6" class="px-6 py-16 text-center text-body-md text-muted">No events found.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <div class="mt-8">
                {{ $events->links() }}
            </div>
        </div>
    </div>
</x-app-layout>