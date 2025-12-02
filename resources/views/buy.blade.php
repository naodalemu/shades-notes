@php
    $activeVariantId = $activeVariantId ?? null;

    $isYearly = request('billing') === 'yearly';

    $proMonthlyId = env('VARIANT_ID_PRO_MONTHLY');
    $proYearlyId = env('VARIANT_ID_PRO_YEARLY');
    $teamMonthlyId = env('VARIANT_ID_TEAM_MONTHLY');
    $teamYearlyId = env('VARIANT_ID_TEAM_YEARLY');
@endphp

<x-dashboard-sidebar header="Choose a plan"
    description="Simple pricing for individuals and teams. Start with a free trial — no credit
                card required.">

    @if (session('error'))
        <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-700 rounded">{{ session('error') }}
        </div>
    @endif

    <!-- Billing toggle (visual only) -->
    <div class="flex items-center justify-center mb-6">
        <span class="text-sm text-gray-600 mr-4">Billing</span>
        <div class="inline-flex rounded-lg bg-gray-100 p-1">
            <a href="{{ route('pricing', ['billing' => 'monthly']) }}"
                class="px-3 py-1 rounded-md text-sm font-medium {{ !$isYearly ? 'bg-white shadow-sm text-gray-900' : 'text-gray-600 hover:bg-gray-50' }}">
                Monthly
            </a>
            <a href="{{ route('pricing', ['billing' => 'yearly']) }}"
                class="px-3 py-1 rounded-md text-sm font-medium {{ $isYearly ? 'bg-white shadow-sm text-gray-900' : 'text-gray-600 hover:bg-gray-50' }}">
                Yearly (save 16%)
            </a>
        </div>
    </div>

    <!-- Pricing cards -->
    <section class="grid gap-6 grid-cols-1 md:grid-cols-3 mb-10">
        <!-- Free -->
        <div class="border rounded-lg bg-white p-6 flex flex-col">
            <h3 class="text-lg font-semibold text-gray-800">Free</h3>
            <p class="mt-2 text-sm text-gray-500">Great to try — essentials only</p>

            <div class="mt-6">
                <span class="text-3xl font-extrabold text-gray-900">Free</span>
                <span class="text-sm text-gray-500">/ forever</span>
            </div>

            <ul class="mt-6 space-y-2 text-sm text-gray-600 flex-1">
                <li>5 notes</li>
                <li>Basic search</li>
                <li>Email support</li>
            </ul>

            <a href={{ route('dashboard') }}
                class="mt-6 inline-block w-full text-center px-4 py-2 rounded-md bg-indigo-50 text-indigo-600 font-medium border border-indigo-100">Get
                started</a>
        </div>

        <!-- Pro -->
        <div
            class="border-2 {{ $activeVariantId == ($isYearly ? $proYearlyId : $proMonthlyId) ? 'border-indigo-800 shadow-xl' : 'border-indigo-600' }} rounded-lg bg-white p-6 flex flex-col">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-800">Pro</h3>
                <span
                    class="inline-flex items-center px-2 py-0.5 rounded-full bg-indigo-100 text-indigo-800 text-xs">Popular</span>
            </div>
            <p class="mt-2 text-sm text-gray-500">For power users — unlimited notes</p>

            <div class="mt-6">
                <span class="text-4xl font-extrabold text-gray-900">{{ $isYearly ? '$59.99' : '$5.99' }}</span>
                <span class="text-sm text-gray-500">/ {{ $isYearly ? 'year' : 'month' }}</span>
            </div>

            <ul class="mt-6 space-y-2 text-sm text-gray-600 flex-1">
                <li>Unlimited notes</li>
                <li>Custome profile picture</li>
                <li>Tagging & advanced search</li>
                <li>Sync across devices</li>
                <li>Priority email support</li>
            </ul>

            @php
                $currentProId = $isYearly ? $proYearlyId : $proMonthlyId;
                $isProSubscribed = $activeVariantId == $currentProId;
            @endphp

            <form action="{{ route('lemon.subscribe', ['variantId' => $currentProId]) }}" method="get" class="mt-6">
                @csrf
                <input type="hidden" name="plan" value="{{ $isYearly ? 'pro_yearly' : 'pro_monthly' }}">

                @if ($isProSubscribed)
                    <button type="button"
                        class="w-full inline-flex justify-center items-center px-4 py-2 bg-black text-white rounded-md shadow cursor-default">
                        SUBSCRIBED
                    </button>
                @else
                    <button type="submit"
                        class="w-full inline-flex justify-center items-center px-4 py-2 bg-indigo-600 text-white rounded-md shadow hover:bg-indigo-700 cursor-pointer">
                        {{ $isYearly ? '$59.99 / year' : '$5.99 / month' }}
                    </button>
                @endif
            </form>
        </div>

        <!-- Team -->
        <div
            class="border {{ $activeVariantId == ($isYearly ? $teamYearlyId : $teamMonthlyId) ? 'border-indigo-800 shadow-xl' : 'border-gray-200' }} rounded-lg bg-white p-6 flex flex-col">
            <h3 class="text-lg font-semibold text-gray-800">Team</h3>
            <p class="mt-2 text-sm text-gray-500">Collaboration for small teams</p>

            <div class="mt-6">
                <span class="text-3xl font-extrabold text-gray-900">{{ $isYearly ? '$99.99' : '$9.99' }}</span>
                <span class="text-sm text-gray-500">/ {{ $isYearly ? 'year' : 'month' }} per seat</span>
            </div>

            <ul class="mt-6 space-y-2 text-sm text-gray-600 flex-1">
                <li>Everything in PRO &</li>
                <li>Shared notebooks</li>
                <li>Team permissions</li>
                <li>Priority support</li>
                <li>SSO (coming soon)</li>
            </ul>

            @php
                $currentTeamId = $isYearly ? $teamYearlyId : $teamMonthlyId;
                $isTeamSubscribed = $activeVariantId == $currentTeamId;
            @endphp

            <form action="{{ route('lemon.subscribe', ['variantId' => $currentTeamId]) }}" method="get"
                class="mt-6">
                @csrf
                <input type="hidden" name="plan" value="{{ $isYearly ? 'team_yearly' : 'team_monthly' }}">

                @if ($isTeamSubscribed)
                    <button type="button"
                        class="w-full inline-flex justify-center items-center px-4 py-2 bg-black text-white rounded-md shadow cursor-default">
                        SUBSCRIBED
                    </button>
                @else
                    <button type="submit"
                        class="w-full inline-flex justify-center items-center px-4 py-2 border border-gray-200 rounded-md hover:bg-gray-50 cursor-pointer">
                        {{ $isYearly ? '$99.99 / year' : '$9.99 / month' }}
                    </button>
                @endif
            </form>
        </div>
    </section>

    <!-- Subscription status & billing management -->
    @auth
        @if (Auth::user()->subscribed('default'))
            <div class="mb-8 max-w-4xl mx-auto">
                <div
                    class="flex items-center gap-4 bg-linear-to-r from-indigo-50 via-white to-indigo-50 border border-indigo-200 p-4 rounded-lg shadow-sm">
                    <div class="shrink-0">
                        <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h4 class="text-sm font-semibold text-indigo-700">You're subscribed</h4>
                        <p class="mt-1 text-sm text-indigo-600">Thank you, your subscription is active. Manage billing or
                            update your plan below.</p>
                    </div>
                    <div class="shrink-0">
                        <a href="{{ auth()->user()->customerPortalUrl() }}" target="_blank"
                            class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-indigo-100 text-indigo-700 rounded-full font-medium shadow-sm hover:shadow-md transition">
                            Manage Billing & Subscription
                        </a>
                    </div>
                </div>
            </div>
        @endif
    @endauth

    <!-- Features / details -->
    <section class="grid gap-6 grid-cols-1 md:grid-cols-2">
        <div class="bg-white p-6 rounded-lg shadow-sm">
            <h4 class="text-lg font-medium text-gray-800">What's included</h4>
            <ul class="mt-4 space-y-3 text-sm text-gray-600">
                <li class="flex items-start"><span class="mr-3 text-indigo-600">●</span> Notes with Markdown support
                </li>
                <li class="flex items-start"><span class="mr-3 text-indigo-600">●</span> Fast search and tags</li>
                <li class="flex items-start"><span class="mr-3 text-indigo-600">●</span> Export and backup</li>
                <li class="flex items-start"><span class="mr-3 text-indigo-600">●</span> Priority support on paid
                    plans</li>
            </ul>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-sm">
            <h4 class="text-lg font-medium text-gray-800">Need help deciding?</h4>
            <p class="mt-2 text-sm text-gray-600">Contact us for custom plans, invoicing, or to discuss volume
                discounts for teams.</p>
            <div class="mt-4">
                <a href="mailto:sales@example.com"
                    class="inline-block px-4 py-2 bg-indigo-600 text-white rounded-md">Contact sales</a>
            </div>
        </div>
    </section>
</x-dashboard-sidebar>
