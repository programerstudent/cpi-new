<?php

namespace App\Http\Controllers;

use App\Models\Attraction;
use App\Models\Criteria;
use App\Models\Score;
use Illuminate\Http\Request;

class ScoreController extends Controller
{
    public function index()
    {
        $attractions = Attraction::paginate(10);
        $criterias = Criteria::all();
        return view('scores.index', compact('attractions', 'criterias'));
    }

    public function edit(int $attractionId)
    {
        $attraction = Attraction::findOrFail($attractionId);
        $criterias = Criteria::with('subcriterias')->get();
        return view('scores.edit', compact('attraction', 'criterias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'scores' => 'required|array',
            'scores.*' => 'required|numeric',
        ]);

        return $request->all();

        foreach ($request->scores as $subcriteriaId => $score) {
            Score::updateOrCreate(
                ['attraction_id' => $request->attraction_id, 'subcriteria_id' => $subcriteriaId],
                ['score' => $score]
            );
        }

        return redirect()->route('score.index')->with('success', 'Nilai berhasil diperbarui.');
    }
}