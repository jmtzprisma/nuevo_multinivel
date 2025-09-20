<?php
    $date = $this->user->bitcoin_address_last_update;
    if (null === $date) $date = DateTime::createFromFormat('d-m-Y', '01-01-2000');
    $date->modify('+7 days');
?>


<div class="alert alert-info alert-styled-left alert-bordered">
	<span class="text-semibold"><?=$this->lang->line('application_module_Fiqueatento');?>
</div>
<div class="alert alert-info alert-styled-left alert-bordered">
	<span class="text-semibold"><?=$this->lang->line('application_module_temuma');?></span>
	 <br><?=$this->lang->line('application_module_Criesua');?> <a href="https://blockchain.info/" target="_blank">LINK</a>. 
	 <br><?=$this->lang->line('application_module_suacarteira');?>
</div>
<div class="panel">
	<div class="panel-heading p-10 border-bottom-indigo">
		<h5 class="panel-title"><i class="fa fa-btc fa-fw position-left"></i> <?=$this->lang->line('application_module_Carteirabitcoin');?></h5>
	</div>
	<div class="panel-body">
		<form method="post" class="form-horizontal">
			<div class="form-group row">
				<label for="bitcoin_address" class="col-sm-3 control-label"><b><?//=$this->lang->line('application_module_Carteirabitcoin');?> Wallet USDT, TRC20, ID Binance</b></label>
				<div class="col-sm-6">
                    <?php if (time() >= $date->getTimestamp()):?>
                        <input id="bitcoin_address" class="form-control" type="text" name="bitcoin_address"
                               value="<?=$this->user->getBitcoinAddressDecrypt();?>" />
                    <?php else:?>
                        <span id="bitcoin_address" class="form-control">
                            <?=$this->user->getBitcoinAddressDecrypt();?></span>
                    <?php endif;?>
				</div>
			</div>

            <?php if (time() >= $date->getTimestamp()):?>
                <div class="form-group">
                    <p>Verification code</p>
                    <button type="button" id="btn1233" onclick="sendVerificationCode(this, 3);" class="btn btn-default" data-loading-text="<i class='fa fa-circle-o-notch fa-spin'></i> Generating code">Enviar Codigo a mi Email</button>
                    <input type="text" name="verification_code" id="txtWithdrawalCode3" class="form-control hidden" placeholder="Enviar Codigo a mi Email" required />
                </div>

                <div class="text-right">
                    <button type="submit" id="saveConfig" class="btn btn-primary btn-labeled hidden">
                        <b><i class="icon-floppy-disk"></i></b>
                        <?=$this->lang->line('application_module_Salvar');?>
                    </button>
                </div>
            <?php endif?>
		</form>
	</div>
</div>

<style>
    .hidden{
        display: none;
    }
</style>
<script>
    function sendVerificationCode(el, num) {
        let baseUrl = '<?=site_url()?>';
        $(el).text('Generating code ...').addClass('disabled');

        $.get(`${baseUrl}backoffice/settings/generate_verification_code`, function(result) {
            $(el).text('Send code to my email').addClass('hidden');

            $(`#btnWithdrawal${num}`).removeClass('hidden');
            $(`#txtWithdrawalCode${num}`).removeClass('hidden').focus().click();
            $(`#saveConfig`).removeClass('hidden');
        });
    }
</script>