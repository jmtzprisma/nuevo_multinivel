<div class="panel panel-default">
	<div class="panel-heading border-bottom-indigo">
		<div class="heading-elements">
			<button type="button" class="btn bg-primary-800 btn-labeled" data-toggle="modal" data-target="#modal_payout">
				<b><i class="icon-plus3"></i></b> Pagar Fatura
			</button>
		</div>
	</div><br>
	      <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Pagar Fatura</h4>
                        <div class="table-responsive">
                            <table id="data-table" class="table">
                                <thead>
                                    <tr>
                                        <th>#</th>
										<th>Data</th>
										<th>N.Fatura</th>
										<th>Dono</th>
										<th>Valor</th>
										<th>Referência</th>
                                    </tr>
                                </thead>
                                <tbody>
                                	<?php foreach ($payouts as $row): ?>
									<?php $id_to = User::find_by_id($row->owner_id); ?>
                                    <tr>
                                        <td><?=$row->id;?></td>
                                        <td><?=date('d/m/Y H:i', strtotime($row->date));?></td>
                                        <td><?=$row->invoice_id;?></td>
                                        <td><?=($id_to->firstname . ' ' . $id_to->lastname);?></td>
                                        <td><?=display_money($row->value);?></td>
                                        <td><?=($row->msg);?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
</div>
<div id="modal_payout" class="modal fade">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header bg-primary pr-15 pl-15 pt-10 pb-10">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h6 class="modal-title">Pagar Fatura</h6>
			</div>
			<form action="<?=site_url('backoffice/ewallet/payout');?>" method="post">
				<div class="modal-body">
					<div class="form-group">
						<label for="invoice_id">Número da fatura:</label>
						<input type="number" name="invoice_id" id="invoice_id" class="form-control" placeholder="Ex: <?=rand(10000, 60000);?>" required />
					</div>
					<div class="form-group">
						<label for="value">Valor a ser pago:</label>
						<input type="text" name="value" id="value" class="form-control mask-money" placeholder="Ex: <?=display_money(rand(100, 2000), '');?>" autocomplete="off"/>
						<p><b>Saldo disponível:</b> <b><?=display_money($this->user->balance);?></b></p>
					</div>
					<div class="form-group">
						<label for="msg">Referência do pagamento:</label>
						<input type="text" name="msg" id="msg" class="form-control" required/>
					</div>
					<div class="form-group">
						<label for="password">Senha de acesso:</label>
						<input type="password" name="password" id="password" class="form-control" required autocomplete="off"/>
					</div>
					<div class="form-group">
						<p>Ao pagar uma fatura, você está ciente que:</p>
						<ul class="clist clist-angle">
							<li>Esta ação é irreversivel.</li>
							<li>Nenhuma taxa é cobrada.</li>
						</ul>
					</div>
				</div>
				<div class="modal-footer" style="margin-top: -50px;">
					<input type="submit" class="btn btn-xs btn-primary" value="Pagar" />
				</div>
			</form>
		</div>
	</div>
</div>