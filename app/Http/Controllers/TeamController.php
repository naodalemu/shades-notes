<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TeamController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();

        // `team` relationship is a BelongsTo; access as property to get the model (or null).
        $teams = $user->teams;

        return view('team.index', compact('teams'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('team.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'rules' => 'nullable|string',
        ]);

        $user = Auth::user();

        $teamData = [
            "name" => $validatedData["name"],
            "rules" => $validatedData["rules"],
            "owner_user_id" => $user->id,
        ];

        $team = Team::create($teamData);

        $team->users()->attach($user->id);

        return redirect()->route("teams.index")->with("success", "Team successfully created, Add members to it or invite them via link!");
    }

    /**
     * Display the specified resource.
     */
    public function show(Team $team)
    {
        $user = Auth::user();

        if (! $team->users->contains($user)) {
            return redirect()->route("teams.index")->with("error", "You don't belong to that team!");
        }

        $team->load(['users', 'owner', 'notes.user']);

        return view("team.show", compact("team"));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Team $team)
    {
        $user = Auth::user();

        if ($team->owner->id !== $user->id) {
            return back()->with("error", "Only owners can edit a team!");
        }

        return view("team.edit", compact('team'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Team $team)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'rules' => 'nullable|string',
        ]);

        $team->update($data);

        return redirect()->route('team.show', $team->id)->with('success', 'Team updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Team $team)
    {
        $user = Auth::user();
        
        if ($team->owner->id !== $user->id) {
            return back()->with("error", "Only owners can delete a team!");
        }
        
        $team->delete();
        return redirect()->route('teams.index')->with('success', 'Team deleted');
    }

    public function invite(string $teamId)
    {
        $user = Auth::user();

        $user->teams()->syncWithoutDetaching([$teamId]);

        $team = Team::findOrFail($teamId);

        $welcome = "Welcome to \"" . $team->name . "\" team!";

        return redirect()->route("teams.index")->with("success", $welcome);
    }

    public function leave(Team $team)
    {
        $user = Auth::user();

        if ($team->owner_user_id === $user->id) {
            return back()->with('error', 'You must transfer ownership or delete the team before leaving.');
        }

        $team->users()->detach($user->id);

        $goodbye = "You have successfully left the team '{$team->name}'.";

        return redirect()->route("teams.index")->with("success", $goodbye);
    }

    public function removeUserFromTeam(Team $team, string $memberId)
    {
        $user = Auth::user();

        $member = User::findOrFail($memberId);

        if ($team->owner_user_id !== $user->id) {
            return back()->with('error', 'You are not authorized to remove members from this team.');
        }

        if ($member->id === $team->owner->id) {
            return back()->with('error', 'The team owner cannot be removed. Ownership must be transferred first.');
        }

        $team->users()->detach($member->id);

        return back()->with('success', "Member {$member->name} has been successfully removed from the team.");
    }
}
