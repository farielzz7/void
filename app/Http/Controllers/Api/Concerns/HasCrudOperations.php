<?php

namespace App\Http\Controllers\Api\Concerns;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;

trait HasCrudOperations
{
    /**
     * Clase del modelo Eloquent que gestiona este controller.
     * Debe ser definida en cada controller hijo.
     */
    protected string $modelClass;

    /**
     * Número de registros por página.
     */
    protected int $perPage = 20;

    /**
     * Columnas permitidas para ordenar (whitelist).
     */
    protected array $sortable = ['id', 'created_at', 'updated_at'];

    // ──────────────────────────────────────────────────────────────────
    // Respuestas JSON utilitarias
    // ──────────────────────────────────────────────────────────────────

    protected function ok($data = null, string $message = 'OK', int $status = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data'    => $data,
        ], $status);
    }

    protected function created($data, string $message = 'Recurso creado exitosamente'): JsonResponse
    {
        return $this->ok($data, $message, 201);
    }

    protected function notFound(string $message = 'Recurso no encontrado'): JsonResponse
    {
        return response()->json(['success' => false, 'message' => $message], 404);
    }

    protected function validationError($errors): JsonResponse
    {
        return response()->json(['success' => false, 'message' => 'Error de validación', 'errors' => $errors], 422);
    }

    protected function serverError(\Throwable $e): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => 'Error interno del servidor',
            'error'   => config('app.debug') ? $e->getMessage() : null,
        ], 500);
    }

    // ──────────────────────────────────────────────────────────────────
    // CRUD
    // ──────────────────────────────────────────────────────────────────

    /**
     * GET /resource — Lista paginada con búsqueda y ordenamiento opcionales.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            /** @var Model $model */
            $query = $this->modelClass::query();

            // Búsqueda global opcional
            if ($search = $request->query('search')) {
                $this->applySearch($query, $search);
            }

            // Filtros extra definidos por el controller hijo
            $query = $this->applyFilters($query, $request);

            // Ordenamiento
            $sortBy  = $request->query('sort_by', 'id');
            $sortDir = $request->query('sort_dir', 'asc');
            if (in_array($sortBy, $this->sortable, true)) {
                $query->orderBy($sortBy, $sortDir === 'desc' ? 'desc' : 'asc');
            }

            // Relaciones eager opcionales definidas por el hijo
            if (!empty($this->with)) {
                $query->with($this->with);
            }

            $perPage = (int) $request->query('per_page', $this->perPage);
            $data = $query->paginate(min($perPage, 100));

            return $this->ok($data);
        } catch (\Throwable $e) {
            return $this->serverError($e);
        }
    }

    /**
     * POST /resource — Crea un nuevo registro.
     */
    public function store(Request $request): JsonResponse
    {
        $validator = validator($request->all(), $this->storeRules($request));

        if ($validator->fails()) {
            return $this->validationError($validator->errors());
        }

        try {
            $data   = $this->prepareData($validator->validated(), $request);
            $record = $this->modelClass::create($data);
            $record = $this->loadRelations($record);

            return $this->created($record);
        } catch (\Throwable $e) {
            return $this->serverError($e);
        }
    }

    /**
     * GET /resource/{id} — Obtiene un registro por ID.
     */
    public function show(int $id): JsonResponse
    {
        try {
            $record = $this->findRecord($id);
            $record = $this->loadRelations($record);

            return $this->ok($record);
        } catch (ModelNotFoundException) {
            return $this->notFound();
        } catch (\Throwable $e) {
            return $this->serverError($e);
        }
    }

    /**
     * PUT/PATCH /resource/{id} — Actualiza un registro existente.
     */
    public function update(Request $request, int $id): JsonResponse
    {
        try {
            $record    = $this->findRecord($id);
            $validator = validator($request->all(), $this->updateRules($request, $record));

            if ($validator->fails()) {
                return $this->validationError($validator->errors());
            }

            $data = $this->prepareData($validator->validated(), $request, $record);
            $record->update($data);
            $record = $this->loadRelations($record->fresh());

            return $this->ok($record, 'Recurso actualizado exitosamente');
        } catch (ModelNotFoundException) {
            return $this->notFound();
        } catch (\Throwable $e) {
            return $this->serverError($e);
        }
    }

    /**
     * DELETE /resource/{id} — Elimina un registro.
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $record = $this->findRecord($id);
            $this->beforeDestroy($record);
            $record->delete();

            return $this->ok(null, 'Recurso eliminado exitosamente');
        } catch (ModelNotFoundException) {
            return $this->notFound();
        } catch (\Throwable $e) {
            return $this->serverError($e);
        }
    }

    // ──────────────────────────────────────────────────────────────────
    // Hooks sobreescribibles por los controllers hijos
    // ──────────────────────────────────────────────────────────────────

    /** Reglas de validación al crear. */
    protected function storeRules(Request $request): array
    {
        return [];
    }

    /** Reglas de validación al actualizar. */
    protected function updateRules(Request $request, Model $record): array
    {
        return $this->storeRules($request);
    }

    /** Preprocesa los datos antes de insertar/actualizar. */
    protected function prepareData(array $validated, Request $request, ?Model $record = null): array
    {
        return $validated;
    }

    /** Aplica búsqueda global a la query. */
    protected function applySearch($query, string $search): void
    {
        // Implementar en el controller hijo si se necesita búsqueda
    }

    /** Aplica filtros adicionales a la query. */
    protected function applyFilters($query, Request $request)
    {
        return $query;
    }

    /** Hook ejecutado antes de eliminar un registro. */
    protected function beforeDestroy(Model $record): void
    {
        // Implementar en el controller hijo si se necesita
    }

    /** Carga relaciones en un registro (para show/store/update). */
    protected function loadRelations(Model $record): Model
    {
        return $record;
    }

    /** Busca un registro o lanza ModelNotFoundException. */
    protected function findRecord(int $id): Model
    {
        return $this->modelClass::findOrFail($id);
    }
}
