<div style="margin-bottom: 30px;">
    <h3><?= $this->lang->line('historial_depositos'); ?></h3>
    <p class="m-0 subtitle"><?= $this->lang->line('historial_depositos_message'); ?></p>
</div>
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table id="data-table" class="table data table-responsive-sm">
                <thead><tr>
                    <th width="70px"><?= $this->lang->line('fecha'); ?></th>
                    <th class="text-center"><?= $this->lang->line('recibo_no'); ?></th>
                    <th class="text-center"><?= $this->lang->line('plan_id'); ?></th>
                    <th class="text-center"><?= $this->lang->line('metodo_pago'); ?></th>
                    <th class="text-center"><?= $this->lang->line('id_pago'); ?></th>
                    <th class="text-center"><?= $this->lang->line('comprobante'); ?></th>
                    <th class="text-center"><?= $this->lang->line('monto_depositado'); ?></th>
                    <th class="text-center"><?= $this->lang->line('monto_acreditado'); ?></th>
                    <th class="text-center"><?= $this->lang->line('comision_deposito'); ?></th>
                    <th class="text-center"><?= $this->lang->line('status'); ?></th>
                </tr></thead>
                <tbody><?php foreach ($depositos as $invoice): ?>
                    <?php
						$inv = Invoice::find_by_sql("SELECT `id_pago` FROM `invoices` WHERE `btc_payment_id` = " . $invoice->id);
                    ?>
                    <tr>
                        <td class="text-center" data-sort="<?=strtotime($invoice->date)?>"><?=date('Y-m-d', strtotime($invoice->date));?></td>
                        <td class="text-center"><?=$invoice->id_pago;?></td>
                        <td class="text-center"><?= ($invoice->status == 'approved' ? 'P-'.$inv[0]->id_pago : '') ?></td>
                        <td class="text-center"><span class="label label-info">
                            <?=$invoice->address_wallet;?>
                        </span></td>
                        <td class="text-center"><?=$invoice->payment_id;?></td>
                        <td class="text-center">
                            <?php if (file_exists('uploads/' . $invoice->payment_id . '.png')): ?>
                            <a target="blank" href="<?= site_url('uploads/' . $invoice->payment_id . '.png');?>" class="btn btn-xs btn-info"><?= $this->lang->line('ver'); ?></a>
                            <?php elseif (file_exists('uploads/' . $invoice->payment_id . '.jpg')): ?>
                            <a target="blank" href="<?= site_url('uploads/' . $invoice->payment_id . '.jpg');?>" class="btn btn-xs btn-info"><?= $this->lang->line('ver'); ?></a>
                            <?php elseif (file_exists('uploads/' . $invoice->payment_id . '.jpeg')): ?>
                            <a target="blank" href="<?= site_url('uploads/' . $invoice->payment_id . '.jpeg');?>" class="btn btn-xs btn-info"><?= $this->lang->line('ver'); ?></a>
                            <?php elseif (file_exists('uploads/' . $invoice->payment_id . '.gif')): ?>
                            <a target="blank" href="<?= site_url('uploads/' . $invoice->payment_id . '.gif');?>" class="btn btn-xs btn-info"><?= $this->lang->line('ver'); ?></a>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <span style="color: #00FF00"><?= display_money($invoice->value); ?></span>
                        </td>
                        <?php 
                            $inv = Invoice::find(array('conditions' => array('btc_payment_id = ?', $invoice->id)));
                            $invItm = InvoicesItem::find(array('conditions' => array('invoice_id = ?', $inv->id)));
                        ?>
                        <td class="text-center">
                            <span style="color: #00FF00"><?= display_money($invItm->value); ?></span>
                        </td>
                        <td class="text-center">
                            <?= display_money($invItm->amount); ?>
                        </td>
                        <td class="text-center">
                            <?php if($invoice->status == 'pending'): ?>
                            <span class="alert  alert-warning"><?= $this->lang->line('pendiente'); ?></span>
                            <?php elseif($invoice->status == 'approved'): ?>
                            <span class="alert  alert-info"><?= $this->lang->line('aceptado'); ?></span>
                            <?php else: ?>
                            <span class="alert  alert-danger"><?= $this->lang->line('rechazado'); ?></span>
                            <?php endif; ?>
                        </td>

                    </tr>
                <?php endforeach;?></tbody>
            </table>

        </div>
    </div>
</div>

<script>
    $(function() {
        setTimeout(function () {
            $('#data-table th.sorting_asc').click();
        }, 500);
    });
</script>