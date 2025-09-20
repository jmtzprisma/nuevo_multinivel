<div style="margin-bottom: 30px;">
    <h3><?= $this->lang->line('notificar_deposito'); ?></h3>
    <p class="m-0 subtitle"><?= $this->lang->line('notificar_deposito_message'); ?></p>
</div>
<?php if ($settings->lock_payout != "Y") : ?>
    <form action="<?= site_url('backoffice/depositFounds/newDeposit'); ?>" method="post" enctype="multipart/form-data">
    <?php endif; ?>
    <div class="card-demo">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <h3><?= $this->lang->line('metodos_pago'); ?>:</h3>
                </div>
                <input type="hidden" name="amount" value="<?= $invoices->sum ?>">
                <input type="hidden" name="invoice_id" value="<?= $invoices->id ?>">
                <hr>
                <div class="row">
                    <div class="col-lg-2">
                        <h5>Binance Pay</h5>
                    </div>
                    <div class="col-lg-6">
                        <input style="font-size: 15px;" class="form-control text-center" name="binance" type="text" placeholder="<?= $this->lang->line('introduce_pago'); ?>" />
                    </div>
                    <div class="col-lg-2">
                        <button type="button" id="btnPasteBinance" class="btn btn-outline-info"><?= $this->lang->line('paste'); ?></button>
                    </div>
                </div><br><br>
                <div class="row">
                    <div class="col-lg-2">
                        <h5>USDT, TRC20</h5>
                    </div>
                    <div class="col-lg-6">
                        <input style="font-size: 15px;" class="form-control text-center" name="hash" type="text" placeholder="<?= $this->lang->line('introduce_hash'); ?>" />
                    </div>
                    <div class="col-lg-2">
                        <button type="button" id="btnPasteHash" class="btn btn-outline-info"><?= $this->lang->line('paste'); ?></button>
                    </div>
                </div><br><br>
                <div class="row">
                    <div class="col-lg-2">
                        <h5>Bitcoin</h5>
                    </div>
                    <div class="col-lg-6">
                        <input style="font-size: 15px;" class="form-control text-center" name="bitcoin" type="text" placeholder="<?= $this->lang->line('introduce_pago'); ?>" />
                    </div>
                    <div class="col-lg-2">
                        <button type="button" id="btnPasteBtc" class="btn btn-outline-info"><?= $this->lang->line('paste'); ?></button>
                    </div>
                </div><br><br>
                <div class="row">
                    <div class="col-lg-2">
                        <h5>Reinversión</h5>
                    </div>
                    <div class="col-lg-6">
                        <input style="font-size: 15px;" class="form-control text-center money-mask" id="reinversion" name="reinversion" type="text" placeholder="Introduce el monto que deseas reinvertir" />
                        <br>
                        <label><span style="color: #3366FF"><?= display_money($monedero_retiro); ?></span> en tu balance disponible.</label>
                    </div>
                    <div class="col-lg-2">
                        <button type="button" id="btnPasteReinversion" class="btn btn-outline-info">Todo</button>
                    </div>
                </div><br><br>
                <h5><?= $this->lang->line('add_document'); ?></h5>
                <p class="m-0 subtitle"><?= $this->lang->line('archivos_permitidos'); ?></p>
                <input type="file" name="fileToUpload" id="fileToUpload" class="btn btn-outline-info">
                <div class="p-2"></div>
                <div class="row">
                    <div class="col-12">
                        <label>
                            <input type="checkbox" name="accept_plan" required>
                            <?= $this->lang->line('acepto_plan'); ?>&nbsp;<a target="blank" href="https://progresses.es/index.php/terminos-y-condiciones/"><?= $this->lang->line('terminos_condic'); ?></a>.
                        </label>
                    </div>
                </div>
                <div class="p-3"></div>
                <?php
                $settings = Setting::find(1);
                if ($settings->lock_payout == "Y") :
                ?>
                    <button type="button" class="btn btn-secondary"><?= $this->lang->line('desactivado'); ?></button>
                <?php else : ?>
                    <button type="submit" class="btn btn-primary"><?= $this->lang->line('notificar'); ?></button>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php if ($settings->lock_payout != "Y") : ?>
    </form>
<?php endif; ?>

<div style="margin-bottom: 30px;">
    <h3><?= $this->lang->line('important'); ?></h3>
    <p class="m-0 subtitle"><?= $this->lang->line('important_notificacion_message'); ?></p>
</div>

<?php $this->load->view('backoffice/_partials/questions'); ?>

<script>
    $("#btnPasteBinance").on("click", function() {
        navigator.clipboard.readText()
            .then(text => {
                //console.log('Texto del portapapeles:', text)
                $('[name="binance"]').val(text);
            })
            .catch(err => {
                console.error('Error al leer del portapapeles:', err)
            })
    });

    $("#btnPasteHash").on("click", function() {
        navigator.clipboard.readText()
            .then(text => {
                //console.log('Texto del portapapeles:', text)
                $('[name="hash"]').val(text);
            })
            .catch(err => {
                console.error('Error al leer del portapapeles:', err)
            })
    });
    $("#btnPasteBtc").on("click", function() {
        navigator.clipboard.readText()
            .then(text => {
                //console.log('Texto del portapapeles:', text)
                $('[name="bitcoin"]').val(text);
            })
            .catch(err => {
                console.error('Error al leer del portapapeles:', err)
            })
    });
    $("#btnPasteReinversion").on("click", function() {
        $("#reinversion").val('<?= display_money2($monedero_retiro); ?>')
    });
</script>