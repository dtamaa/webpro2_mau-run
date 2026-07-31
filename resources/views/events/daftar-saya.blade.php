<x-app-layout>
    <div class="bg-canvas">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 py-section">
            <div class="mb-12">
                <h1 class="text-display-lg text-ink font-haas">Pendaftaran Saya</h1>
                <p class="text-body-md text-body mt-2">Event yang sudah kamu daftar.</p>
            </div>

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-6 py-4 rounded-lg mb-8">{{ session('success') }}</div>
            @endif

            @if($participations->isEmpty())
                <div class="bg-surface-soft rounded-lg p-16 text-center border border-hairline">
                    <p class="text-body-md text-muted mb-4">Belum mendaftar event apapun.</p>
                    <a href="{{ route('dashboard') }}" class="bg-primary text-on-primary px-6 py-3 rounded-lg text-button font-haas hover:bg-primary-active transition-colors inline-block">
                        Lihat Events
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($participations as $p)
                        <div class="bg-canvas rounded-lg border border-hairline overflow-hidden">
                            <div class="p-6">
                                <span class="text-caption text-muted uppercase tracking-wider">{{ $p->event->date->format('M d, Y') }}</span>
                                <h3 class="text-title-sm text-ink font-haas mt-1 mb-3">{{ $p->event->name }}</h3>
                                <div class="space-y-2 text-body-md text-body">
                            <p>NIK: {{ $p->nik }} | Jersey: {{ $p->ukuran_jersey }}</p>
                            @if($p->kode_kupon)
                            <p class="text-signature-mustard font-medium">Kupon: {{ $p->kode_kupon }}</p>
                            @endif
                            <p>Bayar: Rp{{ number_format($p->harga_setelah_diskon) }}</p>
                            <p>Status: 
                                @if($p->status_pembayaran === 'lunas')
                                    <span class="text-green-600 font-medium">Lunas</span>
                                @else
                                    <span class="text-yellow-600 font-medium">Pending</span>
                                @endif
                            </p>
                            <p class="text-caption text-muted">Daftar: {{ $p->created_at->format('d M Y H:i') }}</p>
                        </div>
                            </div>
                            <div class="px-6 pb-4">
                                <form action="{{ route('events.batalkan', $p) }}" method="POST" onsubmit="return confirm('Batalkan pendaftaran di {{ $p->event->name }}?')">
                                    @csrf
                                    <button type="submit" class="text-body-md text-red-600 hover:underline text-sm">Batalkan Pendaftaran</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>