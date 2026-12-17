@extends('layouts/app')

@section('content')

<style>
    select {
        width: 70px;
    }

    @media (min-width: 1370px) {
        .ajuste-cardbox {
            margin-top: -45% !important;
            margin-left: 1%;
        }
    }

    @media (max-width: 1369px) {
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
    <div class="ajuste-cardbox">
        <div class="new122">
            <div class="widget-title">
                <span class="icon">
                    <i class="fas fa-user"></i>
                </span>
                <h5>Ordens de Serviço</h5>
            </div>
            @if (!empty($maquinaHistorico))
            <div class="cf-toolbar">
                <a href="/maquinas" class="button btn btn-inverse">
                    <span class="button__icon"><i class="bx bx-arrow-back"></i></span><span class="button__text2">Voltar</span>
                </a>
                <span class="cf-subtitulo">Histórico da máquina: <strong>{{ $maquinaHistorico->nomemodelo }}</strong> @if($maquinaHistorico->numeroserie) (nº série {{ $maquinaHistorico->numeroserie }}) @endif</span>
            </div>
            @else
            <div class="cf-toolbar">
                <a href="/os/adicionar" class="button btn btn-mini btn-success">
                    <span class="button__icon"><i class='bx bx-plus-circle'></i></span><span class="button__text2">
                        Ordem de Serviço
                    </span>
                </a>
            </div>
            @endif

            @include('partials.listaFiltros', [
                'placeholder' => empty($maquinaHistorico) ? 'Nº da OS, cliente, máquina ou nº de série' : 'Nº da OS ou cliente',
                'filtros' => [
                    ['nome' => 'tipo', 'rotulo' => 'Tipo', 'opcoes' => $operacoes->pluck('nome', 'id')->all()],
                    ['nome' => 'status', 'rotulo' => 'Status', 'opcoes' => $status->pluck('nome', 'id')->all()],
                ],
                'periodo' => [
                    'rotulo' => 'Período',
                    'campo' => ['nome' => 'data_campo', 'opcoes' => $camposData, 'padrao' => 'data_avaliacao'],
                ],
            ])

            <div class="widget-box">
                <h5></h5>
                <div class="widget-content nopadding tab-content">
                    <table id="tabela" class="table table-bordered" data-paginacao="servidor">
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>Nome</th>
                                <th>Máquina</th>
                                <th>Status</th>
                                <th>Tipo</th>
                                <th>Avaliação</th>
                                <th>Valor</th>
                                <th>Data Entrega</th>
                                <th>Garantia</th>
                            <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>


                            @if($getOS->count() > 0)
                            @foreach ($getOS as $r)
                            <tr>

                                <td>{{ $r->id }}</td>
                                <td><a href="{{ '/os/visualizar/'.$r->id }}">{{ $r->cliente_id }}</a></td>
                                <td><a href="{{ '/os/visualizar/'.$r->id }}">{{ $r->maquina_id }}</a></td>
                                <td><a href="{{ '/os/visualizar/'.$r->id }}">{{ $r->status_os_id }}</a></td>
                                <td><a href="{{ '/os/visualizar/'.$r->id }}">{{ $r->operacao_os_id }}</a></td>
                                <td><a href="{{ '/os/visualizar/'.$r->id }}">{{ $r->data_avaliacao }}</a></td>
                                <td><a href="{{ '/os/visualizar/'.$r->id }}">R$ {{ number_format((float) $r->valor_os, 2, ',', '.') }}</a></td>

                                <td><a href="{{ '/os/visualizar/'.$r->id }}">{{ $r->data_entrega }}</a></td>
                                @if( $r->garantia != null)
                                <td><a href="{{ '/os/visualizar/'.$r->id }}"> {{ $r->garantiaFinalData }}</a></td>
                                @else
                                <td><a href="{{ '/os/visualizar/'.$r->id }}">sem garantia</a></td>
                                @endif
                                <td>
                                    <a href="{{ '/os/visualizar/'. $r->id }}" class="btn-nwe" title="Ver mais detalhes"><i class="bx bx-show bx-xs"></i></a>
                                    <a href="{{ '/os/editar/'. $r->id }}" class="btn-nwe5" title="Editar"><i class="bx bx-edit bx-xs"></i></a>
                                    @if( $r->status_os_id == 'Entregue' )
                                    <a href="{{ '/os/imprimirEntrega/'. $r->id }}" target="_blank" class="btn-nwe3" title="Imprimir serviço (PDF)"><i class="bx bx-printer bx-xs"></i></a>
                                    @elseif( $r->status_os_id == 'Finalizado' )
                                    <a href="{{ '/os/entregaOs/'. $r->id }}" class="btn-nwe3" title="Registrar entrega e imprimir"><i class="bx bx-exit bx-xs"></i></a>
                                    @else
                                    <a href="{{ '/os/imprimirOs/'. $r->id }}" target="_blank" class="btn-nwe3" title="Imprimir orçamento (PDF)"><i class="bx bx-printer bx-xs"></i></a>
                                    @endif
                                    <a href="#" role="button" class="btn-nwe4 js-excluir" data-url="/os/excluir/{{ $r->id }}" data-titulo="Excluir OS" data-nome="a OS nº {{ $r->id }} ({{ $r->cliente_id }})" data-aviso="Os itens (peças e serviços) desta OS também serão apagados. Isso não pode ser desfeito." title="Excluir OS"><i class="bx bx-trash-alt bx-xs"></i></a>
                                </td>
                            </tr>
                            @endforeach
                            @else
                            <tr>
                                <td colspan="10">{{ request()->anyFilled(['busca', 'tipo', 'status', 'de', 'ate']) ? 'Nenhuma OS encontrada com esses filtros' : 'Nenhuma OS cadastrada' }}</td>
                            </tr>
                            @endif


                        </tbody>
                    </table>
                </div>
                @include('partials.listaPaginacao', ['lista' => $getOS, 'nome' => 'ordens de serviço'])
            </div>

        </div>
    </div>
</div>

@include('partials.excluir')

@endsection