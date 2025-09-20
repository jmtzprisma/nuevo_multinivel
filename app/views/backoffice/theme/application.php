<?php
$act_uri = $this->uri->segment(2, 0);
$lastsec = $this->uri->total_segments();
$act_uri_submenu = $this->uri->segment($lastsec);
$act_uri_submenu = $this->uri->segment(3, 0);
if (!$act_uri)  $act_uri = 'home';
while (is_numeric($act_uri_submenu)) :
    --$lastsec;
    $act_uri_submenu = $this->uri->segment($lastsec);
endwhile;

$user = User::find_by_id($this->user->id);
//$user->last_activity = date("Y-m-d H:i:s");
$user->save();

$last_activity = $user;
//$last_activity->last_activity = date("Y-m-d H:i:s");
$last_activity->save();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="icon" type="image/png" href="<?= base_url('favicon.png'); ?>" />
    <title>BackOffice | <?= $this->settings->company_name; ?></title>


    <link href="<?= base_url('assets/vendors/bower_components/select2/dist/css/select2.min.css'); ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/vendors/bower_components/material-design-iconic-font/dist/css/material-design-iconic-font.min.css'); ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/vendors/bower_components/animate.css/animate.min.css'); ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/vendors/bower_components/jquery.scrollbar/jquery.scrollbar.css'); ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/vendors/bower_components/fullcalendar/dist/fullcalendar.min.css'); ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/css2/binario.css'); ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/plugins/sweetalert/sweetalert.css') ?>" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/zwicon/zwicon.min.css'); ?>" rel="stylesheet" type="text/css" />


    <!-- App styles -->
    <link rel="stylesheet" href="<?= base_url('assets/css/app.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="https://use.fontawesome.com/releases/v5.0.6/css/all.css" rel="stylesheet">

    <style>
        @keyframes swing {
            0% {
                transform: rotate(0deg);
            }

            10% {
                transform: rotate(10deg);
            }

            30% {
                transform: rotate(0deg);
            }

            40% {
                transform: rotate(-10deg);
            }

            50% {
                transform: rotate(0deg);
            }

            60% {
                transform: rotate(5deg);
            }

            70% {
                transform: rotate(0deg);
            }

            80% {
                transform: rotate(-5deg);
            }

            100% {
                transform: rotate(0deg);
            }
        }

        @keyframes sonar {
            0% {
                transform: scale(0.9);
                opacity: 1;
            }

            100% {
                transform: scale(2);
                opacity: 0;
            }
        }

        body {
            font-size: 0.9rem;
        }

        .page-wrapper .sidebar-wrapper,
        .sidebar-wrapper .sidebar-brand>a,
        .sidebar-wrapper .sidebar-dropdown>a:after,
        .sidebar-wrapper .sidebar-menu .sidebar-dropdown .sidebar-submenu li a:before,
        .sidebar-wrapper ul li a i,
        .page-wrapper .page-content,
        .sidebar-wrapper .sidebar-search input.search-menu,
        .sidebar-wrapper .sidebar-search .input-group-text,
        .sidebar-wrapper .sidebar-menu ul li a,
        #show-sidebar,
        #close-sidebar {
            -webkit-transition: all 0.3s ease;
            -moz-transition: all 0.3s ease;
            -ms-transition: all 0.3s ease;
            -o-transition: all 0.3s ease;
            transition: all 0.3s ease;

            z-index: 99999 !important;
        }

        /*----------------page-wrapper----------------*/

        .page-wrapper {
            height: 100vh;
        }

        .page-wrapper .theme {
            width: 40px;
            height: 40px;
            display: inline-block;
            border-radius: 4px;
            margin: 2px;
        }

        .page-wrapper .theme.chiller-theme {
            background: #1e2229;
        }

        /*----------------toggeled sidebar----------------*/

        .page-wrapper.toggled .sidebar-wrapper {
            left: 0px;
        }

        @media screen and (min-width: 768px) {
            .page-wrapper.toggled .page-content {
                padding-left: 300px;
            }
        }

        /*----------------show sidebar button----------------*/
        #show-sidebar {
            position: fixed;
            left: 0;
            top: 10px;
            border-radius: 0 4px 4px 0px;
            width: 35px;
            transition-delay: 0.3s;
        }

        .page-wrapper.toggled #show-sidebar {
            left: -40px;
        }

        /*----------------sidebar-wrapper----------------*/

        .sidebar-wrapper {
            width: 260px;
            height: 100%;
            max-height: 100%;
            position: fixed;
            top: 0;
            left: -300px;
            z-index: 999;
        }

        .sidebar-wrapper ul {
            list-style-type: none;
            padding: 0;
            margin: 0;
        }

        .sidebar-wrapper a {
            text-decoration: none;
        }

        /*----------------sidebar-content----------------*/

        .sidebar-content {
            max-height: calc(100% - 30px);
            height: calc(100% - 30px);
            overflow-y: auto;
            position: relative;
        }

        .sidebar-content.desktop {
            overflow-y: hidden;
        }

        /*--------------------sidebar-brand----------------------*/

        .sidebar-wrapper .sidebar-brand {
            padding: 10px 20px;
            display: flex;
            align-items: center;
        }

        .sidebar-wrapper .sidebar-brand>a {
            text-transform: uppercase;
            font-weight: bold;
            flex-grow: 1;
        }

        .sidebar-wrapper .sidebar-brand #close-sidebar {
            cursor: pointer;
            font-size: 20px;
        }

        /*--------------------sidebar-header----------------------*/

        .sidebar-wrapper .sidebar-header {
            padding: 20px;
            overflow: hidden;
        }

        .sidebar-wrapper .sidebar-header .user-pic {
            float: left;
            width: 60px;
            padding: 2px;
            border-radius: 12px;
            margin-right: 15px;
            overflow: hidden;
        }

        .sidebar-wrapper .sidebar-header .user-pic img {
            object-fit: cover;
            height: 100%;
            width: 100%;
        }

        .sidebar-wrapper .sidebar-header .user-info {
            float: left;
        }

        .sidebar-wrapper .sidebar-header .user-info>span {
            display: block;
        }

        .sidebar-wrapper .sidebar-header .user-info .user-role {
            font-size: 12px;
        }

        .sidebar-wrapper .sidebar-header .user-info .user-status {
            font-size: 11px;
            margin-top: 4px;
        }

        .sidebar-wrapper .sidebar-header .user-info .user-status i {
            font-size: 8px;
            margin-right: 4px;
            color: #5cb85c;
        }

        /*-----------------------sidebar-search------------------------*/

        .sidebar-wrapper .sidebar-search>div {
            padding: 10px 20px;
        }

        /*----------------------sidebar-menu-------------------------*/

        .sidebar-wrapper .sidebar-menu {
            padding-bottom: 10px;
        }

        .sidebar-wrapper .sidebar-menu .header-menu span {
            font-weight: bold;
            font-size: 14px;
            padding: 15px 20px 5px 20px;
            display: inline-block;
        }

        .sidebar-wrapper .sidebar-menu ul li a {
            display: inline-block;
            width: 100%;
            text-decoration: none;
            position: relative;
            padding: 8px 30px 8px 20px;
        }

        .sidebar-wrapper .sidebar-menu ul li a i {
            margin-right: 10px;
            font-size: 12px;
            width: 30px;
            height: 30px;
            line-height: 30px;
            text-align: center;
            border-radius: 4px;
        }

        .sidebar-wrapper .sidebar-menu ul li a:hover>i::before {
            display: inline-block;
            animation: swing ease-in-out 0.5s 1 alternate;
        }

        .sidebar-wrapper .sidebar-menu .sidebar-dropdown>a:after {
            font-family: "Font Awesome 5 Free";
            font-weight: 900;
            content: "\f105";
            font-style: normal;
            display: inline-block;
            font-style: normal;
            font-variant: normal;
            text-rendering: auto;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            text-align: center;
            background: 0 0;
            position: absolute;
            right: 15px;
            top: 14px;
        }

        .sidebar-wrapper .sidebar-menu .sidebar-dropdown .sidebar-submenu ul {
            padding: 5px 0;
        }

        .sidebar-wrapper .sidebar-menu .sidebar-dropdown .sidebar-submenu li {
            padding-left: 25px;
            font-size: 13px;
        }

        .sidebar-wrapper .sidebar-menu .sidebar-dropdown .sidebar-submenu li a:before {
            content: "\f111";
            font-family: "Font Awesome 5 Free";
            font-weight: 400;
            font-style: normal;
            display: inline-block;
            text-align: center;
            text-decoration: none;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            margin-right: 10px;
            font-size: 8px;
        }

        .sidebar-wrapper .sidebar-menu ul li a span.label,
        .sidebar-wrapper .sidebar-menu ul li a span.badge {
            float: right;
            margin-top: 8px;
            margin-left: 5px;
        }

        .sidebar-wrapper .sidebar-menu .sidebar-dropdown .sidebar-submenu li a .badge,
        .sidebar-wrapper .sidebar-menu .sidebar-dropdown .sidebar-submenu li a .label {
            float: right;
            margin-top: 0px;
        }

        .sidebar-wrapper .sidebar-menu .sidebar-submenu {
            display: none;
        }

        .sidebar-wrapper .sidebar-menu .sidebar-dropdown.active>a:after {
            transform: rotate(90deg);
            right: 17px;
        }

        /*--------------------------side-footer------------------------------*/

        .sidebar-footer {
            position: absolute;
            width: 100%;
            bottom: 0;
            display: flex;
        }

        .sidebar-footer>a {
            flex-grow: 1;
            text-align: center;
            height: 30px;
            line-height: 30px;
            position: relative;
        }

        .sidebar-footer>a .notification {
            position: absolute;
            top: 0;
        }

        .badge-sonar {
            display: inline-block;
            background: #980303;
            border-radius: 50%;
            height: 8px;
            width: 8px;
            position: absolute;
            top: 0;
        }

        .badge-sonar:after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            border: 2px solid #980303;
            opacity: 0;
            border-radius: 50%;
            width: 100%;
            height: 100%;
            animation: sonar 1.5s infinite;
        }

        /*--------------------------page-content-----------------------------*/

        .page-wrapper .page-content {
            display: inline-block;
            width: 100%;
            padding-left: 0px;
            padding-top: 20px;
        }

        .page-wrapper .page-content>div {
            padding: 20px 40px;
        }

        .page-wrapper .page-content {
            overflow-x: hidden;
        }

        /*------scroll bar---------------------*/

        ::-webkit-scrollbar {
            width: 5px;
            height: 7px;
        }

        ::-webkit-scrollbar-button {
            width: 0px;
            height: 0px;
        }

        ::-webkit-scrollbar-thumb {
            background: #525965;
            border: 0px none #ffffff;
            border-radius: 0px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #525965;
        }

        ::-webkit-scrollbar-thumb:active {
            background: #525965;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
            border: 0px none #ffffff;
            border-radius: 50px;
        }

        ::-webkit-scrollbar-track:hover {
            background: transparent;
        }

        ::-webkit-scrollbar-track:active {
            background: transparent;
        }

        ::-webkit-scrollbar-corner {
            background: transparent;
        }


        /*-----------------------------chiller-theme-------------------------------------------------*/

        .chiller-theme .sidebar-wrapper {
            background: #31353D;
        }

        .chiller-theme .sidebar-wrapper .sidebar-header,
        .chiller-theme .sidebar-wrapper .sidebar-search,
        .chiller-theme .sidebar-wrapper .sidebar-menu {
            border-top: 1px solid #3a3f48;
        }

        .chiller-theme .sidebar-wrapper .sidebar-search input.search-menu,
        .chiller-theme .sidebar-wrapper .sidebar-search .input-group-text {
            border-color: transparent;
            box-shadow: none;
        }

        .chiller-theme .sidebar-wrapper .sidebar-header .user-info .user-role,
        .chiller-theme .sidebar-wrapper .sidebar-header .user-info .user-status,
        .chiller-theme .sidebar-wrapper .sidebar-search input.search-menu,
        .chiller-theme .sidebar-wrapper .sidebar-search .input-group-text,
        .chiller-theme .sidebar-wrapper .sidebar-brand>a,
        .chiller-theme .sidebar-wrapper .sidebar-menu ul li a,
        .chiller-theme .sidebar-footer>a {
            color: #818896;
        }

        .chiller-theme .sidebar-wrapper .sidebar-menu ul li:hover>a,
        .chiller-theme .sidebar-wrapper .sidebar-menu .sidebar-dropdown.active>a,
        .chiller-theme .sidebar-wrapper .sidebar-header .user-info,
        .chiller-theme .sidebar-wrapper .sidebar-brand>a:hover,
        .chiller-theme .sidebar-footer>a:hover i {
            color: #b8bfce;
        }

        .page-wrapper.chiller-theme.toggled #close-sidebar {
            color: #bdbdbd;
        }

        .page-wrapper.chiller-theme.toggled #close-sidebar:hover {
            color: #ffffff;
        }

        .chiller-theme .sidebar-wrapper ul li:hover a i,
        .chiller-theme .sidebar-wrapper .sidebar-dropdown .sidebar-submenu li a:hover:before,
        .chiller-theme .sidebar-wrapper .sidebar-search input.search-menu:focus+span,
        .chiller-theme .sidebar-wrapper .sidebar-menu .sidebar-dropdown.active a i {
            color: #16c7ff;
            text-shadow: 0px 0px 10px rgba(22, 199, 255, 0.5);
        }

        .chiller-theme .sidebar-wrapper .sidebar-menu ul li a i,
        .chiller-theme .sidebar-wrapper .sidebar-menu .sidebar-dropdown div,
        .chiller-theme .sidebar-wrapper .sidebar-search input.search-menu,
        .chiller-theme .sidebar-wrapper .sidebar-search .input-group-text {
            background: #3a3f48;
        }

        .chiller-theme .sidebar-wrapper .sidebar-menu .header-menu span {
            color: #6c7b88;
        }

        .chiller-theme .sidebar-footer {
            background: #3a3f48;
            box-shadow: 0px -1px 5px #282c33;
            border-top: 1px solid #464a52;
        }

        .chiller-theme .sidebar-footer>a:first-child {
            border-left: none;
        }

        .chiller-theme .sidebar-footer>a:last-child {
            border-right: none;
        }

        .alert-secondary {
            background-color: rgb(155 155 155 / 95%);
            border-color: #fff;
        }
    </style>
    <script type="text/javascript" src="<?= base_url('assets/vendors/bower_components/jquery/dist/jquery.min.js'); ?>"></script>

    <script>
        $(function() {
            let lang_es = {
                searchPlaceholder: "Buscar resultados",
                "sProcessing": "Procesando...",
                "sLengthMenu": "Mostrar _MENU_ registros",
                "sZeroRecords": "No se encontraron resultados",
                "sEmptyTable": "Ningún dato disponible en esta tabla",
                "sInfo": "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
                "sInfoEmpty": "Mostrando registros del 0 al 0 de un total de 0 registros",
                "sInfoFiltered": "(filtrado de un total de _MAX_ registros)",
                "sInfoPostFix": "",
                "sSearch": "Buscar:",
                "sUrl": "",
                "sInfoThousands": ",",
                "sLoadingRecords": "Cargando...",
                "oPaginate": {
                    "sFirst": "Primero",
                    "sLast": "Último",
                    "sNext": "Siguiente",
                    "sPrevious": "Anterior"
                },
                "oAria": {
                    "sSortAscending": ": Activar para ordenar la columna de manera ascendente",
                    "sSortDescending": ": Activar para ordenar la columna de manera descendente"
                }
            };
            let lang_en = {
                searchPlaceholder: "Search for results",
                "sEmptyTable": "No data available in table",
                "sInfo": "Showing _START_ to _END_ of _TOTAL_ entries",
                "sInfoEmpty": "Showing 0 to 0 of 0 entries",
                "sInfoFiltered": "(filtered from _MAX_ total entries)",
                "sInfoPostFix": "",
                "sInfoThousands": ",",
                "sLengthMenu": "Show _MENU_ entries",
                "sLoadingRecords": "Loading...",
                "sProcessing": "Processing...",
                "sSearch": "Search:",
                "sZeroRecords": "No matching records found",
                "oPaginate": {
                    "sFirst": "First",
                    "sLast": "Last",
                    "sNext": "Next",
                    "sPrevious": "Previous"
                },
                "oAria": {
                    "sSortAscending": ": activate to sort column ascending",
                    "sSortDescending": ": activate to sort column descending"
                }
            };
            let lang_br = {
                searchPlaceholder: "Pesquisar resultados",
                "sEmptyTable": "Nenhum registro encontrado",
                "sInfo": "Mostrando de _START_ até _END_ de _TOTAL_ registros",
                "sInfoEmpty": "Mostrando 0 até 0 de 0 registros",
                "sInfoFiltered": "(Filtrados de _MAX_ registros)",
                "sInfoPostFix": "",
                "sInfoThousands": ".",
                "sLengthMenu": "_MENU_ resultados por página",
                "sLoadingRecords": "Carregando...",
                "sProcessing": "Processando...",
                "sZeroRecords": "Nenhum registro encontrado",
                "sSearch": "Pesquisar",
                "oPaginate": {
                    "sNext": "Próximo",
                    "sPrevious": "Anterior",
                    "sFirst": "Primeiro",
                    "sLast": "Último"
                },
                "oAria": {
                    "sSortAscending": ": Ordenar colunas de forma ascendente",
                    "sSortDescending": ": Ordenar colunas de forma descendente"
                }
            };

            $.extend(true, $.fn.dataTable.defaults, {
                language: lang_<?= $this->session->userdata('site_lang') ?>,
                responsive: true
            });
        });
    </script>
