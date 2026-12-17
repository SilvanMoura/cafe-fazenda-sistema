/*
 * Botão de excluir padrão do sistema.
 * Uso: <a href="#" class="js-excluir" data-url="/clientes/excluir/5" data-titulo="Excluir cliente"
 *         data-nome="o cliente Fulano" data-aviso="Texto opcional" data-voltar="/clientes">...</a>
 * Abre a janela de confirmação (partials/excluir.blade.php), envia DELETE e, se der certo,
 * recarrega a tela (ou vai para data-voltar).
 */
(function ($) {
    $(function () {
        var $modal = $('#modal-excluir-padrao');
        if (!$modal.length) return;

        var url = null;
        var voltar = null;

        function fechar() {
            $modal.addClass('hide fade');
        }

        function aviso(icone, titulo, texto, depois) {
            if (window.Swal && Swal.fire) {
                Swal.fire({ icon: icone, title: titulo, text: texto }).then(function () {
                    if (depois) depois();
                });
            } else {
                alert(titulo + (texto ? '\n' + texto : ''));
                if (depois) depois();
            }
        }

        $(document).on('click', '.js-excluir', function (e) {
            e.preventDefault();
            var $b = $(this);
            url = $b.attr('data-url');
            voltar = $b.attr('data-voltar') || null;
            $('#excluir-titulo').text($b.attr('data-titulo') || 'Excluir');
            $('#excluir-nome').text($b.attr('data-nome') || 'este registro');
            $('#excluir-aviso').text($b.attr('data-aviso') || '').toggle(!!$b.attr('data-aviso'));
            $('#btn-confirmar-excluir').prop('disabled', false);
            $modal.removeClass('hide fade');
        });

        $modal.on('click', '.js-fechar-excluir', function (e) {
            e.preventDefault();
            fechar();
        });

        $('#btn-confirmar-excluir').on('click', function (e) {
            e.preventDefault();
            if (!url) return;
            var $btn = $(this).prop('disabled', true);

            $.ajax({
                type: 'DELETE',
                url: url,
                dataType: 'json',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
            }).done(function (data) {
                fechar();
                aviso('success', 'Exclusão concluída', (data && data.message) || 'Registro excluído.', function () {
                    if (voltar) {
                        window.location.href = voltar;
                    } else {
                        window.location.reload();
                    }
                });
            }).fail(function (xhr) {
                fechar();
                $btn.prop('disabled', false);
                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : ('Erro ' + xhr.status + '. Tente novamente.');
                aviso('error', 'Não foi possível excluir', msg);
            });
        });
    });
})(jQuery);
