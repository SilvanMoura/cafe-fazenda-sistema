@extends('layouts/app')

@section('content')

@php
    $saidaAberta = $machine->openOuting;
    $hoje = now()->format('Y-m-d');
@endphp

<style>
    .select2-container { z-index: 99999; }
    .select2-search__field { width: 100% !important; }
</style>

<div class="new122 ml-page">
    <div class="widget-title">
        <span class="icon"><i class="bx bx-store"></i></span>
        <h5>{{ $machine->nome }}</h5>
    </div>

    <div class="ml-acoes">
        <a href="/maquinas-loja" class="button btn btn-inverse">
            <span class="button__icon"><i class="bx bx-arrow-back"></i></span><span class="button__text2">Voltar</span>
        </a>
        @if ($machine->isOnStreet())
        <a href="#" class="button btn btn-success open-modal" data-target="modal-retorno">
            <span class="button__icon"><i class="bx bx-log-in-circle"></i></span><span class="button__text2">Registrar retorno à loja</span>
        </a>
        @else
        <a href="#" class="button btn btn-primary open-modal" data-target="modal-saida">
            <span class="button__icon"><i class="bx bx-log-out-circle"></i></span><span class="button__text2">Registrar saída (locação, evento, empréstimo)</span>
        </a>
        @endif
        <a href="#" class="button btn btn-warning open-modal" data-target="modal-manutencao">
            <span class="button__icon"><i class="bx bx-wrench"></i></span><span class="button__text2">Registrar manutenção</span>
        </a>
    </div>

    <div class="widget-box">
        <div class="widget-content">
            <table class="table table-bordered ml-dados">
                <tbody>
                    <tr>
                        <td><strong>Situação:</strong></td>
                        <td>
                            @if ($machine->isOnStreet())
                            <span class="badge ml-rua ml-situacao">Na rua</span>
                            @if ($saidaAberta)
                            {{ $saidaAberta->tipoNome() }}: {{ $saidaAberta->ondeTexto() }}, desde {{ $saidaAberta->data_inicio->format('d/m/Y') }}
                            @endif
                            @else
                            <span class="badge ml-loja ml-situacao">Na loja</span>
                            @endif
                        </td>
                    </tr>
                    <tr><td><strong>Nº Série:</strong></td><td>{{ $machine->numero_serie }}</td></tr>
                    <tr><td><strong>Fabricante:</strong></td><td>{{ optional($machine->manufacturer)->nome }}</td></tr>
                    @if ($machine->observacoes)
                    <tr><td><strong>Observações:</strong></td><td>{!! nl2br(e($machine->observacoes)) !!}</td></tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    <div class="widget-box">
        <div class="widget-title">
            <span class="icon"><i class="bx bx-history"></i></span>
            <h5>Histórico</h5>
        </div>
        <div class="cf-filtros-dentro">
            @include('partials.listaFiltros', [
                'placeholder' => 'Cliente, local ou descrição',
                'filtros' => [
                    ['nome' => 'tipo', 'rotulo' => 'Tipo', 'opcoes' => $tipos],
                ],
                'periodo' => ['rotulo' => 'Data entre'],
            ])
        </div>
        <div class="widget-content nopadding tab-content">
            <table id="tabela" class="table table-bordered ml-hist ml-cards" data-paginacao="servidor">
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Tipo</th>
                        <th>Cliente / Local</th>
                        <th>Descrição</th>
                        <th>Valor</th>
                        <th>Retorno</th>
                        <th>Registrado por</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($history as $h)
                    <tr>
                        <td class="ml-nowrap" data-label="Data">{{ $h->data_inicio->format('d/m/Y') }}</td>
                        <td class="ml-titulo" data-label="Tipo">{{ $h->tipoNome() }}</td>
                        <td data-label="Cliente / Local">{{ $h->ondeTexto() }}</td>
                        <td data-label="Descrição">@if ($h->descricao || $h->obs_retorno)<div>
                            {!! nl2br(e($h->descricao)) !!}
                            @if ($h->obs_retorno)
                            <small>Retorno: {{ $h->obs_retorno }}</small>
                            @endif
                        </div>@endif</td>
                        <td class="ml-nowrap" data-label="Valor">{{ $h->valor !== null ? 'R$ ' . number_format($h->valor, 2, ',', '.') : '' }}</td>
                        <td class="ml-nowrap" data-label="Retorno">
                            @if (!$h->isOuting())
                            -
                            @elseif ($h->data_fim)
                            {{ $h->data_fim->format('d/m/Y') }}
                            @else
                            <span class="ml-aberto">Na rua</span>
                            @endif
                        </td>
                        <td data-label="Registrado por">{{ optional($h->user)->name }}</td>
                        <td class="ml-acoes-linha" data-label="Ações">
                            <a href="#" role="button" class="btn-nwe3 open-edit-registro" title="Corrigir registro"
                                data-id="{{ $h->id }}"
                                data-tipo="{{ $h->tipo }}"
                                data-saida="{{ $h->isOuting() ? 1 : 0 }}"
                                data-fechado="{{ $h->data_fim ? 1 : 0 }}"
                                data-inicio="{{ $h->data_inicio->format('Y-m-d') }}"
                                data-fim="{{ optional($h->data_fim)->format('Y-m-d') }}"
                                data-cliente="{{ $h->cliente }}"
                                data-local="{{ $h->local }}"
                                data-descricao="{{ $h->descricao }}"
                                data-valor="{{ $h->valor !== null ? number_format($h->valor, 2, ',', '') : '' }}"
                                data-obsretorno="{{ $h->obs_retorno }}"><i class="bx bx-edit bx-xs"></i></a>
                            <a href="#" role="button" class="btn-nwe4 js-excluir" title="Excluir registro"
                                data-url="/maquinas-loja/historico/registro/{{ $h->id }}"
                                data-titulo="Excluir registro do histórico"
                                data-nome="o registro de {{ mb_strtolower($h->tipoNome()) }} de {{ $h->data_inicio->format('d/m/Y') }}"
                                data-aviso="{{ $h->isOpen() ? 'Esta é a saída em aberto: ao excluir, a máquina volta a constar como na loja.' : 'Isso não pode ser desfeito.' }}"><i class="bx bx-trash-alt bx-xs"></i></a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8">{{ request()->anyFilled(['busca', 'tipo', 'de', 'ate']) ? 'Nenhum registro encontrado com esses filtros' : 'Nenhum registro no histórico' }}</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @include('partials.listaPaginacao', ['lista' => $history, 'nome' => 'registros'])
    </div>
