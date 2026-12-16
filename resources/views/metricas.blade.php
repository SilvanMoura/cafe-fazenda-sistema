@extends('layouts/app')

@section('content')
@php
    $brl = function ($v) { return 'R$ ' . number_format((float) $v, 2, ',', '.'); };
    $dataBr = function ($d) { return $d ? \Carbon\Carbon::parse($d)->format('d/m/Y') : ''; };
    $maxModelo = max(1, (int) optional($modelos->first())->qtd);
    $maxFabricante = max(1, (int) optional($fabricantes->first())->qtd);
    $maxPeca = max(1, (int) optional($pecas->first())->qtd);
    $maxStatus = max(1, (int) optional($status->first())->qtd);
@endphp

<div class="new122 mt-page">
    <div class="widget-title">
        <span class="icon"><i class="bx bx-line-chart"></i></span>
        <h5>Métricas</h5>
    </div>

    {{-- Filtro de período --}}
    <form method="GET" action="{{ url()->current() }}" class="cf-filtros mt-filtros" id="mt-filtros">
        <div class="cf-filtro">
            <label for="mt-periodo">Período</label>
            <select id="mt-periodo" name="periodo">
                @foreach ($periodos as $valor => $texto)
                <option value="{{ $valor }}" @selected($periodoAtual === $valor)>{{ $texto }}</option>
                @endforeach
            </select>
        </div>
        <div class="cf-filtro cf-filtro-periodo mt-datas" @if($periodoAtual !== 'personalizado') hidden @endif>
            <label for="mt-de">Datas</label>
            <div class="cf-periodo">
                <input type="date" id="mt-de" name="de" value="{{ $de }}" aria-label="De">
                <span>até</span>
                <input type="date" id="mt-ate" name="ate" value="{{ $ate }}" aria-label="Até">
            </div>
        </div>
        <div class="cf-filtro">
            <label for="mt-atraso">OS paradas há mais de</label>
            <select id="mt-atraso" name="atraso">
                @foreach ($opcoesAtraso as $d)
                <option value="{{ $d }}" @selected($resumo['diasAtraso'] === $d)>{{ $d }} dias</option>
                @endforeach
            </select>
        </div>
        <div class="cf-filtro cf-filtro-botoes">
            <button type="submit" class="button btn btn-success">
                <span class="button__icon"><i class="bx bx-search"></i></span><span class="button__text2">Ver</span>
            </button>
        </div>
        <div class="mt-periodo-texto">De <strong>{{ $dataBr($de) }}</strong> até <strong>{{ $dataBr($ate) }}</strong></div>
    </form>

    {{-- Números principais --}}
    <div class="widget-box">
        <h5 class="cardHeader">Ordens de serviço no período</h5>
        <div class="new-bottons mt-kpis">
            <div class="card">
                <div><i class='bx bx-money iconBx3'></i></div>
                <div>
                    <div class="cardName2">{{ $brl($resumo['faturamento']) }}</div>
                    <div class="cardName">Faturamento ({{ $resumo['entregues'] }} OS entregues)</div>
                </div>
            </div>
            <div class="card">
                <div><i class='bx bx-receipt iconBx'></i></div>
                <div>
                    <div class="cardName2">{{ $brl($resumo['ticketMedio']) }}</div>
                    <div class="cardName">Ticket médio por OS</div>
                </div>
            </div>
            <div class="card">
                <div><i class='bx bx-check-double iconBx4'></i></div>
                <div>
                    <div class="cardName2">{{ $resumo['taxaAprovacao'] === null ? '-' : $resumo['taxaAprovacao'] . '%' }}</div>
                    <div class="cardName">Viraram serviço ({{ $resumo['servicosPeriodo'] }} de {{ $resumo['abertasPeriodo'] }} abertas)</div>
                </div>
            </div>
            <div class="card">
                <div><i class='bx bx-time-five iconBx2'></i></div>
                <div>
                    <div class="cardName2">{{ $resumo['tempoMedio'] === null ? '-' : str_replace('.', ',', $resumo['tempoMedio']) . ' dias' }}</div>
                    <div class="cardName">Tempo médio da abertura à entrega</div>
                </div>
            </div>
            <a href="/os" class="card" title="Ver ordens de serviço">
                <div><i class='bx bxs-stopwatch iconBx5'></i></div>
                <div>
                    <div class="cardName2">{{ $resumo['emAberto'] }}</div>
                    <div class="cardName">Serviços em aberto (hoje)</div>
                </div>
            </a>
            <div class="card">
                <div><i class='bx bx-error iconBx6'></i></div>
                <div>
                    <div class="cardName2">{{ $resumo['atrasadas'] }}</div>
                    <div class="cardName">Abertos há mais de {{ $resumo['diasAtraso'] }} dias</div>
                </div>
            </div>
            <div class="card">
                <div><i class='bx bx-hourglass iconBx2'></i></div>
                <div>
                    <div class="cardName2">{{ $resumo['orcamentosPendentes'] }}</div>
                    <div class="cardName">Orçamentos sem aprovação (hoje){{ $resumo['orcamentoMaisAntigoDias'] !== null ? ' · mais antigo há ' . $resumo['orcamentoMaisAntigoDias'] . ' dias' : '' }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Faturamento mês a mês --}}
    <div class="widget-box">
        <h5 class="cardHeader">Faturamento por mês <small class="mt-sub">últimos 12 meses até {{ $dataBr($ate) }}</small></h5>
        <div class="widget-content">
            <div class="mt-grafico"><canvas id="mt-chart-mensal" aria-label="Faturamento por mês" role="img"></canvas></div>
            <table class="table table-bordered mt-tabela-mensal">
                <thead><tr><th>Mês</th><th>Faturamento</th><th>OS entregues</th><th>Ticket médio</th></tr></thead>
                <tbody>
                    @foreach (array_reverse($mensal) as $m)
                    <tr>
                        <td>{{ $m['rotulo'] }}</td>
                        <td>{{ $brl($m['valor']) }}</td>
                        <td>{{ $m['qtd'] }}</td>
                        <td>{{ $brl($m['ticket']) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="cf-dash-grid mt-grid">
        {{-- Modelos com mais OS --}}
        <div class="widget-box">
            <h5 class="cardHeader">Modelos com mais OS</h5>
            <div class="widget-content">
                @forelse ($modelos as $m)
                <div class="mt-barra">
                    <div class="mt-barra-rotulo"><span>{{ $m->nome ?: 'Sem nome' }} @if($m->fabricante)<small>{{ $m->fabricante }}</small>@endif</span><strong>{{ $m->qtd }}</strong></div>
                    <div class="mt-barra-trilho"><span style="width: {{ round($m->qtd / $maxModelo * 100) }}%"></span></div>
                </div>
                @empty
                <p class="mt-vazio">Nenhuma OS aberta no período.</p>
                @endforelse
            </div>
        </div>

        {{-- Fabricantes com mais OS --}}
        <div class="widget-box">
            <h5 class="cardHeader">Fabricantes com mais OS</h5>
            <div class="widget-content">
                @forelse ($fabricantes as $f)
                <div class="mt-barra">
                    <div class="mt-barra-rotulo"><span>{{ $f->nome }}</span><strong>{{ $f->qtd }}</strong></div>
                    <div class="mt-barra-trilho"><span style="width: {{ round($f->qtd / $maxFabricante * 100) }}%"></span></div>
                </div>
                @empty
                <p class="mt-vazio">Nenhuma OS aberta no período.</p>
                @endforelse
            </div>
        </div>

        {{-- Peças mais usadas --}}
        <div class="widget-box">
            <h5 class="cardHeader">Peças mais usadas <small class="mt-sub">OS entregues no período</small></h5>
            <div class="widget-content">
                @forelse ($pecas as $p)
                <div class="mt-barra">
                    <div class="mt-barra-rotulo"><span>{{ $p->nome ?: 'Produto removido' }} <small>{{ $brl($p->total) }}</small></span><strong>{{ (int) $p->qtd }} un.</strong></div>
                    <div class="mt-barra-trilho"><span style="width: {{ round($p->qtd / $maxPeca * 100) }}%"></span></div>
                </div>
                @empty
                <p class="mt-vazio">Nenhuma peça em OS entregue no período.</p>
                @endforelse
            </div>
        </div>

        {{-- OS por status --}}
        <div class="widget-box">
            <h5 class="cardHeader">OS abertas no período por status</h5>
            <div class="widget-content">
                @forelse ($status as $s)
                <div class="mt-barra">
                    <div class="mt-barra-rotulo"><span>{{ $s->nome }}</span><strong>{{ $s->qtd }}</strong></div>
                    <div class="mt-barra-trilho mt-trilho-2"><span style="width: {{ round($s->qtd / $maxStatus * 100) }}%"></span></div>
                </div>
                @empty
                <p class="mt-vazio">Nenhuma OS aberta no período.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Orçamentos sem aprovação --}}
    <div class="widget-box">
        <h5 class="cardHeader">Orçamentos sem aprovação <small class="mt-sub">os 10 há mais tempo esperando</small></h5>
        <div class="widget-content nopadding">
            <table class="table table-bordered ml-cards">
                <thead><tr><th>Nº</th><th>Cliente</th><th>Máquina</th><th>Abertura</th><th>Valor</th><th>Dias esperando</th></tr></thead>
                <tbody>
                    @forelse ($orcamentosPendentes as $os)
                    <tr>
                        <td class="ml-titulo" data-label="Nº"><a href="/os/visualizar/{{ $os->id }}">Orçamento {{ $os->id }}</a></td>
                        <td data-label="Cliente">{{ $os->cliente }}</td>
                        <td data-label="Máquina">{{ $os->maquina }}</td>
                        <td data-label="Abertura">{{ $dataBr($os->data) }}</td>
                        <td data-label="Valor">{{ $brl($os->valor) }}</td>
                        <td data-label="Dias esperando"><span class="mt-dias">{{ $os->dias }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="6">Nenhum orçamento esperando aprovação.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- OS paradas --}}
    <div class="widget-box">
        <h5 class="cardHeader">Serviços abertos há mais de {{ $resumo['diasAtraso'] }} dias <small class="mt-sub">os 10 mais antigos</small></h5>
        <div class="widget-content nopadding">
            <table class="table table-bordered ml-cards">
                <thead><tr><th>Nº</th><th>Cliente</th><th>Máquina</th><th>Abertura</th><th>Dias</th></tr></thead>
                <tbody>
                    @forelse ($atrasadas as $os)
                    <tr>
                        <td class="ml-titulo" data-label="Nº"><a href="/os/visualizar/{{ $os->id }}">OS {{ $os->id }}</a></td>
                        <td data-label="Cliente">{{ $os->cliente }}</td>
                        <td data-label="Máquina">{{ $os->maquina }}</td>
                        <td data-label="Abertura">{{ $dataBr($os->data) }}</td>
                        <td data-label="Dias"><span class="mt-dias">{{ $os->dias }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="5">Nenhum serviço parado há mais de {{ $resumo['diasAtraso'] }} dias.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Máquinas da loja --}}
    <div class="widget-box">
        <h5 class="cardHeader">Máquinas da loja</h5>
        @if ($loja === null)
        <div class="widget-content"><p class="mt-vazio">A aba Máquinas da loja ainda não foi instalada neste banco.</p></div>
        @else
        <div class="new-bottons mt-kpis">
            <a href="/maquinas-loja?situacao=loja" class="card">
                <div><i class='bx bx-store-alt iconBx3'></i></div>
                <div><div class="cardName2">{{ $loja['naLoja'] }}</div><div class="cardName">Na loja (de {{ $loja['total'] }})</div></div>
            </a>
            <a href="/maquinas-loja?situacao=rua" class="card">
                <div><i class='bx bx-car iconBx2'></i></div>
                <div><div class="cardName2">{{ $loja['naRua'] }}</div><div class="cardName">Na rua agora</div></div>
            </a>
            <div class="card">
                <div><i class='bx bx-key iconBx'></i></div>
                <div><div class="cardName2">{{ $loja['locacao'] }}</div><div class="cardName">Em locação</div></div>
            </div>
            <div class="card">
                <div><i class='bx bx-party iconBx4'></i></div>
                <div><div class="cardName2">{{ $loja['evento'] }}</div><div class="cardName">Em evento</div></div>
            </div>
            <div class="card">
                <div><i class='bx bx-transfer iconBx5'></i></div>
                <div><div class="cardName2">{{ $loja['emprestimo'] }}</div><div class="cardName">Emprestadas</div></div>
            </div>
        </div>

        <div class="cf-dash-grid mt-grid mt-loja-grid">
            <div>
                <h6 class="mt-subtitulo">Movimentação no período</h6>
                <table class="table table-bordered">
                    <thead><tr><th>Tipo</th><th>Registros</th><th>Valor</th></tr></thead>
                    <tbody>
                        @foreach ($loja['periodo'] as $p)
                        <tr><td>{{ $p['nome'] }}</td><td>{{ $p['qtd'] }}</td><td>{{ $p['valor'] ? $brl($p['valor']) : '-' }}</td></tr>
                        @endforeach
                        <tr><td>Retornos à loja</td><td>{{ $loja['retornos'] }}</td><td>-</td></tr>
                    </tbody>
                </table>
            </div>
            <div>
                <h6 class="mt-subtitulo">Há mais tempo fora da loja</h6>
                <table class="table table-bordered ml-cards">
                    <thead><tr><th>Máquina</th><th>Saída</th><th>Onde</th><th>Dias</th></tr></thead>
                    <tbody>
                        @forelse ($loja['maisTempoFora'] as $r)
                        <tr>
                            <td class="ml-titulo" data-label="Máquina"><a href="/maquinas-loja/historico/{{ $r->id }}">{{ $r->nome }}</a> <small class="mt-sub">{{ $r->numero_serie }}</small></td>
                            <td data-label="Saída">{{ $r->tipoNome }} em {{ $dataBr($r->data_inicio) }}</td>
                            <td data-label="Onde">{{ implode(' - ', array_filter([$r->cliente, $r->local])) }}</td>
                            <td data-label="Dias"><span class="mt-dias">{{ $r->dias }}</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="4">Todas as máquinas estão na loja.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </div>

    <p class="mt-nota">
        Como os números são calculados: o valor de cada OS é a soma de quantidade x valor unitário das peças, menos o desconto.
        O faturamento conta os serviços entregues no período. "Viraram serviço" compara as OS abertas no período que hoje estão
        como serviço com o total aberto (o sistema não guarda a data em que o orçamento foi aprovado).
        OS por técnico ainda não aparece porque a OS não grava quem fez o serviço.
    </p>
