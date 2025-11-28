<x-dashboard-sidebar header="Settings" description="Your profile and account settings.">
    @if (session('success'))
        <div class="mb-4 p-3 bg-green-50 border border-green-200 text-green-700 rounded">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-700 rounded">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $canAccess = auth()->user()->subscribed('default');
        $blurClass = $canAccess ? '' : ' relative group';
    @endphp

    <form action="{{ route('settings.update') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @csrf
        @method('PUT')

        <!-- Left: profile form -->
        <div class="bg-white p-6 rounded-lg shadow">
            <div class="flex justify-between items-center">
                <h2 class="text-lg font-semibold mb-4">Profile</h2>

                <div class="flex items-center gap-2">
                    <button class="px-3 py-1 bg-indigo-600 text-white rounded text-sm cursor-pointer">Save</button>
                </div>
            </div>

            <div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Name</label>
                    <input name="name" value="{{ old('name', $user->name ?? '') }}"
                        class="mt-1 block w-full rounded-md border-2 border-gray-200 p-2" required>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Email</label>
                    <input name="email" type="email" value="{{ old('email', $user->email ?? '') }}"
                        class="mt-1 block w-full rounded-md border-2 border-gray-200 p-2" required>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">New password <span
                            class="text-xs text-gray-400">(leave blank to keep current)</span></label>
                    <input name="password" type="password"
                        class="mt-1 block w-full rounded-md border-2 border-gray-200 p-2">
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700">Confirm password</label>
                    <input name="password_confirmation" type="password"
                        class="mt-1 block w-full rounded-md border-2 border-gray-200 p-2">
                </div>
            </div>
        </div>

        <!-- Right: Dicebear playground -->
        <div class="bg-white p-6 rounded-lg shadow {{ $blurClass }}">
            <div class="flex items-start relative">
                <h2 class="text-lg font-semibold mb-4">Avatar playground</h2>
                <p class="absolute bg-gradient-to-br from-blue-600 to-sky-400 px-2 pb-0.5 text-white text-xs rounded-sm right-0">Pro</p>
            </div>

            <div class="flex flex-col md:flex-row md:items-start gap-4">
                <div class="flex-1">
                    <p class="text-sm text-gray-600 mb-3">Type words or click a suggestion to preview your avatar. When
                        you save the profile, the avatar will be changed.</p>

                    <div class="mb-3">
                        <div class="flex flex-wrap gap-2">
                            @php
                                $suggestions = [
                                    'mystic-fox',
                                    'blue-aurora',
                                    'neon-ai',
                                    'creative-bot',
                                    'solar-wind',
                                    'lucky-star',
                                ];
                            @endphp
                            @foreach ($suggestions as $s)
                                <button type="button"
                                    class="px-3 py-1 rounded-full bg-gray-100 hover:bg-gray-200 text-sm text-gray-700 suggestion-btn">{{ $s }}</button>
                            @endforeach
                        </div>
                    </div>
                    <div class="text-sm text-gray-500">Current seed: <span id="current_seed"
                            class="font-medium">{{ old('profile_word', $user->profile_word ?? ($user->name ?? '')) }}</span>
                    </div>
                </div>

                <div class="w-40 shrink-0">
                    <div class="rounded-md overflow-hidden border border-gray-200 bg-white p-2 text-center">
                        <img id="avatar_preview"
                            src="{{ 'https://api.dicebear.com/9.x/' . urlencode(old('profile_word', $user->profile_style)) . '/svg?seed=' . urlencode(old('profile_word', $user->profile_word ?? ($user->name ?? 'user'))) }}"
                            alt="avatar preview" class="w-full h-auto">
                    </div>
                    <p class="mt-2 text-xs text-gray-500">Dicebear identicon (live)</p>
                </div>
            </div>

            <div>
                <div>
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Avatar style</label>
                        <select id="profile_style_select" name="profile_style"
                            class="mt-1 block w-full rounded-md border-2 border-gray-200 p-2">
                            @foreach ($styles as $st)
                                <option value="{{ $st }}"
                                    {{ old('profile_style', $user->profile_style ?? 'identicon') === $st ? 'selected' : '' }}>
                                    {{ $st }}</option>
                            @endforeach
                        </select>
                        <p class="text-xs text-gray-500 mt-1">Choose an avatar style — the preview updates live.</p>
                    </div>

                    <!-- profile_word hidden field (also editable in playground) -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Profile word (used for avatar)</label>
                        <input id="profile_word_input" name="profile_word" type="text"
                            value="{{ old('profile_word', $user->profile_word ?? ($user->name ?? '')) }}"
                            class="mt-1 block w-full rounded-md border-2 border-gray-200 p-2"
                            placeholder="e.g. 'blue-fox'">
                        <p class="text-xs text-gray-500 mt-1">This word is used as the seed for your Dicebear avatar.
                        </p>
                    </div>
                </div>
            </div>

            {{-- THE SLIDING GLASS OVERLAY --}}
            @unless ($canAccess)
                <a href="/pricing"
                    class="absolute inset-0 bg-white/20 backdrop-blur-sm opacity-0 transition-opacity duration-300 group-hover:opacity-100 flex flex-col justify-center items-center text-center p-8 rounded-lg cursor-not-allowed">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-6 mb-2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z" />
                    </svg>
                    <h3 class="text-xl font-bold text-sky-700">Pro Subscription Required</h3>
                    <p class="text-sky-700 mt-2 max-w-2/3">Unlock custom styles and avatar seeds by upgrading your account.
                    </p>
                </a>
            @endunless
        </div>
    </form>

    <script>
        (function() {
            const input = document.getElementById('profile_word_input');
            const preview = document.getElementById('avatar_preview');
            const currentSeed = document.getElementById('current_seed');

            function updatePreview(seed) {
                const styleEl = document.getElementById('profile_style_select');
                const style = styleEl ? styleEl.value : 'identicon';
                const url = 'https://api.dicebear.com/9.x/' + encodeURIComponent(style) + '/svg?seed=' +
                    encodeURIComponent(seed);
                preview.src = url;
                currentSeed.textContent = seed;
            }

            if (input) {
                input.addEventListener('input', function(e) {
                    updatePreview(e.target.value || 'user');
                });
            }

            const buttons = document.querySelectorAll('.suggestion-btn');
            buttons.forEach(btn => btn.addEventListener('click', function() {
                const seed = this.textContent.trim();
                if (input) input.value = seed;
                updatePreview(seed);
            }));

            const styleSelect = document.getElementById('profile_style_select');
            if (styleSelect) {
                styleSelect.addEventListener('change', function() {
                    updatePreview(input.value || 'user');
                });
            }
        })();
    </script>
</x-dashboard-sidebar>
