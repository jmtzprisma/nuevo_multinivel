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
		<h5 class="panel-title"><i class="icon-list position-left"></i>Planes de Inversión reembolsados</h5>
	</div>
	<div class="table-responsive">
		<table class="table data">
			<thead><tr>
				<th width="70px">Inicio</th>
				<th class="text-center">Nombre y Apellidos</th>
				<th>Usuario</th>
				<th class="text-center">Monto Invertido</th>
				<th class="text-center">Plan ID</th>
				<th class="text-center">Monto a recibir</th>
				<th class="text-center">Pago Diario</th>
				<th class="text-center">Monto Pagado</th>
				<th class="text-center">Monto Pendiende</th>
				<th class="text-center">Progreso</th>
				<th class="text-center">Monto a Reembolsar</th>
				<th class="text-center">Estatus</th>
			</tr></thead>
			<tbody><?php foreach ($invoices as $invoice): ?>
				<?php 
					$user = User::find_by_id($invoice->user_id); 
					$updatevisit = Setting::find(1);
					$porcentaje_diario = $updatevisit->earning_daily;
					$duracion_plan = $updatevisit->account_refresh_plan;

					//$amount = Invoice::find_by_sql("SELECT sum(`value`)  as `value` FROM `invoices_items` WHERE `invoice_id`='".$invioce->id."'")[0]->value;
					$amount = $invoice->value;
					$monto_recibir = ($amount * ($porcentaje_diario / 100)) * ($duracion_plan / 100);
					$pago_diario = $amount * ($porcentaje_diario / 100);

					$monto_pagado = Invoice::find_by_sql("SELECT sum(`value`)  as `value` FROM `extracts` WHERE `invoice_id`='".$invioce->id."' and type='debit'")[0]->value;
				?>
				<tr>
					<td class="text-center"><?=date('Y-m-d', strtotime($invoice->date));?></td>
					<td><a href="<?=site_url('admin/users/view/' . $user->id);?>"><?=$user->firstname;?></a></td>
					<td class="text-center"><?=$user->lastname;?></td>
					<td class="text-center"><?=display_money($amount);?></td>
					<td class="text-center">P-<?=$invoice->id;?></td>
					<td class="text-center"><?=display_money($monto_recibir);?></td>
					<td class="text-center"><?=display_money($pago_diario);?></td>
					<td class="text-center"><?=display_money($monto_pagado);?></td>
					<td class="text-center"><?=display_money($monto_recibir - $monto_pagado);?></td>
					<td class="text-center"><?=$amount > 0 ? $monto_pagado / $amount : 0;?></td>
					<td class="text-center">reembolso</td>
					<td class="text-center">estatus</td>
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