</head>

<body data-sa-theme="<?= $user->theme ?>">
    <main class="main">
        <div class="page-loader">
            <div class="page-loader__spinner">
                <svg viewBox="25 25 50 50">
                    <circle cx="50" cy="50" r="20" fill="none" stroke-width="2" stroke-miterlimit="10" />
                </svg>
            </div>
        </div>

        <header class="header">
            <div class="navigation-trigger hidden-xl-up hidden-xs-up" data-sa-action="aside-open" data-sa-target=".sidebar">
                <i class="zmdi zmdi-menu"></i>
            </div>

            <!--Sidebar for Mobile Only-->
            <div id="page-wrapper" class="page-wrapper chiller-theme">
                <div class="d-xs-block d-sm-block d-md-none d-lg-none d-xl-none">
                    <a id="show-sidebar" class="btn btn-sm btn-dark" href="#"><i class="fas fa-bars fa-2x"></i></a>
                    <nav id="sidebar" class="sidebar-wrapper">
                        <?php $this->load->view('backoffice/theme/menu') ?>
                    </nav>
                </div>
            </div>
            <!--/End Sidebar-->

            <div class="logo hidden-sm-down">
                <h6><a href=""> </a>Progresses Global Investments </h6>
            </div>

            <center>
                <div>
                    <small>
                        <a style="font-size: larger;">Recibe tu Primer pago en 48 horas</a>
                    </small>
                </div>
            </center>
            <ul class="top-nav">
                <!--                    <li class="hidden-xl-up"><a href="#" data-sa-action="search-open"><i class="zmdi zmdi-search"></i></a></li>-->

                <style>
                    .select2-container--open {
                        width: 100px !important;
                    }
                </style>
                <li class="">
                    <select class="select2" data-minimum-results-for-search="Infinity" onchange="javascript:window.location.href='<?php echo base_url(); ?>LanguageSwitcher/switchLang/'+this.value;">
                        <option value="es" <?php if ($this->session->userdata('site_lang') == 'es') echo 'selected="selected"'; ?>>Español</option>
                        <option value="en" <?php if ($this->session->userdata('site_lang') == 'en') echo 'selected="selected"'; ?>>English</option>
                        <option value="br" <?php if ($this->session->userdata('site_lang') == 'br') echo 'selected="selected"'; ?>>Portugues</option>
                    </select>
                </li>

                <li class="dropdown">
                    <a href="#" data-toggle="dropdown"><i class="zmdi zmdi-more-vert"></i></a>

                    <div class="dropdown-menu dropdown-menu-right">
                        <div class="dropdown-item theme-switch">
                            Theme Switch

                            <div class="btn-group btn-group--colors mt-2 d-block" data-toggle="buttons">
                                <?php
                                $availableThemes = [
                                    '1' => '#772036',
                                    '2' => '#273C5B',
                                    '3' => '#174042',
                                    '4' => '#383844',
                                    '5' => '#49423F',
                                    '6' => '#5e3d22',
                                    '7' => '#234d6d',
                                    '8' => '#3b5e5e',
                                    '9' => '#0a4c3e',
                                    '10' => '#7b3d54',
                                ];
                                ?>

                                <?php foreach ($availableThemes as $key => $color) : ?>
                                    <label class="btn border-0 <?= $key == $user->theme ? 'active' : ''; ?>" style="background-color: <?= $color ?>">
                                        <input name="themeSelected" type="radio" value="<?= $key ?>" autocomplete="off">
                                    </label>
                                    <?php if ($key % 5 == 0) : ?><br><?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <a href="#" class="dropdown-item" data-sa-action="fullscreen">Fullscreen</a>

                    </div>
                </li>
            </ul>
            <div class="clock">
                <div class="time">
                    <span class="hours"></span>
                    <span class="min"></span>
                    <span class="sec"></span>
                </div>
            </div>




        </header>

        <aside class="sidebar">
            <?php $this->load->view('backoffice/theme/menu'); ?>
        </aside>

        <section class="content">
            <header class="content__title">

                <h1><?
                    // = $module_name.' - '.$page_name;

                    ?>
                </h1>

                <?php if ($header_button != FALSE) : ?><div class="heading-elements">

                    </div><?php endif; ?>


            </header>

            <?= $yield; ?>

            <div class="modal fade" id="modal-default" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title pull-left"><?= $this->lang->line('application_module_realizar'); ?></h5>
                        </div>
                        <div class="modal-body">
                            <form id="f-eWallet-investment" action="<?= site_url('backoffice/recharge'); ?>" onsubmit="return false;" method="post">
                                <div class="modal-body">
                                    <div class="form-group">
                                        <label for="value"><?= $this->lang->line('application_module_valor'); ?></label>
                                        <input type="text" name="value" id="value" class="form-control money-mask" pprlaceholder="<?php echo display_money(mt_rand(100, 1000)); ?>" required />
                                    </div>
                                    <div class="form-group">
                                        <p><?= $this->lang->line('application_module_Regras'); ?></p>
                                        <ul class="clist clist-angle">
                                            <li><?= $this->lang->line('application_module_minimo'); ?>
                                                <b><?= display_money($this->settings->min_recharge) ?></b>.
                                            </li>
                                            <li>
                                                <?= $this->lang->line('application_module_maximo'); ?>
                                            </li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="modal-footer">
                                    <input type="submit" class="btn btn-success" value="Investir" />
                                    <button type="button" class="btn btn-link" data-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalChangeWsp" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title pull-left">Cambiar whatsapp</h5>
                        </div>
                        <div class="modal-body">
                            <form action="<?= site_url('backoffice/investment/save_whatsapp'); ?>" method="post">
                                <div class="modal-body">
                                    <div class="form-group">
                                        <label for="value">Número de whatsapp</label>
                                        <input type="text" name="wsp" id="wsp" class="form-control" required />
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-link" data-dismiss="modal">Close</button>
                                    <input type="submit" class="btn btn-success" value="Guardar" />
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <footer class="footer hidden-xs-down">
                <p>© Progresses Global Investments All rights reserved.</p>
            </footer>
        </section>
    </main>

    <!-- Older IE warning message -->
    <!--[if IE]>
                <div class="ie-warning">
                    <h1>Warning!!</h1>
                    <p>You are using an outdated version of Internet Explorer, please upgrade to any of the following web browsers to access this website.</p>

                    <div class="ie-warning__downloads">
                        <a href="http://www.google.com/chrome">
                            <img src="img/browsers/chrome.png" alt="">
                        </a>

                        <a href="https://www.mozilla.org/en-US/firefox/new">
                            <img src="img/browsers/firefox.png" alt="">
                        </a>

                        <a href="http://www.opera.com">
                            <img src="img/browsers/opera.png" alt="">
                        </a>

                        <a href="https://support.apple.com/downloads/safari">
                            <img src="img/browsers/safari.png" alt="">
                        </a>

                        <a href="https://www.microsoft.com/en-us/windows/microsoft-edge">
                            <img src="img/browsers/edge.png" alt="">
                        </a>

                        <a href="http://windows.microsoft.com/en-us/internet-explorer/download-ie">
                            <img src="img/browsers/ie.png" alt="">
                        </a>
                    </div>
                    <p>Sorry for the inconvenience!</p>
                </div>
            <![endif]-->

    <!-- Javascript -->
    <!-- Vendors -->

    <script type="text/javascript" src="<?= base_url('assets/vendors/bower_components/popper.js/dist/umd/popper.min.js'); ?>"></script>
    <script type="text/javascript" src="<?= base_url('assets/vendors/bower_components/bootstrap/dist/js/bootstrap.min.js'); ?>"></script>
    <script type="text/javascript" src="<?= base_url('assets/vendors/bower_components/jquery.scrollbar/jquery.scrollbar.min.js'); ?>"></script>
    <script type="text/javascript" src="<?= base_url('assets/vendors/bower_components/jquery-scrollLock/jquery-scrollLock.min.js'); ?>"></script>
    <script type="text/javascript" src="<?= base_url('assets/vendors/bower_components/salvattore/dist/salvattore.min.js'); ?>"></script>
    <script type="text/javascript" src="<?= base_url('assets/vendors/bower_components/flot/jquery.flot.js'); ?>"></script>
    <script type="text/javascript" src="<?= base_url('assets/vendors/bower_components/flot/jquery.flot.resize.js'); ?>"></script>
    <script type="text/javascript" src="<?= base_url('assets/vendors/bower_components/flot.curvedlines/curvedLines.js'); ?>"></script>
    <script type="text/javascript" src="<?= base_url('assets/vendors/bower_components/jqvmap/dist/jquery.vmap.min.js'); ?>"></script>
    <script type="text/javascript" src="<?= base_url('assets/vendors/bower_components/jqvmap/dist/maps/jquery.vmap.world.js'); ?>"></script>
    <script type="text/javascript" src="<?= base_url('assets/vendors/bower_components/jquery.easy-pie-chart/dist/jquery.easypiechart.min.js'); ?>"></script>
    <script type="text/javascript" src="<?= base_url('assets/vendors/bower_components/peity/jquery.peity.min.js'); ?>"></script>
    <script type="text/javascript" src="<?= base_url('assets/vendors/bower_components/moment/min/moment.min.js'); ?>"></script>
    <script type="text/javascript" src="<?= base_url('assets/vendors/bower_components/fullcalendar/dist/fullcalendar.min.js'); ?>"></script>


    <script type="text/javascript" src="<?= base_url('assets/demo/js/flot-charts/curved-line.js'); ?>"></script>
    <script type="text/javascript" src="<?= base_url('assets/demo/js/flot-charts/line.js'); ?>"></script>
    <script type="text/javascript" src="<?= base_url('assets/demo/js/flot-charts/dynamic.js'); ?>"></script>
    <script type="text/javascript" src="<?= base_url('assets/demo/js/flot-charts/chart-tooltips.js'); ?>"></script>
    <script type="text/javascript" src="<?= base_url('assets/demo/js/other-charts.js'); ?>"></script>
    <script type="text/javascript" src="<?= base_url('assets/demo/js/jqvmap.js'); ?>"></script>
    <script type="text/javascript" src="<?= base_url('assets/js/app.min.js'); ?>"></script>
    <script type="text/javascript" src="<?= base_url('assets/vendors/bower_components/select2/dist/js/select2.full.min.js'); ?>"></script>
    <!-- Charts and maps-->


    <script src="<?= base_url('assets/vendors/bower_components/datatables.net/js/jquery.dataTables.min.js'); ?>"></script>
    <script src="<?= base_url('assets/vendors/bower_components/datatables.net-buttons/js/dataTables.buttons.min.js'); ?>"></script>
    <script src="<?= base_url('assets/vendors/bower_components/datatables.net-buttons/js/buttons.print.min.js'); ?>"></script>
    <script src="<?= base_url('assets/vendors/bower_components/jszip/dist/jszip.min.js'); ?>"></script>
    <script src="<?= base_url('assets/vendors/bower_components/datatables.net-buttons/js/buttons.html5.min.js'); ?>"></script>
    <script type="text/javascript" src="<?= base_url('assets/js/jquery.counterup.min.js'); ?>"></script>
    <!--        <script type="text/javascript" src="--><? //=base_url('assets/js/waypoints.js');
                                                        ?><!--"></script>-->
    <script type="text/javascript" src="<?= base_url('assets/js/e-wallet.js'); ?>"></script>
    <script type="text/javascript" src="<?= base_url('assets/js/plugins/priceformat/jquery.price_format.js'); ?>"></script>
    <script type="text/javascript" src="<?= base_url('assets/js/plugins/meiomask/jquery.meio.mask.min.js'); ?>"></script>
    <script type="text/javascript" src="<?= base_url('assets/js/plugins/notifications/toastr.js'); ?>"></script>
    <script type="text/javascript" src="<?= base_url('assets/plugins/sweetalert/sweetalert.min.js'); ?>"></script>

    <script type="text/javascript" src="<?= base_url('assets/clipboard/clipboard.min.js'); ?>"></script>

    <script>
        $(function() {
            $('[name="themeSelected"]').on('change', function() {
                let action = '<?= base_url('api/updateThemeValue') ?>';
                let userId = '<?= $this->user->id ?>';

                $.post(action, {
                    userId: userId,
                    themeId: $(this).val()
                }, function(data, status) {
                    console.log('ok!');
                });
            });
        })
    </script>


    <script type="text/javascript">
        window.block_form = function(form, status) {
            if (status)
                $('input, textarea, button', form).attr('disabled', true);
            else
                $('input, textarea, button', form).removeAttr('disabled');
        };

        $.extend($.fn.dataTable.defaults, {
            autoWidth: false,
            dom: '<"datatable-header"fl><"datatable-scroll"tr><"datatable-footer"ip>',
            info: false,
            iDisplayLength: 10,
            bLengthChange: false,
            language: {
                sEmptyTable: "No records found",
                sInfo: "Exibindo _START_ até _END_ de _TOTAL_ registros",
                sInfoEmpty: "Exibindo 0 até 0 de 0 registros",
                sInfoFiltered: "(Filtrados de _MAX_ registros)",
                sInfoPostFix: "",
                sInfoThousands: ".",
                sLengthMenu: "_MENU_",
                sLoadingRecords: "Carregando...",
                sProcessing: '<i class="fa fa-spinner fa-pulse fa-4x fa-fw"></i>',
                sZeroRecords: "No records found",
                sSearch: "",
                oPaginate: {
                    sNext: '<i class=" icon-arrow-right15"></i>',
                    sPrevious: '<i class=" icon-arrow-left15"></i>',
                    sFirst: "Primeiro",
                    sLast: "Último"
                },
                oAria: {
                    sSortAscending: ": Ordenar colunas de forma ascendente",
                    sSortDescending: ": Ordenar colunas de forma descendente"
                }
            }
        });
        $.extend($.fn.dataTable.ext.classes, {
            sFilterInput: "form-control",
            sLengthSelect: "form-control"
        });
        $(document).ready(function() {

            $(".toggle-password").click(function() {
                $(this).toggleClass("zmdi-eye zmdi-eye-off");
                var input = $($(this).attr("toggle"));
                if (input.attr("type") == "password") {
                    input.attr("type", "text");
                } else {
                    input.attr("type", "password");
                }
            });


            $('.counter').counterUp({
                delay: 100,
                time: 1200
            });

            $('.date-mask').setMask('99/99/9999');
            $('.cpf-mask').setMask('999.999.999-99');
            $('.cep-mask').setMask('99999-999');
            $('.phone-mask').setMask('(99) 9999-9999');
            $('.mobilephone-mask').setMask('(99) 99999-9999');

            $('.money-mask').priceFormat({
                prefix: '',
                <?php
                switch ($this->settings->money_format) {
                    case 1:
                ?>
                        centsSeparator: '.',
                        thousandsSeparator: ','
                    <?php
                        break;
                    case 2:
                    ?>
                        centsSeparator: '.',
                        thousandsSeparator: ','
                    <?php
                        break;
                    case 3:
                    ?>
                        centsSeparator: '.',
                        thousandsSeparator: ''
                    <?php
                        break;
                    case 4:
                    ?>
                        centsSeparator: ',',
                        thousandsSeparator: ''
                    <?php
                        break;
                    default:
                    ?>
                        centsSeparator: '.',
                        thousandsSeparator: ','
                <?php
                        break;
                }
                ?>
            });

            <?php
            $message = $message ? $message : $this->session->flashdata('message');
            if ($message) :
                $title  = $message['title'] ? $message['title'] : FALSE;
                $text   = $message['text']  ? $message['text']  : "<?=$this->lang->line('application_module_desconhecido');?>";
                $type   = $message['type']  ? $message['type']  : "<?=$this->lang->line('application_module_errorxd');?>";
                echo 'toastr["' . $type . '"]("' . $text . '", ' . (!$title ? 'false' : '"' . $title . '"') . ')';
            endif;
            ?>
        });

        /*
        var angle = 0;
        setInterval(function(){
        angle+=3;
        $("#my_avatar2").rotate(angle);
        },50);
        */
    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>


    <script>
        jQuery(function($) {

            $(".sidebar-dropdown > a").click(function() {
                $(".sidebar-submenu").slideUp(200);
                if (
                    $(this)
                    .parent()
                    .hasClass("active")
                ) {
                    $(".sidebar-dropdown").removeClass("active");
                    $(this)
                        .parent()
                        .removeClass("active");
                } else {
                    $(".sidebar-dropdown").removeClass("active");
                    $(this)
                        .next(".sidebar-submenu")
                        .slideDown(200);
                    $(this)
                        .parent()
                        .addClass("active");
                }
            });

            let wrapper = $('#page-wrapper');
            // let wrapper = $(".page-wrapper");

            $("#close-sidebar").click(function() {
                wrapper.removeClass('toggled');
            });
            $('#show-sidebar').on('click', function() {
                console.log('wrap ps', $('#page-wrapper'));
                $('#page-wrapper').addClass('toggled');
            });
        });
    </script>

    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-148269124-1"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'UA-148269124-1');
    </script>

    <script>
        jQuery(function($) {
            $(".btnAddWsp").on("click", function(e) {
                e.preventDefault();
                $("#modalChangeWsp").modal("show");
            })
        });
    </script>
    <!-- App functions and actions -->
</body>

<!--Designed By ALpha-->

</html>