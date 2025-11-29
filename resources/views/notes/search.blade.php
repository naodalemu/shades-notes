<x-dashboard-sidebar header="Advanced Search" description="Filter your notes by content and date.">
    <form action="{{ route('notes.search') }}" method="GET" class="mb-6 grid gap-4 grid-cols-1 md:grid-cols-3">
        <div>
            <label class="text-sm font-medium text-gray-700">Search</label>
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Title or content"
                class="mt-1 block w-full rounded-md border-2 border-gray-200 p-2">
        </div>

        <div>
            <label class="text-sm font-medium text-gray-700">Last N days</label>
            <select name="days" class="mt-1 block w-full rounded-md border-2 border-gray-200 p-2">
                <option value="">Choose days</option>
                <option value="1" {{ request('days') == '1' ? 'selected' : '' }}>1 day</option>
                <option value="7" {{ request('days') == '7' ? 'selected' : '' }}>7 days</option>
                <option value="30" {{ request('days') == '30' ? 'selected' : '' }}>30 days</option>
                <option value="90" {{ request('days') == '90' ? 'selected' : '' }}>90 days</option>
            </select>
        </div>

        <div>
            <label class="text-sm font-medium text-gray-700">Date range</label>
            <div class="flex gap-2">
                <input type="date" name="from" value="{{ request('from') }}"
                    class="mt-1 block w-1/2 rounded-md border-2 border-gray-200 p-2">
                <input type="date" name="to" value="{{ request('to') }}"
                    class="mt-1 block w-1/2 rounded-md border-2 border-gray-200 p-2">
            </div>
        </div>

        <div class="md:col-span-3 flex gap-2">
            <a href="{{ route('notes.index') }}" class="px-4 py-2 border rounded text-gray-700">Reset</a>
            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded">Search</button>
        </div>
    </form>

    <div>
        <h2 class="text-lg font-semibold mb-4">Results ({{ $notes->total() }})</h2>

        @if ($notes->isEmpty())
            <div class="bg-white p-6 rounded shadow text-center text-gray-600">No notes found.</div>
        @else
            <div class="space-y-3">
                @foreach ($notes as $note)
                    <div class="bg-white p-4 rounded-lg shadow flex items-start justify-between">
                        <a href="{{ route('note.edit', $note->id) }}" class="flex-1 text-left">
                            <h3 class="text-lg font-semibold text-gray-800">{{ $note->title }}</h3>
                            <p class="mt-1 text-sm text-gray-600">
                                {{ \Illuminate\Support\Str::limit($note->body, 160) }}</p>
                            <p class="mt-2 text-xs text-gray-400">Created:
                                {{ $note->created_at->format('Y-m-d H:i') }}</p>
                        </a>

                        <div class="ml-4 flex items-center gap-2">
                            <form action="{{ route('note.destroy', $note->id) }}" method="POST"
                                onsubmit="return confirm('Delete this note?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="inline-flex items-center px-3 py-1.5 bg-red-50 text-red-700 rounded hover:bg-red-100">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $notes->links() }}
            </div>
        @endif
    </div>
</x-dashboard-sidebar>
