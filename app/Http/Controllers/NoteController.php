<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\Team;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\VarDumper\Caster\RedisCaster;

class NoteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();

        $personalNotes = $user->notes()->orderBy("created_at", "desc")->get();
        $teamsId = $user->teams->pluck('id');

        $sharedNotes = collect();

        if ($teamsId->isNotEmpty()) {
            $sharedNotes = Note::whereHas("teams", function ($query) use ($teamsId) {
                $query->whereIn("team_id", $teamsId);
            })->whereNotIn("id", $personalNotes->pluck("id"))->get();
        }

        $allNotes = $personalNotes->merge($sharedNotes);

        $soretedNotes = $allNotes->sortByDesc("created_at");

        $teams = $user->teams;

        return view('notes.index', ['notes' => $soretedNotes, 'teams' => $teams]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (Gate::denies('create', Note::class)) {
            return redirect()->route("notes.index")->with("error", "You have reached your 5-note limit. Please upgrade to Pro for unlimited notes.");
        }

        $teams = auth()->user()->teams;

        return view('notes.create', compact("teams"));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'nullable|string',
        ]);

        $data['user_id'] = auth()->id() ?? null;
        $teamToShareTo = $request["team-to-share-to"] ?? null;

        $note = Note::create($data);
        $successMessage = 'Note created';

        if ($teamToShareTo) {
            Note::attachNoteToTeam($note, $teamToShareTo);

            $successMessage = "Note created and shared successfully";
        }

        return redirect()->route('notes.index')->with('success', $successMessage);
    }

    /**
     * Display the specified resource.
     */
    public function show(Note $note)
    {
        // show can be used as edit/view page
        return view('notes.show', compact('note'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Note $note)
    {
        return view('notes.edit', compact('note'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Note $note)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'nullable|string',
        ]);

        $note->update($data);

        return redirect()->route('notes.index')->with('success', 'Note updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Note $note)
    {
        if (auth()->check() && auth()->id() === $note->user_id) {
            $note->delete();
            return redirect()->route('notes.index')->with('success', 'Note deleted');
        }

        return redirect()->route('notes.index')->with('error', 'Not authorized, you can not delete a note that does not belong to you!');
    }

    /**
     * Advanced search for notes.
     */
    public function search(Request $request)
    {
        // --- 1. Validation ---
        $request->validate([
            'q'    => 'nullable|string|max:255',
            'days' => 'nullable|integer|min:0|max:3650',
            'from' => 'nullable|date',
            'to'   => 'nullable|date',
        ]);

        $user = Auth::user();
        $userId = $user->id;
        $teamIds = $user->teams->pluck('id');

        // --- 2. Base Query: Define Access Permissions (The Core Fix) ---
        // Start with the Note model query builder.
        $notesQuery = Note::query();

        // The user can see a note if:
        $notesQuery->where(function ($query) use ($userId, $teamIds) {
            // 1. The user owns the note (Personal Notes)
            $query->where('user_id', $userId);

            // OR
            // 2. The note is shared with a team the user belongs to (Shared Notes)
            if ($teamIds->isNotEmpty()) {
                $query->orWhereHas('teams', function ($q) use ($teamIds) {
                    // Check if the note is attached to any of the user's teams
                    $q->whereIn('team_id', $teamIds);
                });
            }
        });

        // --- 3. Apply Dynamic Filters (Applied to the entire result set) ---

        // Full-text like search on title/body
        if ($q = $request->input('q')) {
            $notesQuery->where(function ($q2) use ($q) {
                $q2->where('title', 'like', "%{$q}%")
                    ->orWhere('body', 'like', "%{$q}%");
            });
        }

        // Last N days filter
        if ($days = $request->input('days')) {
            $notesQuery->where('created_at', '>=', Carbon::now()->subDays((int) $days));
        }

        // Explicit date range
        if ($request->filled('from') || $request->filled('to')) {
            $from = $request->filled('from') ? Carbon::parse($request->input('from'))->startOfDay() : null;
            $to   = $request->filled('to')   ? Carbon::parse($request->input('to'))->endOfDay()   : null;

            if ($from && $to) {
                $notesQuery->whereBetween('created_at', [$from, $to]);
            } elseif ($from) {
                $notesQuery->where('created_at', '>=', $from);
            } elseif ($to) {
                $notesQuery->where('created_at', '<=', $to);
            }
        }

        // --- 4. Final Execution and Pagination ---
        $notes = $notesQuery
            ->orderBy("created_at", "desc")
            ->paginate(15)
            ->withQueryString();

        return view('notes.search', compact('notes'));
    }

    public function shareNote(string $noteId, string $teamId)
    {
        $note = Note::findOrFail($noteId);

        Note::attachNoteToTeam($note, $teamId);

        return redirect()->route('notes.index')->with("success", "Note shared successfully");
    }
}