</div>

<script type="text/javascript">
    (function () {
        var sel = document.getElementById('mt-periodo');
        var datas = document.querySelector('.mt-datas');
        sel.addEventListener('change', function () {
            if (sel.value === 'personalizado') { datas.hidden = false; return; }
            datas.hidden = true;
            sel.form.submit();
        });
        document.getElementById('mt-atraso').addEventListener('change', function () { this.form.submit(); });

        if (typeof Chart === 'undefined') return;
        var dados = @json($mensal);
        var moeda = function (v) { return new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' }).format(v); };
        new Chart(document.getElementById('mt-chart-mensal').getContext('2d'), {
            data: {
                labels: dados.map(function (d) { return d.rotulo; }),
                datasets: [
                    { type: 'bar', label: 'Faturamento', data: dados.map(function (d) { return d.valor; }),
                      backgroundColor: 'rgba(139, 90, 43, 0.85)', borderRadius: 6, yAxisID: 'y', order: 2 },
                    { type: 'line', label: 'Ticket médio', data: dados.map(function (d) { return d.ticket; }),
                      borderColor: '#d98a2b', backgroundColor: '#d98a2b', tension: .3, pointRadius: 3, yAxisID: 'y', order: 1 }
                ]
            },
            options: {
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                scales: {
                    y: { beginAtZero: true, ticks: { callback: function (v) { return moeda(v); } }, grid: { color: '#efeae4' } },
                    x: { grid: { display: false } }
                },
                plugins: {
                    legend: { position: 'bottom', labels: { usePointStyle: true } },
                    tooltip: { callbacks: {
                        label: function (c) { return c.dataset.label + ': ' + moeda(c.parsed.y); },
                        afterBody: function (items) { return 'OS entregues: ' + dados[items[0].dataIndex].qtd; }
                    } }
                }
            }
        });
    })();
</script>
@endsection
