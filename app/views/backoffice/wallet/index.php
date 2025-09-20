<div style="margin-bottom: 30px;">
    <h3><?= $this->lang->line('configurar_wallet'); ?></h3>
    <p class="m-0 subtitle"><?= $this->lang->line('configurar_wallet_message'); ?></p>
</div>

<form action="<?= site_url('backoffice/wallet/updateWallet'); ?>" method="post">
    <div class="card-demo">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-2">
                        <h5>Binance Pay</h5>
                    </div>
                    <div class="col-lg-6">
                        <input style="font-size: 15px; color: #3366FF;" class="form-control text-center" name="binance" type="text" placeholder="<?= $this->lang->line('configurar_wallet'); ?>" id=" " value="<?= $user->binance_address ?>" />
                    </div>
                </div><br><br>
                <div class="row">
                    <div class="col-lg-2">
                        <h5>USDT, TRC20</h5>
                    </div>
                    <div class="col-lg-6">
                        <input style="font-size: 15px; color: #3366FF;" class="form-control text-center" name="hash" type="text" placeholder="<?= $this->lang->line('introduce_hash'); ?>" id="actionsResource" value="<?= $user->bitcoin_address ?>" />
                    </div>
                </div><br><br>
                <div class="row">
                    <div class="col-lg-2">
                        <h5>Bitcoin</h5>
                    </div>
                    <div class="col-lg-6">
                        <input style="font-size: 15px; color: #3366FF;" class="form-control text-center" name="btc_address" type="text" placeholder="Introduce tu cuenta Bitcoin" id="actionsResource" value="<?= $user->btc_address ?>" />
                    </div>
                </div><br><br>
                <div class="p-3">
                    <div class="row">
                        <label class="form-check-label">
                            <input type="checkbox" class="form-check-input" value="terms" name="terms" required>
                            <?= $this->lang->line('acepto_metodos_pago'); ?> <a target="blank" href="https://progresses.es/index.php/terminos-y-condiciones/"><?= $this->lang->line('terminos_condic'); ?></a>.
                        </label>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary"><?= $this->lang->line('guardar'); ?></button>
            </div>
        </div>
    </div>
</form>
<div style="margin-bottom: 30px;">
    <h3><?= $this->lang->line('configurar_whatsapp'); ?></h3>
    <p class="m-0 subtitle"><?= $this->lang->line('configurar_whatsapp_message'); ?></p>
</div>
<form action="<?= site_url('backoffice/investment/save_whatsapp'); ?>" method="post">
    <div class="card-demo">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-2">
                        <h5><?= $this->lang->line('configurar_whatsapp'); ?></h5>
                    </div>
                    <div class="col-lg-6">
                        <input style="font-size: 15px; color: #3366FF;" class="form-control text-center" name="wsp" type="text" placeholder="+58 - 999 999 999" id="wsp" value="<?= $user->whatsapp ?>" required />
                    </div>
                </div><br><br>
                <button type="submit" class="btn btn-primary"><?= $this->lang->line('guardar'); ?></button>
            </div>
        </div>
    </div>
</form>
<div style="margin-bottom: 30px;">
    <h3><?= $this->lang->line('beneficiario_secundario'); ?></h3>
    <p class="m-0 subtitle"><?= $this->lang->line('beneficiario_secundario_message'); ?></p>
</div>
<form action="<?= site_url('backoffice/investment/save_beneficiario'); ?>" method="post">
    <div class="card-demo">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-2">
                        <h5><?= $this->lang->line('nombre_apellidos'); ?></h5>
                    </div>
                    <div class="col-lg-6">
                        <input style="font-size: 15px; color: #3366FF;" class="form-control text-center" name="nombre" type="text" placeholder="<?= $this->lang->line('nombre_apellidos_benef'); ?>" id="nombre" value="<?= $user->nombre_ben ?>" required />
                    </div>
                </div><br>
                <div class="row">
                    <div class="col-lg-2">
                        <h5><?= $this->lang->line('email'); ?></h5>
                    </div>
                    <div class="col-lg-6">
                        <input style="font-size: 15px; color: #3366FF;" class="form-control text-center" name="email_ben" type="email" placeholder="<?= $this->lang->line('email_beneficiario'); ?>" id="email_ben" value="<?= $user->email_ben ?>" required />
                    </div>
                </div><br><br>
                <button type="submit" class="btn btn-primary"><?= $this->lang->line('guardar'); ?></button>
            </div>
        </div>
    </div>
</form>
<form action="<?= site_url('backoffice/settings/password'); ?>" method="post" class="form-horizontal">
    <div class="card-demo">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-2">
                        <h5><?= $this->lang->line('settings_link_current_password'); ?></h5>
                    </div>
                    <div class="col-lg-5">
                        <input id="password" style="font-size: 15px; color: #3366FF;" class="form-control text-center" name="password" type="password" placeholder="<?= $this->lang->line('settings_link_current_password'); ?>" required />
                    </div>
                    <div class="col-sm-1">
                        <span toggle="#password" class="fa fa-2x fa-eye field-icon toggle-password" style=" margin-top: 0;"></span>
                    </div>
                </div><br>
                <div class="row">
                    <div class="col-lg-2">
                        <h5><?= $this->lang->line('settings_link_new_password'); ?></h5>
                    </div>
                    <div class="col-lg-5">
                        <input id="new_password" style="font-size: 15px; color: #3366FF;" class="form-control text-center" name="new_password" type="password" placeholder="<?= $this->lang->line('settings_link_new_password'); ?>" required />
                    </div>
                    <div class="col-sm-1">
                        <span toggle="#new_password" class="fa fa-2x fa-eye field-icon toggle-password" style=" margin-top: 0;"></span>
                    </div>
                </div><br>
                <div class="row">
                    <div class="col-lg-2">
                        <h5><?= $this->lang->line('settings_link_confirm_password'); ?></h5>
                    </div>
                    <div class="col-lg-5">
                        <input id="confirm_new_password" style="font-size: 15px; color: #3366FF;" class="form-control text-center" name="confirm_new_password" type="password" placeholder="<?= $this->lang->line('settings_link_confirm_password'); ?>" required />
                    </div>
                    <div class="col-sm-1">
                        <span toggle="#confirm_new_password" class="fa fa-2x fa-eye field-icon toggle-password" style=" margin-top: 0;"></span>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary"><?= $this->lang->line('guardar'); ?></button>
            </div>
        </div>
    </div>
</form>
<div style="margin-bottom: 30px;">
    <h3><?= $this->lang->line('important'); ?>:</h3>
    <p class="m-0 subtitle"><?= $this->lang->line('config_message'); ?></p>
    <p class="m-0 subtitle"><?= $this->lang->line('config_message1'); ?></p>
</div>

<?php $this->load->view('backoffice/_partials/questions'); ?>


<script type="text/javascript">
    $(document).ready(function() {

        $(".toggle-password").click(function() {
            $(this).toggleClass("fa-eye fa-eye-slash");
            var input = $($(this).attr("toggle"));
            if (input.attr("type") == "password") {
            input.attr("type", "text");
            } else {
            input.attr("type", "password");
            }
        });
    });
</script>