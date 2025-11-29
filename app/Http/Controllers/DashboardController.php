<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function show(Request $request)
    {
        return view("dashboard");
    }

    public function buy(Request $request)
    {
        $user = auth()->user();
        $activeVariantId = null;

        if ($user && $user->subscribed('default')) {
            // Get the active subscription object
            $subscription = $user->subscription('default');

            // Get the current variant ID. Lemon Squeezy stores this on the subscription.
            $activeVariantId = $subscription->variant_id;
        }

        return view("buy", [
            'activeVariantId' => $activeVariantId,
        ]);
    }

    public function subscribe(Request $request, string $variantId)
    {
        if (!Auth::check()) {
            return redirect()->route("login")->with("error", "Please log in to subscribe.");
        }

        $url = $request->user()->subscribe($variantId)->redirectTo(url("/dashboard"))->url();
        return redirect($url);
    }
}
