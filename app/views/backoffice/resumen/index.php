<!-- <div class="row">
    <div class="col-lg-12">
        <div class="card">
            <script type="text/javascript">
                baseUrl = "https://widgets.cryptocompare.com/";
                var scripts = document.getElementsByTagName("script");
                var embedder = scripts[scripts.length - 1];
                var cccTheme = {
                    "General": {
                        "background": "",
                        "priceText": "#FFF"
                    },
                    "Currency": {
                        "color": "#FFF"
                    },
                    "Trend": {
                        "colorUp": "#FFF"
                    }
                };
                (function() {
                    var appName = encodeURIComponent(window.location.hostname);
                    if (appName == "") {
                        appName = "local";
                    }
                    var s = document.createElement("script");
                    s.type = "text/javascript";
                    s.async = true;
                    //var theUrl = baseUrl+'serve/v1/coin/chartscroller?fsyms=BTC,ETH,SOL,BNB,USDT&tsyms=USD';
                    var theUrl = baseUrl+'serve/v1/coin/chartscroller?fsyms=BTC,ETH,SOL,BNB,USDT&tsyms=USD';
                    s.src = theUrl + (theUrl.indexOf("?") >= 0 ? "&" : "?") + "app=" + appName;
                    embedder.parentNode.appendChild(s);
                })();
            </script>
        </div>
    </div>
