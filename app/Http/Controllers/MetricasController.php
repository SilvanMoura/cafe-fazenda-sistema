<?php

namespace App\Http\Controllers;

use App\Services\MetricasOficina;
use Carbon\Carbon;
use Illuminate\Http\Request;

/**
 * Aba "Métricas": indicadores da oficina e das máquinas da loja.
 * Só lê dados; não altera o banco.
 */
class MetricasController extends Controller
{
    public const PERIODOS = [
        'mes' => 'Este mês',
        'mes_passado' => 'Mês passado',
        'trimestre' => 'Últimos 3 meses',
        'ano' => 'Este ano',
        'personalizado' => 'Datas livres',
    ];

    public const OPCOES_ATRASO = [7, 15, 30, 60];

    public function index(Request $request)
    {
        [$de, $ate, $chave] = $this->periodoMetricas($request);

        $diasAtraso = (int) $request->query('atraso', 15);
        if (!in_array($diasAtraso, self::OPCOES_ATRASO, true)) {
            $diasAtraso = 15;
        }

        return view('metricas', [
            'periodos' => self::PERIODOS,
            'opcoesAtraso' => self::OPCOES_ATRASO,
            'periodoAtual' => $chave,
            'de' => $de,
            'ate' => $ate,
            'resumo' => MetricasOficina::resumo($de, $ate, $diasAtraso),
            'mensal' => MetricasOficina::faturamentoMensal($ate, 12),
            'modelos' => MetricasOficina::topModelos($de, $ate),
            'fabricantes' => MetricasOficina::topFabricantes($de, $ate),
            'pecas' => MetricasOficina::topPecas($de, $ate),
            'status' => MetricasOficina::porStatus($de, $ate),
            'atrasadas' => MetricasOficina::listaAtrasadas($diasAtraso),
            'orcamentosPendentes' => MetricasOficina::listaOrcamentosPendentes(10),
            'loja' => MetricasOficina::maquinasLoja($de, $ate),
        ]);
    }

    /** [de, ate, chave] a partir do filtro de período (padrão: este mês). */
    protected function periodoMetricas(Request $request): array
    {
        $chave = $this->filtroOpcao($request, 'periodo', array_keys(self::PERIODOS), 'mes');
        $hoje = Carbon::today();

        if ($chave === 'personalizado') {
            [$de, $ate] = $this->periodo($request);
            if ($de || $ate) {
                $de = $de ?: Carbon::parse($ate)->startOfMonth()->format('Y-m-d');
                $ate = $ate ?: $hoje->format('Y-m-d');
                if ($de > $ate) {
                    [$de, $ate] = [$ate, $de];
                }
                return [$de, $ate, $chave];
            }
            $chave = 'mes';
        }

        switch ($chave) {
            case 'mes_passado':
                $m = $hoje->copy()->subMonthNoOverflow();
                return [$m->copy()->startOfMonth()->format('Y-m-d'), $m->copy()->endOfMonth()->format('Y-m-d'), $chave];
            case 'trimestre':
                return [$hoje->copy()->startOfMonth()->subMonths(2)->format('Y-m-d'), $hoje->format('Y-m-d'), $chave];
            case 'ano':
                return [$hoje->copy()->startOfYear()->format('Y-m-d'), $hoje->format('Y-m-d'), $chave];
            default:
                return [$hoje->copy()->startOfMonth()->format('Y-m-d'), $hoje->format('Y-m-d'), 'mes'];
        }
    }
}
