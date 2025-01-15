<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AcreditacionComite;
use App\Models\IntegrantesComite;
use Illuminate\Support\Facades\Storage;


class IntegrantesComiteController extends Controller
{
    public function index($id)
    {
        $comite = AcreditacionComite::with('integrantes')->findOrFail($id);
        return view('CapacitacionMunicipios/integrantesComite', compact('comite', 'id'));
    }

    public function store(Request $request)
    {
        // Validación de los datos del formulario
        $validatedData = $request->validate([
            'id_comite' => 'required|integer',
            'nombre' => 'required|string|max:100',
            'domicilio' => 'required|string|max:120',
            'telefono_fijo' => 'nullable|numeric',
            'telefono_celular' => 'nullable|numeric',
            'correo' => 'nullable|email|max:60',
            'fecha_nacimiento' => 'required|date',
            'sexo' => 'required|string',
            'ocupacion' => 'required|string|max:70',
            'escolaridad' => 'required|string',
            'lengua_indigena' => 'required|string',
            'usa_computadora' => 'required|string',
            'acceso_internet' => 'required|string|max:100',
            'obs_identificacion' => 'nullable|string|max:200',
            'obs_fotografia' => 'nullable|string|max:200',
            'obs_carta' => 'nullable|string|max:200',
            'obs_constancia' => 'nullable|string|max:200',
        ]);

        // Guardar los datos en la base de datos
        $integrante = new IntegrantesComite();
        $integrante->id_acreditacion_comite_fk = $request->id_comite;
        $integrante->nombre_completo = $request->nombre;
        $integrante->domicilio = $request->domicilio;
        $integrante->telefono = $request->telefono_fijo;
        $integrante->celular = $request->telefono_celular;
        $integrante->correo = $request->correo;
        $integrante->fecha_nacimiento = $request->fecha_nacimiento;
        $integrante->sexo = $request->sexo;
        $integrante->ocupacion = $request->ocupacion;
        $integrante->escolaridad = $request->escolaridad;
        $integrante->lengua_indigena = $request->lengua_indigena;
        $integrante->usa_computadora = $request->usa_computadora;
        $integrante->acceso_internet = $request->acceso_internet;
        $integrante->observacion_identificacion = $request->obs_identificacion;
        $integrante->observacion_fotografia = $request->obs_fotografia;
        $integrante->observacion_carta = $request->obs_carta;
        $integrante->observacion_constancia = $request->obs_constancia;

        $integrante->save();

        // Redirigir o regresar respuesta adecuada
        return redirect()->back()->with('success', 'Integrante registrado correctamente.');
    }

    public function update(Request $request, $id)
    {
        // Validación de los datos de entrada
        $validatedData = $request->validate([
            'nombre' => 'required|string|max:100',
            'fecha_nacimiento' => 'required|date',
            'sexo' => 'required|in:HOMBRE,MUJER',
            'ocupacion' => 'required|string|max:70',
            'domicilio' => 'required|string|max:120',
            'telefono_fijo' => 'nullable|numeric',
            'telefono_celular' => 'nullable|numeric',
            'correo' => 'nullable|email|max:60',
            'escolaridad' => 'nullable|string',
            'lengua_indigena' => 'nullable|string',
            'usa_computadora' => 'nullable|in:SI,NO',
            'acceso_internet' => 'nullable|string|max:100',
            'obs_identificacion' => 'nullable|string|max:200',
            'obs_fotografia' => 'nullable|string|max:200',
            'obs_carta' => 'nullable|string|max:200',
            'obs_constancia' => 'nullable|string|max:200',
        ]);

        // Buscar el integrante a editar
        $integrante = IntegrantesComite::findOrFail($id);

        // Actualizar los datos del integrante
        $integrante->update([
            'nombre_completo' => $validatedData['nombre'],
            'fecha_nacimiento' => $validatedData['fecha_nacimiento'],
            'sexo' => $validatedData['sexo'],
            'ocupacion' => $validatedData['ocupacion'],
            'domicilio' => $validatedData['domicilio'],
            'telefono' => $validatedData['telefono_fijo'],
            'celular' => $validatedData['telefono_celular'],
            'correo' => $validatedData['correo'],
            'escolaridad' => $validatedData['escolaridad'],
            'lengua_indigena' => $validatedData['lengua_indigena'],
            'usa_computadora' => $validatedData['usa_computadora'],
            'acceso_internet' => $validatedData['acceso_internet'],
            'observacion_identificacion' => $validatedData['obs_identificacion'],
            'observacion_fotografia' => $validatedData['obs_fotografia'],
            'observacion_carta' => $validatedData['obs_carta'],
            'observacion_constancia' => $validatedData['obs_constancia'],
        ]);

        return redirect()->back()->with('success', 'Integrante actualizado correctamente.');
    }

    // IntegranteController.php

    public function destroy($id)
    {
        // Encuentra el integrante por ID y elimínalo
        $integrante = IntegrantesComite::findOrFail($id);
        $integrante->delete();

        return redirect()->back()->with('success', 'Integrante eliminado correctamente.');
    }

