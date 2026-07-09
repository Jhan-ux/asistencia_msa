<?php

namespace App\Repositories;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;

abstract class BaseRepository
{
    protected Model $model;
    protected ?string $cacheKey = null;
    protected int $cacheTtl = 3600;

    public function __construct()
    {
        $this->model = app($this->model());
    }

    abstract protected function model(): string;

    public function setModel(Model $model): self
    {
        $this->model = $model;
        return $this;
    }

    public function all(array $columns = ['*']): Collection
    {
        return $this->model->all($columns);
    }

    public function paginate(int $perPage = 15, array $columns = ['*']): LengthAwarePaginator
    {
        return $this->model->paginate($perPage, $columns);
    }

    public function find(int $id, array $columns = ['*']): ?Model
    {
        return $this->model->find($id, $columns);
    }

    public function findOrFail(int $id, array $columns = ['*']): Model
    {
        return $this->model->findOrFail($id, $columns);
    }

    public function create(array $data): Model
    {
        $this->clearCache();
        return $this->model->create($data);
    }

    public function update(Model $model, array $data): Model
    {
        $this->clearCache();
        $model->update($data);
        return $model->fresh();
    }

    public function delete(Model $model): bool
    {
        $this->clearCache();
        return $model->delete();
    }

    public function findByField(string $field, mixed $value, array $columns = ['*']): Collection
    {
        return $this->model->where($field, $value)->get($columns);
    }

    public function findFirstByField(string $field, mixed $value, array $columns = ['*']): ?Model
    {
        return $this->model->where($field, $value)->first($columns);
    }

    public function findWhere(array $conditions, array $columns = ['*']): Collection
    {
        return $this->model->where($conditions)->get($columns);
    }

    public function findWhereIn(string $field, array $values, array $columns = ['*']): Collection
    {
        return $this->model->whereIn($field, $values)->get($columns);
    }

    public function count(): int
    {
        return $this->model->count();
    }

    public function countWhere(array $conditions): int
    {
        return $this->model->where($conditions)->count();
    }

    public function exists(array $conditions): bool
    {
        return $this->model->where($conditions)->exists();
    }

    public function pluck(string $value, string $key = null): \Illuminate\Support\Collection
    {
        return $this->model->pluck($value, $key);
    }

    public function with(array $relations): self
    {
        $this->model = $this->model->with($relations);
        return $this;
    }

    public function orderBy(string $column, string $direction = 'asc'): self
    {
        $this->model = $this->model->orderBy($column, $direction);
        return $this;
    }

    protected function clearCache(): void
    {
        if ($this->cacheKey) {
            Cache::forget($this->cacheKey);
        }
    }

    public function getModel(): Model
    {
        return $this->model;
    }
}