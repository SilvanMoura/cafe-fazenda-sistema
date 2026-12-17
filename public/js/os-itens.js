/*
 * Itens da OS (peças e serviços) nas telas de nova OS e editar OS.
 *
 * - Adicionar linha a partir de um modelo limpo (funciona mesmo se a 1ª linha for removida).
 * - Remover qualquer linha (lixeira em todas as linhas).
 * - Ao escolher o produto, busca representação e preço.
 * - Calcula total de cada linha, subtotal, desconto e total final.
 *
 * Os campos continuam com os nomes que o servidor espera: select_N, qtd_N, valUnit_N e desconto.
 */
var OsItens = (function ($) {
    var modelo = null;

    function numero(valor) {
        if (valor === undefined || valor === null) return 0;
        var v = String(valor).replace(/R\$/g, '').replace(/\s/g, '');
        if (v.indexOf(',') !== -1) {
            v = v.replace(/\./g, '').replace(',', '.');
        }
        var n = parseFloat(v);
        return isNaN(n) ? 0 : n;
    }

    function dinheiro(n) {
        var partes = (Math.round(n * 100) / 100).toFixed(2).split('.');
        partes[0] = partes[0].replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        return 'R$ ' + partes[0] + ',' + partes[1];
    }

    function numeroDaLinha($tr) {
        var id = $tr.attr('id') || '';
        var n = parseInt(id.replace('linha_', ''), 10);
        return isNaN(n) ? 0 : n;
    }

    function proximoNumero() {
        var maior = 0;
        $('#tabela tbody tr[id^="linha_"]').each(function () {
            maior = Math.max(maior, numeroDaLinha($(this)));
        });
        return maior + 1;
    }

    function celulaRemover() {
        return '<td class="cf-col-remover"><a href="#" role="button" class="btn-nwe4 js-remover-item" title="Remover este item"><i class="bx bx-trash-alt bx-xs"></i></a></td>';
    }

    /** Deixa todas as linhas com a mesma estrutura e com a lixeira. */
    function normalizarLinha($tr) {
        $tr.find('[onchange]').removeAttr('onchange');
        if (!$tr.find('.js-remover-item').length) {
            $tr.find('td[id^="delete_"]').remove();
            $tr.find('td:last').after(celulaRemover());
        }
        $tr.removeClass('hide fade').show();
    }

    function iniciarSelect($select) {
        if ($.fn.select2) {
            $select.select2({ width: '100%' });
        }
    }

    function recalcularLinha($tr) {
        var n = numeroDaLinha($tr);
        var qtd = numero($('#qtd_' + n).val());
        var unit = numero($('#valUnit_' + n).val());
        var temProduto = $('#select_' + n).val();
        $('#total_' + n).text(temProduto || qtd || unit ? dinheiro(qtd * unit) : '');
    }

    function recalcularTotais() {
        var subtotal = 0;
        $('#tabela tbody tr[id^="linha_"]').each(function () {
            var n = numeroDaLinha($(this));
            subtotal += numero($('#qtd_' + n).val()) * numero($('#valUnit_' + n).val());
        });
        var desconto = numero($('#desconto').val());
        $('#totalServicoValor').text(dinheiro(subtotal));
        $('#totalDescontoValor').text(dinheiro(desconto));
        $('#totalFinalValor').text(dinheiro(Math.max(subtotal - desconto, 0)));
        $('#desconto-aviso').toggle(desconto > subtotal && subtotal > 0);
    }

    function buscarProduto($select) {
        var $tr = $select.closest('tr');
        var n = numeroDaLinha($tr);
        var id = $select.val();

        if (!id || isNaN(parseInt(id, 10))) {
            $('#rep_' + n).text('');
            recalcularLinha($tr);
            recalcularTotais();
            return;
        }

        $.ajax({
            type: 'GET',
            url: '/os/produtos',
            data: { id: id },
            dataType: 'json'
        }).done(function (data) {
            if (data && data.product && data.product.length) {
                var p = data.product[0];
                $('#rep_' + n).text(p.nome_representacao || '');
                if (numero($('#qtd_' + n).val()) <= 0) {
                    $('#qtd_' + n).val(1);
                }
                $('#valUnit_' + n).val(p.valor !== null && p.valor !== undefined ? p.valor : '');
            }
            recalcularLinha($tr);
            recalcularTotais();
        }).fail(function (xhr) {
            if (window.Swal) {
                Swal.fire({
                    icon: 'error',
                    title: 'Erro ao buscar o produto',
                    text: (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Tente novamente.'
                });
            }
        });
    }

    function adicionarLinha() {
        var n = proximoNumero();
        var $nova = modelo.clone();

        $nova.attr('id', 'linha_' + n);
        $nova.find('td[id^="produto_"]').attr('id', 'produto_' + n);
        $nova.find('select.produto').attr({ id: 'select_' + n, name: 'select_' + n }).val('');
        $nova.find('td[id^="rep_"]').attr({ id: 'rep_' + n, name: 'rep_' + n }).text('');
        $nova.find('input[id^="qtd_"]').attr({ id: 'qtd_' + n, name: 'qtd_' + n }).val('');
        $nova.find('input[id^="valUnit_"]').attr({ id: 'valUnit_' + n, name: 'valUnit_' + n }).val('');
        $nova.find('td.tdLast').attr({ id: 'total_' + n, name: 'total_' + n }).text('');
        $nova.find('input[type="hidden"][id^="productOS_"]').remove();

        $('#tabela tbody').append($nova);
        iniciarSelect($nova.find('select.produto'));
        recalcularTotais();
    }

    function iniciar() {
        var $linhas = $('#tabela tbody tr[id^="linha_"]');
        if (!$linhas.length) return;

        $linhas.each(function () { normalizarLinha($(this)); });

        // Cabeçalho com a coluna da lixeira
        var $cab = $('#tabela thead tr');
        while ($cab.find('th').length < $linhas.first().children('td').length) {
            $cab.append('<th></th>');
        }

        // Modelo limpo para novas linhas (antes de ativar o select2)
        modelo = $linhas.first().clone();
        modelo.find('select.produto').val('').find('option[selected]').removeAttr('selected');
        modelo.find('.select2-container').remove();
        modelo.find('select').removeClass('select2-hidden-accessible').removeAttr('data-select2-id aria-hidden tabindex');

        $linhas.find('select.produto').each(function () { iniciarSelect($(this)); });

        $('#btnAdd').off('click').on('click', function (e) {
            e.preventDefault();
            adicionarLinha();
        });

        $(document).on('click', '#tabela .js-remover-item', function (e) {
            e.preventDefault();
            $(this).closest('tr').remove();
            recalcularTotais();
        });

        $(document).on('change', '#tabela select.produto', function () {
            buscarProduto($(this));
        });

        $(document).on('input change', '#tabela input[id^="qtd_"], #tabela input[id^="valUnit_"]', function () {
            recalcularLinha($(this).closest('tr'));
            recalcularTotais();
        });

        $(document).on('input change', '#desconto', recalcularTotais);

        $linhas.each(function () {
            if ($(this).find('select.produto').val()) recalcularLinha($(this));
        });
        recalcularTotais();
    }

    return { iniciar: iniciar, recalcular: recalcularTotais, numero: numero, dinheiro: dinheiro };
})(jQuery);
