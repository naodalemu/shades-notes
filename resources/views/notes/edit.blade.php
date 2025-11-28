<x-dashboard-sidebar header="Edit Note" description="Edit the mark of existance you created">
    <div class="max-w-3xl mx-auto bg-white p-6 rounded-lg shadow">
        <h1 class="text-xl font-semibold mb-4">Edit Note</h1>

        <form action="{{ route('note.update', $note->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Title</label>
                <input name="title" class="mt-1 block w-full rounded-md border-2 border-gray-200 p-2"
                    value="{{ old('title', $note->title) }}" required>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Body</label>
                <textarea name="body" rows="6" class="mt-1 block w-full rounded-md border-2 border-gray-200 p-2">{{ old('body', $note->body) }}</textarea>
            </div>

            <div class="flex items-center gap-2">
                <button class="px-4 py-2 bg-indigo-600 text-white rounded">Save</button>
                <a href="{{ route('notes.index') }}" class="text-sm text-gray-600">Cancel</a>
            </div>
        </form>
    </div>
</x-dashboard-sidebar>
