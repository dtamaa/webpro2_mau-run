<x-app-layout>
    <div class="bg-canvas">
        <div class="max-w-3xl mx-auto px-6 lg:px-8 py-section">
            <a href="{{ route('events.show', $event) }}" class="inline-flex items-center text-body-md text-link hover:underline mb-8">&larr; Kembali ke Event</a>

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-6 py-4 rounded-lg mb-8">{{ session('success') }}</div>
            @endif

            <div class="bg-surface-soft rounded-lg border border-hairline p-8 mb-8">
                <div class="text-center mb-8">
                    <h1 class="text-display-md text-ink font-haas mb-2">Konfirmasi Pendaftaran</h1>
                    <p class="text-body-md text-body">{{ $event->name }}</p>
                </div>

                <div class="max-w-sm mx-auto bg-canvas rounded-lg border border-hairline p-6 mb-8">
                    <div class="flex justify-center mb-4">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=MauRun|{{ $event->id }}|{{ $participant->id }}|{{ $participant->nama_lengkap }}|Rp{{ number_format($participant->harga_setelah_diskon) }}" alt="QR Pembayaran" class="w-48 h-48">
                    </div>
                    <p class="text-caption text-muted text-center">Scan untuk pembayaran</p>
                </div>

                <div class="max-w-sm mx-auto space-y-3 text-body-md text-body mb-8">
                    <div class="flex justify-between"><span class="text-muted">Peserta</span><span class="text-ink font-medium">{{ $participant->nama_lengkap }}</span></div>
                    <div class="flex justify-between"><span class="text-muted">Jersey</span><span class="text-ink font-medium">{{ $participant->ukuran_jersey }}</span></div>
                    @if($participant->kode_kupon)
                    <div class="flex justify-between"><span class="text-muted">Kupon</span><span class="text-signature-mustard font-medium">{{ $participant->kode_kupon }}</span></div>
                    @endif
                    <div class="border-t border-hairline pt-3 flex justify-between">
                        <span class="text-ink font-medium">Total Bayar</span>
                        <span class="text-ink font-medium">Rp{{ number_format($participant->harga_setelah_diskon) }}</span>
                    </div>
                </div>

                <div class="flex items-center justify-center gap-4">
                    <form action="{{ route('events.bayar', ['event' => $event, 'participant' => $participant]) }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-signature-forest text-on-primary px-8 py-3 rounded-lg text-button font-haas hover:opacity-90 transition-colors">
                            Bayar Sekarang
                        </button>
                    </form>
                    <a href="{{ route('events.daftarSaya') }}" class="px-8 py-3 rounded-lg border border-hairline text-ink text-button font-haas hover:bg-surface-soft transition-colors">
                        Bayar Nanti
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
