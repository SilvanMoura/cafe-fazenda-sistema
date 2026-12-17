<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $nomeArquivo ?? 'Café da Fazenda' }}</title>
    <!-- Adicione o link para o Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <style>
        body {
            padding: 0;
            margin: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        main {
            flex: 1;
            height: 100%;
        }

        /* Rodapé no fluxo normal (não fixo): nunca fica por cima do conteúdo.
           O main tem altura mínima para o canhoto continuar no pé da 1ª página
           quando a OS é curta; se a OS for longa, o canhoto vai inteiro para depois do conteúdo. */
        body {
            display: block;
            height: auto;
        }

        main {
            height: auto;
            min-height: 1080px;
        }

        footer {
            text-align: center;
            page-break-inside: avoid;
            padding-top: 6px;
        }

        footer p {
            margin: 2px 0;
        }

        footer .line-basic-alt p {
            margin: 2px 10px;
        }

        .linha-recorte {
            border-top: 1px dashed #555555;
            margin: 10px 0 8px 0;
            text-align: right;
            font-size: 10px;
            color: #555555;
            line-height: 12px;
        }

        .assinaturas {
            display: -webkit-box;
            display: flex;
            -webkit-box-pack: justify;
            justify-content: space-between;
            margin-top: 28px;
        }

        .line-basic {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 100px;
            margin-bottom: 20px;
        }

        .line-basic-alt {
            display: -webkit-box;
            -webkit-box-pack: center;
            -webkit-box-align: center;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .margin {
            margin-left: 20px;
            margin-right: 20px;
        }

        .margin-alt {
            margin-left: 3%;
            margin-right: 3%;
        }

        .grid-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
        }

        .line-os {
            flex: 0 0 30%;
            /* Ajuste a largura das colunas conforme necessário */
            margin-bottom: 10px;
        }

        .line-os span {
            display: block;
            margin-bottom: 5px;
            font-size: 13px;
        }

        .tabela-produto {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 40px;
        }

        .tabela-produto th,
        .tabela-produto td {
            border: 1px solid #dddddd;
            padding: 8px;
            text-align: left;
        }
            /* ---- Acabamento visual (CSS simples, compatível com wkhtmltopdf) ---- */
        body { color: #222222; font-size: 13px; }
        .line-basic h5 { font-size: 18px; font-weight: bold; letter-spacing: 1px; color: #5a3a1c; margin: 0; }
        .line-basic { border-bottom: 2px solid #8b5a2b; padding-bottom: 8px; margin-left: 3%; margin-right: 3%; }
        .line-basic-alt h5 { font-size: 15px; font-weight: bold; margin: 8px 0 2px 0; }
        .line-basic-alt p { margin: 2px 0; font-size: 12px; color: #444444; }
        hr { border: 0; border-top: 1px solid #d9d2c9; }
        .line-os span, .line-os-alt span { font-size: 12.5px; line-height: 1.45; }
        .line-os span strong, .line-os-alt span strong { color: #5a3a1c; }
        .tabela-produto th { background-color: #f3ede6; color: #5a3a1c; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; border-color: #d9d2c9; }
        .tabela-produto td { border-color: #e2dcd4; }
        .tabela-produto tfoot td { background-color: #faf7f3; font-weight: bold; }
        footer { font-size: 12px; color: #444444; border-top: 1px solid #d9d2c9; background: #ffffff; }
        /* Logo no canto superior esquerdo */
        .logo-pdf { position: absolute; top: 6px; left: 3%; height: 108px; width: auto; }
    </style>
</head>

<body>

    <main>
        @if(!empty($logoPdf))
        <img src="{{ $logoPdf }}" class="logo-pdf" alt="Café da Fazenda">
        @endif
        <div data-page-no="1">
            <div>
                <div class="line-basic">
                    <span>
                        <h5>SERVIÇO - ASSISTÊNCIA TÉCNICA</h5>
                    </span>
                </div>

                <div>

                    <div class="line-basic-alt">
                        <h5>Café da Fazenda</h5>
                    </div>
                    <div class="line-basic-alt">
                        <p>Rua Conde de Porto Alegre, 506 - Centro - Pelotas/RS</p>
                    </div>
                    <div class="line-basic-alt">
                        <p>CGM/MF:10.969.610/0001-51</p>
                        <p class="margin">Inscr. Estad.: 0930413172</p>
                        <p>Fone:(53) 3228-1092</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid-container margin-alt">
            <div class="line-os">
                <span><strong>Data da Avaliação:</strong> {{$os->data}}</span>
                <span><strong>Status:</strong> {{$os->status_os_id}}</span>
                <span><strong>Número da Ordem:</strong> {{$os->id}}</span>
                <span><strong>Máquina/Modelo:</strong> {{$machine->nomemodelo}}</span>
            </div>
            <div class="line-os">
                <span><strong>Cliente:</strong> {{$client->nome}}</span>
                <span><strong>CNPJ:</strong> {{$client->cnpj}}</span>
            </div>
            <div class="line-os">
                <span><strong>Endereço:</strong> {{$client->endereco}}, {{$client->complemento}} - {{$client->bairro}} - {{$client->cep}}</span>
                <span><strong>Cidade/UF:</strong> {{$client->cidade}}/ {{$client->uf}}</span>
                <span><strong>Contato(s):</strong> {{$client->telefone}}</span>
                <span><strong>Nº de Série:</strong> {{$machine->numeroserie}}</span>
            </div>
        </div>

        <hr style="margin-bottom:30px; margin-left: 3%; margin-right: 3%;">

        <div class="line-basic-alt">
            <p>Peças e Serviços</p>
        </div>


        <div class="margin-alt">
            <table class="tabela-produto">
                <thead>
                    <tr>
                        <th colspan="10">Produto</th>
                        <th>Repres.</th>
                        <th>Qnt.</th>
                        <th>Val. Unit.</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $r)
                    <tr>
                        <td colspan="10" style="width:50%; font-size:14px;">{{$r->produto_nome}}</td>
                        <td style="font-size:14px;">{{$r->representacao_nome}}</td>
                        <td style="font-size:14px;">{{$r->quantidade}}</td>
                        <td style="font-size:14px;">R$ {{ number_format($r->valor_unitario, 2, ',', '.') }}</td>
                        <td style="font-size:14px;">R$ {{ number_format($r->quantidade * $r->valor_unitario, 2, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td style="font-size:14px;" colspan="13">Desconto:</td>
                        <td style="font-size:14px;" colspan="1">R$ {{ number_format($os->desconto, 2, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td style="font-size:14px;" colspan="13">Total:</td>
                        <td style="font-size:14px;" colspan="1">
                            R$ {{ number_format($total - $os->desconto, 2, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
        <div>
            <div class="line-basic-alt">
                <p>Avaliação:</p>
            </div>
            <div class="margin-alt">
                <p style="font-size:14px;">{{$os->avaliacao}}</p>
            </div>
        </div>

        <hr class="margin-alt" style="margin-bottom: 10px;">

        <div>
            <div class="line-basic-alt">
                <p>Descrição do Cliente:</p>
            </div>
            <div class="margin-alt">
                <p style="font-size:14px;">{{$os->descricao_cliente}}</p>
            </div>
        </div>

        <!-- <hr class="margin-alt" style="margin-bottom: 30px;">

        <div>
            <div class="line-basic-alt">
                <p>Observação:</p>
            </div>
            <div class="margin-alt">
                <p>{{$os->obs}}</p>
            </div>
        </div> -->
    </main>

    <footer>
        <div class="margin-alt">
            <div class="line-basic-alt">
                <p>Técnico Responsável: Max</p>
                <p class="margin">Responsável pelo Checklist: Max</p>
                <p>Garantia Até: {{$os->garantiaFinalData}} {{ $os->garantia != null ? " - $os->garantia dia(s)" : '' }}</p>
            </div>
            <div class="linha-recorte">&#9986; recortar</div>

            <div class="line-basic-alt">
                <p><strong>Café da Fazenda</strong></p>
            </div>

            <div class="line-basic-alt">
                <p>O.S. Nº: {{$os->id}}</p>
                <p class="margin">Operação: {{$os->operacao_os_id}}</p>
                <p class="margin">Data/Pedido: {{$os->data}}</p>
                <p>Garantia Até: {{$os->garantiaFinalData}} {{ $os->garantia != null ? " - $os->garantia dia(s)" : '' }}</p>
            </div>

            <div class="assinaturas">
                <div>
                    <div>_____________________________________________</div>
                    <div>{{$client->nome}}</div>
                </div>
                <div>
                    <div>_____________________________________________</div>
                    <div>Café da Fazenda</div>
                </div>
            </div>
        </div>
    </footer>

</body>

</html>