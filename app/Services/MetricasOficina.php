<?php

namespace App\Services;

use App\Models\StoreMachine;
use App\Models\StoreMachineHistory;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Métricas da oficina calculadas só com os dados que já existem (OS, itens da OS,
 * máquinas e máquinas da loja). Não grava nada no banco.
 *
 * Regras usadas:
 *  - Valor da OS = soma(quantidade x valor unitário dos itens) - desconto.
 *  - Faturamento = OS de serviço (operacao_os_id = 2) ENTREGUES no período (data_entrega).
 *  - Ticket médio = faturamento / quantidade de OS entregues.
 *  - Tempo de reparo = dias entre a abertura (os.data) e a entrega (os.data_entrega).
 *  - OS em aberto = serviço sem data de entrega e fora dos status 6 e 9 (mesma regra do dashboard).
 *  - Orçamento sem aprovação = orçamento sem entrega e fora do status 8 (mesma regra do dashboard),
 *    contando os dias desde a abertura.
 *  - Aprovação de orçamento = OS abertas no período que hoje estão como serviço / total aberto no período.
 *    (O sistema não guarda o histórico de quando o orçamento virou serviço, por isso é uma aproximação.)
 */
class MetricasOficina
{
    public const OPERACAO_ORCAMENTO = 1;
    public const OPERACAO_SERVICO = 2;
    public const STATUS_FORA_DO_ABERTO = [6, 9];
    /** Status de orçamento que já foi encerrado (mesma regra da lista de orçamentos do dashboard). */
    public const STATUS_ORCAMENTO_ENCERRADO = [8];

    /** Valor de cada OS (itens x quantidade - desconto), indexado pelo id. */
    public static function valoresOs(array $osIds): array
    {
        $osIds = array_values(array_unique(array_filter($osIds)));
        if (!$osIds) {
            return [];
        }

        $valores = [];
        foreach (array_chunk($osIds, 500) as $lote) {
            $itens = DB::table('produto_os')
                ->select('os_id', DB::raw('SUM(COALESCE(quantidade, 1) * COALESCE(valor_unitario, 0)) as total'))
                ->whereIn('os_id', $lote)
                ->groupBy('os_id')
                ->pluck('total', 'os_id');

            $descontos = DB::table('os')->whereIn('id', $lote)->pluck('desconto', 'id');

            foreach ($lote as $id) {
                $valores[$id] = round((float) ($itens[$id] ?? 0) - (float) ($descontos[$id] ?? 0), 2);
            }
        }

        return $valores;
    }

    public static function valorOs(int $osId): float
    {
        return self::valoresOs([$osId])[$osId] ?? 0.0;
    }

    /** OS de serviço entregues entre as datas (inclusive). */
    protected static function entregues(string $de, string $ate)
    {
        return DB::table('os')
            ->where('operacao_os_id', self::OPERACAO_SERVICO)
            ->whereNotNull('data_entrega')
            ->whereDate('data_entrega', '>=', $de)
            ->whereDate('data_entrega', '<=', $ate);
    }

