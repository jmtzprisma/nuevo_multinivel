<div style="margin-bottom: 30px;">
    <h3><?= $this->lang->line('referidos_no_activos'); ?></h3>
    <p class="m-0 subtitle"><?= $this->lang->line('referidos_no_activos_message'); ?></p>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table id="data-table" class="table">
                <thead>
                    <tr>
                        <th class="text-center"><?= $this->lang->line('date'); ?></th>
                        <th class="text-center"><?= $this->lang->line('fullname'); ?></th>
                        <th class="text-center"><?= $this->lang->line('user'); ?></th>
                        <th class="text-center"><?= $this->lang->line('application_module_Email'); ?></th>
                        <th class="text-center"><?= $this->lang->line('whatsapp'); ?></th>
                        <th class="text-center"><?= $this->lang->line('total_investment'); ?></th>
                        <th class="text-center"><?= $this->lang->line('total_amount'); ?></th>
                        <th class="text-center"><?= $this->lang->line('total_amount_pay'); ?></th>
                        <th class="text-center"><?= $this->lang->line('total_amount_pending'); ?></th>
                        <th class="text-center"><?= $this->lang->line('progreso'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $setting = Setting::find(1);
                    ?>
                    <?php foreach ($users as $user) : ?>
                        <?php
                            
                            $total_invertido = Invoice::find_by_sql("SELECT SUM(sum) AS sum FROM `invoices` WHERE (`status` = 'paid' OR `status` = 'overdue') AND `user_id` = '{$user->id}'")[0]->sum;
                            $total_recibir = Invoice::find_by_sql("SELECT SUM(`sum` * 2) as sum FROM `invoices` INNER JOIN levels_payments on `invoices`.`sum` BETWEEN min_amount AND max_amount  WHERE `user_id` = '{$user->id}'")[0]->sum;

                            $pagos_diarios	= Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'credit' AND  `subtype` = 'payment' AND `description` = 'Pago Diario.' AND `user_id` = '{$user->id}' AND invoice_id IN (SELECT id FROM `invoices` WHERE (`status` = 'paid' OR `status` = 'overdue') AND `user_id` = '{$user->id}')")[0]->value;
		                    $pagos_bonos	= Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'credit' AND  `subtype` = 'bonus' AND (`description` = 'Bono por Patrocinicio.' or `description` = 'Depósito manual.') AND `user_id` = '{$user->id}' AND invoice_id IN (SELECT id FROM `invoices` WHERE (`status` = 'paid' OR `status` = 'overdue') AND `user_id` = '{$user->id}')")[0]->value;
                            $monto_pagado = $pagos_diarios + $pagos_bonos;

                            $porcentaje = ($total_invertido > 0) ? number_format(($monto_pagado * 100) / $total_invertido, 0) : 0;
                        ?>
                        <tr>
                            <td class="text-center" data-sort="<?=strtotime($user->create_date)?>"><?= date('Y-m-d', strtotime($user->create_date)); ?></td>
                            <td class="text-center"><?= $user->firstname; ?></td>
                            <td class="text-center"><?= $user->lastname; ?></td>
                            <td class="text-center"><?= $user->email; ?></td>
                            <td class="text-center"><?= $user->whatsapp; ?></td>
                            <td class="text-center"><?= display_money($total_invertido); ?></td>
                            <td class="text-center"><?= display_money($total_recibir); ?></td>
                            <td class="text-center"><?= display_money($monto_pagado); ?></td>
                            <td class="text-center"><?= display_money($total_recibir - $monto_pagado); ?></td>
                            <td class="text-center"><?= $porcentaje; ?> %</td>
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