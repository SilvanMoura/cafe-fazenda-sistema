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

        /* .ajuste-statisc {
            margin-left: 7vw;
        }

        .ajuste-status {
            margin-left: 14%;
            width: 84vw;
        }

        .atalhos {
            margin-left: 14%;
        } */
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
<div class="ajuste-cardbox">
    <div class="new122">
        <div class="widget-title">
            <span class="icon">
                <i class="fas fa-user"></i>
            </span>
            <h5>Clientes</h5>
        </div>
        <div class="cf-toolbar">
            <a href="clientes/adicionar" class="button btn btn-mini btn-success">
                <span class="button__icon"><i class='bx bx-plus-circle'></i></span><span class="button__text2">
                    Cliente / Fornecedor
                </span>
            </a>
        </div>

        @include('partials.listaFiltros', [
            'placeholder' => 'Nome, CPF/CNPJ, telefone, e-mail ou cidade',
            'filtros' => [
                ['nome' => 'tipo', 'rotulo' => 'Tipo', 'opcoes' => ['fisica' => 'Pessoa física (CPF)', 'juridica' => 'Pessoa jurídica (CNPJ)']],
            ],
        ])

        <div class="widget-box">
            <h5></h5>
            <div class="widget-content nopadding tab-content">
                <table id="tabela" class="table table-bordered" data-paginacao="servidor">
                    <thead>
                        <tr>
                            <th>Cod.</th>
                            <th>Nome</th>
                            <th>CPF/CNPJ</th>
                            <th>Telefone</th>
                            <th>Email</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>

                        @if($infoClients->count() > 0)
                        @foreach ($infoClients as $r)
                        <tr>
                            <td>{{ $r->id }}</td>
                            <td><a href="{{ 'clientes/visualizar/'.$r->id }}">{{ $r->nome }}</a></td>
                            @if($r->cpf != '')
                            <td>{{ $r->cpf }}</td>
                            @else
                            <td>{{ $r->cnpj }}</td>
                            @endif
                            @if($r->celular != '')
                            <td>{{ $r->celular }}</td>
                            @else
                            <td>{{ $r->telefone }}</td>
                            @endif
                            <td>{{ $r->email }}</td>
                            <td>
                                <a href="{{ 'clientes/visualizar/'. $r->id }}" class="btn-nwe" title="Ver mais detalhes"><i class="bx bx-show bx-xs"></i></a>
                                <a href="{{ 'clientes/editar/'. $r->id }}" class="btn-nwe3" title="Editar Cliente"><i class="bx bx-edit bx-xs"></i></a>
                                <a href="#" role="button" class="btn-nwe4 js-excluir" data-url="/clientes/excluir/{{ $r->id }}" data-titulo="Excluir cliente" data-nome="o cliente {{ $r->nome }}" data-aviso="Clientes com ordens de serviço não podem ser excluídos (para não perder o histórico)." title="Excluir Cliente"><i class="bx bx-trash-alt bx-xs"></i></a>
                            </td>
                        </tr>
                        @endforeach
                        @else
                        <tr>
                            <td colspan="6">{{ request()->anyFilled(['busca', 'tipo']) ? 'Nenhum cliente encontrado com esses filtros' : 'Nenhum Cliente Cadastrado' }}</td>
                        </tr>
                        @endif


                    </tbody>
                </table>
            </div>
            @include('partials.listaPaginacao', ['lista' => $infoClients, 'nome' => 'clientes'])
        </div>


    </div>
</div>

@include('partials.excluir')

@endsection
