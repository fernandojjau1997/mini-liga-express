<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Team;
use App\Models\Match;

class StandingsTest extends TestCase
{
    use RefreshDatabase; // Limpia la BD entre tests
    /**
     * Crear dos equipos y un partido.
        Registrar un resultado 
        Llamar al endpoint /api/standings.
        Comprobar que el equipo ganador tiene 3 puntos y el perdedor 0.
     *
     * @return void
     */
    public function test_standings_calculates_points_correctly()
    {
        // 1️⃣ Crear equipos
        $teamA = Team::create(['name' => 'Dragons']);
        $teamB = Team::create(['name' => 'Sharks']);

        // 2️⃣ Crear partido
        $match = Match::create([
            'home_team_id' => $teamA->id,
            'away_team_id' => $teamB->id,
        ]);

        // 3️⃣ Registrar resultado
        $match->setResult(2, 1); // Dragons gana 2-1

        // 4️⃣ Llamar endpoint /api/standings
        $response = $this->getJson('/api/standings');

        // 5️⃣ Validar respuesta JSON
        $response->assertStatus(200);

        // Comprobar puntos de cada equipo
        $response->assertJsonFragment(['team' => 'Dragons', 'points' => 3]);
        $response->assertJsonFragment(['team' => 'Sharks',  'points' => 0]);
    }
}
