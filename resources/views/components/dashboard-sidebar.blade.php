@props(['header' => '', 'description' => ''])

@php
    $subscribed = auth()->user()->subscribed('default');
@endphp

<x-layout>
    <div class="min-h-screen flex bg-gray-100">
        <!-- Sidebar -->
        <aside class="hidden md:flex md:flex-col w-64 bg-white border-r">
            <div class="px-6 py-4 border-b">
                <a href="/dashboard" class="text-lg font-semibold text-indigo-600">NotesApp</a>
            </div>

            <nav class="flex-1 px-4 py-6 space-y-2">
                <a href="/dashboard"
                    class="flex items-center px-3 py-2 rounded-md text-sm font-medium text-indigo-700 bg-indigo-50">
                    <!-- icon -->
                    <svg class="w-5 h-5 mr-3 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7V3m8 4V3M3 11h18M5 21h14a2 2 0 002-2V7H3v12a2 2 0 002 2z" />
                    </svg>
                    Dashboard
                </a>

                <a href="{{ route('notes.index') }}"
                    class="flex items-center px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                    <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 8h10M7 12h4m1 8h2a2 2 0 002-2v-3H6v3a2 2 0 002 2h2" />
                    </svg>
                    My Notes
                </a>

                <a href="{{ route('settings') }}"
                    class="flex items-center px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-5 mr-3 text-gray-400">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.991a6.932 6.932 0 0 1 0-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    </svg>

                    Settings
                </a>

                <a href="{{ route('pricing') }}"
                    class="flex items-center px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-5 mr-3 text-gray-400">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z" />
                    </svg>
                    Subscription
                </a>

                <a href="{{ $subscribed ? '/search' : '/pricing' }}"
                    class="flex items-center px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50 relative">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-5 mr-3 text-gray-400">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                    Advanced Search

                    <p
                        class="absolute bg-gradient-to-br from-blue-600 to-sky-400 px-2 pb-0.5 text-white text-xs right-2 rounded-sm">
                        Pro</p>
                </a>
            </nav>

            @auth
                <div class="px-4 py-4 border-t">
                    <form action="/logout" method="post">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="text-sm text-red-600 hover:underline cursor-pointer">Sign out</button>
                    </form>
                </div>
            @endauth
            @guest
                <div class="px-4 py-4 border-t">
                    <a href="/login" class="text-sm text-red-600 hover:underline">Login</a>
                </div>
            @endguest
        </aside>

        <!-- Mobile topbar -->
        <div class="md:hidden w-full bg-white border-b">
            <div class="flex items-center justify-between px-4 py-3">
                <a href="/" class="text-lg font-semibold text-indigo-600">NotesApp</a>
                <button class="text-gray-600">Menu</button>
            </div>
        </div>

        <!-- Main content -->
        <main class="flex-1 p-6">
            <header class="mb-6 flex justify-between">
                <div>
                    <h1 class="text-2xl font-semibold text-gray-800">{{ $header }}</h1>
                    <p class="mt-1 text-sm text-gray-600">{{ $description }}</p>
                </div>

                <div class="flex gap-2 items-center">
                    <p class="font-semibold">{{ auth()->user()->name }}</p>
                    @if ($subscribed)
                        <div class="rounded-full w-8 h-8 overflow-hidden bg-gradient-to-t from-blue-400 to-green-200">
                            <img src="https://api.dicebear.com/9.x/{{ auth()->user()->profile_style }}/svg?seed={{ auth()->user()->profile_word }}&backgroundColor=transparent"
                                alt="{{ auth()->user()->name }}">
                        </div>
                    @else
                        <div class="rounded-full w-8 h-8 overflow-hidden">
                            <img src="https://api.dicebear.com/9.x/thumbs/svg?seed={{ auth()->user()->profile_word }}&backgroundColor=69d2e7&shapeColor=1c799f"
                                alt="{{ auth()->user()->name }}">
                        </div>
                    @endif
                </div>
            </header>

            {{ $slot }}
        </main>
    </div>
</x-layout>
