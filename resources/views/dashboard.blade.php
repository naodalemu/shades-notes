<x-dashboard-sidebar header="Dashboard" description="Overview and quick actions — placeholders for now.">
    <section class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-white p-4 rounded-lg shadow-sm">
            <h3 class="text-sm font-medium text-gray-500">Notes</h3>
            <p class="mt-2 text-2xl font-bold text-gray-800">—</p>
            <p class="mt-1 text-sm text-gray-500">Total notes (placeholder)</p>
        </div>

        <div class="bg-white p-4 rounded-lg shadow-sm">
            <h3 class="text-sm font-medium text-gray-500">Active Tags</h3>
            <p class="mt-2 text-2xl font-bold text-gray-800">—</p>
            <p class="mt-1 text-sm text-gray-500">Tags used recently</p>
        </div>

        <div class="bg-white p-4 rounded-lg shadow-sm">
            <h3 class="text-sm font-medium text-gray-500">Storage</h3>
            <p class="mt-2 text-2xl font-bold text-gray-800">—</p>
            <p class="mt-1 text-sm text-gray-500">Usage placeholder</p>
        </div>
    </section>

    <section class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white p-6 rounded-lg shadow-sm">
            <h2 class="text-lg font-medium text-gray-800">Recent Notes</h2>
            <p class="mt-2 text-sm text-gray-500">No notes yet — this area will show recent items.</p>

            <div class="mt-4 space-y-3">
                <div class="p-4 border rounded-md">
                    <div class="flex justify-between">
                        <h4 class="font-semibold text-gray-800">Note title placeholder</h4>
                        <span class="text-xs text-gray-500">Just now</span>
                    </div>
                    <p class="mt-2 text-sm text-gray-600">Short excerpt or preview goes here.</p>
                </div>

                <div class="p-4 border rounded-md">
                    <div class="flex justify-between">
                        <h4 class="font-semibold text-gray-800">Another note</h4>
                        <span class="text-xs text-gray-500">—</span>
                    </div>
                    <p class="mt-2 text-sm text-gray-600">Placeholder content for a saved note.</p>
                </div>
            </div>
        </div>

        <aside class="bg-white p-6 rounded-lg shadow-sm">
            <h2 class="text-lg font-medium text-gray-800">Quick Actions</h2>
            <div class="mt-4 space-y-3">
                <button class="w-full text-left px-3 py-2 bg-indigo-600 text-white rounded-md">Create new
                    note</button>
                @if (auth()->user()->subscribed('default'))
                    <button class="w-full text-left px-3 py-2 border rounded-md">Import / Export</button>
                    <button class="w-full text-left px-3 py-2 border rounded-md">Manage tags</button>
                @else
                    <p>Please Subscribe to access Import and Export Features</p>
                @endif
            </div>
        </aside>
    </section>
</x-dashboard-sidebar>