</div> -->
<div class="row">
    <div class="col-xl-3  col-lg-6 col-sm-6">
        <div class="widget-stat card" style="background-color: #3366FF;">
            <div class="card-body p-4">
                <div class="media ai-icon">
                    <div class="media-body">
                        <p class="mb-1">
                            <a href="<?= site_url('backoffice/investment/withdrawal'); ?>">
                                <?= $this->lang->line('balance_disponible'); ?>
                            </a>
                        </p>
                        <h4 class="mb-0"><?= $monedero_retiro; ?></h4><br>
                        <small style="color: white;"><?= $this->lang->line('solicita_retiros_viernes'); ?></small>
                    </div>
                    <span class="me-3 bgl-primary text-primary" style="background-color: #1D53FF;">
                        <!-- <i class="ti-user"></i> -->
                        <svg width="24" viewBox="0 0 24 24">
                            <path style="filter: brightness(0) invert(1);" d="M12,8c-2.21,0-4,1.79-4,4s1.79,4,4,4,4-1.79,4-4-1.79-4-4-4Zm0,7c-1.65,0-3-1.35-3-3s1.35-3,3-3,3,1.35,3,3-1.35,3-3,3Z"/>
                            <circle style="filter: brightness(0) invert(1);" cx="8" cy="20" r="1"/>
                            <circle style="filter: brightness(0) invert(1);" cx="16" cy="20" r="1"/>
                            <path style="filter: brightness(0) invert(1);" d="M21.5,0H2.5C1.12,0,0,1.12,0,2.5v5.5H4V24H20V8h4V2.5c0-1.38-1.12-2.5-2.5-2.5Zm1.5,7h-3V3h-1V23H5V3h-1V7H1V2.5c0-.83,.67-1.5,1.5-1.5H21.5c.83,0,1.5,.67,1.5,1.5V7Z"/>
                        </svg>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3  col-lg-6 col-sm-6">
        <div class="widget-stat card" style="background-color: #FF5E5E;">
            <div class="card-body p-4">
                <div class="media ai-icon">
                    <div class="media-body">
                        <p class="mb-1">
                            <a href="<?=site_url('backoffice/investment');?>">
                                <?= $this->lang->line('monto_invertido'); ?>
                            </a>
                        </p>
                        <h4 class="mb-0"><?= display_money((float) $monto_invertido); ?></h4><br>
                        <small style="color: white;"><?= $this->lang->line('small_monto_invertido'); ?></small>
                    </div>
                    <span class="me-3 bgl-primary text-primary" style="background-color: #FF3B3B;">
                        <!-- <i class="ti-user"></i> -->
                        <svg style="color: #fff;" id="icon-revenue" xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-dollar-sign">
                            <line x1="12" y1="1" x2="12" y2="23"></line>
                            <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                        </svg>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3  col-lg-6 col-sm-6">
        <div class="widget-stat card" style="background-color: #F8B940;">
            <div class="card-body p-4">
                <div class="media ai-icon">
                    <div class="media-body">
                        <p class="mb-1">
                            <a href="<?=site_url('backoffice/investment');?>">
                                <?= $this->lang->line('monto_total_recibir'); ?>
                            </a>
                        </p>
                        <h4 class="mb-0"><?= display_money((float) $monto_total_recibir); ?></h4><br>
                        <small style="color: white;"><?= $this->lang->line('small_monto_total_recibir'); ?></small>
                    </div>
                    <span class="me-3 bgl-primary text-primary" style="background-color: #DD9609;">
                        <!-- <i class="ti-user"></i> -->
                        <svg style="color: #fff;" id="icon-revenue" xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-dollar-sign">
                            <line x1="12" y1="1" x2="12" y2="23"></line>
                            <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                        </svg>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3  col-lg-6 col-sm-6">
        <div class="widget-stat card" style="background-color: #3A9B94;">
            <div class="card-body p-4">
                <div class="media ai-icon">
                    <div class="media-body">
                        <p class="mb-1">
                            <a href="<?=site_url('backoffice/investment');?>">
                                <?= $this->lang->line('monto_pagado'); ?>
                            </a>
                        </p>
                        <h4 class="mb-0"><?= display_money((float) $monto_pagado); ?></h4><br>
                        <small style="color: white;"><?= $this->lang->line('small_monto_pagado'); ?></small>
                    </div>
                    <span class="me-3 bgl-primary text-primary" style="background-color: #2E7A75;">
                        <!-- <i class="ti-user"></i> -->
                        <svg style="color: #fff;" id="icon-revenue" xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-dollar-sign">
                            <line x1="12" y1="1" x2="12" y2="23"></line>
                            <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                        </svg>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="accordion pb-2" >
    <div class="accordion-item">
        <div class="accordion-header collapsed rounded-lg" id="headingOne" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-controls="collapseOne"   aria-expanded="true" role="button">
            <span class="accordion-header-icon"></span>
            <span class="accordion-header-text">Ver más información</span>
            <span class="accordion-header-indicator"></span>
        </div>
        <div id="collapseOne" class="collapse" aria-labelledby="headingOne" data-bs-parent="#accordion-one">
            <div class="accordion-body-text">
                <div class="row">



    <div class="col-xl-3  col-lg-6 col-sm-6">
        <div class="widget-stat card">
            <div class="card-body p-4">
                <div class="media ai-icon">
                    <div class="media-body">
                        <p class="mb-1">
                            <a href="<?=site_url('backoffice/investment');?>">
                                <?= $this->lang->line('monto_pendiente_pagar'); ?>
                            </a>
                        </p>
                        <h4 class="mb-0"><?= display_money($monto_pendiente_pagar); ?></h4><br>
                        <small><?= $this->lang->line('small_monto_pendiente_pagar'); ?></small>
                    </div>
                    <span class="me-3 bgl-primary text-primary">
                        <!-- <i class="ti-user"></i> -->
                        <svg style="color: #fff;" id="icon-revenue" xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-dollar-sign">
                            <line x1="12" y1="1" x2="12" y2="23"></line>
                            <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                        </svg>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3  col-lg-6 col-sm-6">
        <div class="widget-stat card">
            <div class="card-body p-4">
                <h4 class="card-title">
                    <a href="<?=site_url('backoffice/investment/dailyPay');?>">
                        <?= $this->lang->line('pagos_diarios'); ?>
                    </a>
                </h4>
                <h3><?= display_money($pagos_diarios); ?></h3>
                <div class="progress mb-2">
                    <div class="progress-bar progress-animated bg-success" style="width: <?= number_format($monto_invertido > 0 ? (($pagos_diarios * 100) / $monto_invertido) : 0, 0);  ?>%"></div>
                </div>
                <small><?= number_format($monto_invertido > 0 ? (($pagos_diarios * 100) / $monto_invertido) : 0, 0);  ?><?= $this->lang->line('small_pagos_diarios'); ?></small>
            </div>
        </div>
    </div>
    <div class="col-xl-3  col-lg-6 col-sm-6">
        <div class="widget-stat card">
            <div class="card-body p-4">
                <h4 class="card-title">
                    <a href="<?=site_url('backoffice/investment/myBonds');?>">
                        <?= $this->lang->line('pagos_bonos'); ?>
                    </a>
                </h4>
                <h3><?= display_money($pagos_bonos); ?></h3>
                <div class="progress mb-2">
                    <div class="progress-bar progress-animated bg-success" style="width: <?= number_format($monto_invertido > 0 ? (($pagos_bonos * 100) / $monto_invertido) : 0, 0);  ?>%"></div>
                </div>
                <small><?= number_format($monto_invertido > 0 ? (($pagos_bonos * 100) / $monto_invertido) : 0, 0) . $this->lang->line('small_pagos_bonos'); ?></small>
            </div>
        </div>
    </div>
    <div class="col-xl-3  col-lg-6 col-sm-6">
        <div class="widget-stat card">
            <div class="card-body p-4">
                <h4 class="card-title">
                    <a href="<?=site_url('backoffice/referrals');?>">
                        <?= $this->lang->line('referidos_activos'); ?>
                    </a>
                </h4>
                <h3><?= $referidos_activos; ?></h3>
                <div class="progress mb-2">
                    <div class="progress-bar progress-animated bg-success" style="width: <?= number_format($referidos > 0 ? (($referidos_activos * 100) / $referidos) : 0, 0);  ?>%"></div>
                </div>
                <small><?= $referidos_noactivos . $this->lang->line('small_referidos_activos'); ?></small>
            </div>
        </div>
    </div>
    <div class="col-xl-3  col-lg-6 col-sm-6">
        <div class="widget-stat card">
            <div class="card-body p-4">
                <div class="media ai-icon">
                    <div class="media-body">
                        <p class="mb-1">
                            <a href="<?=site_url('backoffice/investment/historic');?>">
                                <?= $this->lang->line('retiros_pendientes'); ?>
                            </a>
                        </p>
                        <h4 class="mb-0"><?= display_money($retiros_pendientes); ?></h4><br>
                        <small><?= $this->lang->line('small_retiros_pendientes'); ?></small>
                    </div>
                    <span class="me-3 bgl-primary text-primary">
                        <!-- <i class="ti-user"></i> -->
                        <svg width="24" viewBox="0 0 24 24">
                            <path style="filter: brightness(0) invert(1);" d="M22,24H2V2.5C2,1.122,3.122,0,4.5,0h15c1.378,0,2.5,1.122,2.5,2.5V24Zm-19-1H21V2.5c0-.827-.673-1.5-1.5-1.5H4.5c-.827,0-1.5,.673-1.5,1.5V23ZM18,5h-7v1h7v-1Zm0,6h-7v1h7v-1Zm0,6h-7v1h7v-1ZM9,7h-3v-3h3v3Zm-2-1h1v-1h-1v1Zm2,7h-3v-3h3v3Zm-2-1h1v-1h-1v1Zm2,7h-3v-3h3v3Zm-2-1h1v-1h-1v1Z"/>
                        </svg>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3  col-lg-6 col-sm-6">
        <div class="widget-stat card">
            <div class="card-body p-4">
                <div class="media ai-icon">
                    <div class="media-body">
                        <p class="mb-1">
                            <a href="<?=site_url('backoffice/investment/historic');?>">
                                <?= $this->lang->line('retiros_procesados'); ?>
                            </a>
                        </p>
                        <h4 class="mb-0"><?= display_money($retiros_procesados) ; ?></h4><br>
                        <small><?= $this->lang->line('small_retiros_procesados'); ?></small>
                    </div>
                    <span class="me-3 bgl-primary text-primary">
                        <!-- <i class="ti-user"></i> -->
                        <svg width="24" viewBox="0 0 24 24">
                            <path style="filter: brightness(0) invert(1);" d="M22,24H2V2.5C2,1.122,3.122,0,4.5,0h15c1.378,0,2.5,1.122,2.5,2.5V24Zm-19-1H21V2.5c0-.827-.673-1.5-1.5-1.5H4.5c-.827,0-1.5,.673-1.5,1.5V23ZM18,5h-7v1h7v-1Zm0,6h-7v1h7v-1Zm0,6h-7v1h7v-1ZM9,7h-3v-3h3v3Zm-2-1h1v-1h-1v1Zm2,7h-3v-3h3v3Zm-2-1h1v-1h-1v1Zm2,7h-3v-3h3v3Zm-2-1h1v-1h-1v1Z"/>
                        </svg>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3  col-lg-6 col-sm-6">
        <div class="widget-stat card">
            <div class="card-body p-4">
                <div class="media ai-icon">
                    <div class="media-body">
                        <p class="mb-1">
                            <a href="<?=site_url('backoffice/investment');?>">
                                <?= $this->lang->line('invoices_overdue'); ?>
                            </a>
                        </p>
                        <h4 class="mb-0"><?= $count_overdue; ?></h4><br>
                        <small><?= $this->lang->line('small_invoices_overdue'); ?></small>
                    </div>
                    <span class="me-3 bgl-primary text-primary">
                        <!-- <i class="ti-user"></i> -->
                        <svg width="24" viewBox="0 0 24 24">
                            <path style="filter: brightness(0) invert(1);" d="M16.5,0c-4.206,0-7.5,1.977-7.5,4.5v2.587c-.484-.057-.985-.087-1.5-.087C3.294,7,0,8.977,0,11.5v8c0,2.523,3.294,4.5,7.5,4.5,3.416,0,6.231-1.304,7.167-3.146,.597,.087,1.207,.146,1.833,.146,4.206,0,7.5-1.977,7.5-4.5V4.5c0-2.523-3.294-4.5-7.5-4.5Zm0,2c3.148,0,5.5,1.32,5.5,2.5s-2.352,2.5-5.5,2.5-5.5-1.32-5.5-2.5,2.352-2.5,5.5-2.5ZM7.5,9c3.148,0,5.5,1.32,5.5,2.5s-2.352,2.5-5.5,2.5-5.5-1.32-5.5-2.5,2.352-2.5,5.5-2.5ZM2,14.582c1.36,.875,3.303,1.418,5.5,1.418s4.14-.543,5.5-1.418v.918c0,1.18-2.352,2.5-5.5,2.5s-5.5-1.32-5.5-2.5v-.918Zm5.5,7.418c-3.148,0-5.5-1.32-5.5-2.5v-.918c1.36,.875,3.303,1.418,5.5,1.418s4.14-.543,5.5-1.418v.918c0,1.18-2.352,2.5-5.5,2.5Zm9-3c-.514,0-1.012-.047-1.5-.116v-1.98c.492,.058,.99,.096,1.5,.096,2.197,0,4.14-.543,5.5-1.418v.918c0,1.18-2.352,2.5-5.5,2.5Zm0-4c-.514,0-1.012-.047-1.5-.116v-1.98c.492,.058,.99,.096,1.5,.096,2.197,0,4.14-.543,5.5-1.418v.918c0,1.18-2.352,2.5-5.5,2.5Zm0-4c-.542,0-1.066-.051-1.578-.127-.198-.887-.809-1.684-1.721-2.321,.992,.285,2.106,.449,3.299,.449,2.197,0,4.14-.543,5.5-1.418v.918c0,1.18-2.352,2.5-5.5,2.5Z"/></svg>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3  col-lg-6 col-sm-6">
        <div class="widget-stat card">
            <div class="card-body p-4">
                <div class="media ai-icon">
                    <div class="media-body">
                        <p class="mb-1">
                            <a href="<?=site_url('backoffice/investment');?>">
                                <?= $this->lang->line('planes_cancelados'); ?>
                            </a>
                        </p>
                        <h4 class="mb-0"><?= display_money((float) $planes_cancelados); ?></h4><br>
                        <small><?= $this->lang->line('small_planes_cancelados'); ?></small>
                    </div>
                    <span class="me-3 bgl-primary text-primary">
                        <!-- <i class="ti-user"></i> -->
                        <svg style="color: #fff;" id="icon-revenue" xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-dollar-sign">
                            <line x1="12" y1="1" x2="12" y2="23"></line>
                            <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                        </svg>
                    </span>
                </div>
            </div>
        </div>
    </div>


                </div>
            </div>
        </div>
    </div>
</div>

<div class="card-demo">
    <div class="card">
        <div class="card-header">
            <h3><?= $this->lang->line('application_module_LinkdeCadastro'); ?></h3>
        </div>
        <div class="card-body">
            <!-- 
            <div class="actions">
                <a href="javascript:void(0)" id="actionsFacebook" class="actions__item zwicon-facebook" data-trigger="hover" data-toggle="tooltip" data-placement="top" data-original-title="Compartir en Facebook"></a>
                <a href="javascript:void(0)" id="actionsWhatsApp" class="actions__item zwicon-whatsapp" data-trigger="hover" data-toggle="tooltip" data-placement="top" data-original-title="Compartir en Whatsapp"></a>
                <a href="javascript:void(0)" id="actionsCopy" data-clipboard-target="#actionsResource" class="actions__item zwicon-duplicate-alt" data-trigger="hover" data-toggle="tooltip" data-placement="top" data-original-title="Copiar"></a>
            </div> -->
            <div class="row">
                <div class="col-7">
                    <p class="m-0 subtitle"><?= $this->lang->line('comparte_enlace_duplicar'); ?></p>
                    <div class="input-group mb-3">
                        <input style="font-size: 15px; color: #3366FF" class="form-control text-center" type="text" id="actionsResource" value="<?= site_url('sponsor/' . (!$this->user->link ? $this->user->id : $this->user->link)); ?>" readonly onclick="this.select();" />
                        <button type="button" class="btn btn-outline-info" onclick="copyTxt('actionsResource')"><?= $this->lang->line('copiar'); ?></button>
                    </div>
                </div>
                <div class="col-3">
                    <p class="m-0 subtitle"><?= $this->lang->line('referido_por'); ?>:</p>
                    <?php $user = User::find_by_sql("SELECT `firstname`, `lastname` FROM `users` WHERE `id` = " . $this->user->enroller)[0]; ?>
                    <input style="font-size: 15px; color: #3366FF" class="form-control text-center" readonly type="text" value="<?= $user->lastname; ?>">
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card-demo">
    <div class="card">
        <div class="card-header">
            <h3><?= $this->lang->line('progress_my_investments'); ?></h3>
        </div>
        <div class="card-body">
            <p class="m-0 subtitle"><?= $this->lang->line('small_progress_my_investments'); ?></p>
            <br>
            <?php /* <div class="row">
                <div class="col-lg-1 text-center">
                    <h4><?=(float) number_format($monto_total_recibir / $monto_invertido, 0) ?>%</h4>
                </div>
                <div class="col-lg-11">
                    <div class="progress" style="height: 15px; border-radius:10px">
                        <div class="progress-bar" role="progressbar" style="width:<?=(float) number_format($monto_total_recibir / $monto_invertido, 0) ?>%;color: black;font-size: 15px;font-family: fantasy;">
                        </div>
                    </div>
                </div>
            </div> */?>

            <?php
            $porcentaje = ($monto_invertido > 0) ? number_format(($monto_pagado * 100) / $monto_invertido, 0) : 0;
            ?>

            <div class="row">
                <div class="col-lg-1 text-center">
                    <h4><?=(float) $porcentaje ?>%</h4>
                </div>
                <div class="col-lg-11">
                    <div class="progress" style="height: 15px; border-radius:10px">
                        <div class="progress-bar" role="progressbar" style="width:<?=(float) ($porcentaje / 2) ?>%;color: black;font-size: 15px;font-family: fantasy; background-color: #3366FF;">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="card-demo">
    <div class="card">
        <div class="card-header">
            <h3><?= $this->lang->line('calculadora_ganancias'); ?></h3>
        </div>
        <div class="card-body">
            <p class="m-0 subtitle"><?= $this->lang->line('small_calculadora_ganancias'); ?></p>
            <br>
            <div class="table-responsive">
                <div class="row">
                    <div class="col-12">
                        <input type="hidden" id="comision" value="<?= $setting->entrance_percent ?>">
                        <input type="hidden" id="comision_r" value="<?= $setting->withdrawal_percent ?>">
                        <table class="table table-responsive-sm">
                            <thead>
                                <tr>
                                    <th class="text-center" scope="col">Monto a Invertir</th>
                                    <th class="text-center" scope="col" style="display:none;">% Depósito</th>
                                    <th class="text-center" scope="col">Comisión depósito</th>
                                    <th class="text-center" scope="col">Inversión Neta</th>
                                    <th class="text-center" scope="col" style="display:none;">Cant. Dias</th>
                                    <th class="text-center" scope="col">% Diario</th>
                                    <th class="text-center" scope="col">Pago Diario</th>
                                    <th class="text-center" scope="col">Total a Recibir</th>
                                    <th class="text-center" scope="col" style="display:none;">% Retiro</th>
                                    <th class="text-center" scope="col">Comisión retiro</th>
                                    <th class="text-center" scope="col">Ganancia Neta</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <th class="text-center"><input type="text" onchange="getValue()" id="amount" class="form-control money-mask" placeholder="Monto a invertir"></th>
                                    
                                    <td class="text-center" style="display:none;"><span id="entrance_percent"><?= $setting->entrance_percent ?></span> %</td>
                                    <td class="text-center">$ <span id="comision_deposito">0</span> </td>

                                    <td class="text-center">$ <span id="inversion_neta">0</span> </td>
                                    <td class="text-center" style="display:none;"><span id="days"></span> </td>

                                    <td class="text-center"><span id="percent"></span> %</td>
                                    <td class="text-center">$ <span id="diario">0</span> </td>
                                    <td class="text-center">$ <span id="total">0</span> </td>
                                    
                                    <td class="text-center" style="display:none;"><span id="withdrawal_percent"><?= $setting->withdrawal_percent ?></span> %</td>
                                    <td class="text-center">$ <span id="comision_retiro">0</span> </td>

                                    <td class="text-center">$ <span id="ganancia">0</span> </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('backoffice/_partials/questions'); ?>

<script>
    $(function() {
        let resource = $('#actionsResource').val();

        $('#actionsFacebook').on('click', function() {
            let url = 'https://www.facebook.com/sharer/sharer.php?u=' + resource;
            window.open(url, 'Octopus', "width=500,height=500");

            // var url = 'https://www.facebook.com/sharer/sharer.php?u='+document.getElementById($(v).attr('data-url')).value;
            // window.open(url,'Octopus', "width=500,height=500");
            //
            // var url = 'https://api.whatsapp.com/send?text='+document.getElementById($(v).attr('data-url')).value;
            // window.open(url,'Octopus', "width=500,height=500");
        });


        $('#actionsWhatsApp').on('click', function() {
            let url = 'https://api.whatsapp.com/send?text=' + resource;
            window.open(url, 'Octopus', "width=500,height=500");
        });

        new Clipboard('#actionsCopy');

    });

    function getValue() {
        var amount = $('#amount').val()
        var dias = 0;
        var percent = 0;
        
        $percent = ((parseFloat(amount) * parseFloat($("#comision").val()))/100).toFixed(2);
		suma = (parseFloat(amount) - $percent).toFixed(2);

        <?php foreach(LevelsPayment::all() as $key => $itm): ?>
            <?php if($key == 0): ?>
            if(suma >= <?= $itm->min_amount ?> && suma <= <?= $itm->max_amount ?>)
            <?php else: ?>
            else if(suma >= <?= $itm->min_amount ?> && suma <= <?= $itm->max_amount ?>)
            <?php endif; ?>
            {
                dias = <?= $itm->duration_days ?>;
                percent = <?= $itm->percent_daily ?>;
            }
        <?php endforeach; ?>

        var diario = (((parseFloat(suma) * parseFloat(percent)) / 100) + .005);
        diario = diario.toFixed(2);

        var ganancia = diario * parseFloat(dias);
        var total = ganancia + parseFloat(suma);
        $('#days').html(dias)
        $('#percent').html(percent)
        $('#comision_deposito').html(numberWithCommas($percent));
        $('#inversion_neta').html(numberWithCommas(suma));
        $('#diario').html(numberWithCommas(diario));
        // $('#total').html(total);
        // $('#ganancia').html(ganancia);
        $('#total').html(numberWithCommas(ganancia.toFixed(2)));

        var gs = parseFloat(ganancia - amount);
        var retiro = (parseFloat(ganancia) * parseFloat($("#comision_r").val()))/100;
        $('#ganancia').html(numberWithCommas((gs - retiro).toFixed(2)));

        
        $('#comision_retiro').html(numberWithCommas(retiro.toFixed(2)));
        

    }
    function numberWithCommas(x) {
        return x.toString().replace(/\B(?<!\.\d*)(?=(\d{3})+(?!\d))/g, ",");
    }

    function toFixed(number, decimals) {
        const x = Math.pow(10, Number(decimals) + 2);
        return (Number(number) + (1 / x)).toFixed(decimals)
    }
</script>