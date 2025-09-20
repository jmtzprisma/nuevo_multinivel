<div class="row">
	<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
		<div class="dashboard-stat bg-purple-800" style="background-color: #3A9B94; border-color: #182237;">
			<div class="visual">
				<i class="icon-earth"></i>
			</div>
			<div class="details">
				<div class="number"><?=$users_total;?></div>
				<div class="desc">Total de Usuarios</div>
			</div>
		</div>
	</div>
	<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
		<div class="dashboard-stat bg-primary-800" style="background-color: #FF5E5E; border-color: #182237;">
			<div class="visual">
				<i class="icon-checkmark"></i>
			</div>
			<div class="details">
				<div class="number"><?=($users_active);?></div>
				<?php if ($page_name == 'Activos')
						{$total = 'Activos';
						}else{
							$total = 'Inactivos';
						} ?>
				<div class="desc">Total <?=($total);?></div>
			</div>
		</div>
	</div>
</div>
<div class="panel">
	<div class="panel-heading p-10 border-bottom-indigo">
		<h5 class="panel-title"><i class="icon-users4 position-left"></i> Lista de asociados</h5>
	</div>
	<div class="table-responsive">
		<table class="table table-xs data">
			<thead><tr>
				<th>Ingreso</th>
				<th>Nombre y Apellidos</th>
				<th>Usuario</th>
				<!-- <th>E-mail</th> -->
				<th>Patrocinador</th>
				<th>Monto Total Depositado</th>
				<th>Monto Neto Invertido</th>
				<th>Pago Total Diario</th>
				<th>Monto Total a recibir</th>
				<th>Monto Total Pagado</th>
				<th>Monto Total Pendiente</th>
				<th>Progreso</th>
				<th>Back Office</th>

			</tr></thead>
			<tbody>
				<?php foreach ($users as $user): ?><tr>
					<td class="text-center"><?=date("d/m/Y", strtotime($user->create_date));?></td>
					<td><a href="<?=site_url('admin/users/view/' . $user->id);?>"><?=($user->firstname);?></td>
					<td><?=($user->link != '' ? $user->link : 'Sin usuario definido.');?></td>
					<!-- <td><?=$user->email;?></td> -->
					<td><?=($user->enroller ? ('<a href="' . site_url('admin/users/view/' . $user->sponsor->id) . '">'.$user->sponsor->firstname . '</a>') : '-');?></td>
				

					<?php
						$updatevisit = Setting::find(1);

						$total_depositado = InvoicesItem::find_by_sql("SELECT SUM(`value` + `amount`) AS sum FROM `invoices` INNER JOIN `invoices_items` ON `invoices_items`.`invoice_id` = `invoices`.`id` WHERE `user_id` = " . $user->id)[0]->sum;
						
						$total_invertido = Invoice::find_by_sql("SELECT SUM(sum) AS sum FROM `invoices` WHERE (`status` = 'paid' OR `status` = 'overdue') AND `user_id` = '{$user->id}'")[0]->sum;
						$pagos_diarios	= Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'credit' AND  `subtype` = 'payment' AND `description` = 'Pago Diario.' AND `user_id` = '{$user->id}' AND invoice_id IN (SELECT id FROM `invoices` WHERE (`status` = 'paid' OR `status` = 'overdue') AND `user_id` = '{$user->id}')")[0]->value;
						$pagos_bonos	= Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'credit' AND  `subtype` = 'bonus' AND (`description` = 'Bono por Patrocinicio.' or `description` = 'Depósito manual.') AND `user_id` = '{$user->id}' AND invoice_id IN (SELECT id FROM `invoices` WHERE (`status` = 'paid' OR `status` = 'overdue') AND `user_id` = '{$user->id}')")[0]->value;

						
						$total_diario = Invoice::find_by_sql("SELECT SUM(ROUND(((`sum` * `percent_daily`) / 100) + .005, 2)) as sum FROM `invoices` INNER JOIN levels_payments on `invoices`.`sum` BETWEEN min_amount AND max_amount  WHERE `status` = 'paid' AND `user_id` = '{$user->id}'")[0]->sum;
						$total_recibir = Invoice::find_by_sql("SELECT SUM(`sum` * 2) as sum FROM `invoices` INNER JOIN levels_payments on `invoices`.`sum` BETWEEN min_amount AND max_amount  WHERE (`status` = 'paid' OR `status` = 'overdue') AND `user_id` = '{$user->id}'")[0]->sum;

						$pagado = $pagos_diarios + $pagos_bonos;
						$monto_pendiente_pagar = $total_recibir - $pagado;

						$porcentaje = ($total_invertido > 0) ? number_format(($pagado * 100) / $total_invertido, 0) : 0;
					?>
					<td class="text-center"><?=display_money($total_depositado);?></td>
					<td class="text-center"><?=display_money($total_invertido);?></td>
					<td class="text-center"><?=display_money($total_diario);?></td>
					<td class="text-center"><?=display_money($total_recibir);?></td>
					<td class="text-center"><span class="label label-success"><?=display_money($pagado);?></span></td>
					<td class="text-center"><span class="label label-danger"><?=display_money($monto_pendiente_pagar);?></span></td>
					<td class="text-center"><span class="label label-danger"><?= $porcentaje ?> %</span></td>
					<td><a href="<?=site_url('admin/users/backoffice/' . $user->id);?>" class="btn btn-primary" target="_blank">Accesar</a></td>
				</tr><?php endforeach; ?>
			</tbody>
		</table>
	</div>
</div>
<script type="text/javascript">
	$(document).ready(function () {
		$('.data').dataTable({
			order: []
		});
	})
</script>