</div>

{{-- Modal: saída --}}
<div id="modal-saida" class="modal hide fade" tabindex="-1" role="dialog" aria-hidden="true">
    <form id="formSaida" data-url="/maquinas-loja/historico/{{ $machine->id }}/saida">
        @csrf
        <div class="modal-header">
            <button type="button" class="close close-modal" data-target="modal-saida" aria-hidden="true">×</button>
            <h5><i class="bx bx-log-out-circle"></i> Registrar saída</h5>
        </div>
        <div class="modal-body">
            <div class="control-group">
                <label for="s_tipo" class="control-label">Tipo<span class="required">*</span></label>
                <div class="controls">
                    <select id="s_tipo" name="tipo">
                        <option value="locacao">Locação</option>
                        <option value="evento">Evento</option>
                        <option value="emprestimo">Empréstimo</option>
                    </select>
                </div>
            </div>
            <div class="control-group">
                <label for="s_data_inicio" class="control-label">Data de saída<span class="required">*</span></label>
                <div class="controls"><input id="s_data_inicio" type="date" name="data_inicio" value="{{ $hoje }}" /></div>
            </div>
            <div class="control-group">
                <label for="s_cliente" class="control-label">Cliente</label>
                <div class="controls"><input id="s_cliente" type="text" name="cliente" maxlength="150" placeholder="Nome do cliente" /></div>
            </div>
            <div class="control-group">
                <label for="s_local" class="control-label">Local</label>
                <div class="controls"><input id="s_local" type="text" name="local" maxlength="200" placeholder="Endereço, nome do evento ou com quem está" /></div>
            </div>
            <div class="control-group">
                <label for="s_descricao" class="control-label">Descrição</label>
                <div class="controls"><textarea id="s_descricao" name="descricao" rows="3"></textarea></div>
            </div>
            <div class="control-group">
                <label for="s_valor" class="control-label">Valor (R$)</label>
                <div class="controls"><input id="s_valor" type="text" name="valor" placeholder="0,00" /></div>
            </div>
            <p class="help-block">Informe o cliente ou o local. A máquina passa a constar como <strong>na rua</strong> até o retorno.</p>
            <div class="modal-footer">
                <button class="button btn btn-success btn-enviar"><span class="button__icon"><i class="bx bx-check"></i></span><span class="button__text2">Registrar saída</span></button>
                <button type="button" class="button btn btn-warning close-modal" data-target="modal-saida"><span class="button__icon"><i class="bx bx-x"></i></span><span class="button__text2">Cancelar</span></button>
            </div>
        </div>
    </form>
