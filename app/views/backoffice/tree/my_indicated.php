
                <header class="content__title">
                    <h1><?=$this->lang->line('application_module_indicados');?></h1>
                </header>
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="data-table" class="table">
                                <thead>
                                    <tr>
                                        <th width="10">#</th>
										<th><?=$this->lang->line('application_module_Nome');?></th>
										<th><?=$this->lang->line('application_module_Email');?></th>
						
										<th width="20"><?=$this->lang->line('application_module_Status');?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php foreach ($indicated as $user): ?><tr>

					<td class="text-center"><?=$user->id;?></td>

					<td><?=($user->firstname . ' ' . $user->lastname);?></td>

					<td><?=$user->email;?></td>

		

					<td class="text-center"><span class="label label-<?php 
					if($user->banned == 'Y'):

						echo $this->lang->line('application_module_warning');

					elseif($user->status != 'active'):

						echo $this->lang->line('application_module_default');

					else:

						echo 'success';

					endif; ?>"><?php 
					
					if($user->banned == 'Y'):

						echo $this->lang->line('application_module_BLOQUEADO');

					elseif($user->status != 'active'):

						echo $this->lang->line('application_module_PENDENTE');

					else:

						echo $this->lang->line('application_module_PagoAtivo');

					endif; ?></span></td>

				</tr><?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>