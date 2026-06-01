<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Materia;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "Materia",
    type: "object",
    properties: [
        new OA\Property(property: "id", type: "integer", example: 1),
        new OA\Property(property: "nombre", type: "string", example: "Programación Web"),
        new OA\Property(property: "descripcion", type: "string", example: "Desarrollo de aplicaciones web con Laravel"),
        new OA\Property(property: "creditos", type: "integer", example: 4),
        new OA\Property(property: "nivel", type: "string", example: "Quinto"),
        new OA\Property(property: "created_at", type: "string", example: "2026-05-30T10:00:00.000000Z"),
        new OA\Property(property: "updated_at", type: "string", example: "2026-05-30T10:00:00.000000Z")
    ]
)]
#[OA\Schema(
    schema: "MateriaResponse",
    type: "object",
    properties: [
        new OA\Property(property: "success", type: "boolean", example: true),
        new OA\Property(
            property: "data",
            ref: "#/components/schemas/Materia"
        )
    ]
)]
#[OA\Schema(
    schema: "MateriaListResponse",
    type: "object",
    properties: [
        new OA\Property(property: "success", type: "boolean", example: true),
        new OA\Property(
            property: "data",
            type: "array",
            items: new OA\Items(ref: "#/components/schemas/Materia")
        )
    ]
)]
#[OA\Schema(
    schema: "ErrorResponse",
    type: "object",
    properties: [
        new OA\Property(property: "success", type: "boolean", example: false),
        new OA\Property(property: "message", type: "string", example: "Error de conexión con la base de datos.")
    ]
)]
class MateriaController extends Controller
{
    /* =========================
        LISTAR MATERIAS
    ========================= */
    #[OA\Get(
        path: '/api/materias',
        summary: 'Listar todas las materias',
        description: 'Retorna todas las materias registradas en el sistema.',
        tags: ['Materias'],
        responses: [
            
        new OA\Response(
                response: 200,
                description: 'Listado de materias obtenido correctamente',
                content: new OA\JsonContent(
                    ref: '#/components/schemas/MateriaListResponse'
                )
            ),
            new OA\Response(
                response: 500,
                description: 'Error interno del servidor',
                content: new OA\JsonContent(
                    ref: '#/components/schemas/ErrorResponse'
                )
            )
        ]
    )]
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => Materia::all()
        ], 200);
    }

    /* =========================
        MOSTRAR MATERIA
    ========================= */
    #[OA\Get(
        path: '/api/materias/{id}',
        summary: 'Obtener materia por ID',
        description: 'Retorna una materia específica según su ID.',
        tags: ['Materias'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'ID de la materia',
                schema: new OA\Schema(type: 'integer', example: 1)
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Materia encontrada',
                content: new OA\JsonContent(
                    ref: '#/components/schemas/MateriaResponse'
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Materia no encontrada',
                content: new OA\JsonContent(
                    example: [
                        "success" => false,
                        "message" => "Materia no encontrada"
                    ]
                )
            ),
            new OA\Response(
                response: 500,
                description: 'Error interno del servidor',
                content: new OA\JsonContent(
                    ref: '#/components/schemas/ErrorResponse'
                )
            )
        ]
    )]
    public function show($id)
    {
        $materia = Materia::find($id);

        if (!$materia) {
            return response()->json([
                'success' => false,
                'message' => 'Materia no encontrada'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $materia
        ], 200);
    }

    /* =========================
        CREAR MATERIA
    ========================= */
    #[OA\Post(
        path: '/api/materias',
        summary: 'Crear una nueva materia',
        description: 'Registra una nueva materia en el sistema.',
        tags: ['Materias'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['nombre', 'descripcion', 'creditos', 'nivel'],
                example: [
                    "nombre" => "Programación Web",
                    "descripcion" => "Laravel y APIs REST",
                    "creditos" => 4,
                    "nivel" => "Quinto"
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Materia creada correctamente',
                content: new OA\JsonContent(
                    ref: '#/components/schemas/MateriaResponse'
                )
            ),
            new OA\Response(
                response: 422,
                description: 'Error de validación',
                content: new OA\JsonContent(
                    example: [
                        "message" => "The nombre field is required.",
                        "errors" => [
                            "nombre" => ["The nombre field is required."]
                        ]
                    ]
                )
            ),
            new OA\Response(
                response: 500,
                description: 'Error interno del servidor',
                content: new OA\JsonContent(
                    ref: '#/components/schemas/ErrorResponse'
                )
            )
        ]
    )]
    public function store(Request $request)
    {
        $request->headers->set('Accept', 'application/json');

        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'creditos' => 'required|integer|min:1',
            'nivel' => 'required|string|max:50'
        ]);

        $materia = Materia::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Materia creada exitosamente',
            'data' => $materia
        ], 201);
    }

    /* =========================
        ACTUALIZAR MATERIA
    ========================= */
    #[OA\Put(
        path: '/api/materias/{id}',
        summary: 'Actualizar una materia',
        description: 'Actualiza los datos de una materia existente.',
        tags: ['Materias'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'ID de la materia',
                schema: new OA\Schema(type: 'integer', example: 1)
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['nombre', 'descripcion', 'creditos', 'nivel'],
                example: [
                    "nombre" => "Programación Avanzada",
                    "descripcion" => "Laravel + Swagger",
                    "creditos" => 5,
                    "nivel" => "Sexto"
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Materia actualizada exitosamente',
                content: new OA\JsonContent(
                    ref: '#/components/schemas/MateriaResponse'
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Materia no encontrada',
                content: new OA\JsonContent(
                    example: [
                        "success" => false,
                        "message" => "Materia no encontrada"
                    ]
                )
            ),
            new OA\Response(
                response: 500,
                description: 'Error interno del servidor',
                content: new OA\JsonContent(
                    ref: '#/components/schemas/ErrorResponse'
                )
            )
        ]
    )]
    public function update(Request $request, $id)
    {
        $materia = Materia::find($id);

        if (!$materia) {
            return response()->json([
                'success' => false,
                'message' => 'Materia no encontrada'
            ], 404);
        }

        $request->headers->set('Accept', 'application/json');

        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'creditos' => 'required|integer|min:1',
            'nivel' => 'required|string|max:50'
        ]);

        $materia->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Materia actualizada exitosamente',
            'data' => $materia
        ], 200);
    }

    /* =========================
        ELIMINAR MATERIA
    ========================= */
    #[OA\Delete(
        path: '/api/materias/{id}',
        summary: 'Eliminar una materia',
        description: 'Elimina una materia del sistema.',
        tags: ['Materias'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'ID de la materia',
                schema: new OA\Schema(type: 'integer', example: 1)
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Materia eliminada correctamente',
                content: new OA\JsonContent(
                    example: [
                        "success" => true,
                        "message" => "Materia eliminada exitosamente"
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Materia no encontrada',
                content: new OA\JsonContent(
                    example: [
                        "success" => false,
                        "message" => "Materia no encontrada"
                    ]
                )
            ),
            new OA\Response(
                response: 500,
                description: 'Error interno del servidor',
                content: new OA\JsonContent(
                    ref: '#/components/schemas/ErrorResponse'
                )
            )
        ]
    )]
    public function destroy($id)
    {
        $materia = Materia::find($id);

        if (!$materia) {
            return response()->json([
                'success' => false,
                'message' => 'Materia no encontrada'
            ], 404);
        }

        $materia->delete();

        return response()->json([
            'success' => true,
            'message' => 'Materia eliminada exitosamente'
        ], 200);
    }
}