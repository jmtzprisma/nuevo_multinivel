<?php

use App\Libraries\Officetoe;
use App\Services\RefreshPlan;
$userPlanActive = Plan::find_by_id($this->user->address_district);
$refreshPlan = $this->user->getRefreshPlan();
?>

<div class="row">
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
                    var theUrl = baseUrl+'serve/v1/coin/chartscroller?fsyms=BTC,ETH,SOL,BNB,USDT&tsyms=USD';
                    s.src = theUrl + (theUrl.indexOf("?") >= 0 ? "&" : "?") + "app=" + appName;
                    embedder.parentNode.appendChild(s);
                })();
            </script>
        </div>
    </div>
</div>
<div style="margin-bottom: 30px;">
    <h3>Resumen</h3>
    <h5>Aquí tienes una perspectiva global de tus inversiones en Progresses.</h5>
</div>

<div class="row quick-stats">
    <div class="col-sm-6 col-md-3">
        <div class="quick-stats__item">
            <div class="quick-stats__info">
                <h2><?= $monedero_retiro; ?></h2>
                <small>Balance disponible</small>
            </div>
            <div class="actions">
                <a href="<?= site_url('backoffice/investment/withdrawal'); ?>" class="actions__item zmdi zmdi-link"></a>
            </div>
            <div class="quick-stats__chart peity-bar">
                6,4,8,6,5,6,7,8,3,5,9
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="quick-stats__item">
            <div class="quick-stats__info">
                <h2><?= display_money((float) $monto_invertido); ?></h2>
                <small>Monto Total Invertido</small>
            </div>
            <div class="actions">
                <a href="<?=site_url('backoffice/investment');?>" class="actions__item zmdi zmdi-link"></a>
            </div>
            <div class="quick-stats__chart peity-bar">
                4,7,6,2,5,3,8,6,6,4,8
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="quick-stats__item">
            <div class="quick-stats__info">
                <h2><?= display_money((float) $monto_total_recibir); ?></h2>
                <small>Monto Total a Recibir</small>
            </div>
            <div class="actions">
                <a href="#<?= '';//site_url('backoffice/referrals/inactive'); ?>" class="actions__item zmdi zmdi-link"></a>
            </div>
            <div class="quick-stats__chart peity-bar">
                4,7,6,2,5,3,8,6,6,4,8
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="quick-stats__item">
            <div class="quick-stats__info">
                <h2><?= display_money((float) $monto_pagado); ?></h2>
                <small>Monto Total Pagado</small>
            </div>
            <div class="actions">
                <a href="<?=site_url('backoffice/investment');?>" class="actions__item zmdi zmdi-link"></a>
            </div>
            <div class="quick-stats__chart peity-bar">9,4,6,5,6,4,5,7,9,3,6</div>
        </div>
    </div>
</div>
<div class="row quick-stats">
    <div class="col-sm-6 col-md-3">
        <div class="quick-stats__item">
            <div class="quick-stats__info">
                <h2><?= display_money((float) $monto_pendiente_pagar); ?></h2>
                <small>Monto Total Pendiente</small>
            </div>
            <div class="actions">
                <a href="<?=site_url('backoffice/investment');?>" class="actions__item zmdi zmdi-link"></a>
            </div>
            <div class="quick-stats__chart peity-bar">
                4,7,6,2,5,3,8,6,6,4,8
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="quick-stats__item">
            <div class="quick-stats__info">
                <h2><?= display_money($pagos_diarios); ?></h2>
                <small>Ingresos por Pagos Diarios</small>
            </div>
            <div class="actions">
                <a href="<?= site_url('backoffice/investment/dailyPay'); ?>" class="actions__item zmdi zmdi-link"></a>
            </div>
            <div class="quick-stats__chart peity-bar">
                6,4,8,6,5,6,7,8,3,5,9
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="quick-stats__item">
            <div class="quick-stats__info">
                <h2><?= display_money((float) $pagos_bonos); ?></h2>
                <small>Ingresos por Bonos</small>
            </div>
            <div class="actions">
                <a href="<?= site_url('backoffice/investment/myBonds'); ?>" class="actions__item zmdi zmdi-link"></a>
            </div>
            <div class="quick-stats__chart peity-bar">
                4,7,6,2,5,3,8,6,6,4,8
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="quick-stats__item">
            <div class="quick-stats__info">
                <h2><?= $referidos_activos; ?></h2>
                <small>Referidos Activos</small>
            </div>
            <div class="actions">
                <a href="<?= site_url('backoffice/referrals'); ?>" class="actions__item zmdi zmdi-link"></a>
            </div>
            <div class="quick-stats__chart peity-bar">9,4,6,5,6,4,5,7,9,3,6</div>
        </div>
    </div>
