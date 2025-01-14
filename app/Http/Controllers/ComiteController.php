<?php

namespace App\Http\Controllers;

use App\Models\CatalogoMunicipio;
use Illuminate\Http\Request;
use App\Models\AcreditacionComite;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class ComiteController extends Controller
{

    public function index(Request $request)
    {
        $añoActual = Carbon::now()->year;
        $añoSeleccionado = $request->input('año', $añoActual); // Utiliza el año actual si no se proporciona un año
    
        // Consultar los municipios según el año seleccionado
        $municipios = CatalogoMunicipio::conComitesPorEjercicio($añoSeleccionado)->get();
        $usuariosDepartamento = User::where('department_code', 'CM')->get();
    
        return view('CapacitacionMunicipios/comites', compact('municipios', 'usuariosDepartamento', 'añoSeleccionado'));
    }


    public function crearComite($id, $year)
    {
        $municipio = CatalogoMunicipio::where('ID', $id)->firstOrFail();
        $comite = AcreditacionComite::where('id_catalogo_municipio_fk', $id)->where('ejercicio', $year)->first();
        return view('CapacitacionMunicipios/registrarComite', compact('municipio', 'id', 'comite'));
    }


    public function store(Request $request)
    {
        // Validación de los campos del formulario
        $validatedData = $request->validate([
            'id_catalogo_municipio_fk' => 'required|exists:catalogo_municipio,ID',
            'nombramiento' => 'required',
            'elaboracion_acreditacion' => 'required',
            'acredito_en' => 'required|string',
            'acta_asamblea' => 'nullable|string',
            'lista_asistencia' => 'nullable|string', // Confirmar que este campo coincide con el formulario
            'oicm' => 'required|string',
            'nombre_presidente' => 'nullable|string|max:120',
            'telefono' => 'nullable|numeric',
            'correo' => 'nullable|email|max:120',
        ]);

        // Obtener el año actual
        // $anioEjercicio = Carbon::now()->year;
        $anio = $validatedData['elaboracion_acreditacion'];
        $anioEjercicio = date('Y', strtotime($anio));

        // Verificar si ya existe un comité para el municipio y el ejercicio actual
        $comiteExistente = AcreditacionComite::where('id_catalogo_municipio_fk', $request->id_catalogo_municipio_fk)
            ->where('ejercicio', $anioEjercicio)
            ->first();

        if ($comiteExistente) {
            return redirect()
                ->back()
                ->withErrors([
                    'error' => 'Ya existe un comité registrado para este municipio en el ejercicio ' . $anioEjercicio . '.',
                ]);
        }

        // Crear el comité
        AcreditacionComite::create([
            'id_catalogo_municipio_fk' => $validatedData['id_catalogo_municipio_fk'],
            'ejercicio' => $anioEjercicio,
            'nombramiento' => $validatedData['nombramiento'],
            'elaboracion_acreditacion' => $validatedData['elaboracion_acreditacion'],
            'acredito_en' => $validatedData['acredito_en'],
            'id_user_registro_fk' => Auth::id(),
            'acta_asamblea' => $request->input('acta_asamblea'),
            'lista_asistencia' => $request->input('lista_asistencia'),
            'OIC' => $validatedData['oicm'],
            'estatus' => 0,
        ]);

        // Actualizar datos del `municipio` si hay cambios
        $municipio = CatalogoMunicipio::findOrFail($request->id_catalogo_municipio_fk);
        $municipioData = $request->only(['nombre_presidente', 'telefono', 'correo']);

        if (
            $municipio->nombre_presidente !== $municipioData['nombre_presidente'] ||
            $municipio->telefono !== $municipioData['telefono'] ||
            $municipio->correo !== $municipioData['correo']
        ) {
            $municipio->update($municipioData);
        }

        return redirect()->route('comites.index')->with('success', 'El comité ha sido registrado exitosamente.');
    }


    public function update(Request $request, $id)
    {
        // Validación de los campos del formulario
        $request->validate([
            'nombramiento' => 'required|date',
            'elaboracion_acreditacion' => 'required|date',
            'acredito_en' => 'required|string',
            'nombre_presidente' => 'nullable|string|max:255',
            'telefono' => 'nullable|numeric', // Validación de número telefónico
            'correo' => 'nullable|email|max:255',
        ]);

        // Obtener el comité que se va a actualizar
        $comite = AcreditacionComite::findOrFail($id);

        // Actualizar los datos del comité
        $comite->update([
            'nombramiento' => $request->nombramiento,
            'elaboracion_acreditacion' => $request->elaboracion_acreditacion,
            'acredito_en' => $request->acredito_en,
            'acta_asamblea' => $request->input('acta_asamblea'),
            'lista_asistencia' => $request->input('lista_asistencia'),
            'OIC' => $request->oicm,
            'estatus' => 5,
        ]);

        // Actualizar datos del `municipio` si hay cambios
        $municipio = CatalogoMunicipio::findOrFail($request->id_catalogo_municipio_fk);
        $municipioData = $request->only(['nombre_presidente', 'telefono', 'correo']);

        // Verificar y actualizar los datos del municipio solo si han cambiado
        if (
            $municipio->nombre_presidente !== $municipioData['nombre_presidente'] ||
            $municipio->telefono !== $municipioData['telefono'] ||
            $municipio->correo !== $municipioData['correo']
        ) {
            $municipio->update($municipioData);
        }

        // Redirigir con un mensaje de éxito
        return redirect()->route('comites.index')->with('success', 'Comité actualizado exitosamente.');
    }

    public function uploadDocumentacion(Request $request, $fileType)
    {
        try {
            // Validación de archivo y comite_id
            $request->validate([
                'file' => 'required|file|mimes:pdf,jpeg,png|max:102400',  // Limitar a ciertos tipos de archivo y tamaño máximo
                'comite_id' => 'required|exists:acreditacion_comites,id_acreditacion', // Asegura que el comité exista
            ]);

            // Obtener el ID del comité y el año actual
            $comiteId = $request->input('comite_id');
            $anioActual = Carbon::now()->year;

            // Guardar el archivo en el sistema de archivos `public`, Laravel asignará un nombre único
            $path = $request->file('file')->store("comites/{$anioActual}/{$comiteId}", 'public');

            // Obtener el comité y actualizar la columna correspondiente
            $comite = AcreditacionComite::findOrFail($comiteId);

            if ($fileType === 'acta_asamblea') {
                $comite->archivo_acta = $path;
            } elseif ($fileType === 'lista_asistencia') {
                $comite->archivo_lista = $path;
            } elseif ($fileType === 'datos_municipio') {
                $comite->archivo_datos_municipio = $path;
            }

            $comite->save();
            // Actualizar el estatus del comité
            $comite->updateStatus();

            return response()->json([
                'success' => true,
                'fileUrl' => Storage::url($path),
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error al cargar el archivo.'], 500);
        }
    }

    public function eliminarDocumento(Request $request)
{
    $request->validate([
        'comite_id' => 'required|exists:acreditacion_comites,id_acreditacion',
        'fileType' => 'required|string|in:acta_asamblea,lista_asistencia,datos_municipio'
    ]);

    $comite = AcreditacionComite::findOrFail($request->comite_id);
    $fileType = $request->fileType;

    // Determina la columna y ruta de archivo a eliminar
    $archivoColumna = match ($fileType) {
        'acta_asamblea' => 'archivo_acta',
        'lista_asistencia' => 'archivo_lista',
        'datos_municipio' => 'archivo_datos_municipio',
    };
    
    $archivoPath = $comite->$archivoColumna;

    if ($archivoPath && Storage::disk('public')->exists($archivoPath)) {
        Storage::disk('public')->delete($archivoPath);
        $comite->$archivoColumna = null;
        $comite->estatus = 5; // Si este estatus depende del archivo, puede mantenerse o ajustarse según sea necesario
        $comite->save();

        return response()->json([
            'success' => true,
            'message' => 'Archivo eliminado correctamente.',
        ]);
    }

    return response()->json([
        'success' => false,
        'message' => 'El archivo no existe o ya ha sido eliminado.',
    ], 404);
}


    public function obtenerEstadoDocumentacion($id)
    {
        $comite = AcreditacionComite::findOrFail($id);

        return response()->json([
            'archivo_acta' => $comite->archivo_acta ? asset("storage/{$comite->archivo_acta}") : null,
            'archivo_lista' => $comite->archivo_lista ? asset("storage/{$comite->archivo_lista}") : null,
            'archivo_datos_municipio' => $comite->archivo_datos_municipio ? asset("storage/{$comite->archivo_datos_municipio}") : null,
        ]);
    }

    public function comitesCapacitados(Request $request, $id)
    {
        // Validar los datos recibidos
        $request->validate([
            'fecha' => 'required|date',
            'usuario' => 'required|exists:users,id',
        ]);

        // Buscar el comité por ID
        $comite = AcreditacionComite::findOrFail($id);

        // Actualizar los datos del comité
        $comite->fecha_capacitado = $request->input('fecha');
        $comite->id_user_capacito_fk = $request->input('usuario');
        $comite->estatus = 6; // Puedes actualizar otros campos si es necesario
        $comite->save();

        return redirect()->route('comites.index')->with('success', 'Comité actualizado correctamente');
    }

    public function togglePromocion($id)
    {
        $tonggle = AcreditacionComite::findOrFail($id);
        $tonggle->promocion_difusion = $tonggle->promocion_difusion == 'SI' ? 'NO' : 'SI';
        $tonggle->save();

        return redirect()->route('comites.index')->with('success', 'Comité actualizado correctamente');
    }

    public function validarComite(Request $request, $id)
{
    // Validar la entrada de la fecha
    $request->validate([
        'fecha' => 'required|date',
    ]);

    // Obtener el comité
    $comite = AcreditacionComite::findOrFail($id);

    // Obtener el folio del municipio relacionado al comité
    $municipio = $comite->municipio; // Accedemos a través de la relación
    $folioMunicipio = $municipio ? $municipio->Folio : null;

    // Asegurarse de que el municipio y su folio existen
    if (is_null($folioMunicipio)) {
        return redirect()->back()->withErrors('El municipio asociado no tiene un folio válido.');
    }

    // Buscar el último `folio_comite` del ejercicio actual
    $ultimoFolio = AcreditacionComite::where('ejercicio', now()->year)
                    ->whereNotNull('folio_comite')
                    ->orderByDesc('folio_comite')
                    ->value('folio_comite');

    // Extraer el número de consecutivo del último folio, si existe
    $nuevoConsecutivo = 1; // Valor predeterminado si no hay folios anteriores
    if ($ultimoFolio) {
        // Extraer los últimos tres caracteres del último folio
        $ultimoConsecutivo = substr($ultimoFolio, -3);
        if (is_numeric($ultimoConsecutivo)) {
            $nuevoConsecutivo = intval($ultimoConsecutivo) + 1;
        }
    }

    // Formatear el nuevo consecutivo a 3 dígitos
    $numeroConsecutivoFormateado = str_pad($nuevoConsecutivo, 3, '0', STR_PAD_LEFT);

    // Asignar el folio del comité si no está definido
    if (is_null($comite->folio_comite)) {
        $comite->folio_comite = $folioMunicipio . ' ' . $numeroConsecutivoFormateado;
        $comite->fecha_validado = $request->fecha;
        $comite->estatus = 4;
        $comite->save();
    }

    return redirect()->back()->with('success', 'Comité validado con el folio asignado: ' . $comite->folio_comite);
}


    
}
