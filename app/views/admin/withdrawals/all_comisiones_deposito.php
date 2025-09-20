<?php
/**
 * Author:      Felipe Medeiros
 * File:        withdrawal.php
 * Created in:  26/06/2016 - 09:52
 */
?>
<!-- BEGIN PANEL STATS -->
<div class="panel panel-default">
	<div class="panel-heading border-bottom-indigo">
		<h5 class="panel-title"><i class="icon-coins position-left"></i> Comisiones de Retiro</h5>
		<div class="heading-elements">
			<!--<button type="button" class="btn bg-primary-800 btn-labeled" data-toggle="modal" data-target="#modal_withdrawal">
				<b><i class="icon-plus3"></i></b> Solicitar saque
			</button>-->
		</div>
	</div>
	<div class="table-responsive no-border">
		<table class="table table-xs data">
			<thead><tr>
                <th class="text-center">Fecha</th>
				<th class="text-center">Nombre y Apellidos</th>
				<th class="text-center">Usuario</th>
				<th class="text-center">Recibo °</th>
				<th class="text-center">Método de pago</th>
				<th class="text-center">Monto pendiente</th>
				<th class="text-center">Ver comprobante</th>
				<th class="text-center">Monto acreditado</th>
				<th class="text-center">Comisión de depósito</th>
				<th class="text-center">Bono de referidos</th>
				<th class="text-center">Estatus</th>
			</tr></thead>
			<tbody><?php foreach ($withdrawals as $row): ?>
				<?php 
					//$settings = Setting::find(1);
					//$withdrawal_percent = $settings->withdrawal_percent;
					$porcentaje_retiro = $row->value * ($withdrawal_percent / 100);

					$user = User::find_by_id($row->user_id);
					$bank = Bank::find_by_code($row->bank_code); 
					//$saldo = Invoice::find_by_sql("SELECT (SELECT sum(`value`) FROM `extracts` WHERE `invoice_id`='$invioce->id' and type='credit') - (SELECT sum(`value`) FROM `extracts` WHERE `invoice_id`='$invioce->id' and type='debit')  as `value`")[0]->value;
					
					$creditswithdrawal	= Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'credit' AND  `subtype` != 'recharge' AND `user_id` = '{$this->user->id}'")[0]->value;
					$debitswithdrawal	= Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'debit' AND `user_id` = '{$this->user->id}'")[0]->value;
			
					$saldo = $creditswithdrawal - $debitswithdrawal;
				?>
				<tr>
					<td class="text-center"><?=date('d/m/Y', strtotime($row->date));?></td>
					<td><a href="<?=site_url('admin/users/view/' . $user->id);?>"><?=$user->firstname;?></a></td>
					<td class="text-center"><?=$user->lastname;?></td>
                    <td class="text-center"><?=$row->id;?></td>
					<td><?=ucfirst($row->gateway);?></td>
					<td><?=display_money($row->value + $row->tax);?></td>
					<td class="text-center">
						<button class="btn-process" data-url="<?=site_url('admin/withdrawals/view/' . $row->id);?>" data-toggle="modal" data-target="#modalViewComprobante">Ver</button>
					</td>
					<td><?=display_money($row->tax);?></td>
					<td><?=display_money($row->value);?></td>
					<?php /* <td><?=display_money($saldo - ($row->value + $row->tax));?></td> */ ?>
				</tr>
			<?php endforeach; ?></tbody>
		</table>
	</div>
</div>


<div id="modalViewDetail" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary pr-15 pl-15 pt-10 pb-10">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <?php /*<h6 class="modal-title"> <?=$this->lang->line('application_module_Solicisaque_daily_bonus');?></h6> */?>
            </div>
			<div id="idDivContainer">
				<form action="<?=site_url('backoffice/ewallet/withdrawal_daily');?>" method="post">
					<div class="modal-body">
						
					</div>
					<div class="modal-footer" style="margin-top: -50px;">
						<input type="submit" id="btnWithdrawal1" class="btn btn-xs btn-primary hidden" value="Solicitar" style="z-index: 99999;"/>
					</div>
				</form>
			</div>
        </div>
    </div>
</div>
<script type="text/javascript">
    $(document).ready(function() {
        $('.data').dataTable({
            order: [[0, 'desc']]
        });
    })

	$(".btn-process").on("click", function(){
		$("#idDivContainer").html('');
		var url = $(this).data('url');
		
		$.ajax({
			url: url,
			type: 'get',
			success: function (response) {
				$("#idDivContainer").html(response);
			}
		});
	})
</script>