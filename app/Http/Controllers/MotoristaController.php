<?php

namespace App\Http\Controllers;

use App\Models\Motorista;
use App\Http\Requests\StoreMotoristaRequest;
use App\Http\Requests\UpdateMotoristaRequest;

class MotoristaController extends Controller
{
    public function index()
    {
        return response()->json(
            Motorista::all()
        );
    }

    public function store(StoreMotoristaRequest $request)
    {
        $motorista = Motorista::create($request->validated());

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
        $motorista->update($request->validated());

        return response()->json([
            'message' => 'Motorista atualizado com sucesso.',
            'data' => $motorista
        ]);
    }

    public function destroy(Motorista $motorista)
    {
        $motorista->delete();

        return response()->json([
            'message' => 'Motorista removido com sucesso.'
        ], 204);
    }
}
