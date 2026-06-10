<?php



namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Solicitud; // Asegúrate de que la ruta sea correcta
use App\Seguimiento; // Asegúrate de que la ruta sea correcta
use Imagecow\Image;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Laracasts\Flash\Flash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class HistorialController extends Controller
{
    /**
     * Consultar historial de una solicitud.
     */
    public function consultarHistorial($solicitud_id)
    {
        $solicitud = Solicitud::find($solicitud_id);
        if ($solicitud == null) {
            return response()->json(0);
        }

        $seguimientos = $solicitud->seguimientos;
        return view('visual.historial', compact('seguimientos', 'solicitud'));
    }

    /**
     * Ver el historial en el panel de administración.
     */
    public function verHistorial($solicitud_id)
    {
        $solicitud = Solicitud::find($solicitud_id);
        $seguimientos = $solicitud->seguimientos;
        return view('admin.historial.index', compact('seguimientos', 'solicitud_id'));
    }

    /**
     * Mostrar listado de recursos.
     */
    public function index()
    {
        // Implementar si es necesario
    }

    /**
     * Mostrar formulario para crear un nuevo recurso.
     */
    public function create()
    {
        // Implementar si es necesario
    }

    /**
     * Almacenar un nuevo recurso en la base de datos.
     */
    public function store(Request $request)
    {
        // $request->validate([
        //     'fecha' => 'required|date',
        //     'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        //     'seguimiento_id' => 'required|integer|exists:solicitudes,id'
        // ]);
        // Validar los datos del formulario
        $seguimiento = new Seguimiento();

        if ($request->file('imagen') != null) {
            $imagen_producto = $request->file('imagen');
            $nombre_imagen = 'imagen_seguimiento' . time() . '.' . $imagen_producto->getClientOriginalExtension();
            $miniatura_path = 'seguimiento/miniatura/' . $nombre_imagen;

            // Verificar si el directorio miniatura existe o crearlo
            if (!Storage::exists('seguimiento/miniatura')) {
                Storage::makeDirectory('seguimiento/miniatura', 0775, true);
            }

            // Crear y guardar la versión miniatura
            Image::fromFile($imagen_producto->getPathname())
                ->autoRotate()
                ->resize(500, 500)
                ->format('webp')
                ->save(storage_path('app/public/' . $miniatura_path));

            // Asignar solo la versión miniatura como imagen del seguimiento
            $seguimiento->imagen = $miniatura_path;
        }

        $seguimiento->fecha = $request->fecha;
        $seguimiento->solicitud_id = $request->seguimiento_id;
        $seguimiento->save();

        $seguimientos = Seguimiento::where('solicitud_id', $request->seguimiento_id)->get();
        return view('admin.historial.tabla_historial', compact('seguimientos'));
    }

    /**
     * Mostrar un recurso específico.
     */
    public function show($id)
    {
        // Implementar si es necesario
    }

    /**
     * Mostrar formulario para editar un recurso específico.
     */
    public function edit($id)
    {
        $seguimiento = Seguimiento::find($id);
        return response()->json($seguimiento);
    }

    /**
     * Función para actualizar el seguimiento en la base de datos.
     */
    public function actualizarSeguimiento(Request $request)
    {
        Log::info('Datos recibidos en el request: ' . json_encode($request->all()));

        try {
            $seguimiento = Seguimiento::find($request->seguimiento_id);
            Log::info('Seguimiento encontrado: ' . json_encode($seguimiento));

            if ($seguimiento) {
                if ($request->hasFile('imagen')) {
                    // Eliminar la imagen anterior si existe
                    if ($seguimiento->imagen) {
                        Log::info('Eliminando imagen anterior: ' . $seguimiento->imagen);
                        File::delete(storage_path('app/public/' . $seguimiento->imagen));
                    }

                    $imagen_producto = $request->file('imagen');
                    $nombre_imagen = 'imagen_seguimiento' . time() . '.' . $imagen_producto->getClientOriginalExtension();
                    $miniatura_path = 'seguimiento/miniatura/' . $nombre_imagen;

                    // Verificar si el directorio de miniaturas existe, si no, crearlo
                    if (!Storage::exists('seguimiento/miniatura')) {
                        Storage::makeDirectory('seguimiento/miniatura', 0775, true);
                    }

                    // Procesar y guardar la imagen como miniatura
                    $imagen_producto->move(storage_path('app/public/seguimiento/miniatura'), $nombre_imagen);

                    // Asignar la ruta de la imagen al seguimiento
                    $seguimiento->imagen = $miniatura_path;
                    Log::info('Nueva imagen guardada: ' . $miniatura_path);
                }

                // Actualizar la fecha del seguimiento
                $seguimiento->fecha = $request->fecha;
                $seguimiento->save();

                Log::info('Seguimiento actualizado: ' . json_encode($seguimiento));

                // Obtener todos los seguimientos relacionados a la solicitud
                $seguimientos = Seguimiento::where('solicitud_id', $seguimiento->solicitud_id)->get();
                return view('admin.historial.tabla_historial', compact('seguimientos'));
            } else {
                Log::error('Seguimiento no encontrado con ID: ' . $request->seguimiento_id);
                return response()->json(['error' => 'Seguimiento no encontrado'], 404);
            }
        } catch (\Exception $e) {
            Log::error('Error al actualizar seguimiento: ' . $e->getMessage());
            return response()->json(['error' => 'Error al actualizar seguimiento', 'message' => $e->getMessage()], 500);
        }
    }

    public function crearSeguimiento(Request $request)
    {
        // $request->validate([
        //     'solicitud_id' => 'required|integer|exists:solicitudes,id',
        //     'fecha' => 'required|date',
        //     'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        // ]);

        try {
            $seguimiento = new Seguimiento();
            $seguimiento->solicitud_id = $request->solicitud_id;
            $seguimiento->fecha = $request->fecha;

            if ($request->hasFile('imagen')) {
                $imagen_producto = $request->file('imagen');
                $nombre_imagen = 'imagen_seguimiento'.time().'.'.$imagen_producto->getClientOriginalExtension();
                $miniatura_path = 'seguimiento/miniatura/' . $nombre_imagen;

                if (!Storage::exists('public/seguimiento/miniatura')) {
                    Storage::makeDirectory('public/seguimiento/miniatura', 0775, true);
                }

                Image::fromFile($imagen_producto->getPathname())
                    ->resize(500, 500)
                    ->format('webp')
                    ->save(storage_path('app/public/' . $miniatura_path));

                $seguimiento->imagen = $miniatura_path;
            }

            $seguimiento->save();

            return response()->json(['success' => 'Seguimiento creado correctamente'], 201);
        } catch (\Exception $e) {
            Log::error('Error al crear seguimiento: ' . $e->getMessage());
            return response()->json(['error' => 'Error al crear seguimiento', 'message' => $e->getMessage()], 500);
        }
    }

    
    /**
     * Eliminar un recurso específico de la base de datos.
     */
    public function destroy($id)
    {
        $seguimiento = Seguimiento::find($id);
        $seguimiento_id = $seguimiento->solicitud_id;
        if ($seguimiento->imagen) {
            File::delete(storage_path('app/public/' . $seguimiento->imagen));
        }
        $seguimiento->delete();
        $seguimientos = Seguimiento::where('solicitud_id', $seguimiento_id)->get();
        return view('admin.historial.tabla_historial', compact('seguimientos'));
    }
}

















