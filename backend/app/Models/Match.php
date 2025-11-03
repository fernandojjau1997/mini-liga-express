<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Match extends Model
{
    use HasFactory;

    protected $table = 'matches';

    protected $fillable = [
        'home_team_id',
        'away_team_id',
        'home_score',
        'away_score',
        'played_at'
    ];

    // Relaciones con Team
    public function homeTeam()
    {
        return $this->belongsTo(Team::class, 'home_team_id');
    }

    public function awayTeam()
    {
        return $this->belongsTo(Team::class, 'away_team_id');
    }

    // Marcar un resultado de partido
    public function setResult($home_score, $away_score)
    {
        $this->update([
            'home_score' => $home_score,
            'away_score' => $away_score,
            'played_at' => Carbon::now()
        ]);

        // Actualizar estadísticas de los equipos
        $homeTeam = $this->homeTeam;
        $awayTeam = $this->awayTeam;

        $homeTeam->goals_for += $home_score;
        $homeTeam->goals_against += $away_score;
        $homeTeam->save();

        $awayTeam->goals_for += $away_score;
        $awayTeam->goals_against += $home_score;
        $awayTeam->save();
    }
}
