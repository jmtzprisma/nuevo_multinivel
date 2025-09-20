<div style="margin-bottom: 30px;">
    <h3><?= $this->lang->line('historial_retiros'); ?></h3>
    <p class="m-0 subtitle"><?= $this->lang->line('historial_retiros_message'); ?></p>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table id="data-table" class="table">
                <thead>
                    <tr>
                        <th><?= $this->lang->line('date'); ?></th>
                        <th><?= $this->lang->line('withdrawal'); ?></th>
                        <th><?= $this->lang->line('pay_method'); ?></th>
                        <th><?= $this->lang->line('withdrawal_amount'); ?></th>
                        <th><?= $this->lang->line('withdrawal_fee'); ?></th>
                        <th><?= $this->lang->line('amount_withdrawn'); ?></th>
                        <th><?= $this->lang->line('status'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($extracts as $extract) : ?>
                        <?php $user = User::find(['conditions' => ['id = ?', $extract->user_id]]); ?>
                        <tr>
                            <td data-sort="<?=strtotime($extract->date)?>"><?= $extract->date; ?></td>
                            <td><?= $extract->id; ?></td>
                            <td><?php if($user->bitcoin_address == $extract->gateway){ echo 'USDT, TRC20'; }else if($user->binance_address == $extract->gateway){ echo 'Binance Pay'; }else if($user->btc_address == $extract->gateway){ echo 'Bitcoin'; } ?></td>
                            <td><?= display_money($extract->value + $extract->tax); ?></td>
                            <td><?= display_money($extract->tax); ?></td>
                            <td><?= display_money($extract->value); ?></td>
                            <td>
                                <?php if ($extract->status == 'open') : ?>
                                    <h6 class="alert  alert-warning"><?= $this->lang->line('pendiente'); ?></h6>
                                <?php elseif ($extract->status == 'paid') : ?>
                                    <h6 class="alert  alert-info"><?= $this->lang->line('procesado'); ?></h6>
                                <?php else : ?>
                                    <h6 class="alert  alert-danger"><?= $this->lang->line('rechazado'); ?></h6>
                                <?php endif; ?>
                            </td>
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