<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Match;

class MatchTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void {
        // $teams = collect(['Dragons','Sharks','Tigers','Wolves'])
        //   ->map(fn($n)=>App\Models\Team::create(['name'=>$n]));

        // crea 2-3 partidos sin resultado
        Match::create([
          'home_team_id'=>1, 'away_team_id'=>2
        ]);
        Match::create([
          'home_team_id'=>3, 'away_team_id'=>4
        ]);
        
    }
}
