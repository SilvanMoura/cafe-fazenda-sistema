{{--
    Rodapé padrão das listagens: total, registros por página e páginas.
    Parâmetros:
      $lista  paginador (LengthAwarePaginator) vindo do controller
      $nome   (opcional) nome dos registros no plural, ex.: "clientes"
    O seletor "por página" pertence ao formulário de filtros (#cf-filtros), então mantém a busca.
--}}
@php
    $nome = $nome ?? 'registros';
    $atualPorPagina = $lista->perPage();
    $ultima = $lista->lastPage();
    $atual = $lista->currentPage();
    // páginas mostradas: 1, ..., atual-1, atual, atual+1, ..., última
    $paginas = collect([1, $atual - 1, $atual, $atual + 1, $ultima])
        ->filter(fn ($p) => $p >= 1 && $p <= $ultima)->unique()->sort()->values();
@endphp

<div class="cf-paginacao">
    <div class="cf-pag-info">
        @if ($lista->total() > 0)
        Mostrando <strong>{{ $lista->firstItem() }}</strong> a <strong>{{ $lista->lastItem() }}</strong> de <strong>{{ $lista->total() }}</strong> {{ $nome }}
        @else
        Nenhum resultado
        @endif
    </div>

    <label class="cf-pag-qtd">
        <span>Por página</span>
        <select name="por_pagina" form="cf-filtros" class="cf-auto-enviar" aria-label="Registros por página">
            @foreach (\App\Http\Controllers\Controller::opcoesPorPagina() as $op)
            <option value="{{ $op }}" @selected($op === $atualPorPagina)>{{ $op }}</option>
            @endforeach
        </select>
    </label>

    @if ($ultima > 1)
    <nav class="cf-pag-links" aria-label="Páginas">
        @if ($lista->onFirstPage())
        <span class="cf-pag-btn is-off" aria-hidden="true">&lsaquo;</span>
        @else
        <a class="cf-pag-btn" href="{{ $lista->previousPageUrl() }}" rel="prev" title="Página anterior">&lsaquo;</a>
        @endif

        @php $anterior = 0; @endphp
        @foreach ($paginas as $p)
        @if ($p - $anterior > 1)
        <span class="cf-pag-btn is-gap">…</span>
        @endif
        @if ($p === $atual)
        <span class="cf-pag-btn is-atual" aria-current="page">{{ $p }}</span>
        @else
        <a class="cf-pag-btn" href="{{ $lista->url($p) }}">{{ $p }}</a>
        @endif
        @php $anterior = $p; @endphp
        @endforeach

        @if ($lista->hasMorePages())
        <a class="cf-pag-btn" href="{{ $lista->nextPageUrl() }}" rel="next" title="Próxima página">&rsaquo;</a>
        @else
        <span class="cf-pag-btn is-off" aria-hidden="true">&rsaquo;</span>
        @endif
    </nav>
    @endif
</div>

@once
<script type="text/javascript">
    // Filtros de seleção e "por página" aplicam na hora (voltando para a página 1).
    document.addEventListener('change', function (e) {
        var el = e.target;
        if (!el.classList || !el.classList.contains('cf-auto-enviar')) return;
        var form = el.form || document.getElementById('cf-filtros');
        if (form) form.submit();
    });
</script>
@endonce
