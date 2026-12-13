@extends('layouts/app')

@section('content')

<script src="{{ asset('js/jquery.mask.min.js') }}"></script>
<script src="{{ asset('js/sweetalert2.all.min.js') }}"></script>
<script src="{{ asset('js/funcoes.js') }}"></script>
<style>
    .custom-panel {
        margin: auto;
        border: 1px solid red;
        padding: 10px;
        width: 84vw;
        margin-bottom: 10px;
    }

    /* Hiding the checkbox, but allowing it to be focused */
    .badgebox {
        opacity: 0;
    }

    .badgebox+.badge {
        /* Move the check mark away when unchecked */
        text-indent: -999999px;
        /* Makes the badge's width stay the same checked and unchecked */
        width: 27px;
    }

    .badgebox:focus+.badge {
        /* Set something to make the badge looks focused */
        /* This really depends on the application, in my case it was: */
        /* Adding a light border */
        box-shadow: inset 0px 0px 5px;
        /* Taking the difference out of the padding */
    }

    .badgebox:checked+.badge {
        /* Move the check mark back when checked */
        text-indent: 0;
    }

    .control-group.error .help-inline {
        display: flex;
    }

    .form-horizontal .control-group {
        border-bottom: 1px solid #ffffff;
    }

    .form-horizontal .controls {
        margin-left: 20px;
        padding-bottom: 8px 0;
    }

    .form-horizontal .control-label {
        text-align: left;
        padding-top: 15px;
    }

    .nopadding {
        padding: 0 20px !important;
        margin-right: 20px;
    }

    .widget-title h5 {
        padding-bottom: 30px;
        text-align-last: left;
        font-size: 2em;
        font-weight: 500;
    }

    @media (max-width: 480px) {
        form {
            display: contents !important;
        }

        .form-horizontal .control-label {
            margin-bottom: -6px;
        }

        .btn-xs {
            position: initial !important;
        }

        #elementOrcamento {
            display: flex;
        }

        #elementServico {
            display: none;
        }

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
<div class="ajuste-cardbox">
    <div class="row-fluid">
        <div class="span12">
            <div class="widget-box">
                <div class="widget-title">
                    <span class="icon">
                        <i class="fas fa-user"></i>
                    </span>
                    <h5>Editar OS/Orçamento</h5>
                </div>

                <div class="alert alert-danger hide" id="error-message"></div>

                <div class="container mt-5">
                    <form id="formOs">
                        @csrf
                        <!-- Primeira Linha -->
                        <div class="form-row">
                            <input type="hidden" id="os" name="os" value="{{ $os->id }}" />
                            <div class="form-group col-md-4">
                                <label for="operacao">Operação:</label>
                                <select type="text" class="form-control" id="operacao" name="operacao">
                                    <option value="1" id="orcamento" @if($os->operacao_os_id != 2) selected @endif>Orçamento</option>
                                    <option value="2" id="servico" @if($os->operacao_os_id == 2) selected @endif>Serviço</option>
                                </select>
                            </div>

                            <div class="form-group col-md-4">
                                <label for="dataAvaliacao">Data de avaliação:</label>
                                <input type="text" class="form-control" id="dataAvaliacao" name="dataAvaliacao" placeholder="Data de avaliação" value="{{ $dataAvaliacao }}">
                            </div>

                            <div class="form-group col-md-4" id="elementOrcamento">
                                <label for="status_os_orcamento">Status Os:</label>
                                <select type="text" class="form-control" id="status_os_orcamento" name="status_os_orcamento">
                                    @foreach($statusOs as $s)
                                    @if($s->operacao_os_id == 1)
                                    <option value="{{ $s->id }}" @if($s->id == $os->status_os_id) selected @endif>{{ $s->nome }}</option>
                                    @endif
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group col-md-4" id="elementServico" style="display: none;">
                                <label for="status_os_servico">Status Os:</label>
                                <select type="text" class="form-control" id="status_os_servico" name="status_os_servico">
                                    @foreach($statusOs as $s)
                                    @if($s->operacao_os_id == 2)
                                    <option value="{{ $s->id }}" @if($s->id == $os->status_os_id) selected @endif>{{ $s->nome }}</option>
                                    @endif
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group col-md-4" style="display: none; flex-direction: row; align-items: center;">
                                <label for="data">Data:</label>
                                <input type="text" class="form-control" id="data" name="data" placeholder="Data" value="{{ $data }}">
                            </div>
                            <div class="form-group col-md-4" style="display: none; flex-direction: row; align-items: center;">
                                <label for="hora">Hora:</label>
                                <input type="text" class="form-control" id="hora" name="hora" placeholder="Hora" value="{{ $hora }}">
                            </div>
                        </div>

                        <!-- Segunda Linha -->
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="maquina">Máquina:</label>
                                <div class="controls">
                                    <select id="maquina" name="maquina" class="form-control">
                                        <option>Selecione</option>
                                        @foreach($machines as $f)
                                        <option @if ($f->id == $machineById->id) selected @endif value="{{ $f->id }}">{{ $f->nomemodelo }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="cliente">Cliente:</label>
                                <div class="controls">
                                    <select id="cliente" name="cliente" class="form-control">
                                        <option>Selecione</option>
                                        @foreach($clients as $f)
                                        <option @if ($f->nome == $clientById->nome) selected @endif value="{{ $f->id }}">{{ $f->nome }}</option>
                                        @endforeach
                                    </select>

                                </div>
                            </div>
                        </div>

                        <!-- Terceira Linha -->
                        <div class="form-row">
                            <div class="form-group col-md-8">
                                <label for="endereco">Endereço:</label>
                                <input type="text" class="form-control" readonly id="endereco" name="endereco" placeholder="Endereço" value="{{$clientById->endereco}}">
                            </div>
                            <div class="form-group col-md-4">
                                <label for="complemento">Complemento:</label>
                                <input type="text" class="form-control" id="complemento" name="complemento" readonly placeholder="Complemento" value="{{$clientById->complemento}}">
                            </div>
                        </div>

                        <!-- Quarta Linha -->
                        <div class="form-row">
                            <div class="form-group col-md-4">
                                <label for="bairro">Bairro:</label>
                                <input type="text" class="form-control" readonly id="bairro" name="bairro" placeholder="Bairro" value="{{$clientById->bairro}}">
                            </div>
                            <div class="form-group col-md-4">
                                <label for="cpfcnpj">CPF/CNPJ:</label>
                                <input type="text" class="form-control" readonly id="cpfcnpj" name="cpfcnpj" placeholder="CPF/CNPJ" value="{{ $clientById->cpf ? $clientById->cpf : $clientById->cnpj }}">
                            </div>
                            <div class="form-group col-md-4">
                                <label for="telefone">Telefone:</label>
                                <input type="text" class="form-control" readonly id="telefone" name="telefone" placeholder="Telefone" value="{{$clientById->telefone}}">
                            </div>
                        </div>

                        <!-- Quinta Linha -->
                        <div class="form-row" style="display: none; justify-content: space-between;">
                            <div class="form-group col-md-6">
                                <label for="bebidas">Nº de Bebidas Extraídas:</label>
                                <input type="text" class="form-control" id="bebidas" name="bebidas" placeholder="Nº de Bebidas Extraídas" value="{{ $os->bebidas_extraidas }}">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="checklist">Checklist:</label>
                                <input type="text" class="form-control" id="checklist" name="checklist" readonly placeholder="Checklist" value="{{ $os->checklist }}">
                            </div>
                        </div>

                        <div id="panel-radio" class="container mt-4 custom-panel">

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="cabo" class="control-label col-md-7">Cabo de alimentação:</label>
                                        <div class="form-check form-check-inline">
                                            <input @if($os->cabo == 's') checked @endif type="radio" id="cabo-sim" name="cabo" value="s" class="form-check-input">
                                            <label class="form-check-label" for="cabo-sim">Sim</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input @if($os->cabo == 'n') checked @endif type="radio" id="cabo-nao" name="cabo" value="n" class="form-check-input">
                                            <label class="form-check-label" for="cabo-nao">Não</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="bomba" class="control-label col-md-7">Bomba submersa:</label>
                                        <div class="form-check form-check-inline">
                                            <input @if($os->bomba == 's') checked @endif type="radio" id="bomba-sim" name="bomba" value="s" class="form-check-input">
                                            <label class="form-check-label" for="bomba-sim">Sim</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input @if($os->bomba == 'n') checked @endif type="radio" id="bomba-nao" name="bomba" value="n" class="form-check-input">
                                            <label class="form-check-label" for="bomba-nao">Não</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="chave" class="control-label col-md-7">Chave Máquina:</label>
                                        <div class="form-check form-check-inline">
                                            <input @if($os->chave == 's') checked @endif type="radio" id="chave-sim" name="chave" value="s" class="form-check-input">
                                            <label class="form-check-label" for="chave-sim">Sim</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input @if($os->chave == 'n') checked @endif type="radio" id="chave-nao" name="chave" value="n" class="form-check-input">
                                            <label class="form-check-label" for="chave-nao">Não</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div id="panel-radio" class="container mt-4 custom-panel">

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="locada" class="control-label col-md-7">Locada:</label>
                                        <div class="form-check form-check-inline">
                                            <input @if($os->locada == 's') checked @endif type="radio" id="locada-sim" name="locada" value="s" class="form-check-input">
                                            <label class="form-check-label" for="locada-sim">Sim</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input @if($os->locada == 'n') checked @endif type="radio" id="locada-nao" name="locada" value="n" class="form-check-input">
                                            <label class="form-check-label" for="locada-nao">Não</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="adaptador" class="control-label col-md-7">Adaptador:</label>
                                        <div class="form-check form-check-inline">
                                            <input @if($os->adaptador == 's') checked @endif type="radio" id="adaptador-sim" name="adaptador" value="s" class="form-check-input">
                                            <label class="form-check-label" for="adaptador-sim">Sim</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input @if($os->adaptador == 'n') checked @endif type="radio" id="adaptador-nao" name="adaptador" value="n" class="form-check-input">
                                            <label class="form-check-label" for="adaptador-nao">Não</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="mangueira" class="control-label col-md-7">Mangueira:</label>
                                        <div class="form-check form-check-inline">
                                            <input @if($os->mangueira == 's') checked @endif type="radio" id="mangueira-sim" name="mangueira" value="s" class="form-check-input">
                                            <label class="form-check-label" for="mangueira-sim">Sim</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input @if($os->mangueira == 'n') checked @endif type="radio" id="mangueira-nao" name="mangueira" value="n" class="form-check-input">
                                            <label class="form-check-label" for="mangueira-nao">Não</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div id="panel-radio" class="container mt-4 custom-panel">

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="validador" class="control-label col-md-7">Validador:</label>
                                        <div class="form-check form-check-inline">
                                            <input @if($os->validador == 's') checked @endif type="radio" id="validador-sim" name="validador" value="s" class="form-check-input">
                                            <label class="form-check-label" for="validador-sim">Sim</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input @if($os->validador == 'n') checked @endif type="radio" id="validador-nao" name="validador" value="n" class="form-check-input">
                                            <label class="form-check-label" for="validador-nao">Não</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="cofre" class="control-label col-md-7">Cofre:</label>
                                        <div class="form-check form-check-inline">
                                            <input @if($os->cofre == 's') checked @endif type="radio" id="cofre-sim" name="cofre" value="s" class="form-check-input">
                                            <label class="form-check-label" for="cofre-sim">Sim</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input @if($os->cofre == 'n') checked @endif type="radio" id="cofre-nao" name="cofre" value="n" class="form-check-input">
                                            <label class="form-check-label" for="cofre-nao">Não</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="chaveCofre" class="control-label col-md-7">Chave do Cofre:</label>
                                        <div class="form-check form-check-inline">
                                            <input @if($os->chaveCofre == 's') checked @endif type="radio" id="chaveCofre-sim" name="chaveCofre" value="s" class="form-check-input">
                                            <label class="form-check-label" for="chaveCofre-sim">Sim</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input @if($os->cofre_chave == 'n') checked @endif type="radio" id="chaveCofre-nao" name="chaveCofre" value="n" class="form-check-input">
                                            <label class="form-check-label" for="chaveCofre-nao">Não</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="panel-body panel panel-default">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="evs" class="control-label col-md-7">Ev's:</label>
                                                <div class="form-check form-check-inline">
                                                    <input @if($os->evs == 's') checked @endif type="radio" id="evs-sim" name="evs" value="s" class="form-check-input">
                                                    <label class="form-check-label" for="evs-sim">Sim</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input @if($os->evs == 'n') checked @endif type="radio" id="evs-nao" name="evs" value="n" class="form-check-input">
                                                    <label class="form-check-label" for="evs-nao">Não</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="evs-container" class="radio-inline hide fade">
                                            <input type="number" class="form-control" id="evs_qtd" name="evs_qtd" min="1" placeholder="Quant." value="{{ $os->evs_qtd }}">
                                            <br>
                                            <input type="text" class="form-control" id="evs_obs" name="evs_obs" placeholder="Obs" value="{{ $os->evs_obs }}">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <div>

                                            <div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="reservatorioAgua" class="control-label col-md-7">Reservatório D'água:</label>
                                                        <div class="form-check form-check-inline">
                                                            <input @if($os->reservatorio == 's') checked @endif type="radio" id="reservatorioAgua-sim" name="reservatorioAgua" value="s" class="form-check-input">
                                                            <label class="form-check-label" for="reservatorioAgua-sim">Sim</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input @if($os->reservatorio == 'n') checked @endif type="radio" id="reservatorioAgua-nao" name="reservatorioAgua" value="n" class="form-check-input">
                                                            <label class="form-check-label" for="reservatorioAgua-nao">Não</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div id="reservatorioAgua-container" class="radio-inline hide fade">
                                                    <input type="text" class="form-control" id="reservatorioAgua_obs" name="reservatorioAgua_obs" placeholder="Obs" value="{{ $os->reservatorio_obs }}">
                                                </div>
                                            </div>



                                            <div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="tampaReservatorioAgua" class="control-label col-md-7">Tampa do reservatório D'água:</label>
                                                        <div class="form-check form-check-inline">
                                                            <input @if($os->tampa == 's') checked @endif type="radio" id="tampaReservatorioAgua-sim" name="tampaReservatorioAgua" value="s" class="form-check-input">
                                                            <label class="form-check-label" for="tampaReservatorioAgua-sim">Sim</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input @if($os->tampa == 'n') checked @endif type="radio" id="tampaReservatorioAgua-nao" name="tampaReservatorioAgua" value="n" class="form-check-input">
                                                            <label class="form-check-label" for="tampaReservatorioAgua-nao">Não</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>

                                    </div>


                                    <div class="form-group">
                                        <div>

                                            <div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="compartimentos" class="control-label col-md-7">Compartimentos:</label>
                                                        <div class="form-check form-check-inline">
                                                            <input @if($os->compartimento == 's') checked @endif type="radio" id="compartimentos-sim" name="compartimentos" value="s" class="form-check-input">
                                                            <label class="form-check-label" for="compartimentos-sim">Sim</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input @if($os->compartimento == 'n') checked @endif type="radio" id="compartimentos-nao" name="compartimentos" value="n" class="form-check-input">
                                                            <label class="form-check-label" for="compartimentos-nao">Não</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div id="compartimentos-container" class="radio-inline hide fade">
                                                    <input type="number" class="form-control" id="compartimentos_qtd" name="compartimentos_qtd" placeholder="Quant." value="{{ $os->tampa_compartimento_qtd }}">
                                                </div>
                                            </div>

                                            <div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="tampaCompartimentos" class="control-label col-md-7">Tampa dos compartimentos:</label>
                                                        <div class="form-check form-check-inline">
                                                            <input @if($os->tampa_compartimento == 's') checked @endif type="radio" id="tampaCompartimentos-sim" name="tampaCompartimentos" value="s" class="form-check-input">
                                                            <label class="form-check-label" for="tampaCompartimentos-sim">Sim</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input @if($os->tampa_compartimento == 'n') checked @endif type="radio" id="tampaCompartimentos-nao" name="tampaCompartimentos" value="n" class="form-check-input">
                                                            <label class="form-check-label" for="tampaCompartimentos-nao">Não</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div id="tampaCompartimentos-container" class="radio-inline hide fade">
                                                    <input type="number" class="form-control" id="tampaCompartimentos_qtd" name="tampaCompartimentos_qtd" min="1" placeholder="Quant." value="{{ $os->tampa_compartimento_qtd }}">
                                                    <br>
                                                    <input type="text" class="form-control" id="tampaCompartimentos_obs" name="tampaCompartimentos_obs" placeholder="Obs" value="{{ $os->tampa_compartimento_obs }}">
                                                </div>
                                            </div>

                                        </div>

                                    </div>

                                    <div class="form-group">
                                        <div>

                                            <div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="bandeja" class="control-label col-md-7">Bandeja:</label>
                                                        <div class="form-check form-check-inline">
                                                            <input @if($os->bandeja == 's') checked @endif type="radio" id="bandeja-sim" name="bandeja" value="s" class="form-check-input">
                                                            <label class="form-check-label" for="bandeja-sim">Sim</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input @if($os->bandeja == 'n') checked @endif type="radio" id="bandeja-nao" name="bandeja" value="n" class="form-check-input">
                                                            <label class="form-check-label" for="bandeja-nao">Não</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="produtos" class="control-label col-md-7">Produtos:</label>
                                                        <div class="form-check form-check-inline">
                                                            <input @if($os->produtos == 's') checked @endif type="radio" id="produtos-sim" name="produtos" value="s" class="form-check-input">
                                                            <label class="form-check-label" for="produtos-sim">Sim</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input @if($os->produtos == 'n') checked @endif type="radio" id="produtos-nao" name="produtos" value="n" class="form-check-input">
                                                            <label class="form-check-label" for="produtos-nao">Não</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div id="produtos-container" class="radio-inline fade hide">
                                                <input type="text" class="form-control" id="produtos_quais" name="produtos_quais" placeholder="Quais" value="{{ $os->produtos_quais }}">
                                            </div>

                                        </div>

                                    </div>

                                </div>

                                <div class="form-group">
                                    <label for="obs" class="control-label col-md-2">Observações:</label>
                                    <div class="col-md-10">
                                        <textarea name="obs" id="obs" class="form-control" rows="8">{{ $os->obs }}</textarea>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="descricao_cliente" class="control-label col-md-2">Defeito descrito pelo cliente:</label>
                                    <div class="col-md-10">
                                        <textarea name="descricao_cliente" id="descricao_cliente" class="form-control" rows="8">{{ $os->descricao_cliente }}</textarea>
                                    </div>
                                </div>



                            </div>
                        </div>

                        <div>
                            <table id="tabela" class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Produto/Serviço</th>
                                        <th>Rep.</th>
                                        <th>Quantidade</th>
                                        <th>Val. Unit.</th>
                                        <th>Total</th>
                                    <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($productsByIdOs->count() >= 1)
                                    @foreach($productsByIdOs as $index => $product)
                                    <tr id="linha_{{$index+1}}">
                                        <!-- Conteúdo da primeira linha -->
                                        <!-- <input type="hidden" id="productOS_{{$index+1}}" name="productOS_{{$index+1}}" value="{{ $product->id }}" /> -->
                                        <td id="produto_{{$index+1}}">
                                            <select id="select_{{$index+1}}" name="select_{{$index+1}}" onchange="getServiceById(this)" class="form-control produto">
                                                <option>Selecione</option>
                                                @foreach($productsOs as $f)
                                                <option value="{{ $f->id }}" @if($f->id == $product->produto_id) selected="true" @endif >{{ $f->nome }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td id="rep_{{$index+1}}" name="rep_{{$index+1}}" value="{{ $product->representacao_id }}">{{ $product->representacao_nome }}</td>
                                        <td>
                                            <input type="number" class="form-control" id="qtd_{{$index+1}}" name="qtd_{{$index+1}}" min="1" onchange="changeTotalById(this)" placeholder="Quant." value="{{ $product->quantidade }}">
                                        </td>
                                        <td>
                                            <input type="number" class="form-control" id="valUnit_{{$index+1}}" name="valUnit_{{$index+1}}" min="1" onchange="changeTotalById(this)" placeholder="Val. Unit." value="{{ $product->valor_unitario }}">
                                        </td>
                                        <td id="total_{{$index+1}}" name="total_{{$index+1}}" class="tdLast">R$ {{ $product->quantidade * $product->valor_unitario }}</td>
                                        <td id="delete_{{$index+1}}"><a href="#modal-excluir" role="button" data-toggle="modal" cliente="" class="btn-nwe4" title="Excluir Cliente"><i class="bx bx-trash-alt bx-xs"></i></a></td>
                                    </tr>
                                    @endforeach
                                    @else
                                    <tr id="linha_1">
                                        <td id="produto_1">
                                            <select id="select_1" name="select_1" onchange="getServiceById(this)" class="form-control produto">
                                                <option>Selecione</option>
                                                @foreach($productsOs as $f)
                                                <option value="{{ $f->id }}">{{ $f->nome }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td id="rep_1" name="rep_1" value=""></td>
                                        <td>
                                            <input type="number" class="form-control" id="qtd_1" name="qtd_1" min="1" onchange="changeTotalById(this)" placeholder="Quant." value="">
                                        </td>
                                        <td>
                                            <input type="number" class="form-control" id="valUnit_1" name="valUnit_1" min="1" onchange="changeTotalById(this)" placeholder="Val. Unit." value="">
                                        </td>
                                        <td id="total_1" name="total_1" class="tdLast"></td>
                                        <td id="delete_1"><a href="#modal-excluir" role="button" data-toggle="modal" cliente="" class="btn-nwe4" title="Excluir Cliente"><i class="bx bx-trash-alt bx-xs"></i></a></td>
                                    </tr>
                                    @endif

                                </tbody>

                            </table>
                            <div>
                                <button id="btnAdd" type="submit" class="button btn btn-mini btn-success">
                                    <span class="button__icon">
                                        <i class='bx bx-plus'></i>
                                    </span>
                                    <span class="button__text2">
                                        Adicionar Novo Produto/Serviço
                                    </span>
                                </button>
                            </div>
                            <div id="totalServico">
                                <p>Total do Serviço: <span id="totalServicoValor">R$ 0,00</span></p>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="avaliacao" class="control-label col-md-2">Avaliação Técnica:</label>
                            <div class="col-md-6">
                                <textarea name="avaliacao" id="avaliacao" class="form-control" rows="5">{{ $os->avaliacao }}</textarea>
                            </div>
                        </div>

                        <div class="form-actions">
                            <div class="span12">
                                <div class="span6 offset3">
                                    <!-- <button id="btnCreate" type="submit" class="button btn btn-mini btn-success"><span class="button__icon"><i class='bx bx-save'></i></span> <span class="button__text2">Salvar</span></a></button> -->
                                    <button id="btnUpdate" type="submit" class="button btn btn-primary">
                                        <span class="button__icon"><i class="bx bx-sync"></i></span><span id='btnUpdateText' class="button__text2">Atualizar</span></button>
                                    <a title="Voltar" class="button btn btn-warning" href="/dashboard"><span class="button__icon"><i class="bx bx-undo"></i></span> <span class="button__text2">Voltar</span></a>
                                </div>
                            </div>
                        </div>


                    </form>
                </div>

            </div>
        </div>

    </div>
    <script src="{{ asset('js/jquery.validate.js') }}"></script>
    <script src="{{ asset('js/sweetalert2.all.min.js') }}"></script>
    <script type="text/javascript">
        $(document).ready(function() {

            $(document).on('change', '[id^="qtd_"], [id^="valUnit_"]', function() {
                changeTotalById(this);
            });

            function changeTotalById(selectElement) {
                var linhaID = $(selectElement).closest('tr').attr('id');
                var partes = linhaID.split("_");
                var numeroDaLinha = parseInt(partes[partes.length - 1]);

                var quantidade = parseFloat($('#qtd_' + numeroDaLinha).val()) || 0;
                var valorUnitario = parseFloat($('#valUnit_' + numeroDaLinha).val()) || 0;
                var total = quantidade * valorUnitario;

                // Atualiza o valor total da linha
                $('#total_' + numeroDaLinha).text("R$ " + total.toFixed(2));

                // Atualiza o total geral sempre que um valor muda
                updateTotalServico();
            }

            function updateTotalServico() {
                var totalGeral = 0;
                $('[id^="total_"]').each(function() {
                    var valorTexto = $(this).text().replace("R$ ", "").replace(",", ".");
                    var valor = parseFloat(valorTexto) || 0;
                    totalGeral += valor;
                });

                $('#totalServicoValor').text("R$ " + totalGeral.toFixed(2));
            }

            updateTotalServico();
            var contadorLinhas = $("#tabela tbody tr").length;

            if ($('#evs-sim').prop('checked')) {
                var modal = document.getElementById("evs-container");
                modal.classList.remove("hide", "fade");
            } else {
                $("#evs_qtd").val('');
                $("#evs_obs").val('');
            }
            $('#evs-sim').on('change', function() {
                var modal = document.getElementById("evs-container");
                modal.classList.remove("hide", "fade");
            });

            if ($('#reservatorioAgua-sim').prop('checked')) {
                var modal = document.getElementById("reservatorioAgua-container");
                modal.classList.remove("hide", "fade");
            } else {
                $("#reservatorioAgua_obs").val('');
            }
            $('#reservatorioAgua-sim').on('change', function() {
                var modal = document.getElementById("reservatorioAgua-container");
                modal.classList.remove("hide", "fade");
            });

            if ($('#compartimentos-sim').prop('checked')) {
                var modal = document.getElementById("compartimentos-container");
                modal.classList.remove("hide", "fade");
            } else {
                $("#compartimentos_qtd").val('');
            }
            $('#compartimentos-sim').on('change', function() {
                var modal = document.getElementById("compartimentos-container");
                modal.classList.remove("hide", "fade");
            });

            if ($('#tampaCompartimentos-sim').prop('checked')) {
                var modal = document.getElementById("tampaCompartimentos-container");
                modal.classList.remove("hide", "fade");
            } else {
                $("#tampaCompartimentos_qtd").val('');
                $("#tampaCompartimentos_obs").val('');
            }
            $('#tampaCompartimentos-sim').on('change', function() {
                var modal = document.getElementById("tampaCompartimentos-container");
                modal.classList.remove("hide", "fade");
            });

            if ($('#produtos-sim').prop('checked')) {
                var modal = document.getElementById("produtos-container");
                modal.classList.remove("hide", "fade");
            } else {
                $("#produtos_quais").val('');
            }
            $('#produtos-sim').on('change', function() {
                var modal = document.getElementById("produtos-container");
                modal.classList.remove("hide", "fade");
            });

            function ajustarVisibilidade() {
                var operacaoSelecionada = $('#operacao').val();

                if (operacaoSelecionada == '1') {
                    // Se a opção for Orçamento, mostra elementOrcamento e esconde elementServico
                    $('#elementOrcamento').show();
                    $('#elementServico').hide();
                } else {
                    // Se a opção for Serviço, mostra elementServico e esconde elementOrcamento
                    $('#elementOrcamento').hide();
                    $('#elementServico').show();
                }
            }

            // Adiciona um listener de mudança ao <select>
            $('#operacao').on('change', function() {
                // Chama a função ao selecionar uma opção diferente
                ajustarVisibilidade();
            });

            // Chama a função inicialmente para garantir que o estado inicial seja correto
            ajustarVisibilidade();


            $('#maquina').select2({
                tags: true
            });

            $('#cliente').select2({
                tags: true
            });

            $('#operacao').select2({
                tags: true
            });

            $('#status_os_orcamento').select2({
                tags: true,
                width: '100%' // evita ficar sem largura quando inicia escondido
            });

            $('#status_os_servico').select2({
                tags: true,
                width: '100%' // evita ficar sem largura quando inicia escondido
            });

            for (var i = 1; i <= contadorLinhas; i++) {
                $('#select_' + i).select2({
                    tags: true
                });

                if ($('delete_' + i) != 'delete_1') {
                    var modal = document.getElementById("delete_1");
                    modal.classList.add("hide", "fade");
                }
            }

            $('#cliente').on('select2:select', function() {
                fazerRequisicao();
            });

            $('#cliente').on('keydown', function(event) {
                if (event.key === 'Enter') {
                    fazerRequisicao();
                }
            });

            function fazerRequisicao() {

                var id = $("#cliente").val();

                // Requisição AJAX
                $.ajax({
                    type: "POST",
                    url: "http://191.252.192.67/os/encontrar/" + id,
                    data: {
                        'id': id
                    },
                    dataType: 'json',
                    success: function(data) {
                        if (data.message === "Cliente encontrado com sucesso") {
                            $('#endereco').val(data.cliente[0].endereco);
                            $('#complemento').val(data.cliente[0].complemento);
                            $('#telefone').val(data.cliente[0].telefone);
                            $('#bairro').val(data.cliente[0].bairro);

                            data.cliente[0].cpf == "" ? $('#cpfcnpj').val(data.cliente[0].cnpj) : $('#cpfcnpj').val(data.cliente[0].cpf);
                            data.cliente[0].telefone != "" ? $('#telefone').val(data.cliente[0].telefone) : $('#telefone').val(data.cliente[0].celular);

                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Erro na procura',
                                text: data.message,
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Erro na procura',
                            text: xhr.responseJSON.message,
                        });
                    }
                });
            }

            $('#evs-sim').on('change', function() {
                var modal = document.getElementById("evs-container");
                modal.classList.remove("hide", "fade");
            });

            $('#evs-nao').on('change', function() {
                var modal = document.getElementById("evs-container");
                modal.classList.add("hide", "fade");
            });

            $('#reservatorioAgua-sim').on('change', function() {
                var modal = document.getElementById("reservatorioAgua-container");
                modal.classList.remove("hide", "fade");
            });

            $('#reservatorioAgua-nao').on('change', function() {
                var modal = document.getElementById("reservatorioAgua-container");
                modal.classList.add("hide", "fade");
            });

            $('#compartimentos-sim').on('change', function() {
                var modal = document.getElementById("compartimentos-container");
                modal.classList.remove("hide", "fade");
            });

            $('#compartimentos-nao').on('change', function() {
                var modal = document.getElementById("compartimentos-container");
                modal.classList.add("hide", "fade");
            });

            $('#tampaCompartimentos-sim').on('change', function() {
                var modal = document.getElementById("tampaCompartimentos-container");
                modal.classList.remove("hide", "fade");
            });

            $('#tampaCompartimentos-nao').on('change', function() {
                var modal = document.getElementById("tampaCompartimentos-container");
                modal.classList.add("hide", "fade");
            });

            $('#produtos-sim').on('change', function() {
                var modal = document.getElementById("produtos-container");
                modal.classList.remove("hide", "fade");
            });

            $('#produtos-nao').on('change', function() {
                var modal = document.getElementById("produtos-container");
                modal.classList.add("hide", "fade");
            });

            $('#btnCreate').on('click', function(e) {
                e.preventDefault();

                // Validação do formulário usando o plugin validate
                if ($("#formOs").valid()) {


                    var selectedMaquina = $('#maquina').val();
                    var selectedCliente = $('#cliente').val();

                    var dados = $("#formOs").serializeArray();

                    dados.push({
                        name: 'maquina',
                        value: selectedMaquina
                    });
                    dados.push({
                        name: 'cliente',
                        value: selectedCliente
                    });

                    // Requisição AJAX
                    $.ajax({
                        type: "POST",
                        url: "http://191.252.192.67/os/cadastrar/",
                        data: dados,
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(data) {
                            if (data.message === "Os registrada com sucesso") {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Cadastro Concluído',
                                    text: 'Os registrada com sucesso!',
                                }).then(() => {
                                    window.location.href = "http://191.252.192.67/dashboard";
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Erro na criação',
                                    text: data.message,
                                });
                            }
                        },
                        error: function(xhr, status, error) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Erro na criação',
                                text: xhr.responseJSON.message,
                            });
                        }
                    });
                }
            });

            var contadorLinhas = $("#tabela tbody tr").length;
            $("#btnAdd").on("click", function(e) {
                // Clonar a linha original
                e.preventDefault();

                $('#select_1').prop('disabled', true).select2('destroy');

                // Clonar a linha original
                var cloneRow = $("#linha_1").clone();

                // Incrementar o contador de linhas
                contadorLinhas++;
                cloneRow.attr('id', 'linha_' + contadorLinhas);
                // Atualizar os IDs e classes dentro do clone
                cloneRow.find('#produto_1').attr('id', 'produto_' + contadorLinhas).attr('name', 'produto_' + contadorLinhas);
                cloneRow.find('#select_1').attr('id', 'select_' + contadorLinhas).attr('name', 'select_' + contadorLinhas).val('Selecione');
                cloneRow.find('#rep_1').attr('id', 'rep_' + contadorLinhas).attr('name', 'rep_' + contadorLinhas).text('');
                cloneRow.find('#qtd_1').attr('id', 'qtd_' + contadorLinhas).attr('name', 'qtd_' + contadorLinhas).val('');
                cloneRow.find('#valUnit_1').attr('id', 'valUnit_' + contadorLinhas).attr('name', 'valUnit_' + contadorLinhas).val('');
                cloneRow.find('.tdLast').attr('id', 'total_' + contadorLinhas).attr('name', 'total_' + contadorLinhas).text('');

                cloneRow.find('td:last').after('<td><a href="#modal-excluir" role="button" data-toggle="modal" cliente="" style="margin-right: 1%" class="btn-nwe4" title="Excluir Cliente"><i class="bx bx-trash-alt bx-xs"></i></a></td>');
                // Remover as classes "hide" e "fade" da linha clonada
                cloneRow.removeClass('hide fade');

                // Adicionar o clone após a última linha na tabela
                $("#tabela tbody tr:last").after(cloneRow);

                // Adicionar evento de clique ao botão de exclusão do clone
                cloneRow.find('.btn-nwe4').on('click', function(e) {
                    e.preventDefault();
                    $(this).closest('tr').remove();
                    var totalGeral = 0;
                    $('[id^="total_"]').each(function() {
                        var valorTexto = $(this).text().replace("R$ ", "").replace(",", ".");
                        var valor = parseFloat(valorTexto) || 0;
                        totalGeral += valor;
                    });

                    $('#totalServicoValor').text("R$ " + totalGeral.toFixed(2));
                });

                $('#select_' + contadorLinhas).prop('disabled', false).select2({
                    tags: true
                });

                $('#select_1').prop('disabled', false).select2({
                    tags: true
                });
            });

            $("#linha_1 .btn-nwe4").on('click', function() {
                $(this).closest('tr').remove();
                var totalGeral = 0;
                $('[id^="total_"]').each(function() {
                    var valorTexto = $(this).text().replace("R$ ", "").replace(",", ".");
                    var valor = parseFloat(valorTexto) || 0;
                    totalGeral += valor;
                });

                $('#totalServicoValor').text("R$ " + totalGeral.toFixed(2));
            });

            $("#linha_2 .btn-nwe4").on('click', function() {
                $(this).closest('tr').remove();
            });

            let dataAtual = new Date();
            let dataFormatada = `${String(dataAtual.getDate()).padStart(2, '0')}/${String(dataAtual.getMonth() + 1).padStart(2, '0')}/${dataAtual.getFullYear()}`;

            if ($("#dataAvaliacao").val() == '') {
                $("#dataAvaliacao").val(dataFormatada);
            }


        })

        function changeTotalById(selectElement) {
            var linhaID = $(selectElement).closest('tr').attr('id');
            var partes = linhaID.split("_");

            // Pegue a última parte e converta para número inteiro
            var numeroDaLinha = parseInt(partes[partes.length - 1]);

            var quantidade = parseFloat($('#qtd_' + numeroDaLinha).val()) || 0;
            var valorUnitario = parseFloat($('#valUnit_' + numeroDaLinha).val()) || 0;

            parseFloat($('#total_' + numeroDaLinha).text('R$ ' + quantidade * valorUnitario));
        }

        function getServiceById(selectElement) {
            var linhaID = $(selectElement).closest('tr').attr('id');
            var partes = linhaID.split("_");

            // Pegue a última parte e converta para número inteiro
            var numeroDaLinha = parseInt(partes[partes.length - 1]);
            var id = $('#select_' + numeroDaLinha).val();

            $.ajax({
                type: "POST",
                url: "http://191.252.192.67/os/produtos/",
                data: {
                    'id': id
                },
                dataType: 'json',
                success: function(data) {
                    if (data.message === "Produto encontrado com sucesso") {
                        $('#rep_' + numeroDaLinha).text(data.product[0].nome_representacao);
                        $('#qtd_' + numeroDaLinha).val(1);
                        $('#valUnit_' + numeroDaLinha).val(data.product[0].valor);

                        var quantidade = parseFloat($('#qtd_' + numeroDaLinha).val()) || 0;
                        var valorUnitario = parseFloat($('#valUnit_' + numeroDaLinha).val()) || 0;
                        $('#total_' + numeroDaLinha).text('R$' + quantidade * valorUnitario);
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Erro na procura',
                            text: data.message,
                        });
                    }
                },
                error: function(xhr, status, error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Erro na procura',
                        text: xhr.responseJSON.message,
                    });
                }
            });
        }

        $('#btnUpdate').on('click', function(e) {
            e.preventDefault();

            // Validação do formulário usando o plugin validate
            if ($("#formOs").valid()) {

                var dados = $("#formOs").serializeArray();
                $('#btnUpdate').prop('disabled', true);
                $('#btnUpdateText').text('Processando...');

                // Requisição AJAX
                $.ajax({
                    type: "PUT",
                    url: "http://191.252.192.67/os/atualizar/" + dados[1]['value'],
                    data: dados,
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(data) {
                        if (data.message === "Os alterada com sucesso") {
                            Swal.fire({
                                icon: 'success',
                                title: 'Alteração Concluída',
                                text: 'Os alterada com sucesso!',
                            }).then(() => {
                                window.location.href = "http://191.252.192.67/dashboard";
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Erro na alteração',
                                text: data.message,
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Erro na alteração',
                            text: xhr.responseJSON.message,
                        });
                        $('#btnUpdate').prop('disabled', false);
                        $('#btnUpdateText').text('Atualizar');
                    }
                });
            }
        })
    </script>


    @endsection