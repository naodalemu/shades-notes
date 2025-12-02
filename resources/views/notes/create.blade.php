<x-dashboard-sidebar header="Create Notes" description="Place your mark of existance here">
        <div class="max-w-3xl mx-auto bg-white p-6 rounded-lg shadow">

            <form action="{{ route('note.store') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Title</label>
                    <input name="title" class="mt-1 block w-full rounded-md border-2 border-gray-200 p-2"
                        value="{{ old('title') }}" required>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Body</label>
                    <textarea name="body" rows="6" class="mt-1 block w-full rounded-md border-2 border-gray-200 p-2">{{ old('body') }}</textarea>
                </div>

                <select name="team-to-share-to" id="team-to-share-to">
                    <option value="">Share with a team?</option>
                    @foreach ($teams as $team)
                        <option value="{{ $team->id }}">{{ $team->name }}</option>
                    @endforeach
                </select>

                <div class="flex items-center gap-2">
                    <button class="px-4 py-2 bg-indigo-600 text-white rounded">Create</button>
                    <a href="{{ route('notes.index') }}" class="text-sm text-gray-600">Cancel</a>
                </div>
            </form>
        </div>
</x-dashboard-sidebar>
