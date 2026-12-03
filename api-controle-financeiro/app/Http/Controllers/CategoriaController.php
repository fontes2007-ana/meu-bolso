<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoriaRequest;
use App\Http\Resources\CategoriaResource;
use App\Models\Categoria;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index(Request $request)
    {
        $categorias = $request->user()->categorias()
            ->withCount('lancamentos')
            ->orderBy('nome')
            ->get();

        return CategoriaResource::collection($categorias);
    }

    public function store(CategoriaRequest $request): JsonResponse
    {
        $categoria = $request->user()->categorias()->create($request->validated());

        return (new CategoriaResource($categoria))
            ->additional(['message' => 'Categoria criada com sucesso.'])
            ->response()
            ->setStatusCode(201);
    }

    public function show(Request $request, Categoria $categoria): CategoriaResource
    {
        $this->autorizar($request, $categoria);

        return new CategoriaResource($categoria);
    }

    public function update(CategoriaRequest $request, Categoria $categoria): JsonResponse
    {
        $this->autorizar($request, $categoria);
        $categoria->update($request->validated());

        return (new CategoriaResource($categoria))
            ->additional(['message' => 'Categoria atualizada com sucesso.'])
            ->response();
    }

    public function destroy(Request $request, Categoria $categoria): JsonResponse
    {
        $this->autorizar($request, $categoria);
        $categoria->delete();

        return response()->json(['message' => 'Categoria excluída com sucesso.']);
    }

    private function autorizar(Request $request, Categoria $categoria): void
    {
        abort_if($categoria->user_id !== $request->user()->id, 404, 'Categoria não encontrada.');
    }
}