    public function uploadDocument(Request $request, $fileType)
    {
        try {
            // Validar solicitud de archivo
            $request->validate([
                'integrante_id' => 'required|exists:integrantes_comites,id_integrante_comite',
                'file' => [
                    'required',
                    'file',
                    'max:102400', // Tamaño máximo en KB
                    $fileType === 'fotografia' ? 'mimes:jpg,jpeg,png' : 'mimes:pdf,jpg,jpeg,png'
                ]
            ]);

            // Buscar integrante en la base de datos
            $integrante = IntegrantesComite::findOrFail($request->integrante_id);

            // Mapa de los tipos de archivo en la base de datos
            $fieldMap = [
                'credencial' => 'archivo_ine',
                'carta_protesta' => 'archivo_protesta',
                'constancia_autoridad' => 'archivo_constancia',
                'fotografia' => 'archivo_fotografia'
            ];

            // Verificar que el tipo de archivo esté en el mapa de campos
            if (!array_key_exists($fileType, $fieldMap)) {
                return response()->json(['success' => false, 'message' => 'Tipo de documento inválido'], 400);
            }

            // Construcción de la ruta de almacenamiento
            $anioActual = date('Y');
            $comiteId = $integrante->id_acreditacion_comite_fk; // ID del comité relacionado
            $path = $request->file('file')->store("comites/{$anioActual}/{$comiteId}", 'public');

            // Actualizar la ruta del archivo en el campo correspondiente en la base de datos
            $integrante->{$fieldMap[$fileType]} = $path;
            $integrante->save();

            // Llamar a updateStatus en el comité relacionado para actualizar el estatus
            $comite = AcreditacionComite::findOrFail($comiteId);
            $comite->updateStatus();

            // Respuesta JSON exitosa
            return response()->json([
                'success' => true,
                'fileUrl' => Storage::url($path),
                'integrante_id' => $integrante->id_integrante_comite,
                'fileType' => $fileType,
                'label' => $this->getLabel($fileType)
            ]);
        } catch (\Exception $e) {
            // Respuesta JSON de error
            return response()->json(['success' => false, 'message' => 'Error al subir el archivo: ' . $e->getMessage()], 500);
        }
    }



    /**
     * Eliminar un documento de un integrante específico.
     */
    public function deleteDocument(Request $request)
    {
        $request->validate([
            'integrante_id' => 'required|exists:integrantes_comites,id_integrante_comite',
            'fileType' => 'required|string'
        ]);

        $integrante = IntegrantesComite::findOrFail($request->integrante_id);

        $fieldMap = [
            'credencial' => 'archivo_ine',
            'carta_protesta' => 'archivo_protesta',
            'constancia_autoridad' => 'archivo_constancia',
            'fotografia' => 'archivo_fotografia'
        ];

        if (!array_key_exists($request->fileType, $fieldMap)) {
            return response()->json(['success' => false, 'message' => 'Tipo de documento inválido'], 400);
        }

        $fieldName = $fieldMap[$request->fileType];
        $filePath = $integrante->{$fieldName};


        // Verificar que el archivo realmente exista en el sistema de archivos antes de eliminarlo
        if ($filePath && Storage::disk('public')->exists($filePath)) {
            Storage::disk('public')->delete($filePath);
            $integrante->{$fieldName} = null;
            $integrante->save();

            // Cambiar el estatus del comité a 5 al eliminar algún documento
            $comite = AcreditacionComite::findOrFail($integrante->id_acreditacion_comite_fk);
            $comite->estatus = 5;
            $comite->save();

            return response()->json([
                'success' => true,
                'message' => 'Documento eliminado correctamente',
                'integrante_id' => $integrante->id_integrante_comite,
                'fileType' => $request->fileType,
                'label' => $this->getLabel($request->fileType)
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Archivo no encontrado en el sistema de almacenamiento'
        ], 404);
    }



    /**
     * Obtener la etiqueta adecuada para cada tipo de documento
     */
    private function getLabel($fileType)
    {
        $labels = [
            'credencial' => 'Credencial de Elector',
            'carta_protesta' => 'Carta Bajo Protesta',
            'constancia_autoridad' => 'Constancia Emitida por la Autoridad Municipal',
            'fotografia' => 'Fotografía Tamaño Infantil'
        ];

        return $labels[$fileType] ?? 'Documento';
    }

    /**
     * Obtener el estado de los documentos del integrante
     */
    public function getDocumentStatus($id)
    {
        try {
            $integrante = IntegrantesComite::findOrFail($id);

            return response()->json([
                'credencial' => $integrante->archivo_ine ? Storage::url($integrante->archivo_ine) : null,
                'carta_protesta' => $integrante->archivo_protesta ? Storage::url($integrante->archivo_protesta) : null,
                'constancia_autoridad' => $integrante->archivo_constancia ? Storage::url($integrante->archivo_constancia) : null,
                'fotografia' => $integrante->archivo_fotografia ? Storage::url($integrante->archivo_fotografia) : null
            ]);
        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => 'Error al obtener el estado de la documentación.'
            ], 500);
        }
    }
}
