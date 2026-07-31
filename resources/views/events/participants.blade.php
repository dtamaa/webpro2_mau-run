<x-app-layout>
    <div class="bg-canvas">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 py-section">
            <div class="mb-8">
                <a href="{{ route('events.index') }}" class="text-body-md text-link hover:underline">&larr; Kembali</a>
            </div>
            <div class="mb-12">
                <h1 class="text-display-lg text-ink font-haas">Peserta: {{ $event->name }}</h1>
                <p class="text-body-md text-body mt-2">{{ $event->participants->count() }} / {{ $event->max_participants }} terdaftar.</p>
            </div>

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-6 py-4 rounded-lg mb-8">{{ session('success') }}</div>
            @endif

            <div class="bg-canvas rounded-lg border border-hairline overflow-hidden">
                <table class="w-full">
                    <thead>
                        <tr class="bg-surface-soft border-b border-hairline">
                            <th class="text-left px-6 py-4 text-label-md text-muted">NIK</th>
                            <th class="text-left px-6 py-4 text-label-md text-muted">Nama</th>
                            <th class="text-left px-6 py-4 text-label-md text-muted">Email/HP</th>
                            <th class="text-left px-6 py-4 text-label-md text-muted">Jersey</th>
                            <th class="text-left px-6 py-4 text-label-md text-muted">Kupon</th>
                            <th class="text-left px-6 py-4 text-label-md text-muted">Bayar</th>
                            <th class="text-left px-6 py-4 text-label-md text-muted">Status</th>
                            <th class="text-left px-6 py-4 text-label-md text-muted">Daftar</th>
                            <th class="text-right px-6 py-4 text-label-md text-muted">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($participants as $p)
                            <tr class="border-b border-hairline hover:bg-surface-soft/50 transition-colors">
                                <td class="px-6 py-4 text-body-md text-ink">{{ $p->nik }}</td>
                                <td class="px-6 py-4">
                                    <p class="text-title-sm text-ink font-haas">{{ $p->nama_lengkap }}</p>
                                    <p class="text-caption text-muted">{{ $p->jenis_kelamin }}</p>
                                </td>
                                <td class="px-6 py-4 text-body-md text-body">
                                    <p>{{ $p->email }}</p>
                                    <p class="text-caption text-muted">{{ $p->nomor_hp }}</p>
                                </td>
                                <td class="px-6 py-4 text-body-md text-body">{{ $p->ukuran_jersey }}</td>
                                <td class="px-6 py-4">
                                    @if($p->kode_kupon)
                                        <span class="px-2 py-1 rounded-full text-caption font-medium bg-signature-mustard/20 text-ink">{{ $p->kode_kupon }}</span>
                                    @else
                                        <span class="text-caption text-muted">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-body-md text-body">Rp{{ number_format($p->harga_setelah_diskon) }}</td>
                                <td class="px-6 py-4">
                                    <form action="{{ route('participants.toggleBayar', $p) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="px-2 py-1 rounded-full text-caption font-medium border transition-colors cursor-pointer
                                            @if($p->status_pembayaran === 'lunas') bg-green-100 text-green-800 border-green-200 hover:bg-green-200
                                            @else bg-yellow-100 text-yellow-800 border-yellow-200 hover:bg-yellow-200 @endif">
                                            {{ ucfirst($p->status_pembayaran) }}
                                        </button>
                                    </form>
                                </td>
                                <td class="px-6 py-4 text-caption text-muted">{{ $p->created_at->format('d M H:i') }}</td>
                                <td class="px-6 py-4 text-right">
                                    <form action="{{ route('participants.destroy', $p) }}" method="POST" class="inline" onsubmit="return confirm('Hapus peserta {{ $p->nama_lengkap }}?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-body-md text-red-600 hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                        @if($participants->isEmpty())
                            <tr>
                                <td colspan="9" class="px-6 py-16 text-center text-body-md text-muted">Belum ada peserta.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>