@extends('layouts/app')

@section('content')

<style>
    .select2-container { z-index: 99999; }
    .select2-search__field { width: 100% !important; }
</style>

<div class="new122 ml-page">
    <div class="widget-title">
        <span class="icon"><i class="bx bx-store"></i></span>
        <h5>Máquinas da loja</h5>
    </div>

    <div class="flexxn">
        <a class="button btn btn-mini btn-success open-modal-create">
            <span class="button__icon"><i class='bx bx-plus-circle'></i></span>
            <span class="button__text2">Máquina da loja</span>
        </a>
    </div>

    <div class="ml-resumo">
        <span class="badge ml-loja"><i class="bx bx-store-alt"></i> Na loja: {{ $totalLoja }}</span>
        <span class="badge ml-rua"><i class="bx bx-car"></i> Na rua: {{ $totalRua }}</span>
        <span class="badge">Total: {{ $totalGeral }}</span>
    </div>

    @include('partials.listaFiltros', [
        'placeholder' => 'Nome/modelo, nº de série, fabricante, cliente ou local',
        'filtros' => [
            ['nome' => 'situacao', 'rotulo' => 'Situação', 'opcoes' => ['loja' => 'Na loja', 'rua' => 'Na rua']],
            ['nome' => 'fabricante', 'rotulo' => 'Fabricante', 'opcoes' => $manufactures->pluck('nome', 'id')->all()],
            ['nome' => 'movimento', 'rotulo' => 'Movimentação', 'opcoes' => $tipos],
        ],
        'periodo' => ['rotulo' => 'Movimentação entre'],
    ])

    <div class="widget-box">
        <div class="widget-content nopadding tab-content">
            <table id="tabela" class="table table-bordered ml-cards" data-paginacao="servidor">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Nome/Modelo</th>
                        <th>Nº Série</th>
                        <th>Fabricante</th>
                        <th>Situação</th>
                        <th>Onde está</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($machines as $m)
                    @php $saida = $m->openOuting; @endphp
                    <tr>
                        <td class="ml-col-id" data-label="Id">{{ $m->id }}</td>
                        <td class="ml-titulo" data-label="Nome/Modelo">{{ $m->nome }}</td>
                        <td class="ml-nowrap" data-label="Nº Série">{{ $m->numero_serie }}</td>
                        <td data-label="Fabricante">{{ optional($m->manufacturer)->nome }}</td>
                        <td data-label="Situação">
                            @if ($m->isOnStreet())
                            <span class="badge ml-rua">Na rua</span>
                            @else
                            <span class="badge ml-loja">Na loja</span>
                            @endif
                        </td>
                        <td class="ml-onde" data-label="Onde está">
                            <div>
                                @if ($saida)
                                {{ $saida->tipoNome() }}: {{ $saida->ondeTexto() }}
                                <small>desde {{ $saida->data_inicio->format('d/m/Y') }}</small>
                                @else
                                Loja
                                @endif
                            </div>
                        </td>
                        <td class="ml-acoes-linha" data-label="Ações">
                            <a href="/maquinas-loja/historico/{{ $m->id }}" class="btn-nwe" title="Histórico e situação"><i class="bx bx-spreadsheet bx-xs"></i></a>
                            <a href="#" role="button" class="btn-nwe3 open-edit-machine" title="Editar máquina"
                                data-id="{{ $m->id }}"
                                data-nome="{{ $m->nome }}"
                                data-serie="{{ $m->numero_serie }}"
                                data-fabricante="{{ $m->fabricante_id }}"
                                data-observacoes="{{ $m->observacoes }}"><i class="bx bx-edit bx-xs"></i></a>
                            <a href="#" role="button" class="btn-nwe4 js-excluir" title="Excluir máquina"
                                data-url="/maquinas-loja/excluir/{{ $m->id }}"
                                data-titulo="Excluir máquina da loja"
                                data-nome="a máquina {{ $m->nome }} (nº série {{ $m->numero_serie }})"
                                data-aviso="Todo o histórico desta máquina (saídas, retornos e manutenções) também será apagado. Isso não pode ser desfeito."><i class="bx bx-trash-alt bx-xs"></i></a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7">{{ request()->anyFilled(['busca', 'situacao', 'fabricante', 'movimento', 'de', 'ate']) ? 'Nenhuma máquina encontrada com esses filtros' : 'Nenhuma máquina da loja cadastrada' }}</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @include('partials.listaPaginacao', ['lista' => $machines, 'nome' => 'máquinas'])
    </div>
