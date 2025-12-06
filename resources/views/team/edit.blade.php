<x-dashboard-sidebar header="Create Teams" description="Create your own space to share notes with teammates!">
    <div class="max-w-3xl mx-auto bg-white p-6 rounded-lg shadow">

        <form action="{{ route('team.update', $team->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Name</label>
                <input name="name" class="mt-1 block w-full rounded-md border-2 border-gray-200 p-2"
                    placeholder="Team name" value="{{ old('title', $team->name) }}" required>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Rules</label>
                <textarea name="rules" rows="6" class="mt-1 block w-full rounded-md border-2 border-gray-200 p-2"
                    placeholder="Writen rules to govern the team space for members to read!">{{ old('title', $team->rules) }}</textarea>
            </div>

            <div class="flex items-center gap-2">
                <button class="px-4 py-2 bg-indigo-600 text-white rounded">Save Changes</button>
                <a href="{{ route('team.show', $team->id) }}" class="text-sm text-gray-600">Cancel</a>
            </div>
        </form>
    </div>
</x-dashboard-sidebar>