    /** Números principais do período. */
    public static function resumo(string $de, string $ate, int $diasAtraso = 15): array
    {
        $entregues = self::entregues($de, $ate)->select('id', 'data', 'data_entrega')->get();
        $valores = self::valoresOs($entregues->pluck('id')->all());
        $faturamento = array_sum($valores);
        $qtdEntregues = $entregues->count();

        $dias = [];
        foreach ($entregues as $os) {
            if (!$os->data || !$os->data_entrega) {
                continue;
            }
            try {
                $abertura = Carbon::parse($os->data)->startOfDay();
                $entrega = Carbon::parse($os->data_entrega)->startOfDay();
            } catch (\Throwable $e) {
                continue;
            }
            if ($entrega->gte($abertura)) {
                $dias[] = $abertura->diffInDays($entrega);
            }
        }

        // Abertas no período, por tipo
        $abertasPeriodo = DB::table('os')
            ->whereDate('data', '>=', $de)
            ->whereDate('data', '<=', $ate)
            ->select('operacao_os_id', DB::raw('COUNT(*) as qtd'))
            ->groupBy('operacao_os_id')
            ->pluck('qtd', 'operacao_os_id');
        $orcamentos = (int) ($abertasPeriodo[self::OPERACAO_ORCAMENTO] ?? 0);
        $servicos = (int) ($abertasPeriodo[self::OPERACAO_SERVICO] ?? 0);
        $totalAbertas = $orcamentos + $servicos;

        return [
            'faturamento' => round($faturamento, 2),
            'entregues' => $qtdEntregues,
            'ticketMedio' => $qtdEntregues ? round($faturamento / $qtdEntregues, 2) : 0,
            'tempoMedio' => count($dias) ? round(array_sum($dias) / count($dias), 1) : null,
            'abertasPeriodo' => $totalAbertas,
            'orcamentosPeriodo' => $orcamentos,
            'servicosPeriodo' => $servicos,
            'taxaAprovacao' => $totalAbertas ? round($servicos / $totalAbertas * 100) : null,
            'emAberto' => self::emAberto()->count(),
            'atrasadas' => self::emAberto()->whereDate('data', '<', Carbon::today()->subDays($diasAtraso)->format('Y-m-d'))->count(),
            'diasAtraso' => $diasAtraso,
            'orcamentosPendentes' => self::orcamentosPendentes()->count(),
            'orcamentoMaisAntigoDias' => self::diasDesde(self::orcamentosPendentes()->min('data')),
        ];
    }

    /** Serviços ainda não entregues (mesma regra da lista do dashboard). */
    public static function emAberto()
    {
        return DB::table('os')
            ->where('operacao_os_id', self::OPERACAO_SERVICO)
            ->whereNull('data_entrega')
            ->where(function ($q) {
                $q->whereNotIn('status_os_id', self::STATUS_FORA_DO_ABERTO)->orWhereNull('status_os_id');
            });
    }

    /** Orçamentos ainda sem aprovação (não viraram serviço, não foram entregues nem encerrados). */
    public static function orcamentosPendentes()
    {
        return DB::table('os')
            ->where('os.operacao_os_id', self::OPERACAO_ORCAMENTO)
            ->whereNull('os.data_entrega')
            ->where(function ($q) {
                $q->whereNotIn('os.status_os_id', self::STATUS_ORCAMENTO_ENCERRADO)->orWhereNull('os.status_os_id');
            });
    }

    /** Orçamentos sem aprovação, do mais antigo para o mais novo, com cliente, máquina e valor. */
    public static function listaOrcamentosPendentes(int $limite = 10)
    {
        $lista = self::orcamentosPendentes()
            ->leftJoin('cliente', 'cliente.id', '=', 'os.cliente_id')
            ->leftJoin('maquina', 'maquina.id', '=', 'os.maquina_id')
            ->orderBy('os.data')
            ->orderBy('os.id')
            ->limit($limite)
            ->get(['os.id', 'os.data', 'cliente.nome as cliente', 'maquina.nomemodelo as maquina']);
        $valores = self::valoresOs($lista->pluck('id')->all());

        return $lista->map(function ($os) use ($valores) {
            $os->dias = self::diasDesde($os->data);
            $os->valor = $valores[$os->id] ?? 0;
            return $os;
        });
    }

    protected static function diasDesde($data): ?int
    {
        if (!$data) {
            return null;
        }
        try {
            return (int) Carbon::parse($data)->startOfDay()->diffInDays(Carbon::today());
        } catch (\Throwable $e) {
            return null;
        }
    }

    /** OS em aberto mais antigas que $dias, com cliente e máquina. */
    public static function listaAtrasadas(int $dias, int $limite = 10)
    {
        return self::emAberto()
            ->leftJoin('cliente', 'cliente.id', '=', 'os.cliente_id')
            ->leftJoin('maquina', 'maquina.id', '=', 'os.maquina_id')
            ->whereDate('os.data', '<', Carbon::today()->subDays($dias)->format('Y-m-d'))
            ->orderBy('os.data')
            ->limit($limite)
            ->get(['os.id', 'os.data', 'cliente.nome as cliente', 'maquina.nomemodelo as maquina'])
            ->map(function ($os) {
                $os->dias = $os->data ? Carbon::parse($os->data)->startOfDay()->diffInDays(Carbon::today()) : null;
                return $os;
            });
    }

