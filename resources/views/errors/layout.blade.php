<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="theme-color" content="#1d1815" />
    <title>@yield('codigo') - @yield('titulo') | Café da Fazenda</title>
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo-cafe-fazenda-icone.png') }}" />
    <style>
        * { box-sizing: border-box; }
        html, body { margin: 0; height: 100%; }
        body {
            font-family: Inter, "Segoe UI", Roboto, Arial, sans-serif;
            background: #1d1815;
            background: radial-gradient(circle at 30% 20%, #3a2a1f 0%, #1d1815 60%);
            color: #f3ede6;
            display: flex; align-items: center; justify-content: center;
            padding: 24px;
        }
        .erro-card {
            background: #ffffff; color: #2b211b;
            border-radius: 22px; max-width: 520px; width: 100%;
            padding: 36px 32px 30px; text-align: center;
            box-shadow: 0 30px 80px rgba(0, 0, 0, .45);
        }
        .erro-card img { width: 110px; height: auto; margin-bottom: 10px; }
        .erro-codigo { font-size: 64px; font-weight: 800; line-height: 1; color: #8b5a2b; letter-spacing: 2px; margin: 6px 0 4px; }
        .erro-titulo { font-size: 22px; font-weight: 700; margin: 6px 0 10px; color: #5a3a1c; }
        .erro-texto { font-size: 15px; line-height: 1.55; color: #5b5048; margin: 0 0 24px; }
        .erro-acoes { display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; }
        .erro-btn {
            display: inline-block; padding: 11px 20px; border-radius: 10px;
            font-size: 14.5px; font-weight: 600; text-decoration: none; cursor: pointer; border: 0;
        }
        .erro-btn-principal { background: #8b5a2b; color: #fff; }
        .erro-btn-principal:hover { background: #6f4620; }
        .erro-btn-secundario { background: #f3ede6; color: #5a3a1c; }
        .erro-btn-secundario:hover { background: #e8ddd0; }
        .erro-rodape { margin-top: 22px; font-size: 12px; color: #9a8d82; }
    </style>
</head>
<body>
    <main class="erro-card" role="main">
        <img src="{{ asset('images/logo-cafe-fazenda.png') }}" alt="Café da Fazenda">
        <div class="erro-codigo">@yield('codigo')</div>
        <h1 class="erro-titulo">@yield('titulo')</h1>
        <p class="erro-texto">@yield('texto')</p>
        <div class="erro-acoes">
            @hasSection('acoes')
                @yield('acoes')
            @else
                <a class="erro-btn erro-btn-secundario" href="javascript:history.back()">Voltar</a>
                <a class="erro-btn erro-btn-principal" href="{{ url('/dashboard') }}">Ir para o início</a>
            @endif
        </div>
        <div class="erro-rodape">Café da Fazenda - Assistência técnica</div>
    </main>
</body>
</html>
