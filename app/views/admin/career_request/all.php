<!-- BEGIN PANEL STATS -->
<div class="panel panel-default">
    <div class="panel-heading border-bottom-primary">
        <h5 class="panel-title"><i class="icon-coins position-left"></i> Solicitações de Saque</h5>
        <div class="heading-elements">
            <!--<button type="button" class="btn bg-primary-800 btn-labeled" data-toggle="modal" data-target="#modal_withdrawal">
                <b><i class="icon-plus3"></i></b> Solicitar saque
            </button>-->
        </div>
    </div>
    <div class="table-responsive no-border">
        <table class="table table-xs table-striped data">
            <thead><tr>
                <th class="text-center">#</th>
                <th class="text-center">Fecha</th>
                <th class="text-center">Estado</th>
                <th>Descripción</th>
                <th>Precio</th>
            </tr></thead>
            <tbody>
                <?php foreach ($requests as $row):?>
                <tr>
                    <td class="text-center"><?=$row->id?></td>
                    <td class="text-center"><?=date('d/m/Y', strtotime($row->date));?></td>
                    <td class="text-center">
                        <?=$row->status ? 'Paid' : 'Open';?>
                    </td>
                    <td><?=$row->description;?></td>
                    <td class="text-center"><?=$row->value;?></td>
                </tr>
                <?php endforeach;?>


            <?php foreach ([] as $row): ?>
                <?php $bank = Bank::find_by_code($row->bank_code); ?>
                <tr>
                    <td class="text-center"><?=date('d/m/Y', strtotime($row->date));?></td>
                    <td class="text-center"><?php
                        if($row->status != 'open') echo date('d/m/Y', strtotime($row->payment_date));
                        else echo '-';
                        ?></td>
                    <td><?=ucfirst($row->gateway);?></td>
                    <td><?=$bank->code;?> - <?=$bank->name;?></td>
                    <td><?php
                        if($row->gateway == 'bitcoin') echo $row->bitcoin_address;
                        else echo '-';
                        ?></td>
                    <td><?=display_money($row->value);?></td>
                    <td class="text-center">
						<span class="label label-<?php
                        if($row->status == 'open') 		 echo 'primary';
                        elseif($row->status == 'paid') 		 echo 'success';
                        elseif($row->status == 'chargeback') echo 'danger';
                        elseif($row->status == 'cancel')	 echo 'danger';
                        ?>"><?php
                            if($row->status == 'open') 		 echo 'PENDENTE';
                            elseif($row->status == 'paid') 		 echo 'PAGO';
                            elseif($row->status == 'chargeback') echo 'ESTORNADO';
                            elseif($row->status == 'cancel')	 echo 'CANCELADO';
                            ?></span>
                    </td>
                    <td class="text-center">
                        <ul class="icons-list">
                            <li class="dropdown">
                                <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                    <i class="icon-menu9"></i>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-right">
                                    <li><a href="<?=site_url('admin/withdrawals/view/' . $row->id);?>"><i class="icon-eye"></i> Ver</a></li>
                                </ul>
                            </li>
                        </ul>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<script type="text/javascript">
    $(document).ready(function () {
        $('.data').dataTable();
    })
</script>