<?php

namespace App\Http\Controllers;

use App\Http\Requests\LancamentoRequest;
use App\Http\Resources\LancamentoResource;
use App\Models\Lancamento;
use Carbon\Carbon;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LancamentoController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->user()->lancamentos()->with('categoria');

        $this->filtrarMes($query, $request->query('mes'));

        if ($request->filled('tipo')) {
            $query->where('tipo', $request->query('tipo'));
        }
        if ($request->filled('categoria_id')) {
            $query->where('categoria_id', $request->query('categoria_id'));
        }
        if ($request->filled('busca')) {
            $query->where('descricao', 'like', '%' . $request->query('busca') . '%');
        }

        return LancamentoResource::collection(
            $query->orderByDesc('data')->orderByDesc('id')->get()
        );
    }

    /** Totais de receitas, despesas e saldo (opcionalmente de um mês: ?mes=2026-12). */
    public function resumo(Request $request): JsonResponse
    {
        $query = $request->user()->lancamentos();
        $this->filtrarMes($query, $request->query('mes'));

        $receitas = (float) (clone $query)->where('tipo', 'receita')->sum('valor');
        $despesas = (float) (clone $query)->where('tipo', 'despesa')->sum('valor');

        return response()->json([
            'data' => [
                'receitas' => $receitas,
                'despesas' => $despesas,
                'saldo' => round($receitas - $despesas, 2),
            ],
        ]);
    }

    public function store(LancamentoRequest $request): JsonResponse
    {
        $lancamento = $request->user()->lancamentos()->create($request->validated());

        return (new LancamentoResource($lancamento->load('categoria')))
            ->additional(['message' => 'Lançamento criado com sucesso.'])
            ->response()
            ->setStatusCode(201);
    }

    public function show(Request $request, Lancamento $lancamento): LancamentoResource
    {
        $this->autorizar($request, $lancamento);

        return new LancamentoResource($lancamento->load('categoria'));
    }

    public function update(LancamentoRequest $request, Lancamento $lancamento): JsonResponse
    {
        $this->autorizar($request, $lancamento);
        $lancamento->update($request->validated());

        return (new LancamentoResource($lancamento->load('categoria')))
            ->additional(['message' => 'Lançamento atualizado com sucesso.'])
            ->response();
    }

    public function destroy(Request $request, Lancamento $lancamento): JsonResponse
    {
        $this->autorizar($request, $lancamento);
        $lancamento->delete();

        return response()->json(['message' => 'Lançamento excluído com sucesso.']);
    }

    private function filtrarMes(Relation|Builder $query, ?string $mes): void
    {
        if (! $mes || ! preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $mes)) {
            return;
        }

        $inicio = Carbon::createFromFormat('!Y-m', $mes)->startOfMonth();
        $query->whereBetween('data', [$inicio->toDateString(), $inicio->copy()->endOfMonth()->toDateString()]);
    }

    private function autorizar(Request $request, Lancamento $lancamento): void
    {
        abort_if($lancamento->user_id !== $request->user()->id, 404, 'Lançamento não encontrado.');
    }
}
