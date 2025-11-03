<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Team;
use App\Models\Match;

class StandingController extends Controller
{
    // devuelve las estadisticas de los equipos partidos jugados, ganados, perdidos y empatados y su posicion en la tabla
    public function index()
    {
        // buscamos todos los equipos
        $teams = Team::all()->map(function ($team) {
            $played = 0;
            $won = 0;
            $drawn = 0;
            $lost = 0;
            $goals_for = $team->goals_for;
            $goals_against = $team->goals_against;

            //buscamos todos lo partidos jugados
            $matches = Match::where('home_team_id', $team->id)
                ->orWhere('away_team_id', $team->id)
                ->whereNotNull('home_score')
                ->whereNotNull('away_score')
                ->get();

            //llenamos la tabla con los datos
            foreach ($matches as $m) {
                $played++;
                if ($m->home_team_id == $team->id) {
                    if ($m->home_score > $m->away_score) $won++;
                    elseif ($m->home_score < $m->away_score) $lost++;
                    else $drawn++;
                } else {
                    if ($m->away_score > $m->home_score) $won++;
                    elseif ($m->away_score < $m->home_score) $lost++;
                    else $drawn++;
                }
            }

            //si gano 3 puntos empate 1 punto perdio 0 puntos para el equipo
            $points = $won * 3 + $drawn;
            $goal_diff = $team->getGoalDifferenceAttribute();

            return [
                'team' => $team->name,
                'played' => $played,
                'won' => $won,
                'drawn' => $drawn,
                'lost' => $lost,
                'goals_for' => $goals_for,
                'goals_against' => $goals_against,
                'goal_diff' => $goal_diff,
                'points' => $points,
            ];
        });

        return response()->json(
            $teams->sortByDesc('points')
                  ->sortByDesc('goal_diff')
                  ->sortByDesc('goals_for')
                  ->values()
        );
    }
}
