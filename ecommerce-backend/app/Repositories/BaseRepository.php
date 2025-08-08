<?php 
namespace App\Repositories;

use App\Repositories\Contracts\CrudInterface;
use Illuminate\Database\Eloquent\Model;

abstract class BaseRepository implements CrudInterface
{
    protected Model $model;

    public function __construct()
    {
        $this->model = $this->getModelInstance();
    }

    abstract protected function getModelClass(): string;

    protected function getModelInstance(): Model
    {
        return app($this->getModelClass());
    }

    public function all(): \Illuminate\Support\Collection
    {
        return $this->model->all();
    }

    public function find(int $id): ?Model
    {
        return $this->model->find($id);
    }

    public function create(array $data): Model
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): bool
    {
        $record = $this->find($id);
        return $record ? $record->update($data) : false;
    }

    public function delete(int $id): bool
    {
        $record = $this->find($id);
        return $record ? $record->delete() : false;
    }
}
