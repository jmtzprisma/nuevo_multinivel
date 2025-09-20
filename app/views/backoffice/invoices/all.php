
                <div class="card">
                    <div class="card-body">

                        <?php if (/*$this->user->status == 'inactive' && */estimateValueForRefreshPlan($this->user)['need_refresh']):?>
                            <p><b>¡Importante!</b></p>
                            <p>Su cuenta ha alcanzado el límite del 350% de su plan activo, actualice a un nuevo plan..</p>

                          

                            <a href="<?=site_url('backoffice/ewallet/upgrade_plan/');?>" class="btn btn-icon btn-xs btn-secondary">
                                <i class="zmdi zmdi-upload" data-toggle="dropdown"></i>
                                 Actualizar Plan
                            </a>
                        <?php endif;?>

                        <div class="table-responsive">
                            <table id="data-table" class="table">
                                <thead>
                                    <tr>
                                        <th width="70px">#</th>
										<th><?=$this->lang->line('application_module_Categoria');?></th>
										<th><?=$this->lang->line('application_module_Criada');?></th>
										<th><?=$this->lang->line('application_module_Pago');?></th>
										<th><?=$this->lang->line('application_module_valorsolo');?></th>
										<th><?=$this->lang->line('application_module_Status');?></th>
										<th><?=$this->lang->line('application_module_Accion');?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                	<?php foreach ($invoices as $invoice): ?>
                                    <tr>
                                        <td><?=$invoice->id;?></td>
                                        <td>
                                        	<?php 
												if($invoice->type == 'buy') 	echo ''.$this->lang->line('application_module_Adeso');
												elseif($invoice->type == 'upgrade') echo ''.$this->lang->line('application_module_Upgrade');
												elseif($invoice->type == 'monthly') echo ''.$this->lang->line('application_module_Mensalidade');
												elseif($invoice->type == 'recharge') echo ''.$this->lang->line('application_module_Recarga');
											?>	
										</td>
                                        <td>
                                        	<?=date("d/m/Y", strtotime($invoice->date));?>
                                        </td>
                                        <td>
                                        	<span class="hidden"><?=strtotime($invoice->payment_date);?></span> <?php if($invoice->status == 'paid') echo date("d/m/Y", strtotime($invoice->payment_date));
											else echo "-";
											?>
                                        </td>
                                        <td>
                                        	<span><?=display_money(($invoice->sum - $invoice->discount));?>
                                        </td>
                                        <td>
                                        		<h6 class="alert  
													<?php
														if ($invoice->status == "paid")
														echo 'alert-success';
														elseif ($invoice->status == "open")
														echo 'alert-primary';
														elseif ($invoice->status == "canceled")
														echo 'alert-danger';
													?>">
													<?=($invoice->status == 'open' ? $this->lang->line('application_module_emaberto') : ($invoice->status == 'paid' ? $this->lang->line('application_module_Pagoxs') : ($invoice->status == 'canceled' ? $this->lang->line('application_module_canceled') : '-')));?>
												</h6>
                                        </td>
                                        <td>
                                        	<a href="<?=site_url('backoffice/invoices/view/' . $invoice->id);?>" class="btn btn-icon btn-xs btn-primary"> <i class="fa fa-eye"></i></a>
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
        setTimeout(function () {
            $('#data-table th.sorting_asc').click();
        }, 500);
    });
</script>