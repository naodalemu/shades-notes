<x-dashboard-sidebar header="New Note" description="Once you finish writing your ideas click save to save it and exit!">
    <div class="max-w-4xl mx-auto flex flex-col">
        <form action="{{ route('note.store') }}" method="POST" class="h-full flex flex-col">
            @csrf
            
            <!-- Toolbar / Header -->
            <div class="flex items-center justify-between py-4 mb-6 border-b border-gray-100">
                <div class="flex items-center gap-4">
                <a href="{{ route('notes.index') }}" class="flex items-center gap-2 text-gray-400 hover:text-gray-600">
                    <span class="transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    </span>
                    <span class="text-sm font-medium">Back to Notes</span>
                </a>
                </div>
                <div class="flex items-center gap-3">
                    <select name="team-to-share-to" class="text-sm text-gray-500 bg-transparent border-none focus:ring-0 cursor-pointer hover:text-gray-700">
                        <option value="">Private</option>
                        @foreach ($teams as $team)
                            <option value="{{ $team->id }}">Share with {{ $team->name }}</option>
                        @endforeach
                    </select>
                    <button class="px-5 py-2 bg-indigo-600 text-white text-sm font-medium rounded-full hover:bg-indigo-500 transition shadow-sm cursor-pointer">Save Note</button>
                </div>
            </div>

            <!-- Editor Area -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 md:p-12 overflow-y-auto">
                <div class="max-w-3xl mx-auto space-y-3">
                    <input 
                        name="title" 
                        class="w-full text-4xl font-bold text-gray-900 placeholder-gray-300 focus:ring-0 p-0 bg-transparent leading-relaxed outline-none" 
                        placeholder="Untitled Note" 
                        value="{{ old('title') }}"
                        required
                        autofocus
                    >
                    <textarea 
                        name="body" 
                        class="w-full h-[calc(100vh-300px)] resize-none text-lg text-gray-600 placeholder-gray-300 border-none focus:ring-0 p-0 bg-transparent leading-relaxed outline-none" 
                        placeholder="Start writing..."
                    >{{ old('body') }}</textarea>
                </div>
            </div>
        </form>
    </div>
</x-dashboard-sidebar>
