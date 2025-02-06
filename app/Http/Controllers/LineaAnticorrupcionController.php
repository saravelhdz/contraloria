<?php

namespace App\Http\Controllers;
use App\Models\CatalogoEnte;
use App\Models\LineaAnticorrupcion;


use Illuminate\Http\Request;

class LineaAnticorrupcionController extends Controller
{
    public function index(Request $request)
    {
        $entes = CatalogoEnte::all();
        return view('AtencionCiudadana/capturaAnticorrupcion', compact('entes'));
    }

    public function store(Request $request)
    {           //dd($request);
        // Validación de los datos del formulario
        $validatedData = $request->validate([
            'id_ente' => 'required',
            'tipo_comentario' => 'required|string',
            'tramite_realizado' => 'required|string|max:80',
            'nombre' => 'required|string|max:60',
            'domicilio' => 'nullable|string',
            'telefono' => 'nullable|digits:10',
            'correo' => 'nullable|email',
            'fecha' => 'nullable|date',
            'nombre_SP' => 'required|string|max:60',
            'comentario' => 'required|string',
            'observaciones' => 'required|string',
        ]);
        //dd($validatedData);
        // Guardar los datos en la base de datos
        LineaAnticorrupcion::create([
            'id_ente_fk' => $validatedData['id_ente'],
            'registro_user_fk' => 3,
            'tipo_comentario' => $validatedData['tipo_comentario'],
            'tramite_realizado' => $validatedData['tramite_realizado'],
            'nombre_persona' => $validatedData['nombre'],
            'domicilio_promovente' => $validatedData['domicilio'],
            'telefono' => $validatedData['telefono'],
            'correo' => $validatedData['correo'],
            'fecha_hechos' => $validatedData['fecha'],
            'nombre_servidor' => $validatedData['nombre_SP'],
            'comentario' => $validatedData['comentario'],
            'observacion' => $validatedData['observaciones'],
        ]);

        return redirect()->route('linea.index')->with('success', 'El comentario se ha registrado correctamente.');
    }

    public function show(Request $request)
    {
        $entes = CatalogoEnte::all();
        $registroLinea = LineaAnticorrupcion::with('ente')->get();
        return view('AtencionCiudadana/listaLinea', compact('entes', 'registroLinea'));
    }

}
