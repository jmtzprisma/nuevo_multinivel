
                <header class="content__title">
                    <h1><?=$this->lang->line('application_module_Redelinear');?></h1>
                </header>
                <?//=count_inlevels($this->user->id);?>
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="data-table" class="table">
                                <thead>
                                    <tr>
                                        <th width="10"><?=$this->lang->line('application_module_Nv');?></th>

										<th><?=$this->lang->line('application_module_Nome');?></th>

										<th><?=$this->lang->line('application_module_Email');?></th>

						

										<th width="20"><?=$this->lang->line('application_module_Status');?></th>
                                    </tr>
                                </thead>
                                <tbody>
                  				  <?=make_linear($this->user->id);?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>