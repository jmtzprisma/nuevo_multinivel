<div style="margin-bottom: 30px;">
    <h3><?= $this->lang->line('mis_bonos'); ?></h3>
    <p class="m-0 subtitle"><?= $this->lang->line('mis_bonos_message'); ?></p>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table id="data-table" class="table">
                <thead>
                    <tr>
                        <th><?= $this->lang->line('ingreso'); ?></th>
                        <th><?= $this->lang->line('referrals'); ?></th>
                        <th><?= $this->lang->line('user'); ?></th>
                        <th><?= $this->lang->line('monto_total_depositado'); ?></th>
                        <th><?= $this->lang->line('plan_id'); ?></th>
                        <th><?= $this->lang->line('bond_type'); ?></th>
                        <th><?= $this->lang->line('bond_id'); ?></th>
                        <th><?= $this->lang->line('amount_bond'); ?></th>
                        <th><?= $this->lang->line('status'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                        foreach ($extracts as $extract) : 
                            if(!is_null($extract->user_refered_id))
                            {
                                $usr = User::find(['conditions' => ['id = ?', $extract->user_refered_id]]);
                                if(is_array($usr))
                                    $usr = $usr[0];

                            }
                            if(!is_null($extract->invoice_id_rel))
                            {
                                $inv = Invoice::find(['conditions' => ['id = ?', $extract->invoice_id_rel]]);
                                $invItm = InvoicesItem::find(['conditions' => ['invoice_id = ?', $extract->invoice_id_rel]]);
                            }
                    ?>
                        <tr>
                            <td data-sort="<?=strtotime($extract->date)?>"><?=date("d/m/Y", strtotime($extract->date));?></td>
                            <td><?= (!is_null($extract->user_refered_id)) ? $usr->firstname : ''; ?></td>
                            <td><?= (!is_null($extract->user_refered_id)) ? $usr->lastname : ''; ?></td>
                            <?php if(!is_null($extract->user_refered_id)) : ?>
                            <td><?= display_money($invItm->value + $invItm->amount) ?></td>
                            <td>P-<?= $inv->id_pago; ?></td>
                            <?php else: ?>
                            <td></td>
                            <td></td>
                            <?php endif; ?>
                            <td><?= (!is_null($extract->user_refered_id)) ? $this->lang->line('referido') : $extract->description_user ?></td>
                            <td><?= $extract->id; ?></td>
                            <td style="color: #66FF66 !important"><?= display_money($extract->value); ?></td>
                            <td><h6 class="alert alert-info solid"><?= $this->lang->line('acreditado'); ?></h6></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    $(function() {
        setTimeout(function() {
            $('#data-table th.sorting_asc').click();
        }, 500);
    });
</script>