<?php

use App\Libraries\Officetoe;
use App\Services\RefreshPlan;

$userPlanActive = Plan::find_by_id($this->user->address_district);

/** @var RefreshPlan $refreshPlan */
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

<div class="row quick-stats">
    <div class="col-sm-6 col-md-3">
        <div class="quick-stats__item">
            <div class="quick-stats__info">

                <?php
                list($currency, $value) = explode(' ', display_money($this->user->balance));
                ?>
                <h2>
                    <?php
                    $daily_ears = Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'credit' AND  `subtype` != 'recharge' AND `user_id` = '{$this->user->id}' AND `bonus_cod` = 3")[0]->value
                        - Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'debit' AND `user_id` = '{$this->user->id}' AND `bonus_cod` = 3")[0]->value;;
                    ?>
                    <?= display_money($daily_ears); ?>
                </h2>
                <small>
                    <?= $this->lang->line('application_module_LIbalance'); ?>

                </small>
            </div>
            <div class="actions">
                <a href="<?= site_url('backoffice/ewallet/withdrawal'); ?>" class="actions__item zmdi zmdi-link"></a>
            </div>
            <div class="quick-stats__chart peity-bar">
                6,4,8,6,5,6,7,8,3,5,9
            </div>

        </div>

    </div>
    <div class="col-sm-6 col-md-3">
        <div class="quick-stats__item">
            <div class="quick-stats__info">
                <h2>
                    <?php $value = Extract::getBalanceByUserId($this->user->id); ?>
                    <?= display_money((float) $value); ?>
                    <?php //=display_money($this->user->ganhos + $this->user->balance_reserved);
                    ?>
                </h2>
                <small>
                    <?= $this->lang->line('application_module_Bonusbalance'); ?>

                </small>
            </div>
            <div class="actions">
                <a href="<?= site_url('backoffice/tree/linear'); ?>" class="actions__item zmdi zmdi-link"></a>
            </div>
            <div class="quick-stats__chart peity-bar">
                4,7,6,2,5,3,8,6,6,4,8
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="quick-stats__item">
            <?php
			$creditswithdrawal	= Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'credit' AND  `subtype` != 'recharge' AND `user_id` = '{$this->user->id}'")[0]->value;
            $debitswithdrawal	= Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'debit' AND `user_id` = '{$this->user->id}'")[0]->value;
            $calculo = $creditswithdrawal - $debitswithdrawal;
            ?>
            <div class="quick-stats__info">
                <h2>
                    <?= display_money((float) $calculo); ?>
                </h2>
                <small>
                    Monedero de retiro
                </small>
            </div>
            <div class="actions">
                <a href="<?= site_url('backoffice/tree/linear'); ?>" class="actions__item zmdi zmdi-link"></a>
            </div>
            <div class="quick-stats__chart peity-bar">9,4,6,5,6,4,5,7,9,3,6</div>
        </div>
    </div>

</div>
<div data-columns>
    <div class="card-demo">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title"><?= $this->lang->line('application_module_LinkdeCadastro'); ?></h4>
                <div class="actions">
                    <a href="javascript:void(0)" id="actionsFacebook" class="actions__item zwicon-facebook" data-trigger="hover" data-toggle="tooltip" data-placement="top" data-original-title="Compartir en Facebook"></a>
                    <a href="javascript:void(0)" id="actionsWhatsApp" class="actions__item zwicon-whatsapp" data-trigger="hover" data-toggle="tooltip" data-placement="top" data-original-title="Compartir en Whatsapp"></a>
                    <a href="javascript:void(0)" id="actionsCopy" data-clipboard-target="#actionsResource" class="actions__item zwicon-duplicate-alt" data-trigger="hover" data-toggle="tooltip" data-placement="top" data-original-title="Copiar"></a>
                </div>
                <a href="<?= site_url('backoffice/settings/link'); ?>" class="label label-success pull-right"><?= $this->lang->line('application_module_ultimosAlterar'); ?></a>
                <input class="form-control text-center" type="text" id="actionsResource" value="<?= site_url('sponsor/' . (!$this->user->link ? $this->user->id : $this->user->link)); ?>" readonly onclick="this.select();" />
                <div class="p-3"></div>
            </div>
        </div>
    </div>
</div>

