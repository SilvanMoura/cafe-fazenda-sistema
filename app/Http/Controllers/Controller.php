<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ListaPadrao;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\DB;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests, ListaPadrao;

    /**
     * Exclui dentro de uma transação e responde em JSON.
     * Se o banco recusar (registro ainda usado em outro cadastro), devolve uma mensagem clara
     * em vez do erro 500.
     */
    protected function excluirRegistro(callable $acao, string $mensagemOk, int $status = 201)
    {
        try {
            DB::transaction(function () use ($acao) {
                $acao();
            });
        } catch (QueryException $e) {
            report($e);
            return response()->json([
                'message' => 'Não foi possível excluir: este registro ainda está ligado a outro cadastro.',
            ], 422);
        }

        return response()->json(['message' => $mensagemOk], $status);
    }

    /** Resposta padrão quando a exclusão é bloqueada por ainda haver registros ligados. */
    protected function exclusaoBloqueada(string $mensagem)
    {
        return response()->json(['message' => $mensagem], 422);
    }
}
