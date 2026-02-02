<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tournament;
use App\Models\GameMatch;
use Illuminate\Http\Request;

class MatchController extends Controller
{
    public function create($tournamentId)
    {
        $tournament = Tournament::findOrFail($tournamentId);
        return view('admin.matches.create', compact('tournament'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tournament_id' => 'required|exists:tournaments,id',
            'room_id' => 'required|unique:matches',
            'room_password' => 'required|string',
            'scheduled_time' => 'required|date',
        ]);

        GameMatch::create($validated);

        return redirect()->back()->with('success', 'Match created!');
    }

    public function updateResult(Request $request, $matchId)
    {
        $match = GameMatch::findOrFail($matchId);
        
        $validated = $request->validate([
            'results' => 'required|array',
            'results.*.user_id' => 'required|exists:users,id',
            'results.*.position' => 'required|integer',
            'results.*.points' => 'required|integer',
        ]);

        foreach ($validated['results'] as $result) {
            $match->result()->updateOrCreate(
                ['user_id' => $result['user_id']],
                ['position' => $result['position'], 'points' => $result['points']]
            );
        }

        $match->update(['status' => 'completed']);

        return back()->with('success', 'Results updated!');
    }
}
