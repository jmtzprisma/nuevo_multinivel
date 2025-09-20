<!-- BEGIN PANEL STATS -->
<div class="panel panel-flat">
	<div class="panel-heading p-10 border-bottom-indigo">
		<?php if($ind == 'pendientes'): ?>
		<h5 class="panel-title"><i class="icon-list position-left"></i>Depósitos pendientes</h5>
		<?php else: ?>
		<h5 class="panel-title"><i class="icon-list position-left"></i>Depósitos procesados</h5>
		<?php endif; ?>
	</div>
	<div class="table-responsive">
		<table class="table data">
			<thead><tr>
				<th width="70px">Fecha</th>
				<th class="text-center">Nombres y Apellidos</th>
				<th class="text-center">Usuario</th>
				<th class="text-center">Recibo N°</th>
				<th class="text-center">Plan ID</th>
				<th class="text-center">Método de Pago</th>
				<th class="text-center">ID del pago</th>
				<th class="text-center">Ver comprobante</th>
				<?php if($ind == 'pendientes'): ?>
				<th class="text-center">Monto a Acreditar</th>
				<th class="text-center">Aprobar</th>
				<th class="text-center">Rechazar</th>
				<?php else: ?>
				<th class="text-center">Monto depositado</th>
				<th class="text-center">Monto Acreditado</th>
				<th class="text-center">Comisión de  Depósito</th>
				<th class="text-center">Estatus</th>
				<?php endif; ?>
			</tr></thead>
			<tbody><?php foreach ($invoices as $invoice): ?>
				<?php 
					$user = User::find_by_id($invoice->user_id); 
				?>
				<tr>
				<?php if($ind == 'pendientes'): ?>
				<form action="<?= site_url('admin/invoices/newInvestment'); ?>" method="POST">
				<?php endif; ?>
					<td class="text-center" data-sort="<?=strtotime($invoice->date)?>"><?=date('Y-m-d', strtotime($invoice->date));?></td>
					<td><a href="<?=site_url('admin/users/view/' . $user->id);?>"><?=$user->firstname;?></a></td>
					<td class="text-center"><?=$user->lastname;?></td>
					<td class="text-center"><?=$invoice->id_pago;?></td>
					<td class="text-center">P-<?=$invoice->id_pago;?></td>
					<td class="text-center"><span class="label label-info">
						<?=$invoice->address_wallet;?>
					</span></td>
					<td class="text-center">
					<?php if($invoice->address_wallet != 'reinversion'): ?>
						<span class="copy" data-info="<?=$invoice->payment_id;?>"><?=$invoice->payment_id;?></span>
					<?php else: ?>
						<span class="copy" data-info="<?=$invoice->value;?>"><?=display_money((float) $invoice->value);?></span>
					<?php endif; ?>
					</td>
					<td class="text-center">
						<?php if($invoice->address_wallet != 'reinversion'): ?>
						<?php if (file_exists('uploads/' . $invoice->payment_id . '.png')): ?>
						<a target="blank" href="<?= site_url('uploads/' . $invoice->payment_id . '.png');?>" class="btn btn-xs btn-info">Ver</a>
						<?php elseif (file_exists('uploads/' . $invoice->payment_id . '.jpg')): ?> 
						<a target="blank" href="<?= site_url('uploads/' . $invoice->payment_id . '.jpg');?>" class="btn btn-xs btn-info">Ver</a>
						<?php elseif (file_exists('uploads/' . $invoice->payment_id . '.jpeg')): ?> 
						<a target="blank" href="<?= site_url('uploads/' . $invoice->payment_id . '.jpeg');?>" class="btn btn-xs btn-info">Ver</a>
						<?php elseif (file_exists('uploads/' . $invoice->payment_id . '.gif')): ?> 
						<a target="blank" href="<?= site_url('uploads/' . $invoice->payment_id . '.gif');?>" class="btn btn-xs btn-info">Ver</a>
						<?php endif; ?>
						<?php endif; ?>
					</td>
					<?php if($ind == 'pendientes'): ?>
					<td class="text-center">
						<input type="hidden" name="deposit_id" value="<?=$invoice->id?>">
						<input type="hidden" name="user_id" value="<?=$invoice->user_id?>">
						<input type="text" name="amount" class="form-control money-mask">
					</td>
					<td class="text-center">
						<button class="btn btn-icon btn-xs btn-success"><i class="icon-checkmark5"></i>Aceptar</button>
					</td>
					<td class="text-center">
						<a href="<?=site_url('admin/invoices/depositCancel/' . $invoice->id);?>" class="btn btn-icon btn-xs btn-danger"><i class="icon-x"></i>Rechazar</a>
					</td>
					<?php else: ?>
					<?php 
						$inv = Invoice::find(array('conditions' => array('btc_payment_id = ?', $invoice->id)));
						$invItm = InvoicesItem::find(array('conditions' => array('invoice_id = ?', $inv->id)));
					?>
					<td class="text-center"><?= display_money($invoice->value); ?></td>
					<td class="text-center">
						<span style="color: #00FF00"><?= display_money($invItm->value); ?></span>
					</td>
					<td class="text-center"><?= display_money($invItm->amount); ?></td>
					<td class="text-center">
						<?php if($invoice->status == 'approved'): ?>
						<span class="label label-success">Aceptado</span>
						<?php else: ?>
						<span class="label label-danger">Rechazado</span>
						<?php endif; ?>
					</td>
					<?php endif; ?>
				<?php if($ind == 'pendientes'): ?>
				</form>
				<?php endif; ?>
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