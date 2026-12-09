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

    @media (min-width: 1370px) {
        .ajuste-cardbox {
            margin-top: -65% !important;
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
    }
</style>
<div>
    <div class="row-fluid ajuste-cardbox">
        <div class="span12">
            <div class="widget-box">
                <div class="widget-title">
                    <span class="icon">
                        <i class="fas fa-user"></i>
                    </span>
                    <h5>Nova OS/Orçamento</h5>
                </div>

                <div class="alert alert-danger hide" id="error-message"></div>

                <div class="container mt-5">
                    <form id="formOs">
                        @csrf
                        <!-- Primeira Linha -->
                        <div class="form-row" style="display:none; justify-content: space-between;">
                            <div class="form-group col-md-4">
                                <label for="operacao">Operação:</label>
                                <input type="text" class="form-control" id="operacao" name="operacao" readonly value="Orçamento" placeholder="Operação">
                            </div>
                            <div class="form-group col-md-4">
                                <label for="data">Data:</label>
                                <input type="text" class="form-control" id="data" name="data" placeholder="Data">
                            </div>
                            <div class="form-group col-md-4">
                                <label for="hora">Hora:</label>
                                <input type="text" class="form-control" id="hora" name="hora" placeholder="Hora">
                            </div>
                        </div>

                        <!-- Segunda Linha -->
                        <div class="form-row">
                            <div class="form-group col-sm-6">
                                <label for="maquina">Máquina:</label>
                                <div class="controls">
                                    <select id="maquina" class="form-control">
                                        <option>Selecione</option>
                                        @foreach($machines as $f)
                                        <option value="{{ $f->id }}">{{ $f->nomemodelo }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="form-group col-md-12">
                                <label for="cliente">Cliente:</label>
                                <div class="controls">
                                    <select id="cliente" class="form-control">
                                        <option>Selecione</option>
                                        @foreach($clients as $f)
                                        <option value="{{ $f->id }}">{{ $f->nome }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Terceira Linha -->
                        <div class="form-row">
                            <div class="form-group col-md-8">
                                <label for="endereco">Endereço:</label>
                                <input type="text" class="form-control" readonly id="endereco" name="endereco" placeholder="Endereço">
                            </div>
                            <div class="form-group col-md-4">
                                <label for="complemento">Complemento:</label>
                                <input type="text" class="form-control" id="complemento" name="complemento" readonly placeholder="Complemento">
                            </div>
                        </div>

                        <!-- Quarta Linha -->
                        <div class="form-row">
                            <div class="form-group col-md-4">
                                <label for="bairro">Bairro:</label>
                                <input type="text" class="form-control" readonly id="bairro" name="bairro" placeholder="Bairro">
                            </div>
                            <div class="form-group col-md-4">
                                <label for="cpfcnpj">CPF/CNPJ:</label>
                                <input type="text" class="form-control" readonly id="cpfcnpj" name="cpfcnpj" placeholder="CPF">
                            </div>
                            <div class="form-group col-md-4">
                                <label for="telefone">Telefone:</label>
                                <input type="text" class="form-control" readonly id="telefone" name="telefone" placeholder="Telefone">
                            </div>
                        </div>

                        <!-- Quinta Linha -->
                        <!-- <div class="form-row" style="display: flex; justify-content: space-between;">
                            <div class="form-group col-md-6" style="display: flex; flex-direction: row; align-items: center;">
                                <label for="bebidas" style="margin-right: 10px;">Nº de Bebidas Extraídas:</label>
                                <input type="text" class="form-control" id="bebidas" name="bebidas" style="width: 35vw;" placeholder="Nº de Bebidas Extraídas">
                            </div>
                            <div class="form-group col-md-6" style="display: flex; flex-direction: row; align-items: center;">
                                <label for="checklist" style="margin-right: 10px;">Checklist:</label>
                                <input type="text" class="form-control" id="checklist" name="checklist" style="width: 30vw; background-color: #EEE;" readonly placeholder="Checklist">
                            </div>
                        </div> -->

                        <div id="panel-radio" class="container mt-4 custom-panel">

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="cabo" class="control-label col-md-7">Cabo de alimentação:</label>
                                        <div class="form-check form-check-inline">
                                            <input type="radio" id="cabo-sim" name="cabo" value="s" class="form-check-input">
                                            <label class="form-check-label" for="cabo-sim">Sim</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input type="radio" id="cabo-nao" name="cabo" value="n" checked="" class="form-check-input">
                                            <label class="form-check-label" for="cabo-nao">Não</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="bomba" class="control-label col-md-7">Bomba submersa:</label>
                                        <div class="form-check form-check-inline">
                                            <input type="radio" id="bomba-sim" name="bomba" value="s" class="form-check-input">
                                            <label class="form-check-label" for="bomba-sim">Sim</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input type="radio" id="bomba-nao" name="bomba" value="n" checked="" class="form-check-input">
                                            <label class="form-check-label" for="bomba-nao">Não</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="chave" class="control-label col-md-7">Chave Máquina:</label>
                                        <div class="form-check form-check-inline">
                                            <input type="radio" id="chave-sim" name="chave" value="s" class="form-check-input">
                                            <label class="form-check-label" for="chave-sim">Sim</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input type="radio" id="chave-nao" name="chave" value="n" checked="" class="form-check-input">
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
                                            <input type="radio" id="locada-sim" name="locada" value="s" class="form-check-input">
                                            <label class="form-check-label" for="locada-sim">Sim</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input type="radio" id="locada-nao" name="locada" value="n" checked="" class="form-check-input">
                                            <label class="form-check-label" for="locada-nao">Não</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="adaptador" class="control-label col-md-7">Adaptador:</label>
                                        <div class="form-check form-check-inline">
                                            <input type="radio" id="adaptador-sim" name="adaptador" value="s" class="form-check-input">
                                            <label class="form-check-label" for="adaptador-sim">Sim</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input type="radio" id="adaptador-nao" name="adaptador" value="n" checked="" class="form-check-input">
                                            <label class="form-check-label" for="adaptador-nao">Não</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="mangueira" class="control-label col-md-7">Mangueira:</label>
                                        <div class="form-check form-check-inline">
                                            <input type="radio" id="mangueira-sim" name="mangueira" value="s" class="form-check-input">
                                            <label class="form-check-label" for="mangueira-sim">Sim</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input type="radio" id="mangueira-nao" name="mangueira" value="n" checked="" class="form-check-input">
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
                                            <input type="radio" id="validador-sim" name="validador" value="s" class="form-check-input">
                                            <label class="form-check-label" for="validador-sim">Sim</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input type="radio" id="validador-nao" name="validador" value="n" checked="" class="form-check-input">
                                            <label class="form-check-label" for="validador-nao">Não</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="cofre" class="control-label col-md-7">Cofre:</label>
                                        <div class="form-check form-check-inline">
                                            <input type="radio" id="cofre-sim" name="cofre" value="s" class="form-check-input">
                                            <label class="form-check-label" for="cofre-sim">Sim</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input type="radio" id="cofre-nao" name="cofre" value="n" checked="" class="form-check-input">
                                            <label class="form-check-label" for="cofre-nao">Não</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="chaveCofre" class="control-label col-md-7">Chave do Cofre:</label>
                                        <div class="form-check form-check-inline">
                                            <input type="radio" id="chaveCofre-sim" name="chaveCofre" value="s" class="form-check-input">
                                            <label class="form-check-label" for="chaveCofre-sim">Sim</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input type="radio" id="chaveCofre-nao" name="chaveCofre" value="n" checked="" class="form-check-input">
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
                                                    <input type="radio" id="evs-sim" name="evs" value="s" class="form-check-input">
                                                    <label class="form-check-label" for="evs-sim">Sim</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input type="radio" id="evs-nao" name="evs" checked="" value="n" class="form-check-input">
                                                    <label class="form-check-label" for="evs-nao">Não</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="evs-container" class="radio-inline hide fade">
                                            <input type="number" class="form-control" id="evs_qtd" name="evs_qtd" min="1" placeholder="Quant." value="1">
                                            <!-- <br>
                                            <input type="text" class="form-control" id="evs_obs" name="evs_obs" placeholder="Obs" value="1"> -->
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <div>

                                            <div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="reservatorioAgua" class="control-label col-md-7">Reservatório D'água:</label>
                                                        <div class="form-check form-check-inline">
                                                            <input type="radio" id="reservatorioAgua-sim" name="reservatorioAgua" value="s" class="form-check-input">
                                                            <label class="form-check-label" for="reservatorioAgua-sim">Sim</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input type="radio" id="reservatorioAgua-nao" name="reservatorioAgua" checked="" value="n" class="form-check-input">
                                                            <label class="form-check-label" for="reservatorioAgua-nao">Não</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>



                                            <div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="tampaReservatorioAgua" class="control-label col-md-7">Tampa do reservatório D'água:</label>
                                                        <div class="form-check form-check-inline">
                                                            <input type="radio" id="tampaReservatorioAgua-sim" name="tampaReservatorioAgua" value="s" class="form-check-input">
                                                            <label class="form-check-label" for="tampaReservatorioAgua-sim">Sim</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input type="radio" id="tampaReservatorioAgua-nao" name="tampaReservatorioAgua" checked="" value="n" class="form-check-input">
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
                                                            <input type="radio" id="compartimentos-sim" name="compartimentos" value="s" class="form-check-input">
                                                            <label class="form-check-label" for="compartimentos-sim">Sim</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input type="radio" id="compartimentos-nao" name="compartimentos" checked="" value="n" class="form-check-input">
                                                            <label class="form-check-label" for="compartimentos-nao">Não</label>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div id="compartimentos-container" class="radio-inline hide fade">
                                                    <input type="number" class="form-control" id="compartimentos_qtd" name="compartimentos_qtd" placeholder="Quant." value="2">
                                                </div>
                                            </div>

                                            <div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="tampaCompartimentos" class="control-label col-md-7">Tampa dos compartimentos:</label>
                                                        <div class="form-check form-check-inline">
                                                            <input type="radio" id="tampaCompartimentos-sim" name="tampaCompartimentos" value="s" class="form-check-input">
                                                            <label class="form-check-label" for="tampaCompartimentos-sim">Sim</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input type="radio" id="tampaCompartimentos-nao" name="tampaCompartimentos" checked="" value="n" class="form-check-input">
                                                            <label class="form-check-label" for="tampaCompartimentos-nao">Não</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div id="tampaCompartimentos-container" class="radio-inline hide fade">
                                                    <input type="number" class="form-control" id="tampaCompartimentos_qtd" name="tampaCompartimentos_qtd" min="1" placeholder="Quant." value="2">
                                                    <!-- <br>
                                                    <input type="text" class="form-control" id="tampaCompartimentos_obs" name="tampaCompartimentos_obs" placeholder="Obs">-->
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
                                                            <input type="radio" id="bandeja-sim" name="bandeja" value="s" class="form-check-input">
                                                            <label class="form-check-label" for="bandeja-sim">Sim</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input type="radio" id="bandeja-nao" name="bandeja" checked="" value="n" class="form-check-input">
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
                                                            <input type="radio" id="produtos-sim" name="produtos" value="s" class="form-check-input">
                                                            <label class="form-check-label" for="produtos-sim">Sim</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input type="radio" id="produtos-nao" name="produtos" checked="" value="n" class="form-check-input">
                                                            <label class="form-check-label" for="produtos-nao">Não</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- <div id="produtos-container" class="radio-inline fade hide" style="display: flex; justify-content:center;">
                                                <input type="text" class="form-control" id="produtos_quais" style="width:50vw;" name="produtos_quais" placeholder="Quais">
                                            </div> -->

                                        </div>

                                    </div>

                                </div>

                                <div class="form-group">
                                    <label for="obs" class="control-label col-md-2">Observações:</label>
                                    <div class="col-md-10">
                                        <textarea name="obs" id="obs" class="form-control" rows="8"></textarea>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="descricao_cliente" class="control-label col-md-2">Defeito descrito pelo cliente:</label>
                                    <div class="col-md-10">
                                        <textarea name="descricao_cliente" id="descricao_cliente" class="form-control" rows="8"></textarea>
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
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr id="linha_1">
                                        <!-- Conteúdo da primeira linha -->
                                        <td id="produto_1">
                                            <select id="select_1" name="select_1" onchange="getServiceById(this)" class="form-control produto">
                                                <option>Selecione</option>
                                                @foreach($infoProduct as $f)
                                                <option value="{{ $f->id }}">{{ $f->nome }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td id="rep_1" name="rep_1"></td>
                                        <td>
                                            <input type="number" class="form-control" id="qtd_1" name="qtd_1" min="1" onchange="changeTotalById(this)" placeholder="Quant.">
                                        </td>
                                        <td>
                                            <input type="number" class="form-control" id="valUnit_1" name="valUnit_1" min="1" onchange="changeTotalById(this)" placeholder="Val. Unit.">
                                        </td>
                                        <td id="total_1" name="total_1" class="tdLast"></td>

                                    </tr>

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
                                <textarea name="avaliacao" id="avaliacao" class="form-control" rows="5"></textarea>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-4">
                                <label for="dataAvaliacao">Data de avaliação:</label>
                                <input type="text" class="form-control" id="dataAvaliacao" name="dataAvaliacao" placeholder="Data de avaliação" value="">
                            </div>
                        </div>

                        <div class="form-actions">
                            <div class="span12">
                                <div class="span6 offset3">
                                    <button id="btnCreate" type="submit" class="button btn btn-mini btn-success"><span class="button__icon"><i class='bx bx-save'></i></span> <span class="button__text2">Salvar</span></a></button>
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

            $('#maquina').select2({
                tags: true
            });

            $('#cliente').select2({
                tags: true
            });

            $('#select_1').select2({
                tags: true
            });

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

            let dataAtual = new Date();
            let dataFormatada = `${String(dataAtual.getDate()).padStart(2, '0')}/${String(dataAtual.getMonth() + 1).padStart(2, '0')}/${dataAtual.getFullYear()}`;
            let horaFormatada = `${String(dataAtual.getHours()).padStart(2, '0')}:${String(dataAtual.getMinutes()).padStart(2, '0')}:${String(dataAtual.getSeconds()).padStart(2, '0')}`;

            $("#data").val(dataFormatada);
            $("#dataAvaliacao").val(dataFormatada);
            $("#hora").val(horaFormatada);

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
                        type: "GET",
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
                cloneRow.find('#select_1').attr('id', 'select_' + contadorLinhas).attr('name', 'select_' + contadorLinhas);
                cloneRow.find('#rep_1').attr('id', 'rep_' + contadorLinhas).attr('name', 'rep_' + contadorLinhas).text('');
                cloneRow.find('#qtd_1').attr('id', 'qtd_' + contadorLinhas).attr('name', 'qtd_' + contadorLinhas).val(0);
                cloneRow.find('#valUnit_1').attr('id', 'valUnit_' + contadorLinhas).attr('name', 'valUnit_' + contadorLinhas).val(0.00);
                cloneRow.find('.tdLast').attr('id', 'total_' + contadorLinhas).attr('name', 'total_' + contadorLinhas).text('');

                // Adicionar o botão de exclusão antes da última célula na linha clonada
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

        })

        function changeTotalById(selectElement) {
            var linhaID = $(selectElement).closest('tr').attr('id');
            var partes = linhaID.split("_");

            // Pegue a última parte e converta para número inteiro
            var numeroDaLinha = parseInt(partes[partes.length - 1]);

            var quantidade = parseFloat($('#qtd_' + numeroDaLinha).val()) || 0;
            var valorUnitario = parseFloat($('#valUnit_' + numeroDaLinha).val()) || 0;

            parseFloat($('#total_' + numeroDaLinha).text("R$ " + quantidade * valorUnitario));
        }

        function getServiceById(selectElement) {
            var linhaID = $(selectElement).closest('tr').attr('id');
            var partes = linhaID.split("_");

            // Pegue a última parte e converta para número inteiro
            var numeroDaLinha = parseInt(partes[partes.length - 1]);
            var id = $('#select_' + numeroDaLinha).val();

            $.ajax({
                type: "GET",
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
                        var valorTotal = $('#total_' + numeroDaLinha).text("R$ " + quantidade * valorUnitario);

                        var totalGeral = 0;
                        $('[id^="total_"]').each(function() {
                            var valorTexto = $(this).text().replace("R$ ", "").replace(",", ".");
                            var valor = parseFloat(valorTexto) || 0;
                            totalGeral += valor;
                        });

                        $('#totalServicoValor').text("R$ " + totalGeral.toFixed(2));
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
    </script>


    @endsection