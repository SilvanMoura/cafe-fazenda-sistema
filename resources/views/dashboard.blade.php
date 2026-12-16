@extends('layouts/app')

@section('content')
<style>
    @media (min-width: 1368px) {
        .ajuste-cardbox {
            margin-top: -65% !important;
        }

        .ajuste-statisc {
            margin-left: 7vw;
        }

        .ajuste-status {
            margin-left: 14%;
            width: 84vw;
        }

        .atalhos {
            margin-left: 14%;
        }
    }

    @media (max-width: 1367px) {
        .ajuste-cardbox {
            margin-top: 3% !important;
        }

        .ajuste-statisc {
            margin-left: 7vw;
            width: 80vw;
        }

        .display1366 {
            margin-left: -5%;
        }

        .ajuste-status {
            margin-left: 13%;
            width: 89vw;
        }

        .atalhos {
            margin-left: 14vw;
        }
    }

    @media (max-width: 485px) {
        .ajuste-statisc {
            width: 92%;
            margin-top: 5%;
        }

    }
</style>

<div>
<div class="ajuste-cardbox ajuste-statisc" >
    <div class="row-fluid">
        <div class="Sspan12">

            <!-- New widget right -->
            <div class="new-statisc">
                <div class="widget-box-new widbox-blak mt-quadro">
                    {{-- Três linhas no mesmo quadro: estatísticas do sistema, métricas da oficina e máquinas da loja --}}
                    <div class="mt-grupo">
                    <h6 class="mt-grupo-titulo">Estatísticas do Sistema</h6>
                    <div class="new-bottons">

                        <a href="/clientes/adicionar" class="card tip-top" title="Add Clientes e Fornecedores">
                            <div><i class='bx bxs-group iconBx'></i></div>
                            <div>
                                <div class="cardName2">{{ $dashboard['clientes'] }}</div>
                                <div class="cardName">Clientes</div>
                            </div>
                        </a>

                        <a href="/produtos/adicionar" class="card tip-top" title="Adicionar Produtos">
                            <div><i class='bx bxs-package iconBx2'></i></div>
                            <div>
                                <div class="cardName2">{{ $dashboard['produto'] }}</div>
                                <div class="cardName">Produtos</div>
                            </div>
                        </a>

                        <a href="/os/adicionar" class="card tip-top" title="Adicionar serviços">
                            <div><i class='bx bxs-stopwatch iconBx3'></i></div>
                            <div>
                                <div class="cardName2">{{ $dashboard['osServicoNumber'] }}</div>
                                <div class="cardName">Serviços</div>
                            </div>
                        </a>

                        <a href="/os/adicionar" class="card tip-top" title="Adicionar serviços">
                            <div><i class='bx bx-file iconBx3'></i></div>
                            <div>
                                <div class="cardName2">{{ $dashboard['osOrcamentoNumber'] }}</div>
                                <div class="cardName">Orçamentos</div>
                            </div>
                        </a>

                        <a href="/os/adicionar" class="card tip-top" title="Adicionar OS">
                            <div><i class='bx bxs-spreadsheet iconBx4'></i></div>
                            <div>
                                <div class="cardName2">{{ $dashboard['os'] }}</div>
                                <div class="cardName">Ordens</div>
                            </div>
                        </a>

                        <a href="/maquinas-adicionar" class="card tip-top" title="Adicionar Máquina">
                            <div><i class='bx bxs-cart-alt iconBx5'></i></div>
                            <div>
                                <div class="cardName2">{{ $dashboard['maquinaNumber'] }}</div>
                                <div class="cardName">Máquinas</div>
                            </div>
                        </a>

                        <a href="/garantias" class="card tip-top" title="Adicionar garantia">
                            <div><i class='bx bxs-receipt iconBx6'></i></div>
                            <div>
                                <div class="cardName2">{{ $dashboard['garantiasNumber'] }}</div>
                                <div class="cardName">Garantias</div>
                            </div>
                        </a>
                    </div>
                    </div>

                        @php
                            $mm = $dashboard['metricasMes'] ?? null;
                            $ml = $dashboard['maquinasLoja'] ?? null;
                            $brlDash = function ($v) { return 'R$ ' . number_format((float) $v, 2, ',', '.'); };
                        @endphp
                        {{-- Métricas da oficina: mês atual (detalhes na aba Métricas) --}}
                        @if ($mm)
                    <div class="mt-grupo">
                    <h6 class="mt-grupo-titulo">Métricas da Oficina <a href="/metricas">mês atual · ver tudo</a></h6>
                    <div class="new-bottons">
                        <a href="/metricas" class="card" title="Faturamento do mês">
                            <div><i class='bx bx-money iconBx3'></i></div>
                            <div>
                                <div class="cardName2">{{ $brlDash($mm['faturamento']) }}</div>
                                <div class="cardName">Faturamento do mês</div>
                            </div>
                        </a>
                        <a href="/metricas" class="card" title="Ticket médio">
                            <div><i class='bx bx-receipt iconBx'></i></div>
                            <div>
                                <div class="cardName2">{{ $brlDash($mm['ticketMedio']) }}</div>
                                <div class="cardName">Ticket médio do mês</div>
                            </div>
                        </a>
                        <a href="/metricas" class="card" title="Tempo médio de reparo">
                            <div><i class='bx bx-time-five iconBx2'></i></div>
                            <div>
                                <div class="cardName2">{{ $mm['tempoMedio'] === null ? '-' : str_replace('.', ',', $mm['tempoMedio']) . ' d' }}</div>
                                <div class="cardName">Tempo médio de reparo</div>
                            </div>
                        </a>
                        <a href="/metricas" class="card" title="Orçamentos que viraram serviço">
                            <div><i class='bx bx-check-double iconBx4'></i></div>
                            <div>
                                <div class="cardName2">{{ $mm['taxaAprovacao'] === null ? '-' : $mm['taxaAprovacao'] . '%' }}</div>
                                <div class="cardName">Viraram serviço</div>
                            </div>
                        </a>
                        <a href="/metricas" class="card" title="Serviços abertos há mais de 15 dias">
                            <div><i class='bx bx-error iconBx6'></i></div>
                            <div>
                                <div class="cardName2">{{ $mm['atrasadas'] }}</div>
                                <div class="cardName">Abertos há +15 dias</div>
                            </div>
                        </a>
                        <a href="/metricas" class="card" title="Orçamentos esperando aprovação">
                            <div><i class='bx bx-hourglass iconBx2'></i></div>
                            <div>
                                <div class="cardName2">{{ $mm['orcamentosPendentes'] }}</div>
                                <div class="cardName">Orçamentos sem aprovação{{ $mm['orcamentoMaisAntigoDias'] !== null ? ' (mais antigo: ' . $mm['orcamentoMaisAntigoDias'] . ' d)' : '' }}</div>
                            </div>
                        </a>
                    </div>
                    </div>
                        @endif

                        {{-- Máquinas da loja --}}
                        @if ($ml)
                    <div class="mt-grupo">
                    <h6 class="mt-grupo-titulo">Máquinas da Loja <a href="/maquinas-loja">abrir</a></h6>
                    <div class="new-bottons">
                        <a href="/maquinas-loja?situacao=loja" class="card" title="Máquinas na loja">
                            <div><i class='bx bx-store-alt iconBx3'></i></div>
                            <div>
                                <div class="cardName2">{{ $ml['naLoja'] }}</div>
                                <div class="cardName">Máquinas na loja</div>
                            </div>
                        </a>
                        <a href="/maquinas-loja?situacao=rua" class="card" title="Máquinas na rua">
                            <div><i class='bx bx-car iconBx2'></i></div>
                            <div>
                                <div class="cardName2">{{ $ml['naRua'] }}</div>
                                <div class="cardName">Máquinas na rua</div>
                            </div>
                        </a>
                        <a href="/maquinas-loja?situacao=rua" class="card" title="Em locação">
                            <div><i class='bx bx-key iconBx'></i></div>
                            <div>
                                <div class="cardName2">{{ $ml['locacao'] }}</div>
                                <div class="cardName">Em locação</div>
                            </div>
                        </a>
                        <a href="/maquinas-loja?situacao=rua" class="card" title="Em evento">
                            <div><i class='bx bx-party iconBx4'></i></div>
                            <div>
                                <div class="cardName2">{{ $ml['evento'] }}</div>
                                <div class="cardName">Em evento</div>
                            </div>
                        </a>
                        <a href="/maquinas-loja?situacao=rua" class="card" title="Emprestadas">
                            <div><i class='bx bx-transfer iconBx5'></i></div>
                            <div>
                                <div class="cardName2">{{ $ml['emprestimo'] }}</div>
                                <div class="cardName">Emprestadas</div>
                            </div>
                        </a>
                    </div>
                    </div>
                        @endif

                    <div>
                        <!-- responsavel por fazer complementar a variavel "$financeiro_mes_dia->" de receita e despesa -->
                        <!-- if ($estatisticas_financeiro != null) {
                            if ($estatisticas_financeiro->total_receita != null || $estatisticas_financeiro->total_despesa != null || $estatisticas_financeiro->total_receita_pendente != null || $estatisticas_financeiro->total_despesa_pendente != null) { -->

                        <?php $diaRec = "VALOR_" . date('m') . "_REC";
                        $diaDes = "VALOR_" . date('m') . "_DES"; ?>

                        <!-- <a href="/financeiro/lancamentos" class="card tip-top" title="Adicionar receita">
                                <div><i class='bx bxs-up-arrow-circle iconBx7'></i></div>
                                <div>
                                    <div class="cardName1 cardName2">R$ 0.00</div>
                                    <div class="cardName">Receita do dia</div>
                                </div>
                            </a> -->

                        <!-- <a href="/financeiro/lancamentos" class="card tip-top" title="Adiciona despesa">
                                <div><i class='bx bxs-down-arrow-circle iconBx8'></i></div>
                                <div>
                                    <div class="cardName1 cardName2">R$ 0.01</div>
                                    <div class="cardName">Despesa do dia</div>
                                </div>
                            </a> -->

                        <!-- php  }
                        } -->
                    </div>

                </div>
            </div>
        </div>
    </div>
    <!-- Fim new widget right -->


    <!-- Start Charts -->
    <!-- <div class="new-balance">
            <div class="widget-box0">
                <div class="widget-title2">
                    <h5 class="cardHeader">Balanço Mensal do Ano</h5>
                    <form method="get" style="display:flex;margin-right:18px;justify-content:flex-end">
                        <input type="number" name="year" style="width:65px;margin-left:17px;margin-bottom:25px;margin-top:10px;padding-left: 35px" value="<?php echo intval(preg_replace('/[^0-9]/', '', date('Y'))) ?>">
                        <button type="submit" class="btn-xsx"><i class='bx bx-search iconX'></i></button>
                    </form>
                </div>
                <div class="widget-content" style="padding:10px 25px 5px 25px">
                    <div class="row-fluid" style="margin-top:-35px;">
                        <div class="span12">
                            <canvas id="myChart" style="overflow-x: scroll;margin-left: -14px"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="widget-box-statist">
                <h5 class="cardHeader">Estatísticas Financeira</h5>
                <div class="widget-content" style="padding:10px;margin:25px 0 0">
                    <canvas id="statusOS"> </canvas>
                </div>
            </div>
        </div> -->

    <script type="text/javascript">
        if (window.outerWidth > 2000) {
            Chart.defaults.font.size = 15;
        };
        if (window.outerWidth < 2000 && window.outerWidth > 1367) {
            Chart.defaults.font.size = 11;
        };
        if (window.outerWidth < 1367 && window.outerWidth > 480) {
            Chart.defaults.font.size = 9.5;
        };
        if (window.outerWidth < 480) {
            Chart.defaults.font.size = 8.5;
        };

        var ctx = document.getElementById('myChart').getContext('2d');
        var StatusOS = document.getElementById('statusOS').getContext('2d');

        var myChart = new Chart(ctx, {
            data: {
                labels: ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'],
                datasets: [{
                        label: 'Receita Líquida',
                        data: [<?php echo (0 - 0); ?>,
                            <?php echo (0 - 0); ?>,
                            <?php echo (0 - 0); ?>,
                            <?php echo (0 - 0); ?>,
                            <?php echo (0 - 0); ?>,
                            <?php echo (0 - 0); ?>,
                            <?php echo (0 - 0); ?>,
                            <?php echo (0 - 0); ?>,
                            <?php echo (0 - 0); ?>,
                            <?php echo (0 - 0); ?>,
                            <?php echo (0 - 0); ?>,
                            <?php echo (0 - 0); ?>
                        ],

                        backgroundColor: 'rgba(75, 192, 192, 0.5)',
                        borderRadius: 15,
                    },

                    {
                        label: 'Receita Bruta',
                        data: [<?php echo (1); ?>,
                            <?php echo (1); ?>,
                            <?php echo (1); ?>,
                            <?php echo (1); ?>,
                            <?php echo (1); ?>,
                            <?php echo (1); ?>,
                            <?php echo (1); ?>,
                            <?php echo (1); ?>,
                            <?php echo (1); ?>,
                            <?php echo (1); ?>,
                            <?php echo (1); ?>,
                            <?php echo (1); ?>
                        ],

                        backgroundColor: 'rgba(255, 206, 86, 0.5)',
                        borderRadius: 15,
                    },

                    {
                        label: 'Despesas',
                        data: [<?php echo (1); ?>,
                            <?php echo (1); ?>,
                            <?php echo (1); ?>,
                            <?php echo (1); ?>,
                            <?php echo (1); ?>,
                            <?php echo (1); ?>,
                            <?php echo (1); ?>,
                            <?php echo (1); ?>,
                            <?php echo (1); ?>,
                            <?php echo (1); ?>,
                            <?php echo (1); ?>,
                            <?php echo (1); ?>
                        ],

                        backgroundColor: 'rgba(255, 99, 132, 0.5)',
                        borderRadius: 15,
                    },

                    {
                        label: 'Inadimplência',
                        data: [<?php echo (2); ?>,
                            <?php echo (2); ?>,
                            <?php echo (2); ?>,
                            <?php echo (2); ?>,
                            <?php echo (2); ?>,
                            <?php echo (2); ?>,
                            <?php echo (2); ?>,
                            <?php echo (2); ?>,
                            <?php echo (2); ?>,
                            <?php echo (2); ?>,
                            <?php echo (2); ?>,
                            <?php echo (2); ?>
                        ],

                        backgroundColor: 'rgba(54, 162, 235, 0.5)',
                        borderRadius: 15,
                    }
                ]

            },
            // configuração
            type: 'bar',
            options: {
                locale: 'pt-BR',
                scales: {
                    y: {
                        ticks: {
                            callback: (value, index, values) => {
                                return new Intl.NumberFormat('pt-BR', {
                                    style: 'currency',
                                    currency: 'BRL',
                                    maximumSignificantDidits: 1
                                }).format(value);
                            }
                        }
                    },
                    x: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Meses'
                        }
                    }
                },

                plugins: {
                    tooltip: {
                        callbacks: {
                            beforeTitle: function(context) {
                                return 'Referente ao mês de';
                            }
                        }
                    },

                    legend: {
                        position: "bottom",
                        labels: {
                            usePointStyle: true,
                        }
                    }
                }
            }
        });

        var myChart = new Chart(statusOS, {
            data: {
                labels: [
                    'Receita total', 'Receita pendente',
                    'Previsto em caixa', 'Despesa total',
                    'Despesa pendente', 'Previsto a entrar'
                ],
                datasets: [{
                    label: 'Total',
                    data: [
                        <?php echo ('0.00'); ?>,
                        <?php echo ('0.00'); ?>,
                        <?php echo ('0'); ?>,
                        <?php echo ('0.00'); ?>,
                        <?php echo ('0.00'); ?>,
                        <?php echo ('0'); ?>
                    ],

                    backgroundColor: [
                        'rgba(75, 192, 192, 0.5)',
                        'rgba(54, 162, 235, 0.5)',
                        'rgba(255, 206, 86, 0.5)',
                        'rgba(255, 99, 132, 0.5)',
                        'rgba(255, 159, 64, 0.5)',
                        'rgba(153, 102, 255, 0.5)'
                    ],
                    borderWidth: 1
                }]
            },

            // configuração
            type: 'polarArea',
            options: {
                locale: 'pt-BR',
                scales: {
                    r: {
                        ticks: {
                            callback: (value, index, values) => {
                                return new Intl.NumberFormat('pt-BR', {
                                    style: 'currency',
                                    currency: 'BRL',
                                    maximumSignificantDidits: 1
                                }).format(value);
                            }
                        },
                        beginAtZero: true,
                    }
                },
                plugins: {
                    legend: {
                        position: "bottom",
                        labels: {
                            usePointStyle: true,

                        }
                    }
                }
            }
        });

        function responsiveFonts() {
            myChart.update();
        }
    </script>
    <!-- php  }
    } -->
    </div>
    </div>

    <!-- Start Staus OS -->
    <div class="span12A">
        <div class="AAA">
            <div class="widget-box0 widbox-blak">
                <div>
                    <h5 class="cardHeader">Orçamentos</h5>
                </div>
                <div class="widget-content">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Cod.</th>
                                <th>Nome</th>
                                <th>Data Avaliação</th>
                                <th>Status</th>
                            <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(isset($dashboard['osOrcamento']))
                            @foreach($dashboard['osOrcamento'] as $osOrcamento)
                            
                            <tr>
                                
                                <td>
                                    <a href="{{ '/os/visualizar/'. $osOrcamento->id }}" target="_blank" class="" title="Visualizar">
                                    {{ $osOrcamento->id }}
                                    </a>
                                </td>
                                <td class="cli1">
                                    <a href="{{ '/os/visualizar/'. $osOrcamento->id }}" target="_blank" class="" title="Visualizar">
                                    {{ $osOrcamento->cliente_id }}
                                    </a>
                                </td>
                                
                                <td>
                                    <a href="{{ '/os/visualizar/'. $osOrcamento->id }}" target="_blank" class="" title="Visualizar">
                                    {{ $osOrcamento->data }}
                                    </a>
                                </td>
                                <td>
                                    <a href="{{ '/os/visualizar/'. $osOrcamento->id }}" target="_blank" class="" title="Visualizar">
                                    {{ $osOrcamento->status_os_id }}
                                    </a>
                                </td>
                                <td>
                                    <!-- <a href="{{ '/os/visualizar/'. $osOrcamento->id }}" class="btn-nwe tip-top" title="Visualizar">
                                        <i class="bx bx-show"></i>
                                    </a> -->
                                    <a href="{{ '/os/editar/'. $osOrcamento->id }}" class="btn-nwe5" title="Editar">
                                        <i class="bx bx-edit bx-xs"></i>
                                    </a>
                                    @if( $osOrcamento->status_os_id != 'Finalizado' )
                                    <a href="{{ '/os/imprimirOs/'. $osOrcamento->id }}" class="btn-nwe3" title="Imprimir OS"><i class="bx bx-printer bx-xs"></i></a>
                                    @else
                                    <a href="{{ '/os/entregaOs/'. $osOrcamento->id }}" class="btn-nwe3" title="Imprimir OS"><i class="bx bx-exit bx-xs"></i></a>
                                    @endif
                                </td>
                            </tr>
                            
                            @endforeach
                            @else
                            <tr>
                                <td colspan="6">Nenhum orçamento encontrado.</td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="widget-box0 widbox-blak">
            <div>
                <h5 class="cardHeader">Ordens de Serviço Em Aberto</h5>
            </div>
            <div class="widget-content">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>N°</th>
                            <th>Cliente</th>
                            <th>Data Avaliação</th>
                            <th>Status</th>
                            <th>Valor</th>
                        <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(isset($dashboard['osServicos']))
                        @foreach($dashboard['osServicos'] as $osServicos)
                        <tr>
                            <td>
                                {{ $osServicos->id }}
                            </td>
                            <td class="cli1">
                                <a href="{{ '/os/visualizar/'. $osServicos->id }}" target="_blank" class="tip-top" title="Visualizar">
                                {{ $osServicos->cliente_id }}
                                </a>
                            </td>

                            <td>
                                {{ $osServicos->data_avaliacao }}
                            </td>

                            <td class="cli1">
                                {{ $osServicos->status_os_id }}
                            </td>
                            <td class="cli1">
                                R$ {{ number_format((float) $osServicos->valor_os, 2, ',', '.') }}
                            </td>
                            <td>
                                <!-- <a href="{{ '/os/visualizar/'. $osServicos->id }}" class="btn-nwe tip-top" title="Visualizar">
                                    <i class="bx bx-show"></i>
                                </a> -->
                                <a href="{{ '/os/editar/'. $osServicos->id }}" class="btn-nwe5" title="Editar">
                                    <i class="bx bx-edit bx-xs"></i>
                                </a>
                                @if( $osServicos->status_os_id != 'Finalizado' )
                                    <a href="{{ '/os/imprimirOs/'. $osServicos->id }}" class="btn-nwe3" title="Imprimir OS"><i class="bx bx-printer bx-xs"></i></a>
                                @else
                                    <a href="{{ '/os/entregaOs/'. $osServicos->id }}" class="btn-nwe3" title="Imprimir OS"><i class="bx bx-exit bx-xs"></i></a>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                        @else
                        <tr>
                            <td colspan="5">Nenhuma OS em aberto.</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>


    <!-- Modal Status OS Calendar -->
    <div id="calendarModal" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            <h3 id="myModalLabel">Status OS Detalhada</h3>
        </div>
        <div class="modal-body">
            <div class="span5" id="divFormStatusOS"></div>
            <h4><b>OS:</b> <span id="modalId" class="modal-id"></span></h4>
            <h5 id="modalCliente" class="modal-cliente"></h5>
            <div id="modalDataInicial" class="modal-DataInicial"></div>
            <div id="modalDataFinal" class="modal-DataFinal"></div>
            <div id="modalGarantia" class="modal-Garantia"></div>
            <div id="modalStatus" class="modal-Status"></div>
            <div id="modalDescription" class="modal-Description"></div>
            <div id="modalDefeito" class="modal-Defeito"></div>
            <div id="modalObservacoes" class="modal-Observacoes"></div>
            <div id="modalTotal" class="modal-Total"></div>
            <div id="modalDesconto" class="modal-Total"></div>
            <div id="modalValorFaturado" class="modal-ValorFaturado"></div>
        </div>
        <div class="modal-footer">
            <?php
            //if ($this->permission->checkPermission($this->session->userdata('permissao'), 'vOs')) {
            echo '<a id="modalIdVisualizar" href="" class="btn tip-top" title="Ver mais detalhes"><i class="fas fa-eye"></i></a>';
            //}
            //if ($this->permission->checkPermission($this->session->userdata('permissao'), 'eOs')) {
            echo '<a id="modalIdEditar" href="" class="btn btn-info tip-top" title="Editar OS"><i class="fas fa-edit"></i></a>';
            //}
            //if ($this->permission->checkPermission($this->session->userdata('permissao'), 'dOs')) {
            echo '<a id="linkExcluir" href="#modal-excluir-os" role="button" data-toggle="modal" os="" class="btn btn-danger tip-top" title="Excluir OS"><i class="fas fa-trash-alt"></i></a>  ';
            //}
            ?>
        </div>
    </div>

    <!-- Modal Excluir Os -->
    <div id="modal-excluir-os" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <form action="/os/excluir" method="post">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h5 id="myModalLabel">Excluir OS</h5>
            </div>
            <div class="modal-body">
                <input type="hidden" id="modalIdExcluir" name="id" value="" />
                <h5>Deseja realmente excluir esta OS?</h5>
            </div>
            <div class="modal-footer">
                <button class="button btn btn-warning" data-dismiss="modal" aria-hidden="true"><span class="button__icon"><i class="bx bx-x"></i></span><span class="button__text2">Cancelar</span></button>
                <button class="button btn btn-danger"><span class="button__icon"><i class='bx bx-trash'></i></span> <span class="button__text2">Excluir</span></button>
            </div>
        </form>
    </div>
    <script src="{{ asset('js/jquery.validate.js') }}"></script>
</div>
@endsection