</div>

{{-- Modal: retorno --}}
<div id="modal-retorno" class="modal hide fade" tabindex="-1" role="dialog" aria-hidden="true">
    <form id="formRetorno" data-url="/maquinas-loja/historico/{{ $machine->id }}/retorno">
        @csrf
        <div class="modal-header">
            <button type="button" class="close close-modal" data-target="modal-retorno" aria-hidden="true">×</button>
            <h5><i class="bx bx-log-in-circle"></i> Registrar retorno à loja</h5>
        </div>
        <div class="modal-body">
            @if ($saidaAberta)
            <p>{{ $saidaAberta->tipoNome() }}: {{ $saidaAberta->ondeTexto() }}, saiu em {{ $saidaAberta->data_inicio->format('d/m/Y') }}.</p>
            @endif
            <div class="control-group">
                <label for="r_data_fim" class="control-label">Data de retorno<span class="required">*</span></label>
                <div class="controls"><input id="r_data_fim" type="date" name="data_fim" value="{{ $hoje }}" /></div>
            </div>
            <div class="control-group">
                <label for="r_obs_retorno" class="control-label">Observação</label>
                <div class="controls"><textarea id="r_obs_retorno" name="obs_retorno" rows="3" placeholder="Como a máquina voltou, pendências..."></textarea></div>
            </div>
            <div class="modal-footer">
                <button class="button btn btn-success btn-enviar"><span class="button__icon"><i class="bx bx-check"></i></span><span class="button__text2">Registrar retorno</span></button>
                <button type="button" class="button btn btn-warning close-modal" data-target="modal-retorno"><span class="button__icon"><i class="bx bx-x"></i></span><span class="button__text2">Cancelar</span></button>
            </div>
        </div>
    </form>
</div>

{{-- Modal: manutenção --}}
<div id="modal-manutencao" class="modal hide fade" tabindex="-1" role="dialog" aria-hidden="true">
    <form id="formManutencao" data-url="/maquinas-loja/historico/{{ $machine->id }}/manutencao">
        @csrf
        <div class="modal-header">
            <button type="button" class="close close-modal" data-target="modal-manutencao" aria-hidden="true">×</button>
            <h5><i class="bx bx-wrench"></i> Registrar manutenção</h5>
        </div>
        <div class="modal-body">
            <div class="control-group">
                <label for="m_data_inicio" class="control-label">Data<span class="required">*</span></label>
                <div class="controls"><input id="m_data_inicio" type="date" name="data_inicio" value="{{ $hoje }}" /></div>
            </div>
            <div class="control-group">
                <label for="m_descricao" class="control-label">O que foi feito<span class="required">*</span></label>
                <div class="controls"><textarea id="m_descricao" name="descricao" rows="4"></textarea></div>
            </div>
            <div class="control-group">
                <label for="m_valor" class="control-label">Custo (R$)</label>
                <div class="controls"><input id="m_valor" type="text" name="valor" placeholder="0,00" /></div>
            </div>
            <p class="help-block">A manutenção fica no histórico e não muda a situação da máquina.</p>
            <div class="modal-footer">
                <button class="button btn btn-success btn-enviar"><span class="button__icon"><i class="bx bx-check"></i></span><span class="button__text2">Registrar manutenção</span></button>
                <button type="button" class="button btn btn-warning close-modal" data-target="modal-manutencao"><span class="button__icon"><i class="bx bx-x"></i></span><span class="button__text2">Cancelar</span></button>
            </div>
        </div>
    </form>
</div>

