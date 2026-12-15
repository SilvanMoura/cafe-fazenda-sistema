<?php

namespace App\Http\Controllers\Concerns;

use Carbon\Carbon;
use Illuminate\Http\Request;

/**
 * Busca, filtros e paginação padrão das listagens (guias) do sistema.
 *
 * Parâmetros de URL usados em todas as guias (GET):
 *   busca       texto livre
 *   de / ate    período (AAAA-MM-DD)
 *   por_pagina  5, 10, 15, 25, 50 ou 100
 *   page        página atual (Laravel)
 * Cada guia acrescenta os filtros de tipo que fazem sentido para ela.
 */
trait ListaPadrao
{
    /** Opções de registros por página mostradas em todas as guias. */
    public static function opcoesPorPagina(): array
    {
        return [5, 10, 15, 25, 50, 100];
    }

    protected function porPagina(Request $request): int
    {
        $valor = (int) $request->query('por_pagina', 10);

        return in_array($valor, self::opcoesPorPagina(), true) ? $valor : 10;
    }

    protected function termoBusca(Request $request): string
    {
        return trim((string) $request->query('busca', ''));
    }

    /** Valor de um filtro de seleção, só se estiver entre as opções permitidas. */
    protected function filtroOpcao(Request $request, string $campo, array $permitidos, ?string $padrao = null): ?string
    {
        $valor = trim((string) $request->query($campo, ''));

        return in_array($valor, array_map('strval', $permitidos), true) ? $valor : $padrao;
    }

    /** Período [de, ate] com datas válidas; se vierem invertidas, troca. */
    protected function periodo(Request $request): array
    {
        $de = $this->dataValida($request->query('de'));
        $ate = $this->dataValida($request->query('ate'));

        if ($de && $ate && $de > $ate) {
            [$de, $ate] = [$ate, $de];
        }

        return [$de, $ate];
    }

    protected function dataValida($valor): ?string
    {
        $valor = trim((string) $valor);
        if ($valor === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $valor)) {
            return null;
        }

        try {
            $data = Carbon::createFromFormat('Y-m-d', $valor);
        } catch (\Throwable $e) {
            return null;
        }

        return $data && $data->format('Y-m-d') === $valor ? $valor : null;
    }

    /** Texto para LIKE, com % e _ escapados. */
    protected function like(string $termo): string
    {
        return '%' . addcslashes($termo, '\\%_') . '%';
    }

    /** Só os dígitos do termo (para achar CPF/CNPJ/telefone digitados sem pontuação). */
    protected function digitos(string $termo): string
    {
        return preg_replace('/\D/', '', $termo);
    }

    /** Expressão SQL que tira pontuação comum de documentos e telefones. */
    protected function semPontuacaoSql(string $coluna): string
    {
        return "REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE({$coluna}, '.', ''), '-', ''), '/', ''), '(', ''), ')', ''), ' ', '')";
    }

    /** Filtro de período numa coluna de data (inclui os dois dias). */
    protected function aplicarPeriodo($query, string $coluna, ?string $de, ?string $ate)
    {
        if ($de) {
            $query->whereDate($coluna, '>=', $de);
        }
        if ($ate) {
            $query->whereDate($coluna, '<=', $ate);
        }

        return $query;
    }

    /** Pagina mantendo busca e filtros nos links das páginas. */
    protected function paginar($query, Request $request)
    {
        return $query->paginate($this->porPagina($request))->withQueryString();
    }
}
