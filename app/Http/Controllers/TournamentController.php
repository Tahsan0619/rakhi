<?php

namespace App\Http\Controllers;

use App\Models\Tournament;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TournamentController extends Controller
{
    public function index(Request $request)
    {
        $query = Tournament::query();

        if ($request->game) {
            $query->where('game', $request->game);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->entry_fee) {
            $query->where('entry_fee', '<=', $request->entry_fee);
        }

        $tournaments = $query->with('creator', 'players')->paginate(12);

        return view('tournaments.index', compact('tournaments'));
    }

    public function show($id)
    {
        $tournament = Tournament::with('players', 'matches')->findOrFail($id);
        return view('tournaments.show', compact('tournament'));
    }

    public function create()
    {
        $this->authorize('admin');
        return view('tournaments.create');
    }

    public function store(Request $request)
    {
        $this->authorize('admin');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'game' => 'required|string',
            'entry_fee' => 'required|numeric|min:0',
            'prize_pool' => 'required|numeric',
            'max_slots' => 'required|integer|min:2',
            'start_date' => 'required|date',
            'rules' => 'nullable|string',
        ]);

        Tournament::create(array_merge($validated, ['created_by' => Auth::id()]));

        return redirect('/tournaments')->with('success', 'Tournament created successfully!');
    }

    public function join($id)
    {
        $tournament = Tournament::findOrFail($id);
        $user = Auth::user();

        if ($tournament->players()->where('user_id', $user->id)->exists()) {
            return back()->with('error', 'Already registered in this tournament!');
        }

        if ($tournament->getAvailableSlotsAttribute() <= 0) {
            return back()->with('error', 'Tournament is full!');
        }

        // Deduct entry fee from wallet
        if ($tournament->entry_fee > 0) {
            $wallet = $user->wallet;
            if ($wallet->balance < $tournament->entry_fee) {
                return back()->with('error', 'Insufficient wallet balance!');
            }
            $wallet->decrement('balance', $tournament->entry_fee);
        }

        $tournament->players()->attach($user->id);

        return back()->with('success', 'Successfully registered for tournament!');
    }
}
