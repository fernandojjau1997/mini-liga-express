<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Team;

class TeamTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void {
        Team::create([
            'name' => 'Dragons',
            'goals_for' => 0,
            'goals_against' => 0,
        ]);
        Team::create([
            'name' => 'Sharks',
            'goals_for' => 0,
            'goals_against' => 0,
        ]);
        Team::create([
            'name' => 'Tigers',
            'goals_for' => 0,
            'goals_against' => 0,
        ]);
        Team::create([
            'name' => 'Wolves',
            'goals_for' => 0,
            'goals_against' => 0,
        ]);
       
    }
}
