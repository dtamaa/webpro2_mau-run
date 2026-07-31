<x-app-layout>
    <div class="bg-canvas">
        <div class="max-w-2xl mx-auto px-6 lg:px-8 py-section">
            <div class="mb-12">
                <h1 class="text-display-lg text-ink font-haas">Profile</h1>
                <p class="text-body-md text-body mt-2">Manage your account information.</p>
            </div>

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-6 py-4 rounded-lg mb-8">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-800 px-6 py-4 rounded-lg mb-8">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('profil.update') }}" method="POST" class="space-y-8">
                @csrf @method('PUT')

                    <div class="bg-surface-soft rounded-lg border border-hairline p-8 space-y-6">
                    <div>
                        <label for="name" class="block text-label-md text-ink mb-2">Name</label>
                        <input type="text" name="name" id="name" value="{{ old('name', Auth::user()->name) }}" required
                            class="w-full px-4 py-3 rounded-md border border-hairline bg-canvas text-ink text-body-md focus:border-info-border focus:ring-1 focus:ring-info-border outline-none">
                    </div>

                    <div>
                        <label for="username" class="block text-label-md text-ink mb-2">Username</label>
                        <input type="text" name="username" id="username" value="{{ old('username', Auth::user()->username) }}" required
                            class="w-full px-4 py-3 rounded-md border border-hairline bg-canvas text-ink text-body-md focus:border-info-border focus:ring-1 focus:ring-info-border outline-none">
                    </div>

                    <div>
                        <label for="email" class="block text-label-md text-ink mb-2">Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email', Auth::user()->email) }}" required
                            class="w-full px-4 py-3 rounded-md border border-hairline bg-canvas text-ink text-body-md focus:border-info-border focus:ring-1 focus:ring-info-border outline-none">
                    </div>

                    <div class="border-t border-hairline pt-6">
                        <p class="text-label-md text-ink mb-4">Change Password (optional)</p>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="password" class="block text-label-md text-ink mb-2">New Password</label>
                                <input type="password" name="password" id="password"
                                    class="w-full px-4 py-3 rounded-md border border-hairline bg-canvas text-ink text-body-md focus:border-info-border focus:ring-1 focus:ring-info-border outline-none">
                            </div>
                            <div>
                                <label for="password_confirmation" class="block text-label-md text-ink mb-2">Confirm Password</label>
                                <input type="password" name="password_confirmation" id="password_confirmation"
                                    class="w-full px-4 py-3 rounded-md border border-hairline bg-canvas text-ink text-body-md focus:border-info-border focus:ring-1 focus:ring-info-border outline-none">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-4">
                    <a href="{{ route('dashboard') }}" class="px-6 py-3 rounded-lg border border-hairline text-ink text-button font-haas hover:bg-surface-soft transition-colors">
                        Cancel
                    </a>
                    <button type="submit" class="bg-primary text-on-primary px-6 py-3 rounded-lg text-button font-haas hover:bg-primary-active transition-colors">
                        Update Profile
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>