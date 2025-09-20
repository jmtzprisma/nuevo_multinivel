<div style="margin-bottom: 30px;">
    <h3><?= $this->lang->line('mis_planes_inversion'); ?></h3>
    <p class="m-0 subtitle"><?= $this->lang->line('mis_planes_inversion_message'); ?></p>
</div>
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
                    var theUrl = baseUrl+'serve/v1/coin/chartscroller?fsyms=BTC,ETH,SOL,BNB,USDT&tsyms=USD';
                    s.src = theUrl + (theUrl.indexOf("?") >= 0 ? "&" : "?") + "app=" + appName;
                    embedder.parentNode.appendChild(s);
                })();
            </script>
        </div>
    </div>
</div> -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table id="data-table" class="display table">
                <thead>
                    <tr>
                        <th><?= $this->lang->line('inicio'); ?></th>
                        <th><?= $this->lang->line('plan_id'); ?></th>
                        <th><?= $this->lang->line('amount_investment'); ?></th>
                        <th><?= $this->lang->line('total_receive'); ?></th>
                        <th><?= $this->lang->line('daily_pay'); ?></th>
                        <th><?= $this->lang->line('amount_pay'); ?></th>
                        <th><?= $this->lang->line('amount_pendding'); ?></th>
                        <th><?= $this->lang->line('progreso'); ?></th>
                        <th><?= $this->lang->line('monto_reembolsado'); ?></th>
                        <th><?= $this->lang->line('status'); ?></th>
                        <th><?= $this->lang->line('action'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 1;
                    foreach ($invoices as $invoice) :
                        $total = Invoice::find_by_sql("SELECT SUM(`sum` * 2) as sum FROM `invoices` INNER JOIN levels_payments on `invoices`.`sum` BETWEEN min_amount AND max_amount  WHERE `invoices`.`id` = '{$invoice->id}'")[0]->sum;
						$diario = Invoice::find_by_sql("SELECT ROUND(((`sum` * `percent_daily`) / 100) + .005, 2) as sum FROM `invoices` INNER JOIN levels_payments on `invoices`.`sum` BETWEEN min_amount AND max_amount  WHERE `invoices`.`id` = '{$invoice->id}'")[0]->sum;

                        
                        $pagos_diarios	= Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'credit' AND  `invoice_id` = '{$invoice->id}' AND  `subtype` = 'payment' AND `description` = 'Pago Diario.'")[0]->value;
                        $pagos_bonos	= Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'credit' AND  `invoice_id` = '{$invoice->id}' AND  `subtype` = 'bonus' AND (`description` = 'Bono por Patrocinicio.' or `description` = 'Depósito manual.')")[0]->value;
                        $percent = $invoice->sum > 0 ? number_format((($pagos_diarios + $pagos_bonos) * 100) / $invoice->sum, 0) : 0;


                        $reembolsado	= Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'credit' AND  `invoice_id` = '{$invoice->id}' AND  `subtype` = 'other' AND `user_id` = '{$this->user->id}' AND `description` = 'Reembolso.'")[0]->value;
                    ?>
                        <tr>
                            <td data-sort="<?=strtotime($invoice->date)?>"><?=date("d/m/Y", strtotime($invoice->date));?></td>
                            <td>P-<?=$invoice->id_pago; ?></td>
                            <td><?= display_money($invoice->sum); ?></td>
                            <td><?= display_money($total); ?></td>
                            <td><?= display_money($diario); ?></td>
                            <td><?= display_money($pagos_diarios + $pagos_bonos) ?></td>
                            <td style="color: #66FF66"><?= display_money($total - ($pagos_diarios + $pagos_bonos)) ?></td>
                            <td><?= $percent ?> %</td>
                            <td><?= display_money($reembolsado) ?></td>
                            <td>
                                <h6 class="text-center alert 
                                    <?php
                                    if ($invoice->status == "overdue")
                                        echo 'alert-dark';
                                    elseif ($invoice->status == "paid")
                                        echo 'alert-info';
                                    elseif ($invoice->status == "canceled")
                                        echo 'solid alert-danger';
                                    ?>">
                                    <?php if ($invoice->status != "canceled" && $invoice->status != "overdue"): ?><span style="color: #00FF00"><?php endif; ?>
                                        <?= ($invoice->status == "overdue" ? $this->lang->line('expirado') : ($invoice->status == 'paid' ? $this->lang->line('activo') : ($invoice->status == 'canceled' ? 'Reembolsado' : '-'))); ?>
                                    <?php if ($invoice->status != "canceled" && $invoice->status != "overdue"): ?></span><?php endif; ?>
                                </h6>
                            </td>
                            <td>
                                <?php

                                ?>
                                <?php if ($invoice->status == 'paid' && $percent < $setting->progreso_cacelation) { ?>
                                    <button type="button" data-url="<?= site_url('backoffice/auth/cancelInvoive/' . $invoice->id); ?>" class="btn btn-icon btn-xs btn-danger confirmaCancel"> <i class="fa fa-trash"></i></a>
                                <?php } ?>
                            </td>
                        </tr>
                    <?php
                        $i++;
                    endforeach;
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="modal_video" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary pr-15 pl-15 pt-10 pb-10">
                <h4 class="modal-title"><?= $this->lang->line('nueva_inversion'); ?></h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form action="<?= site_url('backoffice/investment/newInvestment'); ?>" method="post">
                <div class="modal-body">
                    <?php if ($status == 0) { ?>
                        <div class="form-group">

                            <label for="amount">Monto de la inversión:</label>
                            <input type="text" name="amount" id="amount" class="form-control mask-transfer" placeholder="Ex: <?= display_money(rand(100, 2000), ''); ?>" required autocomplete="off" />
                        </div>
                        <button type="submit" class="btn btn-primary">Generar inversión</button>
                    <?php } else { ?>
                        <h4>No se puede generar otra inversion mientras tengas facturas sin pagar</h4>
                    <?php } ?>
                </div>

            </form>
        </div>
    </div>
</div>
<div id="modalCancelConfirm" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header pr-15 pl-15 pt-10 pb-10">
                <h4 class="modal-title"><?= $this->lang->line('cancelar_inversion'); ?></h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12 text-center">
				            <button type="button" class="btn btn-secondary" data-dismiss="modal"><?= $this->lang->line('cancelar'); ?></button>
                            <a href="" class="btn btn-primary" id="btnAccept"><?= $this->lang->line('confirm'); ?>, <?= $this->lang->line('cancelar'); ?></a>
                        </div>
                    </div>
                </div>

            
        </div>
    </div>
</div>
<script>
    $(".confirmaCancel").on("click", function(){
        url = $(this).data("url");

        $("#btnAccept").attr('href', url);
        $("#modalCancelConfirm").modal("show");

    });
</script>