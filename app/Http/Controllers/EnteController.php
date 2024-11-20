<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CatalogoEnte;
use App\Models\CatalogoTramites;

class EnteController extends Controller
{
    public function index()
    {
        $entes = CatalogoEnte::all();
        $serviciosPorDependencia = CatalogoTramites::select('nombre_tramite', 'id_dependencia_fk')->get()->groupBy('id_dependencia_fk');
        return view('sistema/entes', compact('entes','serviciosPorDependencia'));
    }

    public function registrarEnte(Request $request)
    {
        // Validar los datos del formulario
        $validatedData = $request->validate([
            'txtAgregarTipo' => 'required|in:1,2,3',
            'nombre_dpm' => 'required|string|max:255',
        ]);

        // Crear un nuevo ente en la base de datos
        $registrarEnte = new CatalogoEnte();
        $registrarEnte->tipo = $validatedData['txtAgregarTipo'];
        $registrarEnte->nombre_dependencia_programa = $validatedData['nombre_dpm']; // Corregir nombre del campo si es necesario
        $registrarEnte->save();

        // Retornar un mensaje de éxito
        return redirect()->back()->with('success', 'Dependencia/Programa agregado correctamente.');
    }

    public function editarEnte(Request $request, $id)
    {
        // Validar los datos del formulario
        $validatedData = $request->validate([
            'txtAgregarTipo' => 'required|in:1,2,3',
            'nombre_dpm' => 'required|string|max:255',
        ]);

        // Buscar el ente por su ID
        $ente = CatalogoEnte::findOrFail($id);

        // Actualizar los datos del ente
        $ente->tipo = $validatedData['txtAgregarTipo'];
        $ente->nombre_dependencia_programa = $validatedData['nombre_dpm'];
        $ente->save();

        // Redirigir con mensaje de éxito
        return redirect()->back()->with('success', 'Dependencia/Programa actualizado correctamente.');
    }

    public function eliminarEnte($id)
    {
        // Buscar el ente por su ID y eliminarlo
        $ente = CatalogoEnte::findOrFail($id);
        $ente->delete();

        // Redirigir con mensaje de éxito
        return redirect()->back()->with('success', 'Dependencia/Programa eliminado correctamente.');
    }

    public function registrarTramite(Request $request)
    {
        // Validar los datos del formulario
        $validatedData = $request->validate([
            'tipo_tramite' => 'required|in:tramite,servicio',
            'nombre_tramite' => 'required|string|max:200',
            'ente' => 'required|',
        ]);

        // Crear un nuevo ente en la base de datos
        $registrarEnte = new CatalogoTramites();
        $registrarEnte->tipo = $validatedData['tipo_tramite'];
        $registrarEnte->nombre_tramite = $validatedData['nombre_tramite'];
        $registrarEnte->id_dependencia_fk = $validatedData['ente']; // Corregir nombre del campo si es necesario
        $registrarEnte->save();

        // Retornar un mensaje de éxito
        return redirect()->back()->with('success', 'Tramite/Servicio agregado correctamente.');
    }

    public function obtenerTramites($id)
    {
        // Obtener los trámites que pertenecen a la dependencia seleccionada
        $tramites = CatalogoTramites::where('id_dependencia_fk', $id)->get();

        // Devolver los trámites como una respuesta JSON
        return response()->json($tramites);
    }

    public function eliminarTramite($id)
    {
        try {
        // Buscar el trámite y eliminarlo
        $tramite = CatalogoTramites::findOrFail($id);
        $tramite->delete();

         // Retornar una respuesta JSON con éxito
         return response()->json(['success' => true, 'message' => 'Trámite eliminado correctamente.'], 200);

        } catch (\Exception $e) {
            // Si ocurre algún error, devolver una respuesta con error
            return response()->json(['success' => false, 'message' => 'Error al eliminar el trámite.'], 500);
        }
    }

    public function obtenerDependencias($tipo)
    {
        // Filtra las dependencias por tipo
        $dependencias = CatalogoEnte::where('tipo', $tipo)->get(['id_catalogo_dependencias', 'nombre_dependencia_programa']);

        return response()->json($dependencias);
    }
}
