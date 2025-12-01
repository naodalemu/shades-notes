<x-dashboard-sidebar header="Teams" description="Teams you belong to">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold text-gray-800">Your Teams</h1>
        <a href="{{ route("team.create") }}" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-md shadow hover:bg-indigo-700">+
            Create Team</a>
    </div>

    @if ($teams->isEmpty())
        <div class="bg-white p-6 rounded-lg shadow text-center">
            <p class="text-gray-600">You are not inside any team. Join one or create a new team to collaborate.</p>
            <div class="mt-4">
                <a href="{{ route("team.create") }}" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-md shadow hover:bg-indigo-700">Create a Team</a>
                <a href="/teams/join" class="ml-3 inline-flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 text-gray-700 rounded-md shadow hover:bg-gray-50">Join a Team</a>
            </div>
        </div>
    @else
        <div class="grid gap-4">
            @foreach ($teams as $team)
                <div class="bg-white p-4 rounded-lg shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800">{{ $team->name ?? 'Unnamed Team' }}</h3>
                            @if ($team->rules ?? false)
                                <p class="mt-1 text-sm text-gray-600">{{ $team->rules }}</p>
                            @endif
                        </div>

                        <div class="flex items-center gap-2">
                            <a href="/teams/{{ $team->id }}" class="text-sm text-indigo-600 hover:underline">View</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</x-dashboard-sidebar>