<div class="row quick-stats">
    <div class="col-sm-6 col-md-3">
        <div class="quick-stats__item">
            <div class="quick-stats__info">
                <small>
                    Monto Total Invertido
                </small>
                <h2>
                    <?php $total_invertido = Invoice::find_by_sql("SELECT SUM(sum) AS sum FROM `invoices` WHERE `status` = 'paid' AND `user_id` = '{$this->user->id}'")[0]->sum; ?>
                    <?= display_money((float) $total_invertido); ?>
                </h2>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="quick-stats__item">
            <div class="quick-stats__info">
                <small>
                    Monto Total Pagado
                </small>
                <h2>
                    <?php $total_pagado = Invoice::find_by_sql("SELECT SUM(`value` + `tax`) AS sum FROM `withdrawals` WHERE `status` = 'paid' AND `user_id` = '{$this->user->id}'")[0]->sum; ?>
                    <?= display_money((float) $total_pagado); ?>
                </h2>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="quick-stats__item">
            <div class="quick-stats__info">
                <?php $total_recibir = Invoice::find_by_sql("SELECT SUM((sum * (SELECT `earning_daily` FROM `settings` WHERE id = 1) / 100) * (SELECT `account_refresh_plan` FROM `settings` WHERE id = 1)) AS sum FROM `invoices` WHERE `status` = 'paid' AND `user_id` = '{$this->user->id}'")[0]->sum; ?>
                <small>
                    Monto Total Pendiente
                </small>
                <h2>
                    <?= display_money((float) $total_recibir - $total_pagado); ?>
                </h2>
            </div>
        </div>
    </div>

</div>


<div class="card-demo">
    <div class="card">
        <div class="card-body">
            <h3 class=""><?=$this->lang->line('progress_my_investments');?></h3>
            <h6>Este es el progreso actual de todos tus planes de inversión activos.</h6>
            <br>
            <div class="row">
                <div class="col-lg-1 text-center">
                    <h4><?= number_format((100 / $total_recibir) * $total_pagado) ?>%</h4>
                </div>
                <div class="col-lg-11">
                    <div class="progress" style="height: 15px; border-radius:10px">
                        <div class="progress-bar" role="progressbar" style="width:<?= number_format((100 / $total_recibir) * $total_pagado) ?>%;color: black;font-size: 15px;font-family: fantasy;">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- 
<div class="card-demo">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Calculadora de Ganancias</h4>
            <h6 class="card-title">Aquí puedes proyectar el rendimiento de tus inversiones. Recuerda que tienes la opción de acelerar la duplicidad de tu capital, compartiendo tu enlace de referidos</h6>
            <table style="width:100%">
                <thead>
                    <tr>
                        <th>Monto a Invertir</th>
                        <th>Cant. Días</th>
                        <th>% Diario</th>
                        <th>Pago Diario</th>
                        <th>Total a recibir</th>
                        <th>Ganancia Neta</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><input type="text" class="form form-control" id="tbl_monto_invertir" onblur="calcula()"/></td>
                        <td>200</td>
                        <td>1.00%</td>
                        <td><span id="tbl_pago_diario"></span></td>
                        <td><span id="tbl_total_recibir"></span></td>
                        <td><span id="tbl_ganancia_neta"></span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div> -->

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
                            <th><input type="number" onchange="getValue()" id="amount"  class="form-control" placeholder="Monto a invertir"></th>
                            <td><span id="days"><?=$setting->account_refresh_plan?></span> </td>
                            <td><span id="percent"><?=$setting->earning_daily?></span> %</td>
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


<div class="card-demo">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">¿Tienes alguna pregunta?</h4>
            <h6 class="card-title">Nuestro personal de atención al cliente estará complacido de dar respuesta a tus consultas.</h6>
            <a href="mailto:info@progresses.es">info@progresses.es</a>
        </div>
    </div>
</div>



