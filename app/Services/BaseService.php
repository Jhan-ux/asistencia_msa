<?php

namespace App\Services;

use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

abstract class BaseService
{
    protected BaseRepository $repository;

    abstract protected function repository(): BaseRepository;

    public function all(): Collection
    {
        return $this->repository()->all();
    }

    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return $this->repository()->paginate($perPage);
    }

    public function find(int $id): ?Model
    {
        return $this->repository()->find($id);
    }

    public function findOrFail(int $id): Model
    {
        return $this->repository()->findOrFail($id);
    }

    public function create(array $data): Model
    {
        return DB::transaction(function () use ($data) {
            return $this->repository()->create($data);
        });
    }

    public function update(Model $model, array $data): Model
    {
        return DB::transaction(function () use ($model, $data) {
            return $this->repository()->update($model, $data);
        });
    }

    public function delete(Model $model): bool
    {
        return DB::transaction(function () use ($model) {
            return $this->repository()->delete($model);
        });
    }

    public function count(): int
    {
        return $this->repository()->count();
    }

    public function findWhere(array $conditions): Collection
    {
        return $this->repository()->findWhere($conditions);
    }

    protected function logError(string $message, array $context = []): void
    {
        Log::error("[{$this->repository()::class}] {$message}", $context);
    }

    protected function logInfo(string $message, array $context = []): void
    {
        Log::info("[{$this->repository()::class}] {$message}", $context);
    }
}