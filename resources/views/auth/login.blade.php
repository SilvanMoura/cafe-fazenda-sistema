<!DOCTYPE html>
<html lang="pt-br">
<?php header('Access-Control-Allow-Origin: *'); ?>

<head>
    <title>{{ config('app_name') }} </title>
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
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/cafe-fazenda-logo-sistema.png') }}" />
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
                <div class="alert alert-danger">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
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
                                            <img style="width: 100px; height: 100px;" src="{{ asset('images/cafe-fazenda-logo-sistema.png') }}" alt="Logo do café da fazenda">
                                        </div>
                                    </div>
                                    <div id="mcell">Versão: 1.0</div>

                                    <div class="input-field">
                                        <label class="fas fa-user" for="nome"></label>
                                        <input id="email" name="email" type="text" placeholder="Email">
                                    </div>
                                    <div class="input-field">
                                        <label class="fas fa-lock" for="password"></label>
                                        <input name="password" type="password" placeholder="Senha">
                                    </div>
                                    <div class="center"><button id="btn-acessar">Acessar</button></div>
                                    <div class="links-uteis">
                                        <a href="https://github.com/SilvanMoura">
                                            <p>{{ date('Y') }} &copy; Silvan Moura</p>
                                        </a>
                                    </div>
                                    <a href="#notification" id="call-modal" role="button" class="btn" data-toggle="modal" style="display: none">notification</a>
                                    <div id="notification" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                        <div class="modal-header">
                                            <h4 id="myModalLabel">Mensagem</h4>
                                        </div>
                                        <div class="modal-body">
                                            <h5 style="text-align: center" id="message">Os dados de acesso estão incorretos, por favor tente novamente!</h5>
                                        </div>
                                        <div class="modal-footer">
                                            <button class="btn btn-primary" data-dismiss="modal" aria-hidden="true">Fechar</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <a href="#notification" id="call-modal" role="button" class="btn" data-toggle="modal" style="display: none">notification</a>
                <div id="notification" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                    <div class="modal-header">
                        <h4 id="myModalLabel">Mensagem</h4>
                    </div>
                    <div class="modal-body">
                        <h5 style="text-align: center" id="message">Os dados de acesso estão incorretos, por favor tente novamente!</h5>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-primary" data-dismiss="modal" aria-hidden="true">Fechar</button>
                    </div>
                </div>

                <script src="{{ asset('js/bootstrap.min.js') }}"></script>
                <script src="{{ asset('js/validate.js') }}"></script>
                <script type="text/javascript">
                    $(document).ready(function() {
                        $('#email').focus();

                        $('#btn-acessar').on('click', function(e) {
                            e.preventDefault();

                            // Validação do formulário usando o plugin validate
                            if ($("#formLogin").valid()) {
                                var dados = $("#formLogin").serialize();

                                $(this).addClass('disabled');
                                $('#progress-acessar').removeClass('hide');
                                
                                $.ajax({
                                    type: "POST",
                                    url: "http://127.0.0.1:8000/login",
                                    data: dados,
                                    dataType: 'json',
                                    headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                    },
                                    success: function(data) {
                                        if (data.success === true) {
                                            window.location.href = "http://127.0.0.1:8000/dashboard";
                                        } else {
                                            $('#btn-acessar').removeClass('disabled');
                                            $('#progress-acessar').addClass('hide');

                                            $('#message').text(data.message || 'Os dados de acesso estão incorretos, por favor tente novamente!');
                                            $('#call-modal').trigger('click');
                                        }
                                    },
                                    error: function(xhr, status, error) {
                                        console.error("Erro na requisição AJAX:", error);
                                        // Adicione manipulação de erro conforme necessário
                                    },
                                    complete: function() {
                                        // Limpar qualquer indicação visual de loading, se necessário
                                    }
                                });
                            }
                        });

                        // ... (Seu código de validação existente aqui, remova submitHandler)
                    });
                </script>
            </form>
        </div>
    </div>
</body>

</html>