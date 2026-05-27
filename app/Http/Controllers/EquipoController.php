<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Ubicacion;
use Illuminate\Http\Request;

class EquipoController extends Controller
{
    public function index()
    {
        $equipos = Equipo::with('ubicacion')->get();
        return view('equipos.index', compact('equipos'));
    }

    public function create()
    {
        $ubicaciones = Ubicacion::all();
        return view('equipos.create', compact('ubicaciones'));
    }

    public function store(Request $request)
    {
        Equipo::create($request->all());
        return redirect()->route('equipos.index');
    }

    public function edit($id)
    {
        $equipo = Equipo::findOrFail($id);
        $ubicaciones = Ubicacion::all();
        return view('equipos.edit', compact('equipo', 'ubicaciones'));
    }

    public function update(Request $request, $id)
    {
        $equipo = Equipo::findOrFail($id);
        $equipo->update($request->all());
        return redirect()->route('equipos.index');
    }

    public function destroy($id)
    {
        Equipo::findOrFail($id)->delete();
        return redirect()->route('equipos.index');
    }
}