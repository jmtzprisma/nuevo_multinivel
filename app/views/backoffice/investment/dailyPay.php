<div style="margin-bottom: 30px;">
    <h3><?= $this->lang->line('pagos_diarios'); ?></h3>
    <p class="m-0 subtitle"><?= $this->lang->line('pagos_diarios_message'); ?></p>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table id="data-table" class="table">
                <thead>
                    <tr>
                        <th><?= $this->lang->line('ingreso'); ?></th>
                        <th><?= $this->lang->line('amount_investment'); ?></th>
                        <th><?= $this->lang->line('plan_id'); ?></th>
                        <th><?= $this->lang->line('descripcion'); ?></th>
                        <th><?= $this->lang->line('id_pago'); ?></th>
                        <th><?= $this->lang->line('monto_pago'); ?></th>
                        <th><?= $this->lang->line('status'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                        foreach ($extracts as $extract) : 
                            $inv = Invoice::find(['conditions' => ['id = ?', $extract->invoice_id]]);
                    ?>
                        <tr>
                            <td data-sort="<?=strtotime($extract->date)?>"><?=date("d/m/Y", strtotime($extract->date));?></td>
                            <td><?= display_money($inv->sum) ?></td>
                            <td>P-<?= $inv->id_pago; ?></td>
                            <td><?= $this->lang->line('pago_diario'); ?></td>
                            <td><?= $extract->id; ?></td>
                            <td><?= display_money($extract->value); ?></td>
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