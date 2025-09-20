<div class="panel panel-default">

    <div class="card">
        <div class="card-body">
            <h4 class="card-title"><i class="icon-coins position-left"></i> <?=$this->lang->line('application_module_UpgradePlan');?></h4>

            <div class="table-responsive">
                <?php if (!empty($last_unpaid_upgrade)):?>
                    <p>
                        <?=__('application_module_Upgrade_pending');?>:
                        <b>
                            <?php
                                $items = array_map(function (Invoice $invoice){
                                    return '<a href="'.backoffice_url('invoices/view/'.$invoice->id).'">'.__('application_module_click_here').'</a>';
                                }, $last_unpaid_upgrade);
                                echo implode($items, ',');
                            ?>
                        </b>
                    </p>
                    <hr>
                <?php endif;?>
                <table id="data-table" class="table">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th><?=$this->lang->line('application_module_Nome');?></th>
                        <th><?=$this->lang->line('application_module_Descrio');?></th>
                        <th><?=$this->lang->line('application_module_Total');?></th>
                      
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php
                        $discount = $currentPlan->id == 1 ? 0 : $currentPlan->value;
                        $a=0;
                    ?>
                    <?php foreach ($availablePlans as $key => $plan): ?>
                        <?php if ($plan->value - $discount > 0):?>
                            <tr>
                                <td><img src="<?=base_url('assets/images/' . get_image_number($plan->id) . '.png')?>" alt="" style="width: 40px;"></td>
                                <td><?=$plan->name;?></td>
                                <td><?=$plan->description;?></td>
                                <td><?=($plan->value - $discount);?></td>
                 
                                <td>
                                    <?php if ($plan->id == $this->user->address_district):?>

                                    <?php else:?>
                                        <?php if (!empty($last_unpaid_upgrade)):?>
                                            <span><?=__('application_module_Upgrade_pending');?></span>
                                        <?php else:?>
                                            <button type="button" class="btn bg-primary-800 btn-labeled" onclick="showAlert(this);"
                                                style="cursor: pointer"
                                                data-name="<?=$plan->name;?>"
                                                data-price="<?=($plan->value - $discount);?>"
                                                data-url="<?=site_url("backoffice/ewallet/select_plan/{$plan->id}")?>"><?=__('application_module_Upgrade');?></button>
                                        <?php endif;?>
                                    <?php endif;?>
                                </td>
                            </tr>
                        <?php endif;?>
                     
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    $(function () {
    });

    function showAlert(button) {
        let el = $(button);

        swal({
                title: "¿Estas Seguro de Actualizar?",
                text: `Plan: ${el.data('name')} for \$${el.data('price')}`,
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Yes",
                cancelButtonText: "No",
                closeOnConfirm: false,
                closeOnCancel: true
            },
            function (isConfirm) {
                if (isConfirm) {
                    window.location = el.data('url');
                }
            }
        );
    }
</script>