<?php /* <div data-columns>
    <div class="card widget-past-days">
        <div class="card-body">
            <script type="text/javascript">
                baseUrl = "https://widgets.cryptocompare.com/";
                var scripts = document.getElementsByTagName("script");
                var embedder = scripts[scripts.length - 1];
                var cccTheme = {
                    "General": {
                        "background": "",
                        "borderWidth": "0",
                        "borderColor": "",
                        "borderRadius": "0"
                    },
                    "Header": {
                        "background": "",
                        "color": "#FFF"
                    },
                    "Followers": {
                        "background": "#f7931a",
                        "color": "#FFF",
                        "borderColor": "#e0bd93",
                        "counterBorderColor": "#fdab48",
                        "counterColor": "#f5d7b2"
                    },
                    "Data": {
                        "priceColor": "#FFF",
                        "infoLabelColor": "#FFF",
                        "infoValueColor": "#FFF"
                    },
                    "Chart": {
                        "animation": true,
                        "fillColor": "#FFF",
                        "borderColor": "#FFF"
                    },
                    "Conversion": {
                        "background": "#000",
                        "lineHeight": "0",
                        "color": "#999"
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
                    var theUrl = baseUrl + 'serve/v1/coin/chart?fsym=BTC&tsym=USD';
                    s.src = theUrl + (theUrl.indexOf("?") >= 0 ? "&" : "?") + "app=" + appName;
                    embedder.parentNode.appendChild(s);
                })();
            </script>
        </div>

        <div class="flot-chart flot-chart--sm flot-past-days"></div>

        <div class="listview listview--bordered">
            <div class="listview__item">
                <div class="widget-past-days__info">
                    <small><?= $this->lang->line('application_module_PageViews'); ?></small>
                    <h3><?= number_format($this->settings->analytics_page_views, 0, '.', ',') ?></h3>
                </div>

                <div class="widget-past-days__chart hidden-sm">
                    <div class="peity-bar">6,9,5,6,3,7,5,4,6,5,6,4,2,5,8,2,6,9</div>
                </div>
            </div>

            <div class="listview__item">
                <div class="widget-past-days__info">
                    <small><?= $this->lang->line('application_module_SiteVisitors'); ?>
                    </small>
                    <h3><?= number_format($this->settings->analytics_site_visitors, 0, '.', ',') ?></h3>
                </div>

                <div class="widget-past-days__chart hidden-sm">
                    <div class="peity-bar">5,7,2,5,2,8,6,7,6,5,3,1,9,3,5,8,2,4</div>
                </div>
            </div>

            <div class="listview__item">
                <div class="widget-past-days__info">
                    <small><?= $this->lang->line('application_module_TotalClicks'); ?>
                    </small>
                    <h3><?= number_format($this->settings->analytics_total_cliks, 0, '.', ',') ?></h3>
                </div>

                <div class="widget-past-days__chart hidden-sm">
                    <div class="peity-bar">5,7,2,5,2,8,6,7,6,5,3,1,9,3,5,8,2,4</div>
                </div>
            </div>

            <?php if (false) : ?>
                <div class="listview__item">
                    <div class="widget-past-days__info">
                        <small><?= $this->lang->line('application_module_TotalReturns'); ?>
                        </small>
                        <h3>300</h3>
                    </div>

                    <div class="widget-past-days__chart hidden-sm">
                        <div class="peity-bar">3,9,1,3,5,6,7,6,8,2,5,2,7,5,6,7,6,8</div>
                    </div>
                </div>
            <?php endif ?>
        </div>
    </div>

    <div class="card widget-visitors">
        <div class="card-body">
            <h4 class="card-title">
                <?= $this->lang->line('application_module_RealtimeVisitors');

                ?>
            </h4>
            <h6 class="card-subtitle"></h6>

            <div class="widget-visitors__stats">
                <div>
                    <strong><?= number_format($this->settings->analytics_visitors_24h, 0, '.', ',') ?></strong>
                    <small>
                        <?= $this->lang->line('application_module_Visitorforlast24hours'); ?>
                    </small>
                </div>
                <div>
                    <strong><?= number_format($this->settings->analytics_visitors_30m, 0, '.', ',') ?></strong>
                    <small>
                        <?= $this->lang->line('application_module_Visitorslast30minutes'); ?>
                    </small>
                </div>
            </div>

            <div class="widget-visitors__map map-visitors"></div>
        </div>


    </div>

    <div class="card todo">



        <iframe src="https://goldinvesting.online/finance/stati.html" width="100%" height="400" frameborder="0" scrolling="no"></iframe></p>


    </div>

    <div class="card widget-visitors">
        <div class="card-body">
            <h4 class="card-title"><?= $this->lang->line('application_module_ultimosIndicados'); ?></h4>
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th><?= $this->lang->line('application_module_Datax'); ?></th>
                        <th><?= $this->lang->line('application_module_Nome'); ?></th>
                        <th><?= $this->lang->line('application_module_Celular'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($l_sponsored) <= 0) : ?>
                        <tr>
                            <td colspan="2" class="text-center"><?= $this->lang->line('application_module_ainda'); ?></td>
                        </tr>
                    <?php else : ?>
                        <?php foreach ($l_sponsored as $user) : ?>
                            <tr>
                                <td><small><?= date($this->settings->date_format, strtotime($user->create_date)); ?></small></td>
                                <td><?= ($user->firstname . ' ' . $user->lastname); ?></td>
                                <td><?= $user->mobilephone; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
            <div class="p-3"></div>
        </div>
    </div>

    <div class="card widget-visitors" style="display:none;">
        <div class="card-body">
            <h4 class="card-title"><?= $this->lang->line('application_module_Investimentoxd'); ?></h4>
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th> <small><?= $this->lang->line('application_module_ValorInvestido'); ?> </small></th>
                        <th> <small><?= $this->lang->line('application_module_GanhoDiario'); ?> </small></th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?= display_money($investido) ?></td>
                        <td><?php // echo display_money($diario)
                            ?>0</td>
                    </tr>
                    <tr>
                        <td colspan="2"><?= $this->lang->line('application_module_PagodeSeg'); ?></td>
                    </tr>
                </tbody>
            </table>
            <div class="p-3"></div>
        </div>
    </div>

    <div class="card widget-visitors">
        <div class="card-body">
            <h4 class="card-title"><?= $this->lang->line('application_module_PlanAtivo'); ?></h4>
            <div class="text-center">
                <img src="<?= base_url('assets/images/' . get_image_number($userPlanActive->id) . '.png') ?>" alt="<?= $userPlanActive->name; ?>" class="img img-responsive" style="width: 150px !important;">
            </div>
        </div>
        <div class="card-body">
            <h4 class="card-title"><?= $this->lang->line('application_module_Status'); ?></h4>
            <div class="btn btn-<?php if ($this->user->status == 'active') echo 'success';
                                else echo 'warning'; ?> btn-block btn-labeled">
                <?php
                if ($this->user->status == 'active') echo '<b><i class="icon-check"></i></b>' . $this->lang->line('application_module_PagoAtivo');
                else echo '<b><i class="icon-cross"></i></b> ' . $this->lang->line('application_module_PagoInativo');
                ?>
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

    <div class="card widget-visitors">

    </div>










    <div class="card widget-pie">
        <div class="col-6 col-sm-4 col-md-6 col-lg-4 widget-pie__item">
            <div class="easy-pie-chart" data-percent="5" data-size="80" data-track-color="rgba(0,0,0,0.5)" data-bar-color="#fff">
                <span class="easy-pie-chart__value">5</span>
            </div>
            <div class="widget-pie__title"><?= $this->lang->line('application_module_Reference'); ?><br> <?= $this->lang->line('application_module_Direct'); ?></div>
        </div>



        <div class="col-6 col-sm-4 col-md-6 col-lg-4 widget-pie__item">
            <div class="easy-pie-chart" data-percent="50" data-size="80" data-track-color="rgba(0,0,0,0.35)" data-bar-color="#fff">
                <span class="easy-pie-chart__value"><?= $this->settings->earning_daily ?></span>
            </div>
            <div class="widget-pie__title"> <?= $this->lang->line('application_module_Earnings'); ?><br><?= $this->lang->line('application_module_Daily'); ?>
            </div>
        </div>




        <?php $percent = estimateValueForRefreshPlan($this->user)['percent']; ?>
        <div class="col-6 col-sm-4 col-md-6 col-lg-4 widget-pie__item">
            <div class="easy-pie-chart" data-percent="<?php //echo $percent
                                                        ?>200" data-size="80" data-track-color="rgba(0,0,0,0.35)" data-bar-color="#fff">
                <span class="easy-pie-chart__value">200</span>
            </div>
            <div class="widget-pie__title"> <?= $this->lang->line('application_module_Invested'); ?> <br> <?= $this->lang->line('application_module_capital'); ?>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h4 class="card-title"><?= $this->lang->line('application_module_Historical'); ?> </h4>
            <h6 class="card-subtitle"></h6>
            <div class="flot-chart flot-dynamic"></div>
            <div class="flot-chart-legends flot-chart-legends--dynamic"></div>
        </div>
    </div>
</div> */ ?>


<script>
    // function calcula(){
    //     monto = $("#tbl_monto_invertir").val();
        
    //     $("#tbl_pago_diario").html(monto * .01);
    //     $("#tbl_total_recibir").html(monto * 2);
    //     $("#tbl_ganancia_neta").html((monto * 2) - monto);
    // }
        
    function getValue(){
        var dias= $('#days').html();
        var amount = $('#amount').val()
        var percent = $('#percent').html();
        var diario = (parseInt(amount) * parseInt(percent))/100;
        var ganancia = diario * parseInt(dias);
        var total = ganancia + parseInt(amount);
        $('#diario').html(diario);
        $('#total').html(total);
        $('#ganancia').html(ganancia);
    }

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
</script>