// namespace App\Http\Controllers;

// use Illuminate\Http\Request;
// use App\Solicitud;
// use App\Seguimiento;
// use Imagecow\Image;

// use Illuminate\Support\Facades\File;
// use Illuminate\Support\Facades\Storage;
// use Laracasts\Flash\Flash;
// use Illuminate\Support\Facades\Log;
// use Illuminate\Support\Facades\Validator;


// class HistorialController extends Controller
// {
//     /**
//      * Consultar historial de una solicitud.
//      */
//     public function consultarHistorial($solicitud_id)
//     {
//         $solicitud = Solicitud::find($solicitud_id);
//         if ($solicitud == null) {
//             return response()->json(0);
//         }

//         $seguimientos = $solicitud->seguimientos;
//         return view('visual.historial', compact('seguimientos', 'solicitud'));
//     }

//     /**
//      * Ver el historial en el panel de administración.
//      */
//     public function verHistorial($solicitud_id)
//     {
//         $solicitud = Solicitud::find($solicitud_id);
//         $seguimientos = $solicitud->seguimientos;
//         return view('admin.historial.index', compact('seguimientos', 'solicitud_id'));
//     }

    

//     /**
//      * Mostrar listado de recursos.
//      */
//     public function index()
//     {
//         // Implementar si es necesario
//     }

