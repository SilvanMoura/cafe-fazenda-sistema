<!DOCTYPE html>
<html lang="pt-br">

<head>
    <title>Dashboard - Café da Fazenda</title>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="theme-color" content="#1d1815" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo-cafe-fazenda-icone.png') }}" />
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/bootstrap-responsive.min.css') }}" />
    <link href="{{ asset('font-awesome/css/font-awesome.css') }}" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/fullcalendar.css') }}" />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.1/css/boxicons.min.css' rel='stylesheet'>
    <script type="text/javascript" src="{{ asset('js/jquery-1.12.4.min.js') }}"></script>
    <script type="text/javascript">
        // Envia o token de segurança (CSRF) em todas as requisições AJAX das telas.
        // Sem ele, várias ações (POST/PUT/DELETE) eram recusadas pelo Laravel (erro 419).
        $.ajaxSetup({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
        });

        // Fecha todas as janelas (modais) abertas. Usado antes de qualquer mensagem de erro.
        window.fecharModais = function() {
            $('.modal').addClass('hide fade');
            $('.modal-backdrop').remove();
        };

        // Mensagens de erro em português para as respostas padrão do Laravel.
        function mensagemErroPadrao(xhr) {
            var padrao = {
                0: 'Sem conexão com o servidor. Verifique a internet e tente de novo.',
                401: 'Sua sessão terminou. Entre no sistema de novo.',
                403: 'Você não tem permissão para fazer isso.',
                404: 'Registro não encontrado. Ele pode ter sido excluído.',
                405: 'Ação não permitida.',
                419: 'Sua sessão expirou. Recarregue a página (F5) e tente de novo.',
                422: 'Confira os campos preenchidos.',
                429: 'Muitas tentativas seguidas. Aguarde um pouco e tente de novo.',
                500: 'Erro no servidor ao salvar. Tente de novo; se continuar, avise o suporte.',
                503: 'Sistema em manutenção. Tente de novo em alguns minutos.'
            };
            var json = xhr.responseJSON;
            // Erros de validação: mostra todos os campos com problema, um por linha.
            if (xhr.status === 422 && json && json.errors && typeof json.errors === 'object') {
                var lista = [];
                $.each(json.errors, function(_, msgs) {
                    $.each([].concat(msgs), function(_, m) { if (m && lista.indexOf(m) === -1) lista.push(m); });
                });
                if (lista.length) return lista.join('\n');
            }
            var msgLaravel = json && json.message;
            var genericas = ['CSRF token mismatch.', 'Unauthenticated.', 'Server Error', 'Not Found', 'This action is unauthorized.', 'Too Many Attempts.', 'Service Unavailable', ''];
            if (msgLaravel && genericas.indexOf(msgLaravel) === -1 && !/^SQLSTATE|No query results/.test(msgLaravel)) {
                return msgLaravel;
            }
            return padrao[xhr.status] || ('Erro ' + xhr.status + '. Tente de novo.');
        }

        // Em todo erro de AJAX: fecha as janelas abertas e troca a mensagem técnica por uma em português,
        // antes de a tela mostrar o aviso de erro.
        $.ajaxPrefilter(function(options) {
            var originais = options.error ? [].concat(options.error) : [];
            options.error = function(xhr) {
                window.fecharModais();
                var msg = mensagemErroPadrao(xhr);
                xhr.responseJSON = $.extend({}, xhr.responseJSON || {}, { message: msg });
                var args = arguments, ctx = this;
                $.each(originais, function(_, fn) { if (typeof fn === 'function') fn.apply(ctx, args); });
            };
        });

        // Qualquer aviso de erro (SweetAlert2) fecha as janelas abertas antes de aparecer.
        $(function() {
            if (window.Swal && Swal.fire && !Swal.__fechaModais) {
                var fireOriginal = Swal.fire;
                Swal.fire = function(opcoes) {
                    var icone = (opcoes && typeof opcoes === 'object') ? opcoes.icon : arguments[2];
                    if (icone === 'error' || icone === 'warning') {
                        window.fecharModais();
                    }
                    return fireOriginal.apply(this, arguments);
                };
                Swal.__fechaModais = true;
            }
        });

        // Botões "Cancelar" e "×" das janelas (modais): sempre fecham a janela.
        // As janelas abrem tirando as classes "hide fade"; aqui elas voltam.
        $(document).on('click', '.modal [data-dismiss="modal"], .modal .close', function(e) {
            e.preventDefault();
            $(this).closest('.modal').addClass('hide fade');
        });
    </script>
    <script type="text/javascript" src="{{ asset('js/shortcut.js') }}"></script>
    <script type="text/javascript" src="{{ asset('js/funcoesGlobal.js') }}"></script>
    <script type="text/javascript" src="{{ asset('js/datatables.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('js/sweetalert.min.js') }}"></script>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

    <script type="text/javascript">
        shortcut.add("escape", function() {
            location.href = '/';
        });
        // Add other shortcut functions here...
        window.BaseUrl = "/";
    </script>

    <script language="javascript" type="text/javascript" src="{{ asset('js/dist/jquery.jqplot.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('js/dist/plugins/jqplot.pieRenderer.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('js/dist/plugins/jqplot.donutRenderer.min.js') }}"></script>
    <script src="{{ asset('js/fullcalendar.min.js')}}"></script>
    <script src="{{ asset('js/fullcalendar/locales/pt-br.js') }}"></script>

    <link href="{{ asset('css/fullcalendar.min.css') }}" rel='stylesheet' />
    <link rel="stylesheet" type="text/css" href="{{ asset('js/dist/jquery.jqplot.min.css') }}" />

    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.7.0/dist/chart.min.js"></script>

    <!-- Inclua o Bootstrap JS -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>

    <!-- Tema visual do sistema (sempre por último) -->
    <link rel="stylesheet" href="{{ asset('css/oficina.css') }}?v={{ @filemtime(public_path('css/oficina.css')) }}" />
