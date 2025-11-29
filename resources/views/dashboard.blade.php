<x-dashboard-sidebar header="Welcome back!" description="Here's what's happening in your workspace.">
    @php
        $user = auth()->user();
        $notesQuery = $user ? $user->notes() : \App\Models\Note::query();
        $notesCount = $notesQuery->count();
        $recentNotes = $notesQuery->orderBy('created_at', 'desc')->take(2)->get();
        $storageBytes = $notesQuery->get()->reduce(function($carry, $n){ return $carry + strlen($n->body ?? ''); }, 0);
        $storageKb = $storageBytes ? round($storageBytes / 1024, 1) : 0;
    @endphp

    <section class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-white p-4 rounded-lg shadow-sm">
            <h3 class="text-sm font-medium text-gray-500">Notes</h3>
            <p class="mt-2 text-2xl font-bold text-gray-800">{{ $notesCount }}</p>
            <p class="mt-1 text-sm text-gray-500">Total notes in your account</p>
        </div>

        <div class="bg-white p-4 rounded-lg shadow-sm">
            <h3 class="text-sm font-medium text-gray-500">Active Tags</h3>
            <p class="mt-2 text-2xl font-bold text-gray-800">—</p>
            <p class="mt-1 text-sm text-gray-500">Tags used recently</p>
        </div>

        <div class="bg-white p-4 rounded-lg shadow-sm">
            <h3 class="text-sm font-medium text-gray-500">Storage</h3>
            <p class="mt-2 text-2xl font-bold text-gray-800">{{ $storageKb }} KB</p>
            <p class="mt-1 text-sm text-gray-500">Approx. space used by notes</p>
        </div>
    </section>

    <section class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white p-6 rounded-lg shadow-sm">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-medium text-gray-800">Recent Notes</h2>
                <a href="{{ route('notes.index') }}" class="text-sm text-indigo-600 hover:underline">View all</a>
            </div>

            @if($recentNotes->isEmpty())
                <p class="mt-2 text-sm text-gray-500">You have no notes yet. Create one to get started.</p>
            @else
                <div class="mt-4 space-y-3">
                    @foreach($recentNotes as $note)
                        <div class="p-4 border rounded-md hover:shadow-sm transition">
                            <div class="flex justify-between items-start gap-4">
                                <a href="{{ route('note.edit', $note->id) }}" class="flex-1 text-left">
                                    <h4 class="font-semibold text-gray-800">{{ $note->title ?: 'Untitled' }}</h4>
                                    <p class="mt-2 text-sm text-gray-600">{{ \Illuminate\Support\Str::limit($note->body ?? '', 160) }}</p>
                                </a>
                                <div class="text-right">
                                    <span class="text-xs text-gray-500">{{ $note->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <aside class="bg-white p-6 rounded-lg shadow-sm">
            <h2 class="text-lg font-medium text-gray-800">Quick Actions</h2>
            <div class="mt-4 space-y-3">
                <a href="{{ route('note.create') }}" class="block text-left px-3 py-2 bg-indigo-600 text-white rounded-md">Create new note</a>
                @if (method_exists($user, 'subscribed') && $user->subscribed('default'))
                    <a href="#" class="block text-left px-3 py-2 border rounded-md">Import / Export</a>
                    <a href="#" class="block text-left px-3 py-2 border rounded-md">Manage tags</a>
                @else
                    <p class="text-sm text-gray-600">Subscribe to access Import & Export features.</p>
                    <a href="{{ route('pricing') }}" class="text-sm text-indigo-600 hover:underline">View plans</a>
                @endif
            </div>

            <div class="mt-6 border-t pt-4">
                <h3 class="text-sm font-medium text-gray-500">Account</h3>
                <p class="mt-2 text-sm text-gray-600">Member since {{ optional($user->created_at)->format('M Y') }}</p>
                <a href="{{ route('settings') }}" class="mt-3 inline-block text-sm text-indigo-600 hover:underline">Manage profile</a>
            </div>
        </aside>
    </section>
</x-dashboard-sidebar>