{{-- Modal: corrigir registro --}}
<div id="modal-registro" class="modal hide fade" tabindex="-1" role="dialog" aria-hidden="true">
    <form id="formRegistro" data-url="">
        @csrf
        @method('PUT')
        <div class="modal-header">
            <button type="button" class="close close-modal" data-target="modal-registro" aria-hidden="true">×</button>
            <h5><i class="bx bx-edit"></i> Corrigir registro: <span id="g_tipo_nome"></span></h5>
        </div>
        <div class="modal-body">
            <div class="control-group">
                <label for="g_data_inicio" class="control-label">Data<span class="required">*</span></label>
                <div class="controls"><input id="g_data_inicio" type="date" name="data_inicio" /></div>
            </div>
            <div class="control-group g-saida">
                <label for="g_cliente" class="control-label">Cliente</label>
                <div class="controls"><input id="g_cliente" type="text" name="cliente" maxlength="150" /></div>
            </div>
            <div class="control-group g-saida">
                <label for="g_local" class="control-label">Local</label>
                <div class="controls"><input id="g_local" type="text" name="local" maxlength="200" /></div>
            </div>
            <div class="control-group">
                <label for="g_descricao" class="control-label">Descrição</label>
                <div class="controls"><textarea id="g_descricao" name="descricao" rows="3"></textarea></div>
            </div>
            <div class="control-group">
                <label for="g_valor" class="control-label">Valor (R$)</label>
                <div class="controls"><input id="g_valor" type="text" name="valor" placeholder="0,00" /></div>
            </div>
            <div class="control-group g-fechado">
                <label for="g_data_fim" class="control-label">Data de retorno</label>
                <div class="controls"><input id="g_data_fim" type="date" name="data_fim" /></div>
            </div>
            <div class="control-group g-fechado">
                <label for="g_obs_retorno" class="control-label">Observação do retorno</label>
                <div class="controls"><textarea id="g_obs_retorno" name="obs_retorno" rows="2"></textarea></div>
            </div>
            <div class="modal-footer">
                <button class="button btn btn-primary btn-enviar"><span class="button__icon"><i class="bx bx-sync"></i></span><span class="button__text2">Salvar</span></button>
                <button type="button" class="button btn btn-warning close-modal" data-target="modal-registro"><span class="button__icon"><i class="bx bx-x"></i></span><span class="button__text2">Cancelar</span></button>
            </div>
        </div>
    </form>
</div>

<script src="{{ asset('js/sweetalert2.all.min.js') }}"></script>
<script type="text/javascript">
    $(document).ready(function() {
        var tipos = @json($tipos);

        function abrir(id) { document.getElementById(id).classList.remove('hide', 'fade'); }
        function fechar(id) { document.getElementById(id).classList.add('hide', 'fade'); }

        $('.open-modal').on('click', function(e) { e.preventDefault(); abrir($(this).data('target')); });
        $('.close-modal').on('click', function() { fechar($(this).data('target')); });

        $(document).on('click', '.open-edit-registro', function(e) {
            e.preventDefault();
            var b = $(this);
            var saida = b.attr('data-saida') === '1';
            var fechado = b.attr('data-fechado') === '1';
            var form = $('#formRegistro');

            form.attr('data-url', '/maquinas-loja/historico/registro/' + b.attr('data-id'));
            $('#g_tipo_nome').text(tipos[b.attr('data-tipo')] || b.attr('data-tipo'));
            $('#g_data_inicio').val(b.attr('data-inicio'));
            $('#g_descricao').val(b.attr('data-descricao'));
            $('#g_valor').val(b.attr('data-valor'));
            $('#g_local').val(b.attr('data-local'));
            $('#g_cliente').val(b.attr('data-cliente'));
            $('#g_data_fim').val(b.attr('data-fim'));
            $('#g_obs_retorno').val(b.attr('data-obsretorno'));

            // Campos que não se aplicam ficam escondidos e desabilitados (não são enviados)
            form.find('.g-saida').toggle(saida).find('input, select, textarea').prop('disabled', !saida);
            form.find('.g-fechado').toggle(saida && fechado).find('input, select, textarea').prop('disabled', !(saida && fechado));

            abrir('modal-registro');
        });

        $('.btn-enviar').on('click', function(e) {
            e.preventDefault();
            var botao = $(this);
            var form = botao.closest('form');
            var modalId = form.closest('.modal').attr('id');

            botao.prop('disabled', true);
            $.ajax({
                type: 'POST',
                url: form.attr('data-url'),
                data: form.serialize(),
                dataType: 'json',
                success: function(data) {
                    fechar(modalId);
                    Swal.fire({ icon: 'success', title: 'Pronto', text: data.message })
                        .then(function() { window.location.reload(); });
                },
                error: function(xhr) {
                    var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Não foi possível salvar.';
                    Swal.fire({ icon: 'error', title: 'Atenção', text: msg });
                },
                complete: function() { botao.prop('disabled', false); }
            });
        });
    });
</script>

@include('partials.excluir')

@endsection