</div>

{{-- Modal: cadastrar --}}
<div id="create-machine" class="modal hide fade" tabindex="-1" role="dialog" aria-hidden="true">
    <form id="formCreate">
        @csrf
        <div class="modal-header">
            <button type="button" class="close close-modal" data-target="create-machine" aria-hidden="true">×</button>
            <h5><i class="fas fa-plus-square"></i> Nova máquina da loja</h5>
        </div>
        <div class="modal-body">
            @include('storeMachineFields', ['prefixo' => 'c'])
            <p class="help-block">A máquina é cadastrada como <strong>na loja</strong>. Saídas e retornos são registrados no histórico.</p>
            <div class="modal-footer">
                <button id="btnCreate" class="button btn btn-success"><span class="button__icon"><i class="bx bx-plus"></i></span><span class="button__text2">Adicionar</span></button>
                <button type="button" class="button btn btn-warning close-modal" data-target="create-machine"><span class="button__icon"><i class="bx bx-x"></i></span><span class="button__text2">Cancelar</span></button>
            </div>
        </div>
    </form>
</div>

{{-- Modal: editar --}}
<div id="edit-machine" class="modal hide fade" tabindex="-1" role="dialog" aria-hidden="true">
    <form id="formEdit">
        @csrf
        @method('PUT')
        <input type="hidden" id="e_id" value="" />
        <div class="modal-header">
            <button type="button" class="close close-modal" data-target="edit-machine" aria-hidden="true">×</button>
            <h5><i class="fas fa-edit"></i> Editar máquina da loja</h5>
        </div>
        <div class="modal-body">
            @include('storeMachineFields', ['prefixo' => 'e'])
            <p class="help-block">A situação (na loja / na rua) muda pelo histórico da máquina.</p>
            <div class="modal-footer">
                <button id="btnUpdate" class="button btn btn-primary"><span class="button__icon"><i class="bx bx-sync"></i></span><span class="button__text2">Atualizar</span></button>
                <button type="button" class="button btn btn-warning close-modal" data-target="edit-machine"><span class="button__icon"><i class="bx bx-x"></i></span><span class="button__text2">Cancelar</span></button>
            </div>
        </div>
    </form>
</div>

<script src="{{ asset('js/sweetalert2.all.min.js') }}"></script>
<script type="text/javascript">
    $(document).ready(function() {
        $('#c_fabricante_id, #e_fabricante_id').select2({ placeholder: 'Selecione', allowClear: true, width: '100%' });

        function abrir(id) { document.getElementById(id).classList.remove('hide', 'fade'); }
        function fechar(id) { document.getElementById(id).classList.add('hide', 'fade'); }

        $('.close-modal').on('click', function() { fechar($(this).data('target')); });

        $('.open-modal-create').on('click', function(e) {
            e.preventDefault();
            $('#formCreate')[0].reset();
            $('#c_fabricante_id').val(null).trigger('change');
            abrir('create-machine');
        });

        $(document).on('click', '.open-edit-machine', function(e) {
            e.preventDefault();
            var b = $(this);
            $('#e_id').val(b.attr('data-id'));
            $('#e_nome').val(b.attr('data-nome'));
            $('#e_numero_serie').val(b.attr('data-serie'));
            $('#e_observacoes').val(b.attr('data-observacoes'));
            $('#e_fabricante_id').val(b.attr('data-fabricante') || null).trigger('change');
            abrir('edit-machine');
        });

        function enviar(botao, url, form, modalId) {
            botao.prop('disabled', true);
            $.ajax({
                type: 'POST',
                url: url,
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
        }

        $('#btnCreate').on('click', function(e) {
            e.preventDefault();
            enviar($(this), '/maquinas-loja/adicionar', $('#formCreate'), 'create-machine');
        });

        $('#btnUpdate').on('click', function(e) {
            e.preventDefault();
            enviar($(this), '/maquinas-loja/atualizar/' + $('#e_id').val(), $('#formEdit'), 'edit-machine');
        });
    });
</script>

@include('partials.excluir')

@endsection
