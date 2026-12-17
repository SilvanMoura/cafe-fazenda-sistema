{{-- Janela padrão de confirmação de exclusão. Use com botões class="js-excluir" (ver public/js/excluir.js). --}}
<div id="modal-excluir-padrao" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="excluir-titulo" aria-hidden="true">
    <div class="modal-header">
        <button type="button" class="close js-fechar-excluir" aria-hidden="true">×</button>
        <h5><i class="fas fa-trash-alt"></i> <span id="excluir-titulo">Excluir</span></h5>
    </div>
    <div class="modal-body">
        <h5>Deseja realmente excluir <strong id="excluir-nome"></strong>?</h5>
        <p id="excluir-aviso" class="cf-excluir-aviso" style="display: none;"></p>
    </div>
    <div class="modal-footer">
        <button type="button" class="button btn btn-warning js-fechar-excluir"><span class="button__icon"><i class="bx bx-x"></i></span><span class="button__text2">Cancelar</span></button>
        <button type="button" id="btn-confirmar-excluir" class="button btn btn-danger"><span class="button__icon"><i class='bx bx-trash'></i></span> <span class="button__text2">Excluir</span></button>
    </div>
</div>
<script src="{{ asset('js/sweetalert2.all.min.js') }}"></script>
<script src="{{ asset('js/excluir.js') }}?v={{ @filemtime(public_path('js/excluir.js')) }}"></script>
