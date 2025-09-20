<div class="panel panel-flat">
	<div class="panel-body">
		<form method="post" class="form-horizontal">
		
			<div class="form-group row">
				<label for="company_name" class="col-sm-3 control-label"><b>Empresa:</b></label>
				<div class="col-sm-5"><input id="company_name" name="company_name" class="form-control" type="text" value="<?=$settings->company_name;?>" required/></div>
			</div>
			<div class="form-group row">
				<label for="coampany_email" class="col-sm-3 control-label"><b>E-mail Empresa:</b></label>
				<div class="col-sm-5"><input id="company_email" name="company_email" class="form-control" type="text" value="<?=$settings->company_email;?>" required/></div>
			</div>
		<input id="dolar" name="dolar" class="form-control mask-transfer" type="hidden" value="<?=number_format($settings->dolar, 2, '.', ',');?>" required/>
		
            <div class="form-group row" style="display: none">
                <label for="dolar" class="col-sm-3 control-label"><b>% Diario:</b></label>
                <div class="col-sm-5"><input id="dolar" name="earning_daily" class="form-control mask-transfer" type="text" value="<?=number_format($settings->earning_daily, 2, '.', ',');?>" required/></div>
            </div>
            <div class="form-group row" style="display: none">
                <label for="hours_first_payment" class="col-sm-3 control-label"><b>Horas para primer pago:</b></label>
                <div class="col-sm-5"><input id="hours_first_payment" name="hours_first_payment" class="form-control" type="number" value="<?=$settings->hours_first_payment;?>" required/></div>
            </div>
			<div class="form-group row">
				<label for="maintenance" class="col-sm-3 control-label"><b>Mantenimiento:</b></label>
				<div class="col-sm-5"><input name="maintenance" type="checkbox" data-labelauty="Site fechado para manutenção" value="Y" <?php if($settings->maintenance == "Y"){ ?> checked="checked" <?php } ?>> Cerrado por Mantenimiento</div>
			</div>
			<div class="form-group row">
				<label for="lock_login" class="col-sm-3 control-label"><b>Cerrar Login:</b></label>
				<div class="col-sm-5"><input name="lock_login" type="checkbox" data-labelauty="Bloquear login de empreendedores" value="Y" <?php if($settings->lock_login == "Y"){ ?> checked="checked" <?php } ?>> Bloquear login de Inversionistas.</div>
			</div>
			<div class="form-group row">
				<label for="lock_payout" class="col-sm-3 control-label"><b>Bloquear Depósitos:</b></label>
				<div class="col-sm-5"><input name="lock_payout" type="checkbox" data-labelauty="Bloquear depósitos" value="Y" <?php if($settings->lock_payout == "Y"){ ?> checked="checked" <?php } ?>> Los inversionistas no pueden notificar depósitos.</div>
			</div>
			<div class="form-group row">
				<label for="lock_register" class="col-sm-3 control-label"><b>Bloquear Registros:</b></label>
				<div class="col-sm-5"><input name="lock_register" type="checkbox" data-labelauty="Bloquear cadastro de novos empreendedores" value="Y" <?php if($settings->lock_register == "Y"){ ?> checked="checked" <?php } ?>> Bloquear registro de nuevos inversionistas.</div>
			</div>
			<div class="form-group row">
				<label for="lock_withdrawal" class="col-sm-3 control-label"><b>Bloquear Retiros:</b></label>
				<div class="col-sm-5"><input name="lock_withdrawal" type="checkbox" data-labelauty="Bloquear Retiros" value="Y" <?php if($settings->lock_withdrawal == "Y"){ ?> checked="checked" <?php } ?>> Bloquear retiros de Inversionistas.</div>
			</div>
		<input name="lock_transfer" type="hidden" data-labelauty="Bloquear Transferencia" value="Y" <?php if($settings->lock_transfer == "Y"){ ?> checked="checked" <?php } ?>>
	
				<input id="transfer_percent" name="transfer_percent" class="form-control" type="hidden" value="<?=$settings->transfer_percent;?>" min="0" max="100" required/>

	
				<input id="transfer_min" name="transfer_min" class="form-control" type="hidden" value="<?=$settings->transfer_min;?>" required/>
			
			<div class="form-group row">
				<label for="min_withdrawal" class="col-sm-3 control-label"><b>Retiro Minimo:</b></label>
				<div class="col-sm-5">
				<input id="min_withdrawal" name="min_withdrawal" class="form-control" type="number" value="<?=$settings->min_withdrawal;?>" required/>
				</div>
			</div>
            <!-- <div class="form-group row">
                <label for="min_withdrawal" class="col-sm-3 control-label"><b>Retiro Minimo (Bonus diario):</b></label>
                <div class="col-sm-5">
                    <input id="min_withdrawal_daily" name="min_withdrawal_daily" class="form-control" type="number" value="<?=$settings->min_withdrawal_daily;?>" required/>
                </div>
            </div> -->
			<div class="form-group row">
                <label for="min_withdrawal" class="col-sm-3 control-label"><b>% Comisión de  Referidos</b></label>
                <div class="col-sm-5">
					<input id="patrocinador_percent" name="patrocinador_percent" class="form-control mask-transfer" type="text" value="<?=number_format($settings->unroller_percent, 2, '.', ',');?>" required/>
				</div>
			</div>
			<div class="form-group row">
                <label for="cacelation_percent" class="col-sm-3 control-label"><b>% Cancelación</b></label>
                <div class="col-sm-5">
					<input id="cacelation_percent" name="cacelation_percent" class="form-control mask-transfer" type="text" value="<?=number_format($settings->cancellation_percent, 2, '.', ',');?>" required/>
            	</div>
            </div>
			<div class="form-group row">
                <label for="progreso_cacelation" class="col-sm-3 control-label"><b>% Progreso Máximo para Cancelación</b></label>
                <div class="col-sm-5">
					<input id="progreso_cacelation" name="progreso_cacelation" class="form-control mask-transfer" type="text" value="<?=number_format($settings->progreso_cacelation, 2, '.', ',');?>" required/>
            	</div>
            </div>
			<div class="form-group row">
                <label for="min_withdrawal" class="col-sm-3 control-label"><b>% Comisión de Depósito</b></label>
                <div class="col-sm-5">
					<input id="enter_percent" name="enter_percent" class="form-control mask-transfer" type="text" value="<?=number_format($settings->entrance_percent, 2, '.', ',');?>" required/>
		         </div>
            </div>
			<!-- <div class="form-group row">
                <label for="min_withdrawal" class="col-sm-3 control-label"><b>Retiro Minimo (Ganancias):</b></label>
                <div class="col-sm-5">
                    <input id="min_withdrawal_earn" name="min_withdrawal_earn" class="form-control" type="number" value="<?=$settings->min_withdrawal_earn;?>" required/>
                </div>
            </div> -->
			<div class="form-group row">
				<label for="withdrawal_percent" class="col-sm-3 control-label"><b>% Sob. Retiro:</b></label>
				<div class="col-sm-5">
				<input id="withdrawal_percent" name="withdrawal_percent" class="form-control" type="number" value="<?=$settings->withdrawal_percent;?>" min="0" max="100" required/> 0 = Para no cobrar % sobre retiro.
				</div>
			</div>
			
				<input id="min_recharge" name="min_recharge" class="form-control" type="hidden" value="<?=$settings->min_recharge;?>" required/>
			
			<div class="form-group row">
				<label for="date_format" class="col-sm-3 control-label"><b>Formato de Fecha:</b></label>
				<div class="col-sm-5">
				<?php $options = array(
				'F j, Y'	=> date("F j, Y"),
				'Y/m/d'		=> date("Y/m/d"),
				'm/d/Y'		=> date("m/d/Y"),
				'd/m/Y'		=> date("d/m/Y"),
				'd.m.Y'		=> date("d.m.Y"),
				'd-m-Y' 	=> date("d-m-Y"),
					);
			echo form_dropdown('date_format', $options, $settings->date_format, 'class="form-control"'); ?>
				</div>
			</div>
			<div class="form-group row">
				<label for="date_time_format" class="col-sm-3 control-label"><b>Formato de Hora:</b></label>
				<div class="col-sm-5">
				<?php $options = array(
						'g:i a'	=> date("g:i a"),
						'g:i A'	=> date("g:i A"),
						'H:i'	=> date("H:i"),
					);
				echo form_dropdown('date_time_format', $options, $settings->date_time_format, 'class="form-control"'); ?>
				</div>
			</div>
			<div class="form-group row">
				<label for="currency" class="col-sm-3 control-label"><b>Simbolo de moneda:</b></label>
				<div class="col-sm-5"><input id="currency" class="form-control" type="text" name="currency" value="<?=$settings->currency;?>" /></div>
			</div>
			<div class="form-group row">
				<label for="money_format" class="col-sm-3 control-label"><b>Formato de Moneda:</b></label>
				<div class="col-sm-5">
				<?php $options = array(
						'1'  => "1,234.56",
						'2'  => "1.234,56",
						'3'  => "1234.56",
						'4'  => "1234,56",
					);
					echo form_dropdown('money_format', $options, $settings->money_format, 'class="form-control"'); ?>
					</div>
			</div>
			<div class="form-group row">
				<label for="money_currency_position" class="col-sm-3 control-label"><b>Ubicación del simbolo:</b></label>
				<div class="col-sm-5">
					<?php $options = array(
						'1'  => $settings->currency . " 100",
						'2'  => "100 " . $settings->currency,
					);
					echo form_dropdown('money_currency_position', $options, $settings->money_currency_position, 'class="form-control"'); ?>
				</div>
			</div>
			<input type="hidden" name="visits" value="0">
			<input type="hidden" name="real_visits" value="">
			<input type="hidden" name="registers" value="0">
			<input type="hidden" name="real_registers" value="">
			<input type="hidden" name="min_withdrawal_earn" value="0">
			<input type="hidden" name="min_withdrawal_daily" value="0">
			
			<?php /* <div class="form-group row">
				<label for="visits" class="col-sm-3 control-label"><b>Visitantes:</b></label>
				<div class="col-sm-5">
				<input id="visits" name="visits" class="form-control" type="number" value="<?=$settings->visits;?>" required/>
				</div>
			</div>
			<div class="form-group row">
				<label for="real_visits" class="col-sm-3 control-label"><b>Visitantes Reales:</b></label>
				<div class="col-sm-5">
				<input id="real_visits" name="real_visits" class="form-control" type="text" value="<?=$settings->real_visits;?>" disabled readonly="readonly"/>
				</div>
			</div>
			<div class="form-group row">
				<label for="registers" class="col-sm-3 control-label"><b>Registros:</b></label>
				<div class="col-sm-5">
				<input id="registers" name="registers" class="form-control" type="number" value="<?=$settings->registers;?>" required/>
				</div>
			</div>
			<div class="form-group row">
				<label for="real_registers" class="col-sm-3 control-label"><b>Registros Reales:</b></label>
				<div class="col-sm-5">
				<input id="real_registers" name="real_registers" class="form-control" type="text" value="<?=$settings->real_registers;?>" disabled readonly="readonly"/>
				</div>
			</div> */ ?>
		
				<input id="bet" name="bet" class="form-control" type="hidden" value="<?=$settings->bet;?>" required/>
			
		
				<input id="real_bet" name="real_bet" class="form-control" type="hidden" value="<?=$settings->real_bet;?>" disabled readonly="readonly"/>
			
		

            <?php
            /** @see \App\Libraries\Officetoe::getAccountLimitToRefreshPlan() */
            ?>
			<div class="form-group row" style="display: none;">
				<label for="real_bet" class="col-sm-3 control-label"><b>Duración del Plan:</b></label>
				<div class="col-sm-5">
				<input id="account_refresh_plan" name="account_refresh_plan" class="form-control" type="text" value="<?=$settings->account_refresh_plan;?>"/>
				</div>
			</div>

			<div class="text-right">
				<button type="submit" class="btn btn-primary">Guardar <i class="icon-floppy-disk position-right"></i></button>
			</div>
		</form>
	</div>
</div>
			<script type="text/javascript">
				$(document).ready(function () {
				$('.mask-transfer').priceFormat({
						prefix: '',
						            centsSeparator: '.',
						thousandsSeparator: ''
								});
				})
			</script>