<x-dashboard-sidebar header="Your Teams" description="Teams you belong to and you own!">
    <div class="flex items-center justify-end mb-6 gap-6">
        <div class="flex-1">
            @if (session('success'))
                <div class="p-3 bg-green-50 border border-green-200 text-green-700 rounded">{{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="p-3 bg-red-50 border border-red-200 text-red-700 rounded">{{ session('error') }}
                </div>
            @endif
        </div>
        <a href="{{ route('team.create') }}"
            class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-md shadow hover:bg-indigo-700">+
            Create Team</a>
    </div>

    @if ($teams->isEmpty())
        <div class="bg-white p-6 rounded-lg shadow text-center">
            <p class="text-gray-600">You are not inside any team. Join one or create a new team to collaborate.</p>
            <div class="mt-4">
                <a href="{{ route('team.create') }}"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-md shadow hover:bg-indigo-700">Create
                    a Team</a>
                <a href="/teams/join"
                    class="ml-3 inline-flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 text-gray-700 rounded-md shadow hover:bg-gray-50">Join
                    a Team</a>
            </div>
        </div>
    @else
        <div class="grid grid-cols-4 gap-4">
            @foreach ($teams as $team)
                @php
                    $isOwner = auth()->user()->id === $team->owner->id;
                @endphp
                <a href="team/{{ $team->id }}"
                    class="bg-white p-4 rounded-lg shadow {{ $isOwner ? 'border border-sky-500' : '' }}">
                    <div class="flex flex-col">
                        <div class="flex justify-between">
                            <h3 class="text-lg font-semibold text-gray-800">{{ $team->name ?? 'Unnamed Team' }}</h3>
                            <p class="text-sm">by <span
                                    class="text-sky-500">{{ $isOwner ? 'you' : $team->owner->name }}</span></p>
                        </div>

                        <div class="flex flex-col items-start gap-2">
                            @if ($team->rules ?? false)
                                <p class="mt-1 text-sm text-gray-600">
                                    {{ \Illuminate\Support\Str::limit($team->rules, 120) }}</p>
                            @endif
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
</x-dashboard-sidebar>