//     /**
//      * Mostrar formulario para crear un nuevo recurso.
//      */
//     public function create()
//     {
//         // Implementar si es necesario
//     }

//     /**
//      * Almacenar un nuevo recurso en la base de datos.
//      */
//     public function store(Request $request)
//     {
//         $request->validate([
//             'fecha' => 'required|date',
//             'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
//             'seguimiento_id' => 'required|integer|exists:solicitudes,id'
//         ]);
//         // Validar los datos del formulario
//         $seguimiento = new Seguimiento();

//         if ($request->file('imagen') != null) {
//             $imagen_producto = $request->file('imagen');
//             $nombre_imagen = 'imagen_seguimiento' . time() . '.' . $imagen_producto->getClientOriginalExtension();
//             $miniatura_path = 'seguimiento/miniatura/' . $nombre_imagen;

//             // Verificar si el directorio miniatura existe o crearlo
//             if (!Storage::exists('seguimiento/miniatura')) {
//                 Storage::makeDirectory('seguimiento/miniatura', 0775, true);
//             }

//             // Crear y guardar la versión miniatura
//             Image::fromFile($imagen_producto->getPathname())
//                 ->autoRotate()
//                 ->resize(500, 500)
//                 ->format('webp')
//                 ->save(storage_path('app/public/' . $miniatura_path));

//             // Asignar solo la versión miniatura como imagen del seguimiento
//             $seguimiento->imagen = $miniatura_path;
//         }

//         $seguimiento->fecha = $request->fecha;
//         $seguimiento->solicitud_id = $request->seguimiento_id;
//         $seguimiento->save();

//         $seguimientos = Seguimiento::where('solicitud_id', $request->seguimiento_id)->get();
//         return view('admin.historial.tabla_historial', compact('seguimientos'));
//     }

//     /**
//      * Mostrar un recurso específico.
//      */
//     public function show($id)
//     {
//         // Implementar si es necesario
//     }

//     /**
//      * Mostrar formulario para editar un recurso específico.
//      */
//     public function edit($id)
//     {
        
//         $seguimiento = Seguimiento::find($id);
//         return response()->json($seguimiento);
//     }

    

//     /**
//      * Actualizar un recurso específico en la base de datos.
//      */
//     // public function actualizarSeguimiento(Request $request)
//     // {
//     //     // Validar los datos del formulario
//     //     $request->validate([
//     //         'fecha' => 'required|date',
//     //         'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
//     //         'seguimiento_id' => 'required|integer|exists:solicitudes,id'
//     //     ]);

//     //     $seguimiento = Seguimiento::find($request->seguimiento_id);

//     //     if ($request->file('imagen') != null) {
//     //         // Eliminar la imagen antigua
//     //         File::delete(storage_path('app/public/' . $seguimiento->imagen));

//     //         $imagen_producto = $request->file('imagen');
//     //         $nombre_imagen = 'imagen_seguimiento' . time() . '.' . $imagen_producto->getClientOriginalExtension();
//     //         $miniatura_path = 'seguimiento/miniatura/' . $nombre_imagen;

