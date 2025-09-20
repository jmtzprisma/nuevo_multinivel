<div class="panel panel-default">

                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title"><i class="icon-coins position-left"></i> <?=$this->lang->line('application_module_Solicites');?></h4>
                        <h6 class="card-subtitle">
                            <div class="heading-elements">
<!--                                <button type="button" class="btn bg-primary-800 btn-labeled" data-toggle="modal" data-target="#modal_withdrawal">-->
<!--                                    <b><i class="icon-plus3"></i></b><?//=$this->lang->line('application_module_Solicisaque');?>-->
<!--                                </button> date('w') == 4  true ||-->
                                <?php if ( date('w') == 5){?>
                                    <button type="button" class="btn bg-primary-800 btn-labeled btn-primary" data-toggle="modal" data-target="#modal_withdrawal_daily">
                                        <b><i class="icon-plus3"></i></b> <?=$this->lang->line('application_module_Solicisaque_daily_bonus');?>
                                    </button>
                             <?php } ?>
                                    <button type="button" class="btn bg-primary-800 btn-labeled btn-primary" data-toggle="modal" data-target="#modal_withdrawal_earn">
                                        <b><i class="icon-plus3"></i></b> <?=$this->lang->line('application_module_Solicisaque_other_bonus');?>
                                    </button>
                               
                            </div>
                        </h6>

                        <p><b>Bonus Diario:</b> <?=display_money($dailyBonus);?> <small></small></p>
                        <p><b>Bonus de Referencia:</b> <?=display_money($earnMoney);?> <small></small></p>

                        <div class="table-responsive">
                            <table id="data-table" class="table">
                                <thead>
                                    <tr>
                                        <th> <?=$this->lang->line('application_module_Datax');?></th>
                                        <th> <?=$this->lang->line('application_module_DataPgto');?></th>
                                        <th> <?=$this->lang->line('application_module_Forma');?></th>
                                        <th> <?=$this->lang->line('application_module_Banco');?></th>
                                        <th> <?=$this->lang->line('application_module_Carteira');?></th>
                                        <th> <?=$this->lang->line('application_module_valorsolo');?></th>
                                        <th> <?=$this->lang->line('application_module_Tipo');?></th>
                                        <th> <?=$this->lang->line('application_module_Status');?></th>
                                        <th> <?=$this->lang->line('application_module_Aes');?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                   <?php foreach ($withdrawals as $row): ?>
                                    <?php $bank = Bank::find_by_code($row->bank_code); ?>
                                    <tr>
                                        <td><?=date('d/m/Y', strtotime($row->date));?></td>
                                        <td><?php
                                            if($row->status != 'open') echo date('d/m/Y', strtotime($row->payment_date));
                                                else echo '-';
                                            ?></td>
                                        <td><?=ucfirst($row->gateway);?></td>
                                        <td><?=$bank->code;?> - <?=$bank->name;?></td>
                                        <td><?php
                                            if($row->gateway == 'bitcoin') echo $row->bitcoin_address;
                                                else echo '-';
                                        ?></td>
                                        <td><?=display_money($row->value);?></td>
                                        <td><?=$row->withdrawal_description;?></td>
                                        <td><span class="label label-<?php
                                            if($row->status == 'open')       echo 'primary';
                                                elseif($row->status == 'paid')       echo 'success';
                                                elseif($row->status == 'chargeback') echo 'danger';
                                                elseif($row->status == 'cancel')     echo 'danger';
                                            ?>"><?php
                                                if($row->status == 'open')       echo 'PROCESSING';
                                                elseif($row->status == 'paid')       echo 'PAY';
                                                elseif($row->status == 'chargeback') echo 'ESTORNADO';
                                                elseif($row->status == 'cancel')     echo 'CANCELADO';
                                            ?>
                                        </td>
                                        <td>
                                            <ul class="icons-list">
                                                <li class="dropdown">
                                                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                                        <i class="icon-menu9"></i>
                                                    </a>
                                                    <ul class="dropdown-menu dropdown-menu-right">
                                                        <li><a href="<?=site_url('backoffice/ewallet/view/' . $row->id);?>"><i class="icon-eye"></i> <?=$this->lang->line('application_module_Ver');?></a>
                                                        </li>
                                                    </ul>
                                                </li>
                                            </ul>
                                        </td>
                                    </tr>
                               <?php endforeach; ?></tbody>
                            </table>
                        </div>
                    </div>
                </div>
         
