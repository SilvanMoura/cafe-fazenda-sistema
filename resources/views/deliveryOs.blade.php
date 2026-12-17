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
                    <h5>Retirada de Equipamento</h5>
                </div>

                <div class="alert alert-danger hide" id="error-message"></div>

                <div class="container mt-5">
                    <form id="formOs">
                        @csrf
                        <!-- Primeira Linha -->
                        <div class="form-row">
                            <input type="hidden" id="os" name="os" value="{{ $os->id }}" />

                            <div class="form-group col-md-6">
                                <label for="cliente">Cliente:</label>
                                <div class="controls">
                                    <input type="text" class="form-control" id="maquinas" name="maquinas" readonly value="{{ $client->nome }}">
                                </div>
                            </div>

                            <div class="form-group col-md-4">
                                <label for="operacao">Operação:</label>
                                <input type="text" class="form-control" id="operacao" readonly value="{{ $os->operacao_os_id }}">
                            </div>

                            <div class="form-group col-md-4">
                                <label for="data">Data:</label>
                                <input readonly type="text" class="form-control" id="data" name="data" placeholder="Data" value="{{ $os->data }}">
                            </div>
                        </div>

                        <!-- Terceira Linha -->
                        <div class="form-row">
                            <div class="form-group col-md-8">
                                <label for="endereco">Endereço:</label>
                                <input type="text" class="form-control" readonly id="endereco" name="endereco" placeholder="Endereço" value="{{$client->endereco}}">
                            </div>
                            <div class="form-group col-md-4">
                                <label for="complemento">Complemento:</label>
                                <input type="text" class="form-control" id="complemento" name="complemento" readonly placeholder="Complemento" value="{{$client->complemento}}">
                            </div>
                        </div>

                        <!-- Quarta Linha -->
                        <div class="form-row">
                            <div class="form-group col-md-4">
                                <label for="bairro">Bairro:</label>
                                <input type="text" class="form-control" readonly id="bairro" name="bairro" placeholder="Bairro" value="{{$client->bairro}}">
                            </div>
                            <div class="form-group col-md-4">
                                <label for="cpfcnpj">CPF/CNPJ:</label>
                                <input type="text" class="form-control" readonly id="cpfcnpj" name="cpfcnpj" placeholder="CPF/CNPJ" value="{{ $client->cpf ? $client->cpf : $client->cnpj }}">
                            </div>
                            <div class="form-group col-md-4">
                                <label for="telefone">Telefone:</label>
                                <input type="text" class="form-control" readonly id="telefone" name="telefone" placeholder="Telefone" value="{{$client->telefone}}">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-4">
                                <label for="garantia">Garantia:</label>
                                <input type="text" class="form-control" id="garantia" name="garantia" placeholder="Garantia" value="{{ $os->garantia == '' ? '' : $os->garantia }}">
                                <span>Dia(s) a partir de <span id="dataHoje"></span></span>
                            </div>

                            <div class="form-group col-md-4">
                                <label for="desconto">Desconto (R$):</label>
                                <input type="text" inputmode="decimal" autocomplete="off" class="form-control" id="desconto" name="desconto" placeholder="0,00" value="{{ (float) $os->desconto > 0 ? number_format((float) $os->desconto, 2, ',', '.') : '' }}">
                                <span>Já vem com o desconto cadastrado na OS (pode alterar).</span>
                            </div>

                            <div class="form-group col-md-4">
                                <label>Valores da OS:</label>
                                <div>Subtotal: <strong>R$ {{ number_format((float) $subtotal, 2, ',', '.') }}</strong></div>
                                <div>Total com desconto: <strong id="totalEntrega">R$ {{ number_format(max((float) $subtotal - (float) $os->desconto, 0), 2, ',', '.') }}</strong></div>
                            </div>

                        </div>

                        <div class="form-actions">
                            <div class="span12">

                                <div class="span6 offset3">
                                    <button id="btnPrint" type="submit" class="button btn btn-success">
                                        <span class="button__icon"><i class="bx bx-file"></i></span><span class="button__text2">Imprimir</span></button>
                                    <a title="Voltar" class="button btn btn-warning" href="/os"><span class="button__icon"><i class="bx bx-undo"></i></span> <span class="button__text2">Voltar</span></a>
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

            let dataAtual = new Date();
            let dataFormatada = `${String(dataAtual.getDate()).padStart(2, '0')}/${String(dataAtual.getMonth() + 1).padStart(2, '0')}/${dataAtual.getFullYear()}`;
            $("#dataHoje").text(dataFormatada);

            // Atualiza o total com desconto enquanto digita
            var subtotalOs = {{ json_encode((float) $subtotal) }};
            $('#desconto').on('input change', function() {
                var v = String($(this).val()).replace(/\s/g, '');
                if (v.indexOf(',') !== -1) v = v.replace(/\./g, '').replace(',', '.');
                var d = parseFloat(v) || 0;
                var t = Math.max(subtotalOs - d, 0).toFixed(2).split('.');
                $('#totalEntrega').text('R$ ' + t[0].replace(/\B(?=(\d{3})+(?!\d))/g, '.') + ',' + t[1]);
            });

            $('#btnPrint').on('click', function(e) {
                e.preventDefault();

                // Validação do formulário usando o plugin validate
                if ($("#formOs").valid()) {

                    var dados = $("#formOs").serializeArray();

                    // Requisição AJAX
                    $.ajax({
                        type: "POST",
                        url: "/os/entrega/" + dados[1].value,
                        data: dados,
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(data) {
                            if (data.message === "Garantia registrada com sucesso") {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Registro Concluído',
                                    text: 'Garantia registrada com sucesso!',
                                }).then(() => {
                                    window.open('/os', "_blank");
                                    window.location.href = "/os/imprimirEntrega/" + dados[1].value;
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Erro no registro',
                                    text: data.message,
                                });
                            }
                        },
                        error: function(xhr, status, error) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Erro na criação',
                                text: (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : ('Erro ' + xhr.status + '. Tente novamente.'),
                            });
                        }
                    });
                }
            });

        })
    </script>


    @endsection