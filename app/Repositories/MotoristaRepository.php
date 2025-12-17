<?php

namespace App\Repositories;

use App\Models\Motorista;
use App\Repositories\Interfaces\MotoristaRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class MotoristaRepository implements MotoristaRepositoryInterface
{
    protected Motorista $model;

    public function __construct(Motorista $model)
    {
        $this->model = $model;
    }

    public function all(): Collection
    {
        return $this->model->all();
    }

    public function find(int $id): ?Motorista
    {
        return $this->model->find($id);
    }

    public function create(array $data): Motorista
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): bool
    {
        $motorista = $this->find($id);
        return $motorista ? $motorista->update($data) : false;
    }

    public function delete(int $id): bool
    {
        $motorista = $this->find($id);
        return $motorista ? $motorista->delete() : false;
    }
}