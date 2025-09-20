<div class="panel panel-flat">
	<div class="panel-body">
		<form method="post" class="form-horizontal">
			<div class="form-group row">
				<label for="name" class="col-sm-3 control-label"><b>Nombre del nivel:</b></label>
				<div class="col-sm-5"><input id="name" name="name" class="form-control" type="text" value="<?= isset($level_payment) ? $level_payment->name : '';?>" required/></div>
			</div>
			<div class="form-group row">
				<label for="min_amount" class="col-sm-3 control-label"><b>Monto mínimo:</b></label>
				<div class="col-sm-5"><input id="min_amount" name="min_amount" class="form-control" type="number" value="<?= isset($level_payment) ? $level_payment->min_amount : '';?>" required/></div>
			</div>
			<div class="form-group row">
				<label for="max_amount" class="col-sm-3 control-label"><b>Monto máximo:</b></label>
				<div class="col-sm-5"><input id="max_amount" name="max_amount" class="form-control" type="number" value="<?= isset($level_payment) ? $level_payment->max_amount : '';?>" required/></div>
			</div>
			<div class="form-group row">
				<label for="percent_daily" class="col-sm-3 control-label"><b>% Diario:</b></label>
				<div class="col-sm-5"><input id="percent_daily" name="percent_daily" class="form-control" type="number" value="<?= isset($level_payment) ? $level_payment->percent_daily : '';?>" required step=".01"/></div>
			</div>
			<div class="form-group row">
				<label for="duration_days" class="col-sm-3 control-label"><b>Dias de duración:</b></label>
				<div class="col-sm-5"><input id="duration_days" name="duration_days" class="form-control" type="number" value="<?= isset($level_payment) ? $level_payment->duration_days : '';?>" required/></div>
			</div>
			<div class="form-group row">
				<label for="hours_payment" class="col-sm-3 control-label"><b>Horas de pago:</b></label>
				<div class="col-sm-5"><input id="hours_payment" name="hours_payment" class="form-control" type="number" value="<?= isset($level_payment) ? $level_payment->hours_payment : '';?>" required/></div>
			</div>
			
			<div class="text-right">
				<button type="button" class="btn bg-teal btn-labeled" onclick="window.location.href='<?=site_url('admin/system/levels_payment');?>'"><b><i class="icon-circle-left2"></i></b>Regresar</button>
				<button type="submit" class="btn btn-primary btn-labeled"><b><i class="icon-floppy-disk"></i></b>Aceptar</button>
			</div>
		</form>
	</div>
</div>