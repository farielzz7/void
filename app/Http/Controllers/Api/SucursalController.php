<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Sucursal;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SucursalController extends Controller
{
    /**
     * GET /api/v1/sucursal
     * Listar registros con paginación, búsqueda, orden y filtros.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = Sucursal::query();

            // Búsqueda global
            if ($search = $request->query('search')) {
                $fields = ['nombre', 'telefono', 'direccion'];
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
        if ($request->filled('es_activa')) $query->where('es_activa', filter_var($request->es_activa, FILTER_VALIDATE_BOOLEAN));

            // Ordenamiento
            $sortBy = $request->query('sort_by', 'id');
            $sortDir = $request->query('sort_dir', 'asc') === 'desc' ? 'desc' : 'asc';
            $query->orderBy($sortBy, $sortDir);

            // Relaciones eager
            $relations = ['business'];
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
     * POST /api/v1/sucursal
     * Crear un nuevo registro.
     */
    public function store(Request $request): JsonResponse
    {
        $validator = validator($request->all(), array (
  'id_business' => 'required|exists:businesses,id',
  'nombre' => 'required|string|max:255',
  'direccion' => 'nullable|string',
  'telefono' => 'nullable|string|max:20',
  'es_matriz' => 'nullable|boolean',
  'es_activa' => 'nullable|boolean',
));

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Error de validación', 'errors' => $validator->errors()], 422);
        }

        try {
            $data = $validator->validated();
            $record = Sucursal::create($data);

            $relations = ['business'];
            if (!empty($relations)) {
                $record->load($relations);
            }

            return response()->json(['success' => true, 'message' => 'Registro creado exitosamente', 'data' => $record], 201);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => 'Error al crear el registro', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * GET /api/v1/sucursal/{id}
     * Obtener detalle de un registro por su ID.
     */
    public function show(int $id): JsonResponse
    {
        try {
            $query = Sucursal::query();
            $relations = ['business'];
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
     * PUT/PATCH /api/v1/sucursal/{id}
     * Actualizar un registro existente.
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $record = Sucursal::find($id);

        if (!$record) {
            return response()->json(['success' => false, 'message' => 'Registro no encontrado'], 404);
        }

        // Para actualización los campos se hacen opcionales
        $rules = array (
  'id_business' => 'required|exists:businesses,id',
  'nombre' => 'required|string|max:255',
  'direccion' => 'nullable|string',
  'telefono' => 'nullable|string|max:20',
  'es_matriz' => 'nullable|boolean',
  'es_activa' => 'nullable|boolean',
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

            $relations = ['business'];
            if (!empty($relations)) {
                $record->load($relations);
            }

            return response()->json(['success' => true, 'message' => 'Registro actualizado exitosamente', 'data' => $record->fresh()], 200);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => 'Error al actualizar el registro', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * DELETE /api/v1/sucursal/{id}
     * Eliminar un registro de la base de datos.
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $record = Sucursal::find($id);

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
