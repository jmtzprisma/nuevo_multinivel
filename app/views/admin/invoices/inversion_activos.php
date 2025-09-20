<?php
/**
 * Author:      Felipe Medeiros
 * File:        all.php
 * Created in:  26/06/2016 - 09:52
 */
?>
<!-- <div class="row">
	<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
		<div class="dashboard-stat bg-orange-400">
			<div class="visual">
				<i class="icon-coins"></i>
			</div>
			<div class="details">
				<div class="number"><?=display_money($abertos);?></div>
				<div class="desc">Abiertos</div>
			</div>
		
		</div>
	</div>
	<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
		<div class="dashboard-stat bg-primary-800">
			<div class="visual">
				<i class="icon-wallet"></i>
			</div>
			<div class="details">
				<div class="number"><?=display_money($pagos);?></div>
				<div class="desc">Pagos</div>
			</div>
		
		</div>
	</div>
	<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
		<div class="dashboard-stat bg-grey-800">
			<div class="visual">
				<i class="icon-coins"></i>
			</div>
			<div class="details">
				<div class="number"><?=display_money($cancelados);?></div>
				<div class="desc">Cancelados</div>
			</div>
			
		</div>
	</div>

</div> -->
<!-- BEGIN PANEL STATS -->
<div class="panel panel-flat">
	<div class="panel-heading p-10 border-bottom-indigo">
		<h5 class="panel-title"><i class="icon-list position-left"></i>Planes de <?= $page_name ?></h5>
	</div>
	<div class="table-responsive">
		<table class="table data">
			<thead><tr>
				<th width="70px">Inicio</th>
				<th class="text-center">Nombre y Apellidos</th>
				<th>Usuario</th>
				<th class="text-center">Monto Invertido</th>
				<th class="text-center">Plan ID</th>
				<?php if($page_name == 'Planes de Inversión activo'): ?>
				<th class="text-center">Monto Total a Recibir</th>
				<?php else: ?>
				<th class="text-center">Monto Total a Pagar</th>
				<?php endif; ?>
				<th class="text-center">Pago Diario</th>
				<th class="text-center">Monto Pagado</th>
				<th class="text-center">Monto Pendiende</th>
				<th class="text-center">Progreso</th>
				<!-- <th class="text-center">Progreso</th> -->
				<th class="text-center">Estatus</th>
				<th class="text-center">Back Office</th>
			</tr></thead>
			<tbody><?php foreach ($invoices as $invoice): ?>
				<?php 
					$user = User::find_by_id($invoice->user_id); 
					
					$monto_recibir = Invoice::find_by_sql("SELECT SUM(`sum` * 2) as sum FROM `invoices` INNER JOIN levels_payments on `invoices`.`sum` BETWEEN min_amount AND max_amount  WHERE `invoices`.`id` = '{$invoice->id}'")[0]->sum;
					$pago_diario = Invoice::find_by_sql("SELECT ROUND(((`sum` * `percent_daily`) / 100) + .005, 2) as sum FROM `invoices` INNER JOIN levels_payments on `invoices`.`sum` BETWEEN min_amount AND max_amount  WHERE `invoices`.`id` = '{$invoice->id}'")[0]->sum;

					$pagos_diarios	= Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'credit' AND  `invoice_id` = '{$invoice->id}' AND  `subtype` = 'payment' AND `description` = 'Pago Diario.'")[0]->value;
					$pagos_bonos	= Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'credit' AND  `invoice_id` = '{$invoice->id}' AND  `subtype` = 'bonus' AND `description` != 'Bono Diario.'")[0]->value;
					$monto_pagado 	= $pagos_diarios + $pagos_bonos;
					$percent 		= $invoice->sum > 0 ? number_format((($monto_pagado) * 100) / $invoice->sum, 0) : 0;
				?>
				<tr>
					<td class="text-center" data-sort="<?=strtotime($invoice->date)?>"><?=date('Y-m-d', strtotime($invoice->date));?></td>
					<td><a href="<?=site_url('admin/users/view/' . $user->id);?>"><?=$user->firstname;?></a></td>
					<td class="text-center"><?=$user->lastname;?></td>
					<td class="text-center"><?=display_money($invoice->sum);?></td>
					<td class="text-center">P-<?=$invoice->id_pago;?></td>
					<td class="text-center"><?=display_money($monto_recibir);?></td>
					<td class="text-center"><?=display_money($pago_diario);?></td>
					<td class="text-center" style="color: #00FF00"><?=display_money($monto_pagado);?></td>
					<td class="text-center"><?=display_money($monto_recibir - $monto_pagado);?></td>
					<td class="text-center"><?= $percent ?> %</td>
					<td class="text-center">
						<?php if($invoice->status == 'paid'): ?>
						<span class="label label-success">Activo</span>
						<?php elseif($invoice->status == 'canceled'): ?>
						<span class="label label-danger">Reembolsado</span>
						<?php elseif($invoice->status == 'overdue'): ?>
						<span class="label label-info">Expirado</span>
						<?php endif; ?>
					</td>
					<td>
						<?php if($page_name	!= 'Comision de Planes cancelados'){ ?>
						<a href="<?=site_url('admin/users/backoffice/' . $user->id);?>" class="btn btn-primary" target="_blank">Ingresar</a>
						<?php }?>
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