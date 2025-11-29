<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class SettingsController extends Controller
{
    /**
     * Available Dicebear styles used in settings.
     *
     * @return array
     */
    protected function styles(): array
    {
        return [
            'thumbs','identicon','bottts','pixel-art','adventurer','micah','avataaars',
            'adventurer','adventurer-neutral','avataaars-neutral','big-ears','big-ears-neutral',
            'big-smile','croodles','croodles-neutral','dylan','fun-emoji','glass','icons','initials','lorelei','lorelei-neutral'
        ];
    }

    public function edit()
    {
        $user = Auth::user();

        $styles = $this->styles();

        return view('settings', compact('user', 'styles'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $availableStyles = $this->styles();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'password' => ['nullable', 'confirmed', 'min:6'],
            'profile_word' => ['nullable', 'string', 'max:255'],
            'profile_style' => ['nullable', Rule::in($availableStyles)],
        ]);

        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->profile_word = $data['profile_word'] ?? null;
        $user->profile_style = $data['profile_style'] ?? ($user->profile_style ?? 'identicon');

        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        return redirect()->route('settings')->with('success', 'Profile updated successfully.');
    }
}
