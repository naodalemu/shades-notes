<x-dashboard-sidebar header="Your Notes" description="Place your mark of existance here">
    <div class="flex items-center justify-end mb-6 gap-6">
        @if (session('success'))
            <div class="flex-1 p-3 bg-green-50 border border-green-200 text-green-700 rounded">{{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="flex-1 p-3 bg-red-50 border border-red-200 text-red-700 rounded">{{ session('error') }}
            </div>
        @endif
        <a href="{{ route('note.create') }}"
            class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-md shadow hover:bg-indigo-700">+
            Add Note</a>
    </div>

    @if ($notes->isEmpty())
        <div class="bg-white p-6 rounded-lg shadow text-center">
            <p class="text-gray-600">You don't have any notes yet. Click <strong>Add Note</strong> to create one.
            </p>
        </div>
    @else
        <div class="grid grid-cols-3 gap-4">
            @foreach ($notes as $note)
                @php
                    $isOwner = auth()->user()->id === $note->user->id;
                @endphp
                <div
                    class="bg-white p-4 rounded-lg shadow flex items-stretch justify-between {{ $isOwner ? 'border border-sky-500' : '' }}">
                    <a href="{{ route('note.edit', $note->id) }}" class="flex-1 text-left">
                        <h3 class="text-lg font-semibold text-gray-800">{{ $note->title }}</h3>
                        <p class="mt-1 text-sm text-gray-600">
                            {{ \Illuminate\Support\Str::limit($note->body, 120) }}</p>
                    </a>

                    <div class="ml-4 flex flex-col items-end justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <button type="button" data-note-id="{{ $note->id }}"
                                class="share-note-button inline-flex items-center px-2 py-1.5 bg-indigo-50 text-indigo-700 rounded hover:bg-indigo-100 cursor-pointer">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-4">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M7.217 10.907a2.25 2.25 0 1 0 0 2.186m0-2.186c.18.324.283.696.283 1.093s-.103.77-.283 1.093m0-2.186 9.566-5.314m-9.566 7.5 9.566 5.314m0 0a2.25 2.25 0 1 0 3.935 2.186 2.25 2.25 0 0 0-3.935-2.186Zm0-12.814a2.25 2.25 0 1 0 3.933-2.185 2.25 2.25 0 0 0-3.933 2.185Z" />
                                </svg>
                            </button>
                            <form action="{{ route('note.destroy', $note->id) }}" method="POST"
                                onsubmit="return confirm('Delete this note?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="inline-flex items-center px-2 py-1.5 bg-red-50 text-red-700 rounded hover:bg-red-100 cursor-pointer">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="size-4">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                    </svg>
                                </button>
                            </form>
                        </div>

                        <div>
                            <p class="text-sm">by <span
                                    class="text-sky-500">{{ $isOwner ? 'you' : $note->user->name }}</span>
                            </p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <div id="shareModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
        <div class="bg-white p-6 rounded-lg border border-sky-500 w-full max-w-sm">
            <h3 class="text-xl font-bold mb-4">Share Note</h3>

            <form id="shareForm" method="POST"
                action="{{ route('notes.share', ['noteId' => 'TEMP_NOTE_ID', 'teamId' => 'TEMP_TEAM_ID']) }}">
                @csrf

                <input type="hidden" name="note_id" id="modalNoteId">

                <div class="mb-4">
                    <label for="team-to-share-to" class="block text-sm font-medium text-gray-700">Share note to:</label>
                    <select name="teamId" id="team-to-share-to" required
                        class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                        <option value="" disabled selected>Choose a Team</option>
                        @foreach ($teams as $team)
                            <option value="{{ $team->id }}">{{ $team->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex justify-end gap-3">
                    <button type="button" onclick="document.getElementById('shareModal').classList.add('hidden')"
                        class="px-4 py-2 text-gray-600 border border-gray-300 rounded-md hover:bg-gray-100">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                        Share
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Javascript to handle the modal display and form action update
        document.querySelectorAll('.share-note-button').forEach(button => {
            button.addEventListener('click', function() {
                const noteId = this.dataset.noteId;
                const modal = document.getElementById('shareModal');
                const form = document.getElementById('shareForm');
                const teamSelect = document.getElementById('team-to-share-to');

                // 1. Set the hidden Note ID input
                document.getElementById('modalNoteId').value = noteId;

                // 2. Clear any previous selection
                teamSelect.value = '';

                // Show the modal
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            });
        });

        // Handle form submission to insert the IDs into the URL
        document.getElementById('shareForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const noteId = document.getElementById('modalNoteId').value;
            const teamId = document.getElementById('team-to-share-to').value;

            // Construct the final route URL dynamically
            let actionUrl = this.action.replace('TEMP_NOTE_ID', noteId).replace('TEMP_TEAM_ID', teamId);

            // Change the form action and submit
            this.action = actionUrl;
            this.submit();
        });
    </script>
</x-dashboard-sidebar>
