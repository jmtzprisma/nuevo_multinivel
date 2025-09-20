<div class="row">

	<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
			<div class="quick-stats__item">
                <div class="quick-stats__info">
                    <h2>
                        <?=display_money($credits);?>
                    </h2>
                    <small>
                        <?=$this->lang->line('application_module_Crditosnoms');?>
                    </small>
                </div>
                <div class="quick-stats__chart peity-bar">
                    6,4,8,6,5,6,7,8,3,5,9
                </div>
            </div>
	</div>
	<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
			<div class="quick-stats__item">
                <div class="quick-stats__info">
                    <h2>
                        <?=display_money($debits);?>
                    </h2>
                    <small>
                        <?=$this->lang->line('application_module_Debitosnoms');?>
                    </small>
                </div>
                <div class="quick-stats__chart peity-bar">
                    6,4,8,6,5,6,7,8,3,5,9
                </div>
            </div>
	</div>
</div>
<div class="panel panel-default">
	<div class="panel-heading border-bottom-indigo">
		<h5 class="panel-title"><i class="icon-printer4 position-left"></i><?= $this->lang->line('application_module_Extratomensal');?></h5>
		<div class="heading-elements">
			<div class="btn-group heading-btn">
				<div class="dropdown-demo"> 
			        <div class="dropdown">
			            <button class="btn btn-light" data-toggle="dropdown"><i class="zmdi zmdi-calendar"></i> &nbsp;<?=$year;?>&nbsp;<i class="zmdi zmdi-chevron-down"></i></button>
			            <div class="dropdown-menu">
			                <a href="<?=site_url('backoffice/ewallet/extract/' . date('Y') . '/' . $month);?>" class="dropdown-item"><?=date('Y');?></a>
			                <a href="<?=site_url('backoffice/ewallet/extract/' . (date('Y') - 1) . '/' . $month);?>" class="dropdown-item"><?=(date('Y') - 1);?></a>                               
			            </div>
			        </div>
			    </div>
			</div>
			<div class="btn-group heading-btn">
				<div class="dropdown-demo"> 
	            	<div class="dropdown">
	                    <button class="btn btn-light" data-toggle="dropdown"> <i class="zmdi zmdi-calendar"></i> &nbsp;<?=date('F', strtotime($year . '-' . $month . '-01'));?>&nbsp;<i class="zmdi zmdi-chevron-down"></i> </button>
	                    <div class="dropdown-menu">
	                        <a href="<?=site_url('backoffice/ewallet/extract/' . $year . '/01')?>" class="dropdown-item"><?=$this->lang->line('application_module_Janeiro');?></a>
	                        <a href="<?=site_url('backoffice/ewallet/extract/' . $year . '/02')?>" class="dropdown-item"><?=$this->lang->line('application_module_Fevereiro');?></a>
	                        <a href="<?=site_url('backoffice/ewallet/extract/' . $year . '/03')?>" class="dropdown-item"><?=$this->lang->line('application_module_Maro');?></a>
	                        <a href="<?=site_url('backoffice/ewallet/extract/' . $year . '/04')?>" class="dropdown-item"><?=$this->lang->line('application_module_Abril');?></a>
	                        <a href="<?=site_url('backoffice/ewallet/extract/' . $year . '/05')?>" class="dropdown-item"><?=$this->lang->line('application_module_Maio');?></a>
	                        <a href="<?=site_url('backoffice/ewallet/extract/' . $year . '/06')?>" class="dropdown-item"><?=$this->lang->line('application_module_Junho');?></a>
	                        <a href="<?=site_url('backoffice/ewallet/extract/' . $year . '/07')?>" class="dropdown-item"><?=$this->lang->line('application_module_Julho');?></a>
	                        <a href="<?=site_url('backoffice/ewallet/extract/' . $year . '/08')?>" class="dropdown-item"><?=$this->lang->line('application_module_Agosto');?></a>
	                        <a href="<?=site_url('backoffice/ewallet/extract/' . $year . '/09')?>" class="dropdown-item"><?=$this->lang->line('application_module_Setembro');?></a>
	                        <a href="<?=site_url('backoffice/ewallet/extract/' . $year . '/10')?>" class="dropdown-item"><?=$this->lang->line('application_module_Outubro');?></a>
	                        <a href="<?=site_url('backoffice/ewallet/extract/' . $year . '/11')?>" class="dropdown-item"><?=$this->lang->line('application_module_Novembro');?></a>
	                        <a href="<?=site_url('backoffice/ewallet/extract/' . $year . '/12')?>" class="dropdown-item"><?=$this->lang->line('application_module_Dezembro');?></a>
	                    </div>
	                </div>
            	</div>
			</div>
		</div>
	</div>
	<div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="data-table" class="table">
                                <thead>
                                    <tr>
                                        <th><?=$this->lang->line('application_module_Datax');?></th>
										<th><?=$this->lang->line('application_module_Descrio');?></th>
										<th><?=$this->lang->line('application_module_Tipo');?></th>
										<th><?=$this->lang->line('application_module_valorsolo');?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                	<?php
										$final_balance = 0;
										foreach ($extracts as $extract):
											if ($extract->type == 'credit'):	$final_balance += $extract->value;
											elseif ($extract->type == 'debit'):	$final_balance -= $extract->value;
											endif;
									?>
                                    <tr>
                                        <td><span class="hidden"><?=strtotime($extract->date);?></span> <?=date($this->settings->date_format, strtotime($extract->date));?></td>
                                        <td>
                                        
                                        	<?php if ($extract->description == 'Bonus binário.'):
								echo 'Binary bonus.';
							elseif ($extract->description == 'Solicitação de saque.'):
								echo 'Withdrawal request.';
							elseif (1 == 1):
								echo $extract->description;
							endif; ?>
                                        
                                        </td>
                                        <td><span class="label label-<?php if ($extract->type == 'debit'):
								echo 'danger';
							elseif ($extract->type == 'lost'):
								echo 'warning';
							elseif ($extract->type == 'credit'):
								echo 'success';
							endif; ?>">
							
							<?php if ($extract->type == 'debit'):
								echo 'Debit';
							elseif ($extract->type == 'lost'):
								echo 'Perca';
							elseif ($extract->type == 'credit'):
								echo 'Credit';
							endif; ?></span></td>
                                        <td><?=display_money($extract->value);?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
									<tr>
										<td colspan="2"></td>
										<td class="text-right"><b><?=$this->lang->line('application_module_Saldofinal');?></b></td>
										<td><span class="label label-<?php if ($final_balance == 0):
											echo 'default';
										elseif ($final_balance > 0):
											echo 'success';
										elseif ($final_balance < 0):
											echo 'danger';
										endif; ?> label-block"><?=display_money($final_balance);?></span></td>
									</tr>
								</tfoot>
                            </table>
                        </div>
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