<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Match;

class Team extends Model
{
    use HasFactory;

    protected $table = 'teams';

    protected $fillable = [
        'name',
        'goals_for',
        'goals_against',
    ];

    // Relación: un equipo puede tener muchos partidos como local
    public function homeMatches()
    {
        return $this->hasMany(Match::class, 'home_team_id');
    }

    // Relación: un equipo puede tener muchos partidos como visitante
    public function awayMatches()
    {
        return $this->hasMany(Match::class, 'away_team_id');
    }

    // Accesor auxiliar para el cálculo de diferencia de goles
    public function getGoalDifferenceAttribute()
    {
        return $this->goals_for - $this->goals_against;
    }

}