</div>

<!-- ---------------------------------------------------------------------- -->

<div id="modal_withdrawal_daily" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary pr-15 pl-15 pt-10 pb-10">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h6 class="modal-title"> <?=$this->lang->line('application_module_Solicisaque_daily_bonus');?></h6>
            </div>
            <form action="<?=site_url('backoffice/ewallet/withdrawal_daily');?>" method="post">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="type"> <?=$this->lang->line('application_module_recebimento');?></label>
                        <select name="type" class="form-control">
                                         <option value="bitcoin">Wallet USDT, TRC20, ID Binance</option>
                                    </select>
                        <p><b> <?=$this->lang->line('application_module_Preencha');?></b></p>
                    </div>
                    <div class="form-group">
                        <label for="amount"><?=$this->lang->line('application_module_ValordoSaque');?></label>
                        <input type="text" name="amount" id="amount_1" class="form-control money-mask" placeholder="Ex: <?=display_money(rand(100, 2000), '');?>" required />
                        <p><b><?=$this->lang->line('application_module_disponvel');?>: <?=display_money($max_dailyBonus)?></b></p>
                    </div>
                    <div class="clearfix"></div>

                    <div class="form-group">
                        <p><?=$this->lang->line('application_module_cienteque');?></p>
                        <ul class="clist clist-angle">
                            <li><?=$this->lang->line('application_module_valord_daily_min');?> <b><?=display_money($this->settings->min_withdrawal_daily);?></b> <?=$this->lang->line('usd_currency');?></li>
                            <li><?=$this->lang->line('application_module_valord_daily_days');?>  </li>
                               <li><?=$this->lang->line('application_module_valord_taxe_bitcoin');?></li>
                            <li><?=$this->lang->line('application_module_valord_taxe_local');?></li>
           
                         
                        </ul>
                    </div>
                    <div class="form-group">
                        <p>Codigo de Verificación</p>
                        <button type="button" id="btn1231" onclick="sendVerificationCode(this, 1);" class="btn btn-default" data-loading-text="<i class='fa fa-circle-o-notch fa-spin'></i> Generating code">Enviar codigo a mi Correo</button>
                        <input type="text" name="verification_code" id="txtWithdrawalCode1" class="form-control hidden" placeholder="Por favor ingrese aqui su numero de verificación" required />
                    </div>
                </div>
                <div class="modal-footer" style="margin-top: -50px;">
                    <input type="submit" id="btnWithdrawal1" class="btn btn-xs btn-primary hidden" value="Solicitar" style="z-index: 99999;"/>
                </div>
            </form>
        </div>
    </div>
</div>
<div id="modal_withdrawal_earn" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary pr-15 pl-15 pt-10 pb-10">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h6 class="modal-title"> <?=$this->lang->line('application_module_Solicisaque_other_bonus');?></h6>
            </div>
            <form action="<?=site_url('backoffice/ewallet/withdrawal_earn');?>" method="post">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="type"> <?=$this->lang->line('application_module_recebimento');?></label>
                        <?//=form_dropdown('type', $options, '', 'class="form-control"'); ?>
                                   <select name="type" class="form-control">
                                         <option value="bitcoin">Wallet USDT, TRC20, ID Binance</option>
                                    </select>
                        <p><b> <?=$this->lang->line('application_module_Preencha');?></b></p>
                    </div>
                    <div class="form-group">
                        <label for="amount"><?=$this->lang->line('application_module_ValordoSaque');?></label>
                        <input type="text" name="amount" id="amount_2" class="form-control money-mask" placeholder="Ex: <?=display_money(rand(100, 2000), '');?>" required />
                        <p><b><?=$this->lang->line('application_module_disponvel');?>: <?=display_money($max_earnMoney)?></b></p>
                    </div>
                    <div class="clearfix"></div>

                    <div class="form-group">
                        <p><?=$this->lang->line('application_module_cienteque');?></p>
                        <ul class="clist clist-angle">
                            <li><?=$this->lang->line('application_module_valord_daily_min');?> <b><?=display_money($this->settings->min_withdrawal_daily);?></b> <?=$this->lang->line('usd_currency');?></li>
                            <li><?=$this->lang->line('application_module_valord_daily_days');?>  </li>
                            <li><?=$this->lang->line('application_module_valord_taxe_bitcoin');?></li>
                            <li><?=$this->lang->line('application_module_valord_taxe_local');?></li>
                        </ul>
                    </div>
                    <div class="form-group">
                        <p>Codigo de Verificación</p>
                        <button type="button" id="btn1232" onclick="sendVerificationCode(this, 2);" class="btn btn-default" data-loading-text="<i class='fa fa-circle-o-notch fa-spin'></i> Generating code">Enviar Codigo a mi Correo</button>
                        <input type="text" name="verification_code" id="txtWithdrawalCode2" class="form-control hidden" placeholder="Place here your verification code" required />
                    </div>
                </div>
                <div class="modal-footer" style="margin-top: -50px;"><input type="submit" id="btnWithdrawal2" class="btn btn-xs btn-primary hidden" value="Process" style="z-index: 99999;"/></div>
            </form>
        </div>
    </div>
