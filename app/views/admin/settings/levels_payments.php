
<div class="panel">
	<div class="panel-heading p-10 border-bottom-indigo border-bottom-lg">
		<h5 class="panel-title"><i class="icon-menu3 position-left"></i> Lista de niveles de pago</h5>
					<div class="text-right">
				<a href="<?=site_url('admin/system/levels_payment_create');?>"><span class="btn btn-primary">Añadir Nuevo <i class="fa fa-plus position-right"></i></span></a>
			</div>
	</div>
	<div class="table-responsive">
		<table class="table data">
			<thead><tr>
				<th width="10px">#</th>
				<th>Nombre</th>
				<th>Monto minimo</th>
				<th>Monto maximo</th>
				<th>% Diario</th>
				<th>Días</th>
				<th>Horas</th>
				<th width="100px">Editar</th>
			</tr></thead>
			<tbody><?php foreach($levels_payments as $itm): ?>
				<tr>
					<td class="text-center"><?=$itm->id;?></td>
					<td class="text-center"><?=$itm->name;?></td>
					<td class="text-center"><?=display_money($itm->min_amount);?></td>
					<td class="text-center"><?=display_money($itm->max_amount);?></td>
					<td class="text-center"><?=$itm->percent_daily;?></td>
					<td class="text-center"><?=$itm->duration_days;?></td>
					<td class="text-center"><?=$itm->hours_payment;?></td>
					<td class="text-center">
						<ul class="icons-list">
							<li class="dropdown">
								<a href="#" class="dropdown-toggle" data-toggle="dropdown">
									<i class="icon-menu9"></i>
								</a>
								<ul class="dropdown-menu dropdown-menu-right">
									<li><a href="<?=site_url('admin/system/levels_payment_edit/' . $itm->id);?>"><i class="icon-pencil"></i> Editar</a></li>
									<li><a href="<?=site_url('admin/system/levels_payment_delete/' . $itm->id);?>"><i class="icon-trash"></i> Eliminar</a></li>
								</ul>
							</li>
						</ul>
					</td>
				</tr>
			<?php endforeach;?></tbody>
		</table>
	</div>
</div>
<script type="text/javascript">
	$(document).ready(function() {
		$('.data').dataTable({
			// columnDefs: [{ 
			// 	orderable: false,
			// 	width: '100px',
			// 	targets: [ 3 ]
			// }],
			drawCallback: function () {
				$(this).find('tbody tr').slice(-3).find('.dropdown, .btn-group').addClass('dropup');
			},
			preDrawCallback: function() {
				$(this).find('tbody tr').slice(-3).find('.dropdown, .btn-group').removeClass('dropup');
			}
		});
	});
</script>