//     //         // Verificar si el directorio miniatura existe o crearlo
//     //         if (!Storage::exists('seguimiento/miniatura')) {
//     //             Storage::makeDirectory('seguimiento/miniatura', 0775, true);
//     //         }

//     //         // Crear y guardar la versión miniatura
//     //         Image::fromFile($imagen_producto->getPathname())
//     //             ->autoRotate()
//     //             ->resize(500, 500)
//     //             ->format('webp')
//     //             ->save(storage_path('app/public/' . $miniatura_path));

//     //         // Asignar solo la versión miniatura como imagen del seguimiento
//     //         $seguimiento->imagen = $miniatura_path;
//     //     }

//     //     $seguimiento->fecha = $request->fecha;
//     //     $seguimiento->save();

//     //     $seguimientos = Seguimiento::where('solicitud_id', $seguimiento->Solicitud->id)->get();
//     //     return view('admin.historial.tabla_historial', compact('seguimientos'));
//     // }

//     public function actualizarSeguimiento(Request $request)
// {
//     try {
//         // Validar los datos del formulario
//         $validator = Validator::make($request->all(), [
//             'fecha' => 'required|date',
//             'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
//             'seguimiento_id' => 'nullable|integer|exists:seguimientos,id'
//         ]);

//         if ($validator->fails()) {
//             return response()->json(['error' => 'Validation Error', 'messages' => $validator->errors()], 422);
//         }

//         // Encontrar el seguimiento existente
//         $seguimiento = Seguimiento::find($request->seguimiento_id);

//         if ($seguimiento) {
//             if ($request->hasFile('imagen')) {
//                 // Eliminar la imagen antigua si existe
//                 if ($seguimiento->imagen) {
//                     File::delete(storage_path('app/public/' . $seguimiento->imagen));
//                 }

//                 $imagen_producto = $request->file('imagen');
//                 $nombre_imagen = 'imagen_seguimiento_' . time() . '.' . $imagen_producto->getClientOriginalExtension();
//                 $miniatura_path = 'seguimiento/miniatura/' . $nombre_imagen;

//                 // Verificar si el directorio miniatura existe o crearlo
//                 if (!Storage::exists('public/seguimiento/miniatura')) {
//                     Storage::makeDirectory('public/seguimiento/miniatura', 0775, true);
//                 }

//                 // Crear y guardar la versión miniatura
//                 Image::make($imagen_producto->getPathname())
//                     ->resize(500, 500)
//                     ->save(storage_path('app/public/' . $miniatura_path), 90, 'webp');

//                 // Asignar solo la versión miniatura como imagen del seguimiento
//                 $seguimiento->imagen = $miniatura_path;
//             }

//             // Actualizar otros campos
//             $seguimiento->fecha = $request->fecha;
//             $seguimiento->save();

//             // Obtener todos los seguimientos relacionados y retornar la vista con los datos
//             $seguimientos = Seguimiento::where('solicitud_id', $seguimiento->solicitud_id)->get();
//             return view('admin.historial.tabla_historial', compact('seguimientos'));
//         } else {
//             return response()->json(['error' => 'Seguimiento no encontrado'], 404);
//         }
//     } catch (\Exception $e) {
//         // Registrar el error
//         Log::error('Error al actualizar seguimiento: ' . $e->getMessage());
//         return response()->json(['error' => 'Error al actualizar seguimiento', 'message' => $e->getMessage()], 500);
//     }
// }
//     /**
//      * Eliminar un recurso específico de la base de datos.
//      */
//     public function destroy($id)
//     {
//         $seguimiento = Seguimiento::find($id);
//         $seguimiento_id = $seguimiento->solicitud_id;
//         File::delete(storage_path('app/public/' . $seguimiento->imagen));
//         $seguimiento->delete();
//         $seguimientos = Seguimiento::where('solicitud_id', $seguimiento_id)->get();
//         return view('admin.historial.tabla_historial', compact('seguimientos'));
//     }
// }