</div>

<!-- ---------------------------------------------------------------------- -->
<div id="modal_withdrawal" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary pr-15 pl-15 pt-10 pb-10">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h6 class="modal-title"> <?=$this->lang->line('application_module_Solicitarsaque');?></h6>
            </div>
            <form action="<?=site_url('backoffice/ewallet/withdrawal');?>" method="post">
                <div class="modal-body">
                    <!--<font color='red'><b>Você só pode sacar valores ganhos por partidas ou por rede, nunca de recarga.</b></font>
                    <br>
                    <br>-->
                    <div class="form-group">
                        <label for="type"> <?=$this->lang->line('application_module_recebimento');?></label>
                        <?php $options = array(
                            'transferencia'		=> 'Wire transfer',
                            'bitcoin'			=> 'Walled Bitcoin',
                        );
                        echo form_dropdown('type', $options, '', 'class="form-control"'); ?>
                        <p><b> <?=$this->lang->line('application_module_Preencha');?></b></p>
                    </div>
                    <div class="form-group">
                        <label for="amount"><?=$this->lang->line('application_module_ValordoSaque');?></label>
                        <input type="text" name="amount" id="amount" class="form-control money-mask" placeholder="Ex: <?=display_money(rand(100, 2000), '');?>" required />
                        <p><b> <?=$this->lang->line('application_module_disponvel');?></b> <b><?php
                                $calculo = $creditswithdrawal - $debitswithdrawal;
                                if($calculo <= 0) $calculo = 0;
                                echo display_money($calculo);
                                ?></b></p>
                    </div>
                    <div class="clearfix"></div>
                    <div class="form-group">
                        <p> <?=$this->lang->line('application_module_cienteque');?></p>
                        <ul class="clist clist-angle">
                            <li> <?=$this->lang->line('application_module_valord');?> <b><?=display_money($this->settings->min_withdrawal);?></b>.</li>

                            <?php if($this->settings->withdrawal_percent == 0): ?>
                                <li> <?=$this->lang->line('application_module_nenhuma');?></li>
                            <?php else: ?>
                                <li> <?=$this->lang->line('application_module_taxad');?> <?=$this->settings->withdrawal_percent?>% about this request.</li>
                            <?php endif; ?>
                            <li> <?=$this->lang->line('application_module_pagamene');?></li>
                        </ul>
                    </div>
                    <div class="form-group">
                        <p>Codigo de Verificación</p>
                        <button type="button" id="btn1233" onclick="sendVerificationCode(this, 3);" class="btn btn-default" data-loading-text="<i class='fa fa-circle-o-notch fa-spin'></i> Generating code">Send code to my email</button>
                        <input type="text" name="verification_code" id="txtWithdrawalCode3" class="form-control hidden" placeholder="Place here your verification code" required />
                    </div>
                </div>
                <div class="modal-footer" style="margin-top: -50px;">
                    <input type="submit" id="btnWithdrawal3" class="btn btn-xs btn-primary hidden" value="Process" style="z-index: 99999;"/>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .hidden{
        display: none;
    }
</style>
<script>
    function sendVerificationCode(el, num) {
        let baseUrl = '<?=site_url()?>';
        $(el).text('Generating code ...').addClass('disabled');

        $.get(`${baseUrl}backoffice/ewallet/generate_verification_code`, function(result) {
            $(el).text('Send code to my email').addClass('hidden');

            $(`#btnWithdrawal${num}`).removeClass('hidden');
            $(`#txtWithdrawalCode${num}`).removeClass('hidden').focus().click();
        });
    }
</script>