<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Suscripcion;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SuscripcionController extends Controller
{
    /**
     * GET /api/v1/suscripcion
     * Listar registros con paginación, búsqueda, orden y filtros.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = Suscripcion::query();

            // Búsqueda global
            if ($search = $request->query('search')) {
                $fields = [];
                if (!empty($fields)) {
                    $query->where(function ($q) use ($search, $fields) {
                        foreach ($fields as $field) {
                            $q->orWhere($field, 'like', "%{$search}%");
                        }
                    });
                }
            }

            // Filtros dinámicos
            if ($request->filled('id_business')) $query->where('id_business', $request->id_business);
        if ($request->filled('id_plan')) $query->where('id_plan', $request->id_plan);
        if ($request->filled('id_estado')) $query->where('id_estado', $request->id_estado);

            // Ordenamiento
            $sortBy = $request->query('sort_by', 'id');
            $sortDir = $request->query('sort_dir', 'asc') === 'desc' ? 'desc' : 'asc';
            $query->orderBy($sortBy, $sortDir);

            // Relaciones eager
            $relations = ['business', 'plan', 'estado', 'origenRenovacion'];
            if (!empty($relations)) {
                $query->with($relations);
            }

            $perPage = min((int) $request->query('per_page', 20), 100);
            $data = $query->paginate($perPage);

            return response()->json(['success' => true, 'data' => $data], 200);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => 'Error al obtener registros', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * POST /api/v1/suscripcion
     * Crear un nuevo registro.
     */
    public function store(Request $request): JsonResponse
    {
        $validator = validator($request->all(), array (
  'id_business' => 'required|exists:businesses,id',
  'id_plan' => 'required|exists:planes_suscripcion,id',
  'id_estado' => 'required|exists:estados_suscripcion,id',
  'fecha_inicio' => 'required|date',
  'fecha_vencimiento' => 'required|date|after:fecha_inicio',
  'fecha_limite_gracia' => 'required|date|after_or_equal:fecha_vencimiento',
));

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Error de validación', 'errors' => $validator->errors()], 422);
        }

        try {
            $data = $validator->validated();
            $record = Suscripcion::create($data);

            $relations = ['business', 'plan', 'estado', 'origenRenovacion'];
            if (!empty($relations)) {
                $record->load($relations);
            }

            return response()->json(['success' => true, 'message' => 'Registro creado exitosamente', 'data' => $record], 201);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => 'Error al crear el registro', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * GET /api/v1/suscripcion/{id}
     * Obtener detalle de un registro por su ID.
     */
    public function show(int $id): JsonResponse
    {
        try {
            $query = Suscripcion::query();
            $relations = ['business', 'plan', 'estado', 'origenRenovacion'];
            if (!empty($relations)) {
                $query->with($relations);
            }

            $record = $query->find($id);

            if (!$record) {
                return response()->json(['success' => false, 'message' => 'Registro no encontrado'], 404);
            }

            return response()->json(['success' => true, 'data' => $record], 200);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => 'Error al consultar el registro', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * PUT/PATCH /api/v1/suscripcion/{id}
     * Actualizar un registro existente.
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $record = Suscripcion::find($id);

        if (!$record) {
            return response()->json(['success' => false, 'message' => 'Registro no encontrado'], 404);
        }

        // Para actualización los campos se hacen opcionales
        $rules = array (
  'id_business' => 'required|exists:businesses,id',
  'id_plan' => 'required|exists:planes_suscripcion,id',
  'id_estado' => 'required|exists:estados_suscripcion,id',
  'fecha_inicio' => 'required|date',
  'fecha_vencimiento' => 'required|date|after:fecha_inicio',
  'fecha_limite_gracia' => 'required|date|after_or_equal:fecha_vencimiento',
);
        foreach ($rules as $field => $rule) {
            $rules[$field] = str_replace('required', 'sometimes', $rule);
        }

        $validator = validator($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Error de validación', 'errors' => $validator->errors()], 422);
        }

        try {
            $record->update($validator->validated());

            $relations = ['business', 'plan', 'estado', 'origenRenovacion'];
            if (!empty($relations)) {
                $record->load($relations);
            }

            return response()->json(['success' => true, 'message' => 'Registro actualizado exitosamente', 'data' => $record->fresh()], 200);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => 'Error al actualizar el registro', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * DELETE /api/v1/suscripcion/{id}
     * Eliminar un registro de la base de datos.
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $record = Suscripcion::find($id);

            if (!$record) {
                return response()->json(['success' => false, 'message' => 'Registro no encontrado'], 404);
            }

            $record->delete();

            return response()->json(['success' => true, 'message' => 'Registro eliminado exitosamente'], 200);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => 'Error al eliminar el registro', 'error' => $e->getMessage()], 500);
        }
    }
}
