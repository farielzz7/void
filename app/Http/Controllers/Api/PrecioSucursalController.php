<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PrecioSucursal;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PrecioSucursalController extends Controller
{
    /**
     * GET /api/v1/preciosucursal
     * Listar registros con paginación, búsqueda, orden y filtros.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = PrecioSucursal::query();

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
            if ($request->filled('id_sucursal')) $query->where('id_sucursal', $request->id_sucursal);
        if ($request->filled('id_variante')) $query->where('id_variante', $request->id_variante);

            // Ordenamiento
            $sortBy = $request->query('sort_by', 'id');
            $sortDir = $request->query('sort_dir', 'asc') === 'desc' ? 'desc' : 'asc';
            $query->orderBy($sortBy, $sortDir);

            // Relaciones eager
            $relations = ['sucursal', 'variante'];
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
     * POST /api/v1/preciosucursal
     * Crear un nuevo registro.
     */
    public function store(Request $request): JsonResponse
    {
        $validator = validator($request->all(), array (
  'id_sucursal' => 'required|exists:sucursales,id',
  'id_variante' => 'required|exists:variantes_producto,id',
  'precio_venta' => 'required|numeric|min:0',
  'vigente_desde' => 'required|date',
));

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Error de validación', 'errors' => $validator->errors()], 422);
        }

        try {
            $data = $validator->validated();
            $record = PrecioSucursal::create($data);

            $relations = ['sucursal', 'variante'];
            if (!empty($relations)) {
                $record->load($relations);
            }

            return response()->json(['success' => true, 'message' => 'Registro creado exitosamente', 'data' => $record], 201);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => 'Error al crear el registro', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * GET /api/v1/preciosucursal/{id}
     * Obtener detalle de un registro por su ID.
     */
    public function show(int $id): JsonResponse
    {
        try {
            $query = PrecioSucursal::query();
            $relations = ['sucursal', 'variante'];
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
     * PUT/PATCH /api/v1/preciosucursal/{id}
     * Actualizar un registro existente.
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $record = PrecioSucursal::find($id);

        if (!$record) {
            return response()->json(['success' => false, 'message' => 'Registro no encontrado'], 404);
        }

        // Para actualización los campos se hacen opcionales
        $rules = array (
  'id_sucursal' => 'required|exists:sucursales,id',
  'id_variante' => 'required|exists:variantes_producto,id',
  'precio_venta' => 'required|numeric|min:0',
  'vigente_desde' => 'required|date',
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

            $relations = ['sucursal', 'variante'];
            if (!empty($relations)) {
                $record->load($relations);
            }

            return response()->json(['success' => true, 'message' => 'Registro actualizado exitosamente', 'data' => $record->fresh()], 200);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => 'Error al actualizar el registro', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * DELETE /api/v1/preciosucursal/{id}
     * Eliminar un registro de la base de datos.
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $record = PrecioSucursal::find($id);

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
