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
		<h5 class="panel-title"><i class="icon-list position-left"></i>Depósitos manuales</h5>
	</div>
	<div class="table-responsive">
		<table class="table data">
			<thead><tr>
				<th class="text-center" width="130px">Fecha</th>
				<th class="text-center">Nombre y Apellidos</th>
				<th class="text-center">Usuario</th>
				<th class="text-center">ID del Bono</th>
				<th class="text-center">Monto</th>
				<th class="text-center">Descripción</th>
				<th class="text-center">Estatus</th>
			</tr></thead>
			<tbody><?php foreach ($extracts as $extract): ?>
				<?php 
					$user = User::find_by_id($extract->user_id); 
				?>
				<tr>
					<td class="text-center" data-sort="<?=strtotime($extract->date)?>"><?=date('Y-m-d', strtotime($extract->date));?></td>
					<td class="text-center"><a href="<?=site_url('admin/users/view/' . $user->id);?>"><?=$user->firstname;?></a></td>
					<td class="text-center"><?=$user->lastname;?></td>
					<td class="text-center"><?=$extract->id;?></td>
					<td class="text-center" style="color: #00FF00"><?= display_money($extract->value);?></td>
					<td class="text-center"><?=$extract->description_user;?></td>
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