<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\MatchUpdateRequest;
use App\Models\Match;

class MatchController extends Controller
{
  
    public function update(MatchUpdateRequest $request, Match $match)
    {   
        $data = $request->all();
        $match->setResult($data["home_score"], $data["away_score"]);
        return response()->json($match->load(['homeTeam', 'awayTeam']), 200);
    }
}
