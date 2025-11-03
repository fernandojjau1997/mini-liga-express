<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Team;
use App\Http\Requests\TeamStoreRequest;


class TeamController extends Controller
{   
    /*
    Listado de los teams "Equipos"
    */
    public function index()
    {   
        $teams = Team::select('id','name')->get();
        return response()->json($teams, 200);
    }

    //Crea un equipo
    public function store(TeamStoreRequest $request)
    {
        $data = $request->all();        
        $team = Team::create($data);
        return response()->json($team, 201);
    }
}
