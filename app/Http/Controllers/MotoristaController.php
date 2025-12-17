<?php

namespace App\Http\Controllers;

use App\Models\Motorista;
use App\Http\Requests\StoreMotoristaRequest;
use App\Http\Requests\UpdateMotoristaRequest;
use App\Repositories\Interfaces\MotoristaRepositoryInterface;

class MotoristaController extends Controller
{
    protected MotoristaRepositoryInterface $motoristaRepository;

    public function __construct(MotoristaRepositoryInterface $motoristaRepository)
    {
        $this->motoristaRepository = $motoristaRepository;
    }

    public function index()
    {
        return response()->json(
            $this->motoristaRepository->all()
        );
    }

    public function store(StoreMotoristaRequest $request)
    {
        $motorista = $this->motoristaRepository->create($request->validated());

        return response()->json([
            'message' => 'Motorista cadastrado com sucesso.',
            'data' => $motorista
        ], 201);
    }

    public function show(Motorista $motorista)
    {
        return response()->json($motorista);
    }

    public function update(UpdateMotoristaRequest $request, Motorista $motorista)
    {
        $this->motoristaRepository->update($motorista->id, $request->validated());

        return response()->json([
            'message' => 'Motorista atualizado com sucesso.',
            'data' => $motorista->fresh()
        ]);
    }

    public function destroy(Motorista $motorista)
    {
        $this->motoristaRepository->delete($motorista->id);

        return response()->json([
            'message' => 'Motorista removido com sucesso.'
        ], 204);
    }
}
