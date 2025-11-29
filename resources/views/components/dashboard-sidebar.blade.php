@props(['header' => '', 'description' => ''])

@php
    function isSubscriber()
    {
        $user = auth()->user();

        $proMonthly = env('VARIANT_ID_PRO_MONTHLY');
        $proYearly = env('VARIANT_ID_PRO_YEARLY');
        $teamMonthly = env('VARIANT_ID_TEAM_MONTHLY');
        $teamYearly = env('VARIANT_ID_TEAM_YEARLY');

        return $user->subscribedToVariant($proMonthly) || $user->subscribedToVariant($proYearly) || $user->subscribedToVariant($teamMonthly) || $user->subscribedToVariant($teamYearly);
    }

    function isSubscribedToTeam()
    {
        $user = auth()->user();

        $teamMonthly = env('VARIANT_ID_TEAM_MONTHLY');
        $teamYearly = env('VARIANT_ID_TEAM_YEARLY');

        return $user->subscribedToVariant($teamMonthly) || $user->subscribedToVariant($teamYearly);
    }
@endphp

<x-layout>
    <div class="min-h-screen flex bg-gray-100">
        <!-- Sidebar -->
        <aside class="hidden md:flex md:flex-col w-64 bg-white border-r">
            <div class="px-6 py-4 border-b">
                <a href="/dashboard" class="text-lg font-semibold text-indigo-600">Shades of Notes</a>
            </div>

            <nav class="flex-1 px-4 py-6 space-y-2">
                @php
                    $isDashboard = request()->routeIs('dashboard') || request()->is('dashboard');
                    $isNotes = request()->routeIs('notes') || request()->is('notes');
                    $isSettings = request()->routeIs('settings') || request()->is('settings');
                    $isPricing = request()->routeIs('pricing') || request()->is('pricing');
                    $isSearch = request()->routeIs('search') || request()->is('search');
                    $isTeams = request()->routeIs('teams') || request()->is('teams');
                @endphp

                <a href="/dashboard"
                    class="{{ $isDashboard ? 'flex items-center px-3 py-2 rounded-md text-sm font-medium text-indigo-700 bg-indigo-50' : 'flex items-center px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50' }}">
                    <!-- icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-5 mr-3 {{ $isDashboard ? 'text-indigo-600' : '' }}">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                    </svg>
                    Dashboard
                </a>

                <a href="{{ route('notes.index') }}"
                    class="{{ $isNotes ? 'flex items-center px-3 py-2 rounded-md text-sm font-medium text-indigo-700 bg-indigo-50' : 'flex items-center px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-5 mr-3 {{ $isNotes ? 'text-indigo-600' : 'text-gray-400' }}">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                    </svg>
                    My Notes
                </a>

                <a href="{{ route('settings') }}"
                    class="{{ $isSettings ? 'flex items-center px-3 py-2 rounded-md text-sm font-medium text-indigo-700 bg-indigo-50' : 'flex items-center px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor"
                        class="size-5 mr-3 {{ $isSettings ? 'text-indigo-600' : 'text-gray-400' }}">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.991a6.932 6.932 0 0 1 0-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    </svg>

                    Settings
                </a>

                <a href="{{ route('pricing') }}"
                    class="{{ $isPricing ? 'flex items-center px-3 py-2 rounded-md text-sm font-medium text-indigo-700 bg-indigo-50' : 'flex items-center px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor"
                        class="size-5 mr-3 {{ $isPricing ? 'text-indigo-600' : 'text-gray-400' }}">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z" />
                    </svg>
                    Subscription
                </a>

                <a href="{{ isSubscriber() ? route('notes.search') : route('pricing') }}"
                    class="{{ $isSearch ? 'flex items-center px-3 py-2 rounded-md text-sm font-medium text-indigo-700 bg-indigo-50 relative' : 'flex items-center px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50 relative' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor"
                        class="size-5 mr-3 {{ $isSearch ? 'text-indigo-600' : 'text-gray-400' }}">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                    Advanced Search

                    <p
                        class="absolute bg-linear-to-br from-blue-600 to-sky-400 px-2 pb-0.5 text-white text-xs right-2 rounded-sm">
                        Pro
                    </p>
                </a>

                <a href="{{ isSubscribedToTeam() ? route('teams.index') : route('pricing') }}"
                    class="{{ $isTeams ? 'flex items-center px-3 py-2 rounded-md text-sm font-medium text-indigo-700 bg-indigo-50 relative' : 'flex items-center px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50 relative' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-5 mr-3 {{ $isTeams ? 'text-indigo-600' : 'text-gray-400' }}">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                    </svg>
                    Team

                    <p
                        class="absolute bg-linear-to-br from-blue-600 to-sky-400 px-2 pb-0.5 text-white text-xs right-2 rounded-sm">
                        Team
                    </p>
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

                <a href="{{ route('settings') }}" class="flex gap-2 items-center">
                    <p class="font-semibold">{{ auth()->user()->name }}</p>
                    @if (isSubscriber())
                        <div class="rounded-full w-8 h-8 overflow-hidden bg-linear-to-br from-blue-400 to-green-200">
                            <img src="https://api.dicebear.com/9.x/{{ auth()->user()->profile_style }}/svg?seed={{ auth()->user()->profile_word ?? auth()->user()->name }}&backgroundColor=transparent"
                                alt="{{ auth()->user()->name }}">
                        </div>
                    @else
                        <div class="rounded-full w-8 h-8 overflow-hidden">
                            <img src="https://api.dicebear.com/9.x/thumbs/svg?seed={{ auth()->user()->profile_word ?? auth()->user()->name }}&backgroundColor=69d2e7&shapeColor=1c799f"
                                alt="{{ auth()->user()->name }}">
                        </div>
                    @endif
                </a>
            </header>

            {{ $slot }}
        </main>
    </div>
</x-layout>
