<div style="margin-bottom: 30px;">
    <h3><?= $this->lang->line('monedero_retiro'); ?></h3>
    <p class="m-0 subtitle"><?= $this->lang->line('monedero_retiro_message'); ?></p>
</div>
<!-- 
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
</div> -->
<div class="card-demo">
    <div class="card">
        <div class="card-body">
            <form action="<?=site_url('backoffice/investment/withdrawal');?>" method="post">
                <div class="row">
                    <div class="col-lg-2">
                        <h5><?= $this->lang->line('balance_disponible'); ?>:</h5>
                    </div>
                    <div class="col-lg-6">
                        <?php
                        $creditswithdrawal	= Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'credit' AND  `subtype` != 'recharge' AND `user_id` = '{$this->user->id}'")[0]->value;
                        $debitswithdrawal	= Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'debit' AND `user_id` = '{$this->user->id}'")[0]->value;
		                $retiros_procesados = Invoice::find_by_sql("SELECT SUM(`value` + `tax`) AS sum FROM `withdrawals` WHERE `status` = 'paid' AND `user_id` = '{$this->user->id}'")[0]->sum; 

                        $calculo = ($creditswithdrawal - $debitswithdrawal);
                        ?>
                        <span style="font-size: 15px;">
                            <?= display_money((float) $calculo); ?>
                        </span>
                    </div>
                </div><br><br>
                <div class="row">
                    <div class="col-lg-2">
                        <h5><?= $this->lang->line('monto_retirar'); ?>:</h5>
                    </div>
                    <div class="col-lg-6">
                        <input style="font-size: 15px;" class="form-control text-center money-mask" type="text" name="amount" id="amount"
                            placeholder="Introduce el monto del retiro" id="actionsResource" value="" required />
                    </div>
                    <div class="col-lg-2">
                        <button type="button" id="btnPasteAmount" class="btn btn-outline-info">Todo</button>
                    </div>
                </div><br><br>
                <div class="row">
                    <div class="col-lg-2">
                        <h5><?= $this->lang->line('metodo_pago'); ?></h5>
                    </div>
                    <div class="col-lg-6">
                        <select class="form-control" name="type" required style="text-align: center;" required>
                            <option value=""><?= $this->lang->line('seleccione_billetera'); ?></option>
                            <?php if (!empty($user->bitcoin_address)){?>
                            <option value="<?= $user->bitcoin_address?>">USDT, TRC20 (<?= $user->bitcoin_address?>)</option>
                            <?php }?>
                            <?php if (!empty($user->binance_address)){?>
                            <option value="<?= $user->binance_address?>">Binance Pay (<?= $user->binance_address?>)</option>
                            <?php }?>
                            <?php if (!empty($user->btc_address)){?>
                            <option value="<?= $user->btc_address?>">Bitcoin (<?= $user->btc_address?>)</option>
                            <?php }?>

                        </select>
                    </div>
                </div><br><br>
                <div class="col-lg-12">
                    <input type="checkbox" id="confirm" required>
                    <label for="confirm"><?= $this->lang->line('acepto_retirar'); ?> <a target="blank" href="https://progresses.es/index.php/terminos-y-condiciones/"><?= $this->lang->line('terminos_condic'); ?></a>.</label>
                </div>
                <div class="p-3"></div>
                <?php
                    $pending = Extract::find_by_sql("SELECT count(*) AS count FROM `withdrawals` WHERE `status` = 'open' AND `user_id` = '{$this->user->id}'")[0]->count;
                    if($pending == 0 ):
                ?>
                <center><button type="submit" class="btn btn-primary"><?= $this->lang->line('guardar'); ?></button></center>
                <?php else: ?>
                    <div class="alert alert-warning alert-dismissible fade show">
                        <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="me-2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                        <strong>¡Retiro pendiente!</strong> Actualmente tienes un retiro pendiente
                    </div>
                <?php endif; ?>
            </form>
        </div>
    </div>
</div>

<script>
    $("#btnPasteAmount").on("click", function() {
        $("#amount").val('<?= (float) display_money2($calculo); ?>')
    });
</script>
<?php $this->load->view('backoffice/_partials/questions'); ?>