    /** Faturamento e quantidade de OS entregues mês a mês (últimos $meses meses até $ate). */
    public static function faturamentoMensal(string $ate, int $meses = 12): array
    {
        $fim = Carbon::parse($ate)->endOfMonth();
        $inicio = $fim->copy()->startOfMonth()->subMonths($meses - 1);

        $entregues = self::entregues($inicio->format('Y-m-d'), $fim->format('Y-m-d'))
            ->select('id', 'data_entrega')->get();
        $valores = self::valoresOs($entregues->pluck('id')->all());

        $nomes = ['', 'Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'];
        $serie = [];
        for ($m = $inicio->copy(); $m->lte($fim); $m->addMonth()) {
            $serie[$m->format('Y-m')] = [
                'rotulo' => $nomes[(int) $m->format('n')] . '/' . $m->format('y'),
                'valor' => 0.0,
                'qtd' => 0,
            ];
        }
        foreach ($entregues as $os) {
            $chave = substr((string) $os->data_entrega, 0, 7);
            if (isset($serie[$chave])) {
                $serie[$chave]['valor'] += $valores[$os->id] ?? 0;
                $serie[$chave]['qtd']++;
            }
        }
        foreach ($serie as &$s) {
            $s['valor'] = round($s['valor'], 2);
            $s['ticket'] = $s['qtd'] ? round($s['valor'] / $s['qtd'], 2) : 0;
        }

        return array_values($serie);
    }

    /** Modelos de máquina com mais OS abertas no período. */
    public static function topModelos(string $de, string $ate, int $limite = 8)
    {
        return DB::table('os')
            ->join('maquina', 'maquina.id', '=', 'os.maquina_id')
            ->leftJoin('fabricante', 'fabricante.id', '=', 'maquina.fabricante_id')
            ->whereDate('os.data', '>=', $de)
            ->whereDate('os.data', '<=', $ate)
            ->groupBy('maquina.nomemodelo', 'fabricante.nome')
            ->orderByDesc('qtd')
            ->limit($limite)
            ->get(['maquina.nomemodelo as nome', 'fabricante.nome as fabricante', DB::raw('COUNT(os.id) as qtd')]);
    }

    /** Fabricantes com mais OS abertas no período. */
    public static function topFabricantes(string $de, string $ate, int $limite = 8)
    {
        return DB::table('os')
            ->join('maquina', 'maquina.id', '=', 'os.maquina_id')
            ->join('fabricante', 'fabricante.id', '=', 'maquina.fabricante_id')
            ->whereDate('os.data', '>=', $de)
            ->whereDate('os.data', '<=', $ate)
            ->groupBy('fabricante.nome')
            ->orderByDesc('qtd')
            ->limit($limite)
            ->get(['fabricante.nome as nome', DB::raw('COUNT(os.id) as qtd')]);
    }

    /** Peças/produtos mais usados nas OS de serviço entregues no período. */
    public static function topPecas(string $de, string $ate, int $limite = 10)
    {
        return DB::table('produto_os')
            ->join('os', 'os.id', '=', 'produto_os.os_id')
            ->leftJoin('produto', 'produto.id', '=', 'produto_os.produto_id')
            ->where('os.operacao_os_id', self::OPERACAO_SERVICO)
            ->whereNotNull('os.data_entrega')
            ->whereDate('os.data_entrega', '>=', $de)
            ->whereDate('os.data_entrega', '<=', $ate)
            ->groupBy('produto_os.produto_id', 'produto.nome')
            ->orderByDesc('qtd')
            ->orderByDesc('total')
            ->limit($limite)
            ->get([
                'produto.nome as nome',
                DB::raw('SUM(COALESCE(produto_os.quantidade, 1)) as qtd'),
                DB::raw('SUM(COALESCE(produto_os.quantidade, 1) * COALESCE(produto_os.valor_unitario, 0)) as total'),
            ]);
    }

