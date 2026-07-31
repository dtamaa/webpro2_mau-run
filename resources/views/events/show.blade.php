<x-app-layout>
    <div class="bg-canvas">
        <div class="max-w-4xl mx-auto px-6 lg:px-8 py-section">
            <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('dashboard') }}" class="inline-flex items-center text-body-md text-link hover:underline mb-8">&larr; Kembali</a>

            <div class="bg-signature-coral rounded-lg overflow-hidden mb-12">
                @if($event->poster)
                    <img src="{{ Storage::url($event->poster) }}" alt="{{ $event->name }}" class="w-full h-64 object-cover">
                @else
                    <div class="w-full h-64 flex items-center justify-center">
                        <h2 class="text-display-md text-on-primary font-haas">{{ $event->name[0] }}</h2>
                    </div>
                @endif
            </div>

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-6 py-4 rounded-lg mb-8">{{ session('success') }}</div>
            @endif

            <div class="max-w-3xl">
                <div class="flex items-center gap-3 mb-4">
                    <span class="px-3 py-1 rounded-full text-caption font-medium bg-surface-soft text-ink">{{ strtoupper($event->jenis) }}</span>
                    <span class="text-caption text-muted uppercase tracking-wider">{{ $event->date->format('l, d M Y') }}</span>
                </div>

                <h1 class="text-display-lg text-ink font-haas mb-6">{{ $event->name }}</h1>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-10">
                    <div class="bg-surface-soft rounded-lg p-5 border border-hairline">
                        <p class="text-caption text-muted uppercase tracking-wider mb-1">Kota</p>
                        <p class="text-body-md text-ink">{{ $event->kota }}</p>
                    </div>
                    <div class="bg-surface-soft rounded-lg p-5 border border-hairline">
                        <p class="text-caption text-muted uppercase tracking-wider mb-1">Lokasi</p>
                        <p class="text-body-md text-ink">{{ $event->location }}</p>
                    </div>
                    <div class="bg-surface-soft rounded-lg p-5 border border-hairline">
                        <p class="text-caption text-muted uppercase tracking-wider mb-1">Harga</p>
                        <p class="text-body-md text-ink">Rp {{ number_format($event->registration_fee) }}</p>
                    </div>
                    <div class="bg-surface-soft rounded-lg p-5 border border-hairline">
                        <p class="text-caption text-muted uppercase tracking-wider mb-1">Kuota</p>
                        <p class="text-body-md text-ink">{{ $event->sisaKuota() }} / {{ $event->max_participants }}</p>
                    </div>
                </div>

                @if($event->description)
                    <div class="mb-10">
                        <h2 class="text-title-lg text-ink font-haas mb-4">Deskripsi</h2>
                        <p class="text-body-md text-body leading-relaxed">{{ $event->description }}</p>
                    </div>
                @endif

                @auth
                    @if($userRegistration)
                        <div class="bg-signature-forest rounded-lg p-10 text-center">
                            <h3 class="text-display-md text-on-primary font-haas mb-3">Kamu Terdaftar!</h3>
                            <p class="text-body-md text-on-primary/80 mb-2">Jersey: {{ $userRegistration->ukuran_jersey }} | Bayar: Rp {{ number_format($userRegistration->harga_setelah_diskon) }}</p>
                            <p class="text-body-md text-on-primary/80 mb-6">
                                Status:
                                @if($userRegistration->status_pembayaran === 'lunas')
                                    <span class="text-green-300 font-medium">Lunas</span>
                                @else
                                    <span class="text-yellow-300 font-medium">Pending</span>
                                @endif
                            </p>
                            <div class="flex items-center justify-center gap-3">
                                @if($userRegistration->status_pembayaran === 'pending')
                                <a href="{{ route('events.konfirmasi', ['event' => $event, 'participant' => $userRegistration]) }}" class="bg-canvas text-ink px-6 py-3 rounded-lg text-button font-haas hover:bg-surface-soft transition-colors inline-block">
                                    Bayar Sekarang
                                </a>
                                @endif
                                <a href="{{ route('events.daftarSaya') }}" class="border border-on-primary/30 text-on-primary px-6 py-3 rounded-lg text-button font-haas hover:bg-white/10 transition-colors inline-block">
                                    Lihat Pendaftaran
                                </a>
                            </div>
                        </div>
                    @elseif($event->status === 'published' && $event->sisaKuota() > 0)
                        <div class="bg-surface-soft rounded-lg border border-hairline p-8">
                            <h3 class="text-title-lg text-ink font-haas mb-6">Daftar Event</h3>

                            @if($errors->any())
                                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg mb-6">
                                    <ul class="list-disc list-inside text-body-md">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form action="{{ route('events.daftar', $event) }}" method="POST" class="space-y-5">
                                @csrf

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                    <div>
                                        <label for="nik" class="block text-label-md text-ink mb-1">NIK</label>
                                        <input type="text" name="nik" id="nik" value="{{ old('nik') }}" required
                                            class="w-full px-4 py-3 rounded-md border border-hairline bg-canvas text-ink text-body-md focus:border-info-border focus:ring-1 focus:ring-info-border outline-none">
                                    </div>
                                    <div>
                                        <label for="nama_lengkap" class="block text-label-md text-ink mb-1">Nama Lengkap</label>
                                        <input type="text" name="nama_lengkap" id="nama_lengkap" value="{{ old('nama_lengkap') }}" required
                                            class="w-full px-4 py-3 rounded-md border border-hairline bg-canvas text-ink text-body-md focus:border-info-border focus:ring-1 focus:ring-info-border outline-none">
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                    <div>
                                        <label for="email" class="block text-label-md text-ink mb-1">Email</label>
                                        <input type="email" name="email" id="email" value="{{ old('email') }}" required
                                            class="w-full px-4 py-3 rounded-md border border-hairline bg-canvas text-ink text-body-md focus:border-info-border focus:ring-1 focus:ring-info-border outline-none">
                                    </div>
                                    <div>
                                        <label for="nomor_hp" class="block text-label-md text-ink mb-1">Nomor HP</label>
                                        <input type="text" name="nomor_hp" id="nomor_hp" value="{{ old('nomor_hp') }}" required
                                            class="w-full px-4 py-3 rounded-md border border-hairline bg-canvas text-ink text-body-md focus:border-info-border focus:ring-1 focus:ring-info-border outline-none">
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                                    <div>
                                        <label for="jenis_kelamin" class="block text-label-md text-ink mb-1">Jenis Kelamin</label>
                                        <select name="jenis_kelamin" id="jenis_kelamin" required
                                            class="w-full px-4 py-3 rounded-md border border-hairline bg-canvas text-ink text-body-md focus:border-info-border focus:ring-1 focus:ring-info-border outline-none">
                                            <option value="Laki-Laki" {{ old('jenis_kelamin') === 'Laki-Laki' ? 'selected' : '' }}>Laki-Laki</option>
                                            <option value="Perempuan" {{ old('jenis_kelamin') === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label for="ukuran_jersey" class="block text-label-md text-ink mb-1">Ukuran Jersey</label>
                                        <select name="ukuran_jersey" id="ukuran_jersey" required
                                            class="w-full px-4 py-3 rounded-md border border-hairline bg-canvas text-ink text-body-md focus:border-info-border focus:ring-1 focus:ring-info-border outline-none">
                                            <option value="S" {{ old('ukuran_jersey') === 'S' ? 'selected' : '' }}>S</option>
                                            <option value="M" {{ old('ukuran_jersey') === 'M' ? 'selected' : '' }}>M</option>
                                            <option value="L" {{ old('ukuran_jersey') === 'L' ? 'selected' : '' }}>L</option>
                                            <option value="XL" {{ old('ukuran_jersey') === 'XL' ? 'selected' : '' }}>XL</option>
                                            <option value="XXL" {{ old('ukuran_jersey') === 'XXL' ? 'selected' : '' }}>XXL</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label for="kode_kupon" class="block text-label-md text-ink mb-1">Kode Kupon</label>
                                        <select name="kode_kupon" id="kode_kupon"
                                            class="w-full px-4 py-3 rounded-md border border-hairline bg-canvas text-ink text-body-md focus:border-info-border focus:ring-1 focus:ring-info-border outline-none">
                                            <option value="">Tidak Ada</option>
                                            <option value="D-10" {{ old('kode_kupon') === 'D-10' ? 'selected' : '' }}>D-10 (Diskon Rp10rb)</option>
                                            <option value="D-20" {{ old('kode_kupon') === 'D-20' ? 'selected' : '' }}>D-20 (Diskon Rp20rb)</option>
                                            <option value="D-50" {{ old('kode_kupon') === 'D-50' ? 'selected' : '' }}>D-50 (Diskon Rp50rb)</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="pt-3">
                                    <button type="submit" class="bg-primary text-on-primary px-8 py-3 rounded-lg text-button font-haas hover:bg-primary-active transition-colors">
                                        Daftar Sekarang
                                    </button>
                                </div>
                            </form>
                        </div>
                    @elseif($event->sisaKuota() <= 0)
                        <div class="bg-surface-dark rounded-lg p-10 text-center">
                            <h3 class="text-display-md text-on-primary font-haas mb-3">Kuota Penuh</h3>
                            <p class="text-body-md text-on-primary/80">Maaf, kuota peserta sudah terpenuhi.</p>
                        </div>
                    @else
                        <div class="bg-surface-dark rounded-lg p-10 text-center">
                            <h3 class="text-display-md text-on-primary font-haas mb-3">Event Belum Dibuka</h3>
                            <p class="text-body-md text-on-primary/80">Pendaftaran belum tersedia.</p>
                        </div>
                    @endif
                @else
                    <div class="bg-surface-dark rounded-lg p-10 text-center">
                        <h3 class="text-display-md text-on-primary font-haas mb-4">Daftar untuk Ikut</h3>
                        <p class="text-body-md text-on-primary/80 mb-6 max-w-lg mx-auto">Login atau register untuk mendaftar event ini.</p>
                        <div class="flex items-center justify-center gap-4">
                            <a href="{{ route('login') }}" class="bg-canvas text-ink px-8 py-3 rounded-lg text-button font-haas hover:bg-surface-soft transition-colors inline-block">
                                Login
                            </a>
                            <a href="{{ route('register.peserta') }}" class="border border-on-primary/30 text-on-primary px-8 py-3 rounded-lg text-button font-haas hover:bg-white/10 transition-colors inline-block">
                                Register
                            </a>
                        </div>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</x-app-layout>