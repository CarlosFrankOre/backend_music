<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Mensaje;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class MensajeController extends Controller
{
    /**
     * Almacena un nuevo mensaje de contacto en la base de datos.
     *
     * @param Request $request La solicitud HTTP entrante con los datos del mensaje.
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        // 1. Validación de Datos
        // Si la validación falla, Laravel lanzará una excepción y devolverá una
        // respuesta JSON 422 con los errores, deteniendo la ejecución aquí.
        $validatedData = $request->validate([
            'nombre' => 'required|string|max:100',
            'email' => 'required|email|max:100',
            'mensaje' => 'required|string|min:10', // Mínimo 10 caracteres para el contenido
        ], [
            // Mensajes de error personalizados para una mejor experiencia de la API
            'nombre.required' => 'El nombre es obligatorio.',
            'email.email' => 'El formato del correo electrónico no es válido.',
            'mensaje.min' => 'El contenido del mensaje debe tener al menos :min caracteres.',
        ]);

        try {
            // 2. Creación y Guardado del Mensaje
            $mensaje = Mensaje::create($validatedData);

            // 3. Respuesta Exitosa (Código 201: Creado)
            return response()->json([
                'message' => 'Mensaje enviado con éxito. ¡Gracias por contactarnos!',
                'data' => [
                    'id' => $mensaje->id,
                    'created_at' => $mensaje->created_at->toDateTimeString(),
                ]
            ], 201);

        } catch (\Exception $e) {
            // Manejo de errores de base de datos o internos
            return response()->json([
                'message' => 'Error interno al procesar el mensaje.',
                'error_detail' => $e->getMessage()
            ], 500);
        }
    }

    public function index(): JsonResponse
    {
        try {
            // Obtiene todos los mensajes, ordenados por el más reciente primero
            $mensajes = Mensaje::orderBy('created_at', 'desc')->get();

            // Retorna los mensajes en formato JSON
            return response()->json([
                'data' => $mensajes,
                'count' => $mensajes->count()
            ], 200);
            
        } catch (\Exception $e) {
            // Manejo de errores de base de datos o internos
            return response()->json([
                'message' => 'Error al recuperar los mensajes.',
                'error_detail' => $e->getMessage()
            ], 500);
        }
    }
}
