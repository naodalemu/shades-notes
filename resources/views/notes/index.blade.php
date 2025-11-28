<x-dashboard-sidebar header="Your Notes" description="Place your mark of existance here">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold text-gray-800"></h1>
        <a href="{{ route('note.create') }}"
            class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-md shadow hover:bg-indigo-700">+
            Add Note</a>
    </div>

    @if (session('success'))
        <div class="mb-4 p-3 bg-green-50 border border-green-200 text-green-700 rounded">{{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-700 rounded">{{ session('error') }}
            <a href="/pricing" class="inline-flex items-center text-black underline">Go to pricing!</a>
        </div>
    @endif

    @if ($notes->isEmpty())
        <div class="bg-white p-6 rounded-lg shadow text-center">
            <p class="text-gray-600">You don't have any notes yet. Click <strong>Add Note</strong> to create one.
            </p>
        </div>
    @else
        <div class="grid gap-4">
            @foreach ($notes as $note)
                <div class="bg-white p-4 rounded-lg shadow flex items-start justify-between">
                    <a href="{{ route('note.edit', $note->id) }}" class="flex-1 text-left">
                        <h3 class="text-lg font-semibold text-gray-800">{{ $note->title }}</h3>
                        <p class="mt-1 text-sm text-gray-600">
                            {{ \Illuminate\Support\Str::limit($note->body, 120) }}</p>
                    </a>

                    <div class="ml-4 flex items-center gap-2">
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
                </div>
            @endforeach
        </div>
    @endif
</x-dashboard-sidebar>
