@extends('layouts/app')

@section('content')
<div class="widget-box">
    <div class="widget-title">
        <ul class="nav nav-tabs">
            <li><a data-toggle="tab" href="#tab1">Dados do Cliente</a></li> <!-- class="active" -->
            <li><a data-toggle="tab" href="#tab2">Ordens de Serviço</a></li>
            <li><a data-toggle="tab" href="#tab3">Máquinas</a></li>
        </ul>
    </div>
    <div class="widget-content tab-content">
        <div id="tab1" class="tab-pane active">
            <div class="accordion" id="collapse-group">

                <div class="accordion-group widget-box">
                    <div class="accordion-heading">
                        <div class="widget-title">
                            <a data-parent="#collapse-group" href="#collapseGOne" data-toggle="collapse">
                                <span><i class='bx bx-user icon-cli'></i></span>
                                <h5>Dados Pessoais</h5>
                            </a>
                        </div>
                    </div>
                    <div> <!-- class="collapse in accordion-body" id="collapseGOne" -->
                        <div class="widget-content">
                            <table class="table table-bordered">
                                <tbody>
                                    <tr>
                                        <td><strong>Nome:</strong></td>
                                        <td>
                                            {{ $infoClient->nome }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>{{ $infoClient->cpf != '' ? 'CPF:' : 'CNPJ:' }}</strong></td>
                                        <td>
                                            {{ $infoClient->cpf != '' ? $infoClient->cpf : $infoClient->cnpj }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Tipo do Cliente:</strong></td>
                                        <td>
                                            {{ $infoClient->pessoa == "j" ? 'Jurídica' : 'Física' }}
                                        </td>
                                    </tr>
                                    @if($infoClient->ierg != "")
                                    <tr>
                                        <td><strong>I.E/RG:</strong></td>
                                        <td>
                                            {{ $infoClient->ierg }}
                                        </td>
                                    </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="accordion-group widget-box">
                    <div class="accordion-heading">
                        <div class="widget-title">
                            <a data-parent="#collapse-group" href="#collapseGTwo" data-toggle="collapse">
                                <span><i class='bx bx-phone icon-cli'></i></span>
                                <h5>Contatos</h5>
                            </a>
                        </div>
                    </div>
                    <div><!-- class="collapse accordion-body" id="collapseGTwo" -->
                        <div class="widget-content">
                            <table class="table table-bordered">
                                <tbody>

                                    @if( $infoClient->telefone != "" )
                                    <tr>
                                        <td><strong>Telefone:</strong></td>
                                        <td>
                                            {{ $infoClient->telefone }}
                                        </td>
                                    </tr>
                                    @endif

                                    @if( $infoClient->celular != "" )
                                    <tr>
                                        <td><strong>Celular:</strong></td>
                                        <td>
                                            {{ $infoClient->celular }}
                                        </td>
                                    </tr>
                                    @endif

                                    @if($infoClient->email != '')
                                    <tr>
                                        <td><strong>Email:</strong></td>
                                        <td>
                                            {{ $infoClient->email }}
                                        </td>
                                    </tr>
                                    @endif

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="accordion-group widget-box">
                    <div class="accordion-heading">
                        <div class="widget-title">
                            <a data-parent="#collapse-group" href="#collapseGThree" data-toggle="collapse">
                                <span><i class='bx bx-map-alt icon-cli'></i></span>
                                <h5>Endereço</h5>
                            </a>
                        </div>
                    </div>
                    <div><!-- class="collapse accordion-body" id="collapseGThree" -->
                        <div class="widget-content">
                            <table class="table table-bordered th">
                                <tbody>
                                    <tr>
                                        <td><strong>Rua:</strong></td>
                                        <td>
                                            {{ $infoClient->endereco }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Complemento:</strong></td>
                                        <td>
                                            {{ $infoClient->complemento }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Bairro:</strong></td>
                                        <td>
                                            {{ $infoClient->bairro }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Cidade:</strong></td>
                                        <td>
                                            {{ $infoClient->cidade }} -
                                            {{ $infoClient->uf }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>CEP:</strong></td>
                                        <td>
                                            {{ $infoClient->cep }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--Tab 2-->
        <div id="tab2" class="tab-pane">
            <!-- ?php if (!$results) { ?> -->
            <table class="table table-bordered ">
                <thead>
                    <tr>
                        <th>N° OS</th>
                        <th>Data Avaliação</th>
                        <th>Defeito descrito pelo cliente</th>
                        <th>Avaliação</th>
                        <th>Obs.</th> 
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                @if($osInfo->count() > 0) 
                        @foreach ($osInfo as $r) 
                            <tr>
                                <td>{{ $r->id }}</td>
                                <td>{{ $r->data_avaliacao }}</td>
                                <td>{{ $r->descricao_cliente }}</td>
                                <td>{{ $r->avaliacao }}</td>
                                <td>@if($r->obs != '') {{ $r->obs }} @endif</td>
                                
                                <td>
                                    
                                    <a href="{{ url('os/visualizar/' . $r->id) }}" class="btn tip-top" title="Ver mais detalhes">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                     <a href="{{ url('os/editar/' . $r->id) }}" class="btn btn-info tip-top" title="Editar OS">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="6">Nenhuma OS Cadastrada</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <!--Tab 3-->
        <div id="tab3" class="tab-pane">
            <!-- ?php if (!$result_vendas) { ?> -->
                <table class="table table-bordered ">
                <thead>
                    <tr>
                        <th>N° Máquina</th>
                        <th>N° Série</th>
                        <th>Nome Modelo</th>
                        <th>Nome do fabricante</th>
                        <th>Está em garantia</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                @if($osInfo->count() > 0) 
                        @foreach ($osInfo as $r) 
                            <tr>
                                <td>{{ $r->maquinaNome->id }}</td>
                                <td>{{ $r->maquinaNome->numeroserie }}</td>
                                <td>{{ $r->maquinaNome->nomemodelo }}</td>
                                <td>{{ $r->maquinaNome->fabricante_nome }}</td>
                                <td>{{ $r->temGarantia }}</td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="6">Nenhuma Máquina Encontrada</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="modal-footer">
    <a title="Icon Title" class="button btn btn-mini btn-info" href="/clientes/editar/{{ $infoClient->id }}">
    <span class="button__icon"><i class="bx bx-edit"></i></span> <span class="button__text2"> Editar</span></a>
    
    <a href="#" role="button" class="button btn btn-mini btn-danger js-excluir" data-url="/clientes/excluir/{{ $infoClient->id }}" data-titulo="Excluir cliente" data-nome="o cliente {{ $infoClient->nome }}" data-aviso="Clientes com ordens de serviço não podem ser excluídos (para não perder o histórico)." data-voltar="/clientes">
    <span class="button__icon"><i class="bx bx-trash"></i></span> <span class="button__text2">Excluir</span></a>

    <a title="Voltar" class="button btn btn-mini btn-warning" href="/clientes">
    <span class="button__icon"><i class="bx bx-undo"></i></span><span class="button__text2">Voltar</span></a>
</div>
@include('partials.excluir')

@endsection
