<!DOCTYPE html>
<html lang="pt-br">
<?php header('Access-Control-Allow-Origin: *'); ?>

<head>
    <title>Entrar - Café da Fazenda</title>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/bootstrap-responsive.min.css') }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --cf-primary: #8b5a2b; --cf-primary-600: #74481f; --cf-accent: #d98a2b; --cf-text: #1f1a16; --cf-muted: #857a70; --cf-border: #e7e2dc; }
        * { box-sizing: border-box; }
        html, body { height: 100%; }
        body { margin: 0; padding: 0 !important; font-family: "Inter", "Segoe UI", Roboto, Arial, sans-serif; color: var(--cf-text); background: #f4f2ef; }
        .main-login { display: grid; grid-template-columns: 1.1fr 1fr; min-height: 100vh; }
        .left-login {
            position: relative; overflow: hidden;
            display: flex; flex-direction: column; justify-content: center; gap: 14px;
            padding: 56px 64px;
            background: radial-gradient(1200px 600px at -10% -10%, #3a2a1f 0%, transparent 60%), linear-gradient(160deg, #241c17 0%, #15110e 100%);
            color: #f3ece5;
        }
        .left-login::after {
            content: ""; position: absolute; right: -120px; bottom: -120px; width: 360px; height: 360px; border-radius: 50%;
            background: radial-gradient(circle, rgba(217, 138, 43, .35), transparent 70%);
        }
        .h-one { margin: 0; font-size: 34px; font-weight: 700; line-height: 1.15; letter-spacing: -.02em; color: #fff; }
        .h-two { margin: 0; font-size: 17px; font-weight: 400; color: #cbbfb3; max-width: 460px; line-height: 1.5; }
        .left-login-image { width: 100%; max-width: 460px; margin-top: 28px; position: relative; z-index: 1; filter: drop-shadow(0 20px 40px rgba(0,0,0,.35)); }
        #loginbox { display: flex; align-items: center; justify-content: center; padding: 40px 24px; }
        #formLogin { width: 100%; max-width: 400px; margin: 0; }
        .right-login .container { width: auto; padding: 0; margin: 0; }
        .right-login .card {
            background: #fff; border: 1px solid var(--cf-border); border-radius: 18px;
            box-shadow: 0 1px 2px rgba(31,26,22,.05), 0 24px 60px rgba(31,26,22,.10);
            padding: 36px 32px 28px;
        }
        #newlog { display: flex; justify-content: center; margin-bottom: 6px; }
        #newlog img { width: 92px !important; height: 92px !important; object-fit: contain; border-radius: 20px; }
        #mcell { text-align: center; font-size: 12px; color: var(--cf-muted); margin-bottom: 26px; }
        .input-field { position: relative; margin-bottom: 14px; }
        .input-field label {
            position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
            color: var(--cf-muted); font-size: 15px; margin: 0; pointer-events: none;
        }
        .input-field input {
            width: 100%; height: 48px; margin: 0; padding: 10px 14px 10px 42px;
            border: 1px solid #d6cfc6; border-radius: 11px; background: #fff;
            font-family: inherit; font-size: 15px; color: var(--cf-text); box-shadow: none;
            transition: border-color .15s, box-shadow .15s;
        }
        .input-field input:focus { outline: none; border-color: var(--cf-primary); box-shadow: 0 0 0 4px rgba(139, 90, 43, .15); }
        .input-field input.error { border-color: #d23c3c; }
        label.error { position: static !important; transform: none !important; display: block; margin-top: 6px !important; font-size: 12px !important; color: #d23c3c !important; }
        .center { margin-top: 8px; }
        #btn-acessar {
            width: 100%; height: 48px; border: 0; border-radius: 11px;
            background: var(--cf-primary); color: #fff; font-family: inherit; font-size: 15px; font-weight: 600;
            cursor: pointer; transition: background .15s, transform .1s;
        }
        #btn-acessar:hover { background: var(--cf-primary-600); }
        #btn-acessar:active { transform: translateY(1px); }
        #btn-acessar.disabled { opacity: .6; pointer-events: none; }
        .links-uteis { text-align: center; margin-top: 22px; }
        .links-uteis a { color: var(--cf-muted); text-decoration: none; font-size: 12.5px; }
        .links-uteis p { margin: 0; }
        .login-erro { position: relative; display: block; background: #fdf1ef; border: 1px solid #f1c7c0; border-left: 4px solid #c8452f; color: #7a2617; border-radius: 11px; padding: 12px 34px 12px 14px; margin-bottom: 16px; font-size: 13.5px; line-height: 1.45; }
        .login-erro strong { display: block; font-size: 14px; margin-bottom: 2px; color: #a3321f; }
        .login-erro .close { position: absolute; top: 8px; right: 10px; float: none; font-size: 20px; line-height: 1; color: #a3321f; opacity: .7; text-decoration: none; }
        .login-erro .close:hover { opacity: 1; }
        .alert { border-radius: 10px; padding: 12px 16px; margin-bottom: 14px; }
        .modal { border: 0; border-radius: 16px; overflow: hidden; box-shadow: 0 24px 60px rgba(0,0,0,.25); font-family: inherit; }
        .modal-header { border-bottom: 1px solid var(--cf-border); padding: 16px 20px; }
        .modal-header h4 { margin: 0; font-size: 17px; font-weight: 700; }
        .modal-body h5 { font-size: 15px; font-weight: 500; line-height: 1.5; }
        .modal-footer { background: #faf8f6; border-top: 1px solid var(--cf-border); box-shadow: none; }
        .modal-footer .btn-primary { background: var(--cf-primary); border: 0; border-radius: 9px; text-shadow: none; padding: 8px 18px; }
        @media (max-width: 900px) {
            .main-login { grid-template-columns: 1fr; grid-template-rows: auto 1fr; }
            #loginbox { align-items: flex-start; }
            .left-login { padding: 32px 24px 28px; text-align: center; align-items: center; }
            .left-login-image { display: none; }
            .h-one { font-size: 24px; }
            .h-two { font-size: 15px; }
            #loginbox { padding: 28px 16px 40px; }
            .right-login .card { padding: 28px 22px 22px; }
        }
    </style>
    <link href="{{ asset('font-awesome/css/font-awesome.css') }}" rel="stylesheet" />
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo-cafe-fazenda-icone.png') }}" />
    <script src="{{ asset('js/jquery-1.12.4.min.js') }}"></script>
</head>

<body>
    <div class="main-login">
        <div class="left-login">
            <!-- Saudação -->
            <h1 class="h-one">
                <?php
                function saudacao($nome = '')
                {
                    $hora = date('H');
                    if ($hora >= 8 && $hora < 12) {
                        return 'Olá! Bom dia' . (empty($nome) ? '' : ', ' . $nome);
                    } elseif ($hora >= 12 && $hora < 18) {
                        return 'Olá! Boa tarde' . (empty($nome) ? '' : ', ' . $nome);
                    } else {
                        return 'Olá! Boa noite' . (empty($nome) ? '' : ', ' . $nome);
                    }
                }
                $login = 'bem-vindo';
                echo saudacao($login);

                ?>
            </h1>

            <h2 class="h-two"> Ao Sistema de Controle de Ordens de Serviço</h2>
            <img src="{{ asset('images/dashboard-animate.svg') }}" class="left-login-image" alt="Map-OS - Versão: {{ config('app_version') }}">
        </div>



        <div id="loginbox">
            <form class="form-vertical" id="formLogin">
                @csrf

                @if (session('error'))
                <div class="login-erro" role="alert">
                    <a href="#" class="close" aria-label="Fechar" onclick="this.parentNode.style.display='none';return false;">&times;</a>
                    {{ session('error') }}
                </div>
                @endif

                <div class="d-flex flex-column">
                    <div class="right-login">
                        <div class="container">
                            <div class="card">
                                <div class="content">
                                    <div id="newlog">
                                        <div>
                                            <img style="width: 100px; height: 120px; object-fit: contain;" src="{{ asset('images/logo-cafe-fazenda.png') }}" alt="Logo do café da fazenda">
                                        </div>
                                    </div>
                                    <div id="mcell">Versão: 1.0</div>

                                    <div id="login-erro" class="login-erro" role="alert" aria-live="assertive" style="display: none;">
                                        <a href="#" class="close" aria-label="Fechar">&times;</a>
                                        <strong id="login-erro-titulo">Não foi possível entrar</strong>
                                        <span id="login-erro-texto"></span>
                                    </div>

                                    <div class="input-field">
                                        <label class="fas fa-user" for="nome"></label>
                                        <input id="email" name="email" type="text" placeholder="Email" autocomplete="username">
                                    </div>
                                    <div class="input-field">
                                        <label class="fas fa-lock" for="password"></label>
                                        <input id="senha" name="password" type="password" placeholder="Senha" autocomplete="current-password">
                                    </div>
                                    <div class="center"><button type="submit" id="btn-acessar">Acessar</button></div>
                                    <div class="links-uteis">
                                        <a href="https://github.com/SilvanMoura">
                                            <p>{{ date('Y') }} &copy; Silvan Moura</p>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <script src="{{ asset('js/bootstrap.min.js') }}"></script>
                <script type="text/javascript">
                    $(function() {
                        var $btn = $('#btn-acessar');
                        var $erro = $('#login-erro');
                        var textoBotao = $btn.text();

                        // Fecha qualquer janela (modal) aberta antes de mostrar um erro
                        function fecharModais() {
                            $('.modal').addClass('hide fade').removeClass('in').hide();
                            $('.modal-backdrop').remove();
                        }

                        function mostrarErro(titulo, texto) {
                            fecharModais();
                            $('#login-erro-titulo').text(titulo);
                            $('#login-erro-texto').text(texto);
                            $erro.stop(true, true).fadeIn(150);
                        }

                        function esconderErro() { $erro.hide(); }

                        function liberarBotao() { $btn.removeClass('disabled').prop('disabled', false).text(textoBotao); }

                        function mensagemDoErro(xhr) {
                            var msg = (xhr.responseJSON && xhr.responseJSON.message) ? String(xhr.responseJSON.message) : '';
                            switch (xhr.status) {
                                case 0:
                                    return ['Sem conexão', 'Não foi possível falar com o sistema. Confira a internet e tente de novo.'];
                                case 422:
                                    var segundos = msg.match(/(\d+)\s*(seconds|segundos)/i);
                                    if (segundos) {
                                        return ['Muitas tentativas', 'Por segurança, aguarde ' + segundos[1] + ' segundos e tente de novo.'];
                                    }
                                    return ['Não foi possível entrar', 'E-mail ou senha incorretos. Confira os dados e tente de novo.'];
                                case 419:
                                    return ['Página expirada', 'A página ficou aberta muito tempo. Ela será recarregada; depois é só entrar de novo.'];
                                case 429:
                                    return ['Muitas tentativas', 'Aguarde um minuto e tente de novo.'];
                                case 500:
                                    return ['Erro no sistema', 'Algo deu errado do nosso lado. Tente de novo em instantes.'];
                                case 503:
                                    return ['Sistema em manutenção', 'O sistema está em manutenção. Tente de novo em alguns minutos.'];
                                default:
                                    return ['Não foi possível entrar', 'Erro ' + xhr.status + '. Tente de novo.'];
                            }
                        }

                        $('#email').focus();
                        $('#formLogin').on('input', 'input', esconderErro);
                        $('#login-erro .close').on('click', function(e) { e.preventDefault(); esconderErro(); });

                        $('#formLogin').on('submit', function(e) {
                            e.preventDefault();
                            if ($btn.hasClass('disabled')) return;

                            var email = $.trim($('#email').val());
                            var senha = $('#senha').val();
                            if (!email || !senha) {
                                mostrarErro('Preencha os campos', 'Informe o e-mail e a senha para entrar.');
                                $(!email ? '#email' : '#senha').focus();
                                return;
                            }

                            esconderErro();
                            $btn.addClass('disabled').prop('disabled', true).text('Entrando...');

                            $.ajax({
                                type: 'POST',
                                url: '/login',
                                data: $('#formLogin').serialize(),
                                dataType: 'json',
                                headers: { 'Accept': 'application/json' },
                                success: function(data) {
                                    if (data && data.success === true) {
                                        window.location.href = '/dashboard';
                                        return;
                                    }
                                    liberarBotao();
                                    mostrarErro('Não foi possível entrar', (data && data.message) || 'E-mail ou senha incorretos. Confira os dados e tente de novo.');
                                },
                                error: function(xhr) {
                                    liberarBotao();
                                    var m = mensagemDoErro(xhr);
                                    mostrarErro(m[0], m[1]);
                                    if (xhr.status === 419) {
                                        setTimeout(function() { window.location.reload(); }, 2500);
                                    } else {
                                        $('#senha').val('').focus();
                                    }
                                }
                            });
                        });
                    });
                </script>
            </form>
        </div>
    </div>
</body>

</html>