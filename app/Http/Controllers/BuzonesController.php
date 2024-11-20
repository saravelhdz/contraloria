<?php

namespace App\Http\Controllers;

use App\Models\CatalogoBuzon;
use App\Models\CatalogoRegion;
use App\Models\CatalogoEnte;
use App\Models\ComentariosBuzon;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BuzonesController extends Controller
{
    public function index()
    {
        $buzones = CatalogoBuzon::with(['region', 'ente'])
            ->withCount([
                'comentarios as comentarios_no_leidos' => function ($query) {
                    $query->whereNull('abierto_por');
                },
            ])
           // ->orderByDesc('comentarios_no_leidos')
            ->get();

        $regiones = CatalogoRegion::all();
        $entes = CatalogoEnte::all();

        return view('AtencionCiudadana.catalogoBuzones', compact('buzones', 'regiones', 'entes'));
    }

    public function informes()
    {
        // Reporte de Buzones por Dependencia/Programa
        $informesBuzones = DB::table('catalogo_buzones as b')->select('e.tipo', 'e.nombre_dependencia_programa as dependencia_programa', DB::raw('COUNT(b.id_buzon) as total_buzones'), DB::raw('SUM(CASE WHEN c.id_comentario_buzon IS NOT NULL THEN 1 ELSE 0 END) as total_comentarios'))->join('catalogo_entes as e', 'b.ente_fk', '=', 'e.id_catalogo_dependencias')->leftJoin('comentarios_buzones as c', 'b.id_buzon', '=', 'c.id_buzon_fk')->groupBy('e.tipo', 'e.nombre_dependencia_programa')->get();

        $actividadPorRegion = DB::table('catalogo_buzones as b')->select('r.Nombre as region', DB::raw('COUNT(b.id_buzon) as total_buzones'), DB::raw('SUM(CASE WHEN c.id_comentario_buzon IS NOT NULL THEN 1 ELSE 0 END) as total_comentarios'))->join('catalogo_region as r', 'b.region_fk', '=', 'r.ID')->leftJoin('comentarios_buzones as c', 'b.id_buzon', '=', 'c.id_buzon_fk')->groupBy('r.Nombre')->get();

        // Reporte de Comentarios por Tipo de Comentario
        $comentariosPorTipo = DB::table('comentarios_buzones')->select('tipo_comentario', DB::raw('COUNT(id_comentario_buzon) as total_comentarios'))->groupBy('tipo_comentario')->get();


        return view('AtencionCiudadana.informesBuzones', compact('informesBuzones', 'actividadPorRegion', 'comentariosPorTipo'));
    }

    public function store(Request $request)
    {
        // Validación de los datos
        $validator = Validator::make($request->all(), [
            'numero_buzon' => 'required|string|max:45',
            'ubicacion' => 'required|string|max:45',
            'region_fk' => 'required|integer|exists:catalogo_region,ID',
            'ente_fk' => 'required|integer|exists:catalogo_entes,id_catalogo_dependencias',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Crear el nuevo buzón
        CatalogoBuzon::create([
            'numero_buzon' => $request->input('numero_buzon'),
            'ubicacion' => $request->input('ubicacion'),
            'region_fk' => $request->input('region_fk'),
            'ente_fk' => $request->input('ente_fk'),
        ]);

        // Redirigir con un mensaje de éxito
        return redirect()->route('buzon.index')->with('success', 'Buzón creado exitosamente.');
    }

    public function descargarQR($id)
    {
        $textoQR = route('buzonPublico', $id);
        $nombrebuzon = CatalogoBuzon::find($id)->numero_buzon;
        $codigoQR = QrCode::format('svg')->size(500)->margin(0)->color(157, 36, 73)->generate($textoQR);

        $headers = [
            'Content-Type' => 'image/svg',
            'Content-Disposition' => 'attachment; filename="' . $nombrebuzon . '.svg"',
        ];

        // Devolver la respuesta con la imagen del código QR
        return response($codigoQR, 200, $headers);
    }

    public function buzonPublico($id)
    {
        return view('micrositio.buzonPublico', compact('id'));
    }

    public function edit($id)
    {
        $buzon = CatalogoBuzon::findOrFail($id);
        return response()->json($buzon);
    }

    public function update(Request $request, $id)
    {
        $buzon = CatalogoBuzon::findOrFail($id);
        $buzon->update($request->all());

        return redirect()->route('buzon.index')->with('success', 'Buzón actualizado correctamente.');
    }

    public function destroy($id)
    {
        $buzon = CatalogoBuzon::findOrFail($id);
        $buzon->delete();

        return response()->json(['success' => true]);
    }

    public function verComentarios($id)
    {
        // Obtener el buzón específico junto con sus comentarios no leídos
        $buzon = CatalogoBuzon::with([
            'comentarios' => function ($query) {
                $query->orderBy('created_at', 'desc');
            },
        ])->findOrFail($id);

        // Pasar el buzón y sus comentarios a la vista
        return view('AtencionCiudadana.verComentariosBuzon', compact('buzon'));
    }

    public function verComentario($id)
    {
        $comentario = ComentariosBuzon::with('usuario')->findOrFail($id);
        return response()->json($comentario);
    }

    public function eliminarComentario($id)
    {
        $comentario = ComentariosBuzon::findOrFail($id);
        $comentario->delete();

        return response()->json(['success' => 'Comentario eliminado correctamente']);
    }

    public function marcarComoAbierto($id)
    {
        $comentario = ComentariosBuzon::find($id);

        if ($comentario && is_null($comentario->abierto_por)) {
            $comentario->abierto_por = Auth::id(); // Asigna el ID del usuario actual
            $comentario->save();

            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false], 400); // Responde con un error si el comentario ya fue abierto
    }

    public function ComentarioBuzonPublico(Request $request)
    {
        // Validación de los datos del formulario
        $validatedData = $request->validate([
            'nBuzon' => 'required',
            'tipo_comentario' => 'required|string',
            'tramite_realizado' => 'required|string|max:80',
            'nombre' => 'required|string|max:60',
            'domicilio' => 'nullable|string',
            'telefono' => 'nullable|digits:10',
            'correo' => 'nullable|email',
            'fecha' => 'nullable|date',
            'nombre_SP' => 'required|string|max:60',
            'comentario' => 'required|string',
            'multimedia' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        // Subida del archivo multimedia (si existe)
        if ($request->hasFile('multimedia')) {
            $buzonId = $validatedData['nBuzon'];
            $path = $request->file('multimedia')->store("multimedia_buzones/{$buzonId}", 'public');
            $validatedData['multimedia'] = str_replace('public/', '', $path);
        }

        // Guardar los datos en la base de datos
        ComentariosBuzon::create([
            'id_buzon_fk' => $validatedData['nBuzon'],
            'tipo_comentario' => $validatedData['tipo_comentario'],
            'tramite_realizado' => $validatedData['tramite_realizado'],
            'nombre' => $validatedData['nombre'],
            'domicilio_promovente' => $validatedData['domicilio'],
            'telefono_promovente' => $validatedData['telefono'],
            'correo_promovente' => $validatedData['correo'],
            'fecha_hechos' => $validatedData['fecha'],
            'nombre_servidor' => $validatedData['nombre_SP'],
            'comentario' => $validatedData['comentario'],
            'multimedia' => $validatedData['multimedia'] ?? null,
            'estatus' => 0,
        ]);

        return back()->with('success', '¡Tu comentario ha sido enviado exitosamente!');
    }
}
