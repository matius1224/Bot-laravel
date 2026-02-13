<?php

namespace App\Http\Controllers;

use App\Models\Citizen;
use App\Models\Ciudadano;
use Illuminate\Http\Request;

class CitizenController extends Controller
{
    public function index()
    {
        $citizens = Ciudadano::all();
        return view('citizens.index', compact('citizens'));
    }

    public function agendar(Ciudadano $ciudadano)
    {
        // Ejecuta el script Node y envía los datos
        $script = base_path('bot/agendar-usuario.js');

        $comando = "node $script '{$ciudadano->nombre_completo}' '{$ciudadano->documento_pasaporte}' '{$ciudadano->correo}' '{$ciudadano->telefono}'";

        shell_exec($comando);

        return back()->with('success', 'Se inició el llenado de formulario para ' . $ciudadano->nombre);
    }
}
