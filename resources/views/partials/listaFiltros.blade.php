{{--
    Barra padrão de busca e filtros das listagens.
    Parâmetros:
      $placeholder  texto de ajuda da busca (o que dá para pesquisar)
      $filtros      (opcional) lista de selects: ['nome', 'rotulo', 'opcoes' => [valor => texto], 'todos' => 'Todos' | null, 'padrao' => valor]
      $periodo      (opcional) ['rotulo' => 'Período', 'campo' => (opcional) ['nome', 'opcoes' => [...], 'padrao' => valor]]
    Envia por GET para a própria página; a paginação (partials.listaPaginacao) usa o mesmo formulário.
--}}
@php
    $filtros = $filtros ?? [];
    $periodo = $periodo ?? null;
    $req = request();
    $temFiltro = trim((string) $req->query('busca', '')) !== '' || $req->query('de') || $req->query('ate');
    foreach ($filtros as $f) {
        $v = (string) $req->query($f['nome'], '');
        if ($v !== '' && $v !== (string) ($f['padrao'] ?? '')) { $temFiltro = true; }
    }
    if ($periodo && isset($periodo['campo'])) {
        $v = (string) $req->query($periodo['campo']['nome'], '');
        if (($req->query('de') || $req->query('ate')) && $v !== '' && $v !== (string) ($periodo['campo']['padrao'] ?? '')) { $temFiltro = true; }
    }
    $extrasAtivos = 0;
    foreach ($filtros as $f) {
        $v = (string) $req->query($f['nome'], '');
        if ($v !== '' && $v !== (string) ($f['padrao'] ?? '')) { $extrasAtivos++; }
    }
    if ($req->query('de') || $req->query('ate')) { $extrasAtivos++; }
    $limparUrl = url()->current() . ($req->query('por_pagina') ? '?por_pagina=' . (int) $req->query('por_pagina') : '');
@endphp

<form method="GET" action="{{ url()->current() }}" id="cf-filtros" class="cf-filtros{{ $extrasAtivos ? ' aberto' : '' }}" role="search">
    <div class="cf-filtro cf-filtro-busca">
        <label for="cf-busca">Pesquisar</label>
        <input type="search" id="cf-busca" name="busca" value="{{ $req->query('busca') }}" placeholder="{{ $placeholder ?? 'Pesquisar' }}" autocomplete="off">
    </div>

    @foreach ($filtros as $f)
    @php $atual = (string) $req->query($f['nome'], $f['padrao'] ?? ''); @endphp
    <div class="cf-filtro cf-filtro-extra">
        <label for="cf-f-{{ $f['nome'] }}">{{ $f['rotulo'] }}</label>
        <select id="cf-f-{{ $f['nome'] }}" name="{{ $f['nome'] }}" class="cf-auto-enviar">
            @if (array_key_exists('todos', $f) ? $f['todos'] !== null : true)
            <option value="">{{ $f['todos'] ?? 'Todos' }}</option>
            @endif
            @foreach ($f['opcoes'] as $valor => $texto)
            <option value="{{ $valor }}" @selected($atual === (string) $valor)>{{ $texto }}</option>
            @endforeach
        </select>
    </div>
    @endforeach

    @if ($periodo)
    @if (isset($periodo['campo']))
    @php $campoAtual = (string) $req->query($periodo['campo']['nome'], $periodo['campo']['padrao'] ?? ''); @endphp
    <div class="cf-filtro cf-filtro-extra">
        <label for="cf-f-{{ $periodo['campo']['nome'] }}">Data de</label>
        <select id="cf-f-{{ $periodo['campo']['nome'] }}" name="{{ $periodo['campo']['nome'] }}">
            @foreach ($periodo['campo']['opcoes'] as $valor => $texto)
            <option value="{{ $valor }}" @selected($campoAtual === (string) $valor)>{{ $texto }}</option>
            @endforeach
        </select>
    </div>
    @endif
    <div class="cf-filtro cf-filtro-periodo cf-filtro-extra">
        <label for="cf-de">{{ $periodo['rotulo'] ?? 'Período' }}</label>
        <div class="cf-periodo">
            <input type="date" id="cf-de" name="de" value="{{ $req->query('de') }}" title="De" aria-label="De">
            <span>até</span>
            <input type="date" id="cf-ate" name="ate" value="{{ $req->query('ate') }}" title="Até" aria-label="Até">
        </div>
    </div>
    @endif

    <div class="cf-filtro cf-filtro-botoes">
        @if (count($filtros) || $periodo)
        <button type="button" class="button btn cf-filtros-toggle" aria-expanded="{{ $extrasAtivos ? 'true' : 'false' }}"
            onclick="var f=this.form;f.classList.toggle('aberto');this.setAttribute('aria-expanded',f.classList.contains('aberto'));">
            <span class="button__icon"><i class="bx bx-filter-alt"></i></span><span class="button__text2">Filtros{{ $extrasAtivos ? ' (' . $extrasAtivos . ')' : '' }}</span>
        </button>
        @endif
        <button type="submit" class="button btn btn-primary">
            <span class="button__icon"><i class="bx bx-search"></i></span><span class="button__text2">Filtrar</span>
        </button>
        @if ($temFiltro)
        <a href="{{ $limparUrl }}" class="button btn" title="Limpar busca e filtros">
            <span class="button__icon"><i class="bx bx-x"></i></span><span class="button__text2">Limpar</span>
        </a>
        @endif
    </div>
</form>
