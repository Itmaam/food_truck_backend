<?php

namespace App\Http\Concerns;

use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;

use function Illuminate\Log\log;

/**
 * Abstract base controller for CRUD operations.
 *
 * @method \Symfony\Component\HttpFoundation\Response callAction(string $method, array $parameters)
 * @package App\Http\Concerns
 * @author Mahmudul Hasan
 * @license MIT
 * @link github.com/bdlogicalerror
 * @link bdlogicalerror@gmail.com
 */
abstract class AbstractCrudController extends Controller
{
    abstract protected function getModel(): string;

    protected array $except = [];

    public static function availableExcept(): array
    {
        return ['list', 'create', 'getById', 'update', 'delete'];
    }

    public function callAction($method, $parameters)
    {
        if (in_array($method, $this->except, true)) {
            return response()->json(['message' => "Method [$method] is disabled in this controller."], 403);
        }

        return parent::callAction($method, $parameters);
    }

    protected function getQuery(): Builder
    {
        return $this->getModel()::query()->with($this->getQueryWith());
    }

    protected function getQueryById(): Builder
    {
        return $this->getModel()::query()->with($this->getQueryWith());
    }

    protected function getQueryWith(): array
    {
        return [];
    }

    public function list(Request $request): JsonResponse
    {
        $query = $this->getQuery();

        if ($request->has('search')) {
            $this->applySearch($query, $request->search);
        }


        // Normalize filters
        $filters = [];
        foreach ($request->all() as $key => $value) {
            if (str_starts_with($key, 'filter_')) {
                $filterKey = ucfirst(str_replace('filter_', '', $key));

                if (is_string($value) && str_starts_with(trim($value), '{')) {
                    $decoded = json_decode($value, true);
                    if (json_last_error() === JSON_ERROR_NONE) {
                        $filters[$filterKey] = $decoded;
                    } else {
                        logger()->error("Invalid JSON in $key: $value");
                    }
                } else {
                    $filters[$filterKey] = $value;
                }
            }
        }

        if (!empty($filters)) {
            $this->applyFilters($query, $filters);
        }

        if ($request->has('orderBy')) {
            $this->applySorting($query, $request->orderBy);
        }

        $take = $request->get('take', 20);
        $skip = $request->get('skip', 0);

        return response()->json(
            $query->skip($skip)->take($take)->get(),
            200
        );
    }

    public function emailSignup(Request $request): JsonResponse{
        $request->validate([
            'name'
        ]);
        return response()->json(["status"=>"Error"],401);
    }
    public function create(Request $request): JsonResponse
    {
        $data = $this->validateRequest($request);
        $model = $this->getModel()::create($data);

        return response()->json($model, 201);
    }

    public function getById(int $id): JsonResponse
    {
        $model = $this->getQueryById()->findOrFail($id);

        return response()->json($model);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $model = $this->getModel()::findOrFail($id);
        $data = $this->validateRequest($request, $model);
        $model->update($data);

        return response()->json($model);
    }

    public function delete(int $id): JsonResponse
    {
        $model = $this->getModel()::findOrFail($id);
        $model->delete();

        return response()->json(null, 204);
    }

    protected function applySearch(Builder $query, string $search): void
    {
        // Override in child
    }

    protected function applyFilters(Builder $query, array $filters): void
    {
        foreach ($filters as $key => $value) {
            log('filter', [$key, $value]);

            switch ($key) {
                case 'WhereIn':
                    $query->whereIn($value['column'], $value['ids'] ?? []);
                    break;

                case 'WhereNotIn':
                    $query->whereNotIn($value['column'], $value['ids'] ?? []);
                    break;

                case 'WhereBetween':
                    $query->whereBetween($value['column'], $value['range'] ?? []);
                    break;

                case 'WhereNotNull':
                    $query->whereNotNull($value);
                    break;

                case 'WhereNull':
                    $query->whereNull($value);
                    break;

                default:
                    $query->where($key, $value);
                    break;
            }
        }
    }

    protected function applySorting(Builder $query, string $orderBy): void
    {
        $query->orderBy('id', $orderBy);
    }

    protected function validateRequest(Request $request, ?Model $model = null): array
    {
        return $request->validate([
            // Define validation rules in child class
        ]);
    }
}