    /** OS abertas no período por status (nomes da tabela status_os). */
    public static function porStatus(string $de, string $ate)
    {
        return DB::table('os')
            ->leftJoin('status_os', 'status_os.id', '=', 'os.status_os_id')
            ->whereDate('os.data', '>=', $de)
            ->whereDate('os.data', '<=', $ate)
            ->groupBy('status_os.nome')
            ->orderByDesc('qtd')
            ->get([DB::raw("COALESCE(status_os.nome, 'Sem status') as nome"), DB::raw('COUNT(os.id) as qtd')]);
    }

    /**
     * Máquinas da loja: situação agora e movimentação no período.
     * Retorna null se as tabelas da aba ainda não existirem neste banco.
     */
    public static function maquinasLoja(?string $de = null, ?string $ate = null): ?array
    {
        if (!Schema::hasTable('maquina_loja') || !Schema::hasTable('maquina_loja_historico')) {
            return null;
        }

        $foraPorTipo = DB::table('maquina_loja_historico')
            ->whereIn('tipo', StoreMachineHistory::TIPOS_SAIDA)
            ->whereNull('data_fim')
            ->select('tipo', DB::raw('COUNT(DISTINCT maquina_loja_id) as qtd'))
            ->groupBy('tipo')
            ->pluck('qtd', 'tipo');

        $dados = [
            'total' => DB::table('maquina_loja')->count(),
            'naLoja' => DB::table('maquina_loja')->where('situacao', StoreMachine::SITUACAO_LOJA)->count(),
            'naRua' => DB::table('maquina_loja')->where('situacao', StoreMachine::SITUACAO_RUA)->count(),
            'locacao' => (int) ($foraPorTipo['locacao'] ?? 0),
            'evento' => (int) ($foraPorTipo['evento'] ?? 0),
            'emprestimo' => (int) ($foraPorTipo['emprestimo'] ?? 0),
        ];

        if ($de && $ate) {
            $periodo = DB::table('maquina_loja_historico')
                ->whereDate('data_inicio', '>=', $de)
                ->whereDate('data_inicio', '<=', $ate)
                ->select('tipo', DB::raw('COUNT(*) as qtd'), DB::raw('SUM(COALESCE(valor, 0)) as valor'))
                ->groupBy('tipo')
                ->get()
                ->keyBy('tipo');

            $dados['periodo'] = [];
            foreach (StoreMachineHistory::TIPOS as $tipo => $nome) {
                $dados['periodo'][$tipo] = [
                    'nome' => $nome,
                    'qtd' => (int) optional($periodo->get($tipo))->qtd,
                    'valor' => round((float) optional($periodo->get($tipo))->valor, 2),
                ];
            }
            $dados['retornos'] = DB::table('maquina_loja_historico')
                ->whereNotNull('data_fim')
                ->whereDate('data_fim', '>=', $de)
                ->whereDate('data_fim', '<=', $ate)
                ->count();

            // Saídas em aberto há mais tempo
            $dados['maisTempoFora'] = DB::table('maquina_loja_historico as h')
                ->join('maquina_loja as m', 'm.id', '=', 'h.maquina_loja_id')
                ->whereIn('h.tipo', StoreMachineHistory::TIPOS_SAIDA)
                ->whereNull('h.data_fim')
                ->orderBy('h.data_inicio')
                ->limit(5)
                ->get(['m.id', 'm.nome', 'm.numero_serie', 'h.tipo', 'h.data_inicio', 'h.cliente', 'h.local'])
                ->map(function ($r) {
                    $r->dias = Carbon::parse($r->data_inicio)->startOfDay()->diffInDays(Carbon::today());
                    $r->tipoNome = StoreMachineHistory::TIPOS[$r->tipo] ?? $r->tipo;
                    return $r;
                });
        }

        return $dados;
    }
}
