<x-app-layout>
    <div class="bg-canvas">
        <div class="max-w-3xl mx-auto px-6 lg:px-8 py-section">
            <div class="mb-12">
                <h1 class="text-display-lg text-ink font-haas">Edit Event</h1>
                <p class="text-body-md text-body mt-2">Update event details.</p>
            </div>

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-800 px-6 py-4 rounded-lg mb-8">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('events.update', $event) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                @csrf @method('PUT')

                <div class="bg-surface-soft rounded-lg border border-hairline p-8 space-y-6">
                    <div>
                        <label for="name" class="block text-label-md text-ink mb-2">Nama Event</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $event->name) }}" required
                            class="w-full px-4 py-3 rounded-md border border-hairline bg-canvas text-ink text-body-md focus:border-info-border focus:ring-1 focus:ring-info-border outline-none">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="jenis" class="block text-label-md text-ink mb-2">Jenis Event</label>
                            <select name="jenis" id="jenis" required
                                class="w-full px-4 py-3 rounded-md border border-hairline bg-canvas text-ink text-body-md focus:border-info-border focus:ring-1 focus:ring-info-border outline-none">
                                <option value="3k" {{ old('jenis', $event->jenis) === '3k' ? 'selected' : '' }}>3K</option>
                                <option value="5k" {{ old('jenis', $event->jenis) === '5k' ? 'selected' : '' }}>5K</option>
                                <option value="10k" {{ old('jenis', $event->jenis) === '10k' ? 'selected' : '' }}>10K</option>
                                <option value="half_maraton" {{ old('jenis', $event->jenis) === 'half_maraton' ? 'selected' : '' }}>Half Maraton</option>
                                <option value="full_maraton" {{ old('jenis', $event->jenis) === 'full_maraton' ? 'selected' : '' }}>Full Maraton</option>
                            </select>
                        </div>
                        <div>
                            <label for="date" class="block text-label-md text-ink mb-2">Tanggal</label>
                            <input type="date" name="date" id="date" value="{{ old('date', $event->date->format('Y-m-d')) }}" required
                                class="w-full px-4 py-3 rounded-md border border-hairline bg-canvas text-ink text-body-md focus:border-info-border focus:ring-1 focus:ring-info-border outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="kota" class="block text-label-md text-ink mb-2">Kota</label>
                            <select name="kota" id="kota" required
                                class="w-full px-4 py-3 rounded-md border border-hairline bg-canvas text-ink text-body-md focus:border-info-border focus:ring-1 focus:ring-info-border outline-none">
                                <option value="Jakarta" {{ old('kota', $event->kota) === 'Jakarta' ? 'selected' : '' }}>Jakarta</option>
                                <option value="Yogyakarta" {{ old('kota', $event->kota) === 'Yogyakarta' ? 'selected' : '' }}>Yogyakarta</option>
                                <option value="Semarang" {{ old('kota', $event->kota) === 'Semarang' ? 'selected' : '' }}>Semarang</option>
                                <option value="Kendal" {{ old('kota', $event->kota) === 'Kendal' ? 'selected' : '' }}>Kendal</option>
                                <option value="Probolinggo" {{ old('kota', $event->kota) === 'Probolinggo' ? 'selected' : '' }}>Probolinggo</option>
                            </select>
                        </div>
                        <div>
                            <label for="location" class="block text-label-md text-ink mb-2">Lokasi Detail</label>
                            <input type="text" name="location" id="location" value="{{ old('location', $event->location) }}" required
                                class="w-full px-4 py-3 rounded-md border border-hairline bg-canvas text-ink text-body-md focus:border-info-border focus:ring-1 focus:ring-info-border outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="max_participants" class="block text-label-md text-ink mb-2">Kuota Peserta</label>
                            <input type="number" name="max_participants" id="max_participants" value="{{ old('max_participants', $event->max_participants) }}" min="1" required
                                class="w-full px-4 py-3 rounded-md border border-hairline bg-canvas text-ink text-body-md focus:border-info-border focus:ring-1 focus:ring-info-border outline-none">
                        </div>
                        <div>
                            <label for="registration_fee" class="block text-label-md text-ink mb-2">Harga (Rp)</label>
                            <input type="number" step="0.01" name="registration_fee" id="registration_fee" value="{{ old('registration_fee', $event->registration_fee) }}" min="0" required
                                class="w-full px-4 py-3 rounded-md border border-hairline bg-canvas text-ink text-body-md focus:border-info-border focus:ring-1 focus:ring-info-border outline-none">
                        </div>
                    </div>

                    <div>
                        <label for="description" class="block text-label-md text-ink mb-2">Deskripsi</label>
                        <textarea name="description" id="description" rows="4"
                            class="w-full px-4 py-3 rounded-md border border-hairline bg-canvas text-ink text-body-md focus:border-info-border focus:ring-1 focus:ring-info-border outline-none">{{ old('description', $event->description) }}</textarea>
                    </div>

                    @if($event->poster)
                        <div>
                            <p class="text-label-md text-ink mb-2">Poster Saat Ini</p>
                            <img src="{{ Storage::url($event->poster) }}" alt="Poster" class="w-48 h-auto rounded-md border border-hairline">
                        </div>
                    @endif

                    <div>
                        <label for="poster" class="block text-label-md text-ink mb-2">Ganti Poster</label>
                        <input type="file" name="poster" id="poster" accept="image/jpeg,image/png,image/jpg"
                            class="w-full px-4 py-3 rounded-md border border-hairline bg-canvas text-body-md file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:bg-primary file:text-on-primary file:text-button file:font-haas hover:file:bg-primary-active transition-colors">
                    </div>

                    <div>
                        <label for="status" class="block text-label-md text-ink mb-2">Status</label>
                        <select name="status" id="status" required
                            class="w-full px-4 py-3 rounded-md border border-hairline bg-canvas text-ink text-body-md focus:border-info-border focus:ring-1 focus:ring-info-border outline-none">
                            <option value="draft" {{ old('status', $event->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="published" {{ old('status', $event->status) === 'published' ? 'selected' : '' }}>Published</option>
                            <option value="completed" {{ old('status', $event->status) === 'completed' ? 'selected' : '' }}>Completed</option>
                        </select>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-4">
                    <a href="{{ route('events.index') }}" class="px-6 py-3 rounded-lg border border-hairline text-ink text-button font-haas hover:bg-surface-soft transition-colors">
                        Batal
                    </a>
                    <button type="submit" class="bg-primary text-on-primary px-6 py-3 rounded-lg text-button font-haas hover:bg-primary-active transition-colors">
                        Update Event
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>