</div>
<div class="row quick-stats">
    <div class="col-sm-6 col-md-3">
        <div class="quick-stats__item">
            <div class="quick-stats__info">
                <h2><?= display_money($retiros_pendientes); ?></h2>
                <small>Retiros Pendientes</small>
            </div>
            <div class="actions">
                <a href="<?= site_url('backoffice/investment/historic'); ?>" class="actions__item zmdi zmdi-link"></a>
            </div>
            <div class="quick-stats__chart peity-bar">
                6,4,8,6,5,6,7,8,3,5,9
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="quick-stats__item">
            <div class="quick-stats__info">
                <h2><?= display_money((float) $retiros_procesados); ?></h2>
                <small>Retiros Procesados</small>
            </div>
            <div class="actions">
                <a href="<?= site_url('backoffice/investment/historic'); ?>" class="actions__item zmdi zmdi-link"></a>
            </div>
            <div class="quick-stats__chart peity-bar">
                4,7,6,2,5,3,8,6,6,4,8
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="quick-stats__item">
            <div class="quick-stats__info">
                <h2><?= $count_overdue; ?></h2>
                <small>Planes de Inversión Expirados</small>
            </div>
            <div class="actions">
                <a href="<?= site_url('backoffice/investment'); ?>" class="actions__item zmdi zmdi-link"></a>
            </div>
            <div class="quick-stats__chart peity-bar">9,4,6,5,6,4,5,7,9,3,6</div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="quick-stats__item">
            <div class="quick-stats__info">
                <h2><?= display_money((float) $planes_cancelados); ?></h2>
                <small> Planes Cancelados / Reembolsos</small>
            </div>
            <div class="actions">
                <a href="<?= site_url('backoffice/investment'); ?>" class="actions__item zmdi zmdi-link"></a>
            </div>
            <div class="quick-stats__chart peity-bar">
                4,7,6,2,5,3,8,6,6,4,8
            </div>
        </div>
    </div>
</div>
<style>
    .zwicon-facebook-official:before {
        content: "\e900";
    }

    .zwicon-facebook:before {
        content: "\ea90";
    }

    .zwicon-whatsapp:before {
        content: "\ea93";
    }
</style>
<div class="card-demo">
    <div class="card">
        <div class="card-body">
            <h3 class=""><?= $this->lang->line('application_module_LinkdeCadastro'); ?></h3>
            <h6>Comparte tu enlace de referidos para acelerar la duplicación de tu inversión.</h6>

            <div class="actions">
                <a href="javascript:void(0)" id="actionsFacebook" class="actions__item zwicon-facebook" data-trigger="hover" data-toggle="tooltip" data-placement="top" data-original-title="Compartir en Facebook"></a>
                <a href="javascript:void(0)" id="actionsWhatsApp" class="actions__item zwicon-whatsapp" data-trigger="hover" data-toggle="tooltip" data-placement="top" data-original-title="Compartir en Whatsapp"></a>
                <a href="javascript:void(0)" id="actionsCopy" data-clipboard-target="#actionsResource" class="actions__item zwicon-duplicate-alt" data-trigger="hover" data-toggle="tooltip" data-placement="top" data-original-title="Copiar"></a>
            </div>

            <a href="<?= site_url('backoffice/settings/link'); ?>" class="label label-success pull-right"><?= $this->lang->line('application_module_ultimosAlterar'); ?></a>
            </label>
            <input style="font-size: 15px;" class="form-control text-center" type="text" id="actionsResource" value="<?= site_url('sponsor/' . (!$this->user->link ? $this->user->id : $this->user->link)); ?>" readonly onclick="this.select();" />
            <div class="p-3"></div>
            <?php 
            $user = User::find_by_sql("SELECT `firstname`, `lastname` FROM `users` WHERE `id` = " . $this->user->enroller)[0];
            //print_r($user->firstname);exit();
            ?>
            <h4>Mi patrocinador es: <?= $user->firstname ?> <span style="color: #1E88E5">[<?= $user->lastname; ?>]</span></h4>
            <div class="p-3"></div>
        </div>
    </div>
</div>

<div class="card-demo">
    <div class="card">
        <div class="card-body">
            <h3 class=""><?= $this->lang->line('progress_my_investments'); ?></h3>
            <h6>Este es el progreso actual de todos tus planes de inversión activos.</h6>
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
                        <div class="progress-bar" role="progressbar" style="width:<?=(float) ($porcentaje / 2) ?>%;color: black;font-size: 15px;font-family: fantasy;">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="card-demo">
    <div class="card">
        <div class="card-body">
            <h3 class="">Calculadora de Ganancias</h3>
            <h6>Aquí puedes proyectar el rendimiento de tus inversiones. Recuerda que tienes la opción de acelerar la duplicación de tu capital, compartiendo tu enlace de referidos.</h6>
            <br>
            <div class="row">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">Monto a Invertir</th>
                            <th scope="col">Cant. Dias</th>
                            <th scope="col">% Diario</th>
                            <th scope="col">Pago Diario</th>
                            <th scope="col">Total a Recibir</th>
                            <th scope="col">Ganancia Neta</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th><input type="number" onchange="getValue()" id="amount" class="form-control" placeholder="Monto a invertir"></th>
                            <td><span id="days"><?= $setting->account_refresh_plan ?></span> </td>
                            <td><span id="percent"><?= $setting->earning_daily ?></span> %</td>
                            <td>$ <span id="diario">0</span> </td>
                            <td>$ <span id="total">0</span> </td>
                            <td>$ <span id="ganancia">0</span> </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<div style="margin-bottom: 30px;">
    <h4>¿Tienes alguna pregunta?</h4>
    <h5>Nuestro personal de atención al cliente estará complacido de dar respuesta a tus consultas.</h5>
    <h6 style="color:deepskyblue;"><strong>info@progresses.es</strong></h6>
</div>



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
        var dias = $('#days').html();
        var amount = $('#amount').val()
        var percent = $('#percent').html();
        var diario = (parseInt(amount) * parseInt(percent)) / 100;
        var ganancia = diario * parseInt(dias);
        var total = ganancia + parseInt(amount);
        $('#diario').html(diario);
        // $('#total').html(total);
        // $('#ganancia').html(ganancia);
        $('#total').html(ganancia);
        $('#ganancia').html(ganancia - amount);
    }
</script>