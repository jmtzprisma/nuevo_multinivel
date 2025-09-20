<?php
/**
 * Author:      Felipe Medeiros
 * File:        all.php
 * Created in:  26/06/2016 - 09:52
 */
?>

<!-- BEGIN PANEL STATS -->
<div class="panel panel-flat">
	<div class="panel-heading p-10 border-bottom-indigo">
		<h5 class="panel-title"><i class="icon-list position-left"></i>Lista de facturas</h5>
	</div>
	<div class="table-responsive">
		<table class="table data">
			<thead><tr>
				<th width="70px">Fecha</th>
				<th class="text-center">Nombre y Apellidos</th>
				<th>Usuario</th>
				<th>Referido</th>
				<th class="text-center">Monto Invertido</th>
				<th class="text-center">Plan ID</th>
				<th class="text-center">Recibo N°</th>
				<th class="text-center">Bono de Referidos</th>
				<?php /*<th class="text-center">Bono Diario</th>*/ ?>
				<th class="text-center">Estatus</th>
			</tr></thead>
			<tbody><?php foreach ($extracts as $extract): ?>
				<?php 
					$user = User::find_by_id($extract->user_id); 
					$updatevisit = Setting::find(1);
					$porcentaje_diario = $updatevisit->earning_daily;
					$duracion_plan = $updatevisit->account_refresh_plan;

					//$amount = Invoice::find_by_sql("SELECT sum(`value`)  as `value` FROM `invoices_items` WHERE `invoice_id`='".$invioce->id."'")[0]->value;
					
					if(!is_null($extract->invoice_id) && $extract->invoice_id > 0)
						$inv = Invoice::find(['conditions' => ['id = ?', $extract->invoice_id]]);
					$amount = $inv->sum;
					//$monto_recibir = ($amount * ($porcentaje_diario / 100)) * ($duracion_plan / 100);
					//$pago_diario = $amount * ($porcentaje_diario / 100);

					//$monto_pagado = Invoice::find_by_sql("SELECT sum(`value`)  as `value` FROM `extracts` WHERE `invoice_id`='".$invioce->id."' and type='debit'")[0]->value;
					if(!is_null($extract->user_refered_id))
					{
						$usr = User::find_by_id($extract->user_refered_id);
						if(is_array($usr))
							$usr = $usr[0];

					}
				?>
				<tr>
					<td class="text-center"><?=date('Y-m-d', strtotime($invoice->date));?></td>
					<td><a href="<?=site_url('admin/users/view/' . $user->id);?>"><?=$user->firstname;?></a></td>
					<td class="text-center"><?=$user->lastname;?></td>
					<td class="text-center"><?=$usr->firstname;?></td>
					<td class="text-center"><?=display_money($amount);?></td>
					<td class="text-center">P-<?=$inv->id_pago;?></td>
					<td class="text-center"><?=$extract->id;?></td>
					<?php if(!is_null($extract->user_refered_id)): ?>
					<td class="text-center"><?= display_money($extract->value);?></td>
					<?php /*<td class="text-center"><?//display_money($extract->value);?></td>*/ ?>
					<?php else: ?>
					<td class="text-center"><?//display_money($$extract->value);?></td>
					<?php /*<td class="text-center"><?= display_money($extract->value);?></td>*/ ?>
					<?php endif; ?>
					<td class="text-center">
						<h6 class="label label-info">Acreditado</h6>
					</td>
				</tr>
			<?php endforeach;?></tbody>
		</table>
	</div>
</div>
<script type="text/javascript">
	$(document).ready(function() {
		$('.data').dataTable({
            order: [[0, 'desc']]
        });
	})
</script>