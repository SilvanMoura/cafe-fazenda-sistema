{{-- Totais da OS: subtotal dos itens, desconto e total final (cálculo em public/js/os-itens.js) --}}
@php
    $descontoTexto = (isset($descontoAtual) && (float) $descontoAtual > 0)
        ? number_format((float) $descontoAtual, 2, ',', '.')
        : '';
@endphp
<div id="totalServico" class="cf-os-totais">
    <div class="cf-os-total-linha">
        <span>Subtotal (peças e serviços):</span>
        <strong id="totalServicoValor">R$ 0,00</strong>
    </div>
    <div class="cf-os-total-linha cf-os-desconto">
        <label for="desconto">Desconto (R$):</label>
        <input type="text" inputmode="decimal" autocomplete="off" class="form-control" id="desconto" name="desconto" placeholder="0,00" value="{{ $descontoTexto }}">
    </div>
    <div class="cf-os-total-linha cf-os-total-final">
        <span>Total com desconto:</span>
        <strong id="totalFinalValor">R$ 0,00</strong>
    </div>
    <div id="desconto-aviso" class="cf-os-aviso" style="display: none;">O desconto está maior que o subtotal.</div>
</div>