</head>

<body class="cf-app">

    <!--sidebar-menu-->
    <aside id="sidebar" class="cf-sidebar menu-closed" aria-label="Menu principal">

        <a href="#" class="visible-phone cf-sidebar-toggle" title="Mostrar/esconder menu" aria-label="Mostrar/esconder menu">
            <div class="mode">
                <div class="moon-menu">
                    <i class='bx bx-chevron-right iconX open-2'></i>
                    <i class='bx bx-chevron-left iconX close-2'></i>
                </div>
            </div>
        </a>
        <div class="cf-brand-wrap">
        <a href="/dashboard" class="cf-brand" title="Início">
            <img src="{{ asset('images/logo-cafe-fazenda.png') }}" alt="Logo Café da Fazenda">
            <span>
                <strong>Café da Fazenda</strong>
                <small>Assistência técnica</small>
            </span>
        </a>
        </div>

        <nav class="cf-nav">
            <div class="cf-nav-label">Menu</div>
            <ul class="menu-links">
                <li class="{{ request()->is('dashboard', 'minhaConta') ? 'active' : '' }}">
                    <a title="Início" href="/dashboard">
                        <i class='bx bx-home-alt'></i>
                        <span class="title">Início</span>
                        <span class="title-tooltip">Início</span>
                    </a>
                </li>

                <li class="{{ request()->is('clientes', 'clientes/*') ? 'active' : '' }}">
                    <a title="Clientes" href="/clientes">
                        <i class='bx bx-user'></i>
                        <span class="title">Clientes</span>
                        <span class="title-tooltip">Clientes</span>
                    </a>
                </li>

                <li class="{{ request()->is('produtos', 'produtos/*') ? 'active' : '' }}">
                    <a title="Produtos" href="/produtos">
                        <i class="bx bx-basket"></i>
                        <span class="title">Produtos</span>
                        <span class="title-tooltip">Produtos</span>
                    </a>
                </li>

                <!-- <li class="<?php if (isset($menuServicos)) {
                                echo 'active';
                            } ?>">
                    <a title="Serviços" href="/servicos">
                        <i class='bx bx-wrench'></i>
                        <span class="title">Serviços</span>
                        <span class="title-tooltip">Serviços</span>
                    </a>
                </li> -->

                <!-- <li class="<?php if (isset($menuVendas)) {
                                    echo 'active';
                                } ?>">
                    <a title="Ordens" href="ordens">
                        <i class='bx bx-list-alt'></i>
                        <span class="title">Ordens</span>
                        <span class="title-tooltip">Ordens</span>
                    </a>
                </li> -->

                <li class="{{ request()->is('os', 'os/*') ? 'active' : '' }}">
                    <a title="Ordens de Serviço" href="/os">
                        <i class='bx bx-file'></i>
                        <span class="title">Ordens</span>
                        <span class="title-tooltip">Ordens</span>
                    </a>
                </li>

                <li class="{{ request()->is('garantias', 'garantias/*') ? 'active' : '' }}">
                    <a title="Garantias" href="/garantias">
                        <i class='bx bx-receipt'></i>
                        <span class="title">Garantias</span>
                        <span class="title-tooltip">Garantias</span>
                    </a>
                </li>

                <li class="{{ request()->is('maquinas', 'maquinas/*', 'maquinas-adicionar', 'historico/*') ? 'active' : '' }}">
                    <a title="Máquinas" href="/maquinas">
                        <i class="bx bx-cart"></i>
                        <span class="title">Máquinas</span>
                        <span class="title-tooltip">Máquinas</span>
                    </a>
                </li>

                <li class="{{ request()->is('maquinas-loja', 'maquinas-loja/*') ? 'active' : '' }}">
                    <a title="Máquinas da loja" href="/maquinas-loja">
                        <i class="bx bx-store"></i>
                        <span class="title">Máquinas da loja</span>
                        <span class="title-tooltip">Máquinas da loja</span>
                    </a>
                </li>

                <li class="{{ request()->is('metricas', 'metricas/*') ? 'active' : '' }}">
                    <a title="Métricas" href="/metricas">
                        <i class="bx bx-line-chart"></i>
                        <span class="title">Métricas</span>
                        <span class="title-tooltip">Métricas</span>
                    </a>
                </li>

                <!-- <li class="<?php if (isset($menuArquivos)) {
                                echo 'active';
                            } ?>">
                    <a title="Máquinas Explodidas" href="/maquinas-explodidas">
                        <i class="bx bxs-file"></i>
                        <span class="title">Máquinas Explodidas</span>
                        <span class="title-tooltip">Máquinas Explodidas</span>
                    </a>
                </li> -->
            </ul>
        </nav>

        <div class="cf-logout botton-content">
            <form method="post" action="/logout">
                @csrf
                <ul>
                    <li>
                        <button type="submit" title="Sair">
                            <i class='bx bx-log-out-circle'></i>
                            <span class="title">Sair</span>
                            <span class="title-tooltip">Sair</span>
                        </button>
                    </li>
                </ul>
            </form>
        </div>
    </aside>
    <div class="cf-overlay" id="cf-overlay"></div>
    <!--End sidebar-menu-->

    <div class="cf-main">
        <!--top-Header-menu-->
        <header class="cf-topbar" id="content-header">
            <div id="breadcrumb" class="cf-breadcrumb">
                <a href="/dashboard" title="Início">Início</a>

                @if(request()->segment(1) !== null)
                <a href="{{ '/' . request()->segment(1) }}" class="{{ request()->segment(2) === null ? 'current' : '' }}" title="{{ ucfirst(request()->segment(1)) }}">
                    {{ ucfirst(request()->segment(1)) }}
                </a>

                @if(request()->segment(2) !== null)
                <a href="{{ '/' . request()->segment(1) . '/' . request()->segment(2) . '/' . request()->segment(3) }}" class="current" title="{{ ucfirst(request()->segment(2)) }}">
                    {{ ucfirst(request()->segment(2)) }}
                </a>
                @endif
                @endif
            </div>

            <div class="cf-topbar-right">
                {{-- Relatórios (oculto a pedido; para mostrar de novo, remova este comentário Blade)
                <!-- Relatórios -->
                <div class="cf-dropdown navebarn">
                    <ul class="nav">
                        <li class="dropdown">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown" title="Relatórios">
                                <i class='bx bx-pie-chart-alt-2'></i><span class="text cf-hide-sm">Relatórios</span>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a href="/relatorios/os">Ordens de Serviço</a></li>
                                <li><a href="/relatorios/maquinas">Maquinas</a></li>
                            </ul>
                        </li>
                    </ul>
                </div>
                --}}

                <!-- New User -->
                <div id="userr" class="cf-user">
                    <div class="user-names userT0">
                        <?php
                        if (!function_exists('saudacao')) {
                        function saudacao()
                        {
                            $hora = date('H');
                            if ($hora >= 8 && $hora < 12) {
                                return 'Bom dia ';
                            } else {
                                return 'Boa tarde ';
                            }
                        }
                        }

                        $login = '';
                        echo saudacao($login); // Irá retornar conforme o horário
                        ?>
                    </div>
                    <div class="profile">
                        <div class="profile-img">
                            <a href="/minhaConta" title="Minha conta">
                                <img src="{{ asset('images/User.png') }}" alt="Minha conta">
                            </a>
                        </div>
                    </div>
                </div>
                <!-- End User -->
            </div>
        </header>

        <!--start-top-serch-->
        <div style="display: none" id="search">
            <form action="mapos/pesquisar">
                <input type="text" name="termo" placeholder="Pesquisar..." />
                <button type="submit" class="tip-bottom" title="Pesquisar"><i class="fas fa-search fa-white"></i></button>
            </form>
        </div>
        <!--close-top-serch-->

        <main id="content" class="cf-content">
            <div class="container-flu">
                <div class="row-fluid">
                    <div class="span12">
                        @if($var = session()->get('success'))
                        <script>
                            swal("Sucesso!", "<?php echo str_replace('"', '', $var); ?>", "success");
                        </script>
                        @endif

                        @if($var = session()->get('error'))
                        <script>
                            swal("Falha!", "<?php echo str_replace('"', '', $var); ?>", "error");
                        </script>
                        @endif

                        @isset($view)
                        {{ view($view)->render() }}
                        @endisset

                        @yield('content')
                    </div>
                </div>
            </div>
        </main>

        <footer id="footer" class="cf-footer">
            <a class="pecolor" href="https://github.com/SilvanMoura" target="_blank">
                <?= date('Y'); ?> &copy; Silvan Moura - Café da Fazenda - Versão: 1.0
            </a>
        </footer>
        <!--end-Footer-part-->
    </div>

    <script src="{{ asset('js/matrix.js') }}"></script>
    <script type="text/javascript">
        // Celular: tocar fora do menu aberto fecha o menu (somente visual)
        (function() {
            var overlay = document.getElementById('cf-overlay');
            if (overlay) overlay.addEventListener('click', function() {
                var sb = document.getElementById('sidebar');
                if (sb) sb.classList.remove('open');
            });
        })();
    </script>
</body>
<script type="text/javascript">
    $(document).ready(function() {
        var dataTableEnabled = '1';
        // Listagens com busca/paginação padrão do sistema (data-paginacao="servidor") não usam o DataTable.
        if (dataTableEnabled == '1' && $('#tabela').length && !$('#tabela').is('[data-paginacao="servidor"], [data-sem-datatable]')) {
            $('#tabela').dataTable({
                "ordering": false,
                "language": {
                    "url": "{{ asset('js/dataTable_pt-br.json') }}"
                }
            });
        }
    });
</script>

</html>
