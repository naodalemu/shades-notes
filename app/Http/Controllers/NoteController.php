<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\VarDumper\Caster\RedisCaster;

class NoteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = auth()->user();

        $notes = $user
            ? Note::where('user_id', $user->id)->orderBy('created_at', 'desc')->get()
            : Note::orderBy('created_at', 'desc')->get();

        return view('notes.index', compact('notes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (Gate::denies('create', Note::class)) {
            return redirect()->route("notes.index")->with("error", "You have reached your 5-note limit. Please upgrade to Pro for unlimited notes.");
        }

        return view('notes.create');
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

        Note::create($data);

        return redirect()->route('notes.index')->with('success', 'Note created');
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

        return redirect()->route('notes.index')->with('error', 'Not authorized');
    }

    /**
     * Advanced search for notes.
     */
    public function search(Request $request)
    {
        $request->validate([
            'q'    => 'nullable|string|max:255',
            'days' => 'nullable|integer|min:0|max:3650',
            'from' => 'nullable|date',
            'to'   => 'nullable|date',
        ]);

        $userId = auth()->id();

        $query = Note::query()->where('user_id', $userId);

        // full-text like search on title/body
        if ($q = $request->input('q')) {
            $query->where(function ($q2) use ($q) {
                $q2->where('title', 'like', "%{$q}%")
                    ->orWhere('body', 'like', "%{$q}%");
            });
        }

        // last N days filter
        if ($days = $request->input('days')) {
            $query->where('created_at', '>=', Carbon::now()->subDays((int) $days));
        }

        // explicit date range overrides days if provided
        if ($request->filled('from') || $request->filled('to')) {
            $from = $request->filled('from') ? Carbon::parse($request->input('from'))->startOfDay() : null;
            $to   = $request->filled('to')   ? Carbon::parse($request->input('to'))->endOfDay()   : null;

            if ($from && $to) {
                $query->whereBetween('created_at', [$from, $to]);
            } elseif ($from) {
                $query->where('created_at', '>=', $from);
            } elseif ($to) {
                $query->where('created_at', '<=', $to);
            }
        }

        $notes = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        return view('notes.search', compact('notes'));
    }
}
