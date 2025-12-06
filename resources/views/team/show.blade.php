<x-dashboard-sidebar header="" description="">
    <div class="grid gap-6">
        @if (session('success'))
            <div class="p-3 bg-green-50 border border-green-200 text-green-700 rounded">{{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="p-3 bg-red-50 border border-red-200 text-red-700 rounded">{{ session('error') }}
            </div>
        @endif

        <div class="bg-white p-6 rounded-lg shadow flex flex-col md:flex-row md:items-start md:justify-between">
            <div>
                <h3 class="text-2xl font-semibold text-gray-800">{{ $team->name ?? 'Unnamed Team' }}</h3>
                @if ($team->rules)
                    <p class="mt-2 text-sm text-gray-600">{{ $team->rules }}</p>
                @endif
                <p class="mt-3 text-sm text-gray-500">Owned by <span
                        class="text-indigo-600 font-medium">{{ $team->owner->name ?? '—' }}</span></p>
            </div>

            <div class="mt-4 md:mt-0 flex flex-col items-end gap-3">
                <div class="flex gap-3 items-center">
                    @if (auth()->id() === ($team->owner->id ?? null))
                        <form action="{{ route('team.destroy', $team->id) }}" method="POST"
                            onsubmit="return confirm('Delete this team?');" class="inline-block">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                class="inline-flex items-center gap-2 px-3 py-2 rounded border border-red-200 text-red-600 bg-white hover:bg-red-600 hover:text-white transition-shadow focus:outline-none cursor-pointer"
                                aria-label="Delete team" title="Delete team">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-4">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                </svg>
                                <span class="hidden sm:inline text-sm font-medium">Delete</span>
                            </button>
                        </form>

                        <a href="{{ route('team.edit', $team->id) }}"
                            class="inline-flex items-center gap-2 px-3 py-2 rounded border border-indigo-200 text-indigo-600 hover:bg-gradient-to-r from-indigo-600 to-purple-600 hover:text-white transform transition-all focus:outline-none"
                            aria-label="Edit team" title="Edit team">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="size-4">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                            </svg>
                            <span class="hidden sm:inline text-sm font-medium">Edit</span>
                        </a>
                    @endif
                    <form action="{{ route('teams.leave', $team) }}" method="POST"
                        onsubmit="return confirm('Are you sure you want to leave this team? You will lose access to all shared notes.');">
                        @csrf
                        <button type="submit"
                            class="border border-gray-500 hover:text-gray-700 font-bold py-2 px-4 rounded cursor-pointer text-sm text-nowrap">
                            Leave Team
                        </button>
                    </form>
                </div>

                @php
                    $inviteUrl = url('/invite/' . $team->id);
                @endphp

                <div class="flex gap-3 items-center">
                    <div class="ml-2 flex items-center gap-2 relative">
                        <input id="invite-url-input" type="text" readonly value="{{ $inviteUrl }}"
                            class="hidden md:inline-block w-48 text-xs px-3 py-2 rounded border border-gray-200 bg-gray-50"
                            aria-label="Team invite URL">
                        <span id="invite-copied-notice"
                            class="absolute w-full h-full flex items-center justify-center border border-gray-200 bg-gray-50 text-sm font-semibold rounded text-green-600 opacity-0 transition-opacity duration-200">Invite
                            Link Copied!</span>
                    </div>

                    <button id="copy-invite-btn" type="button"
                        class="inline-flex cursor-pointer items-center gap-2 p-2 text-sm rounded-md border hover:bg-gray-50 bg-white text-gray-700">
                        <!-- copy icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="size-4">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Members -->
            <div class="lg:col-span-1 bg-white p-6 rounded-lg shadow">
                <h4 class="text-lg font-medium text-gray-800">Members <span
                        class="text-sm font-medium text-gray-500">(stared users are subscribed to TEAM)</span></h4>

                @if ($team->users->isEmpty())
                    <p class="mt-4 text-sm text-gray-600">No members yet. Invite people to join your team.</p>
                @else
                    <ul class="mt-4 space-y-3">
                        @foreach ($team->users as $member)
                            <li class="flex items-center gap-3 group"> <img class="w-10 h-10 rounded-full"
                                    src="https://api.dicebear.com/9.x/{{ $member->profile_style ?? 'identicon' }}/svg?seed={{ urlencode($member->profile_word ?? $member->name) }}"
                                    alt="{{ $member->name }} avatar">

                                <div class="flex-1">
                                    <div class="flex items-baseline justify-between">
                                        <div>
                                            {{-- Subscription logic block remains the same --}}
                                            @php $isTeamSubscriber = $member->subscribedToVariant(env('VARIANT_ID_TEAM_MONTHLY')) || $member->subscribedToVariant(env('VARIANT_ID_TEAM_YEARLY')) @endphp
                                            <div class="font-medium text-gray-800 flex items-center gap-1">
                                                {{ $member->name }}
                                                {{-- Star/Subscribed Icon remains the same --}}
                                                @if ($isTeamSubscriber)
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                        fill="oklch(82.8% 0.189 84.429)" viewBox="0 0 24 24"
                                                        stroke-width="1.5" stroke="currentColor"
                                                        class="size-4 text-amber-400">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" />
                                                    </svg>
                                                @endif
                                            </div>
                                            <div class="text-xs text-gray-500">{{ $member->email }}</div>
                                        </div>

                                        @if (auth()->id() === ($team->owner->id ?? null))
                                            <form action="{{ route('team.remove-member', [$team->id, $member->id]) }}"
                                                method="POST" onsubmit="return confirm('Remove member?');"
                                                class="invisible group-hover:visible transition duration-150">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="text-sm text-red-600 hover:underline cursor-pointer">Remove</button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <!-- Notes -->
            <div class="lg:col-span-2 bg-white p-6 rounded-lg shadow">
                <div class="flex items-center justify-between">
                    <h4 class="text-lg font-medium text-gray-800">Team Notes</h4>
                    <a href="{{ route('notes.index') }}" class="text-sm text-indigo-600">View all notes</a>
                </div>

                @php
                    // Use loaded relation if present (controller will eager-load), otherwise query
                    $teamNotes = $team->relationLoaded('notes')
                        ? $team->notes
                        : $team->notes()->orderBy('created_at', 'desc')->get();
                @endphp

                @if ($teamNotes->isEmpty())
                    <p class="mt-4 text-sm text-gray-600">No notes shared with this team yet.</p>
                @else
                    <div class="mt-4 space-y-3">
                        @foreach ($teamNotes as $note)
                            <div class="p-4 border rounded-lg flex justify-between items-start">
                                <a href="{{ route('note.edit', $note->id) }}" class="flex-1 text-left">
                                    <h5 class="font-semibold text-gray-800">{{ $note->title ?? 'Untitled' }}</h5>
                                    <p class="mt-1 text-sm text-gray-600">
                                        {{ \Illuminate\Support\Str::limit($note->body, 160) }}</p>
                                    <p class="mt-2 text-xs text-gray-400">By {{ $note->user->name ?? '—' }} ·
                                        {{ $note->created_at->diffForHumans() }}</p>
                                </a>

                                <div class="ml-4 flex flex-col items-end gap-2">
                                    @can('delete', $note)
                                        <form action="{{ route('note.destroy', $note->id) }}" method="POST"
                                            onsubmit="return confirm('Delete this note?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="px-3 py-1 text-sm text-red-600 bg-red-50 rounded">Delete</button>
                                        </form>
                                    @endcan
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-dashboard-sidebar>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const copyBtn = document.getElementById('copy-invite-btn');
        const input = document.getElementById('invite-url-input');
        const notice = document.getElementById('invite-copied-notice');

        if (!copyBtn || !input || !notice) return;

        copyBtn.addEventListener('click', async () => {
            const url = input.value || '{{ $inviteUrl }}';
            try {
                await navigator.clipboard.writeText(url);
            } catch (e) {
                // fallback for older browsers
                input.classList.remove('hidden');
                input.select();
                document.execCommand('copy');
                input.classList.add('hidden');
            }

            // show feedback
            notice.classList.remove('opacity-0');
            setTimeout(() => notice.classList.add('opacity-0'), 2000);
        });
    });
</script>
