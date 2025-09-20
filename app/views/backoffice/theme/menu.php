<style>
    .user .dropdown-menu {
        position: inherit !important;
        z-index: 99999 !important;
    }
</style>


<div class="scrollbar-inner">
    <div class="user">
        <div class="user__info" data-toggle="dropdown">

            <div class="user__name"><i class="zmdi zmdi-settings zmdi-hc-3x"></i>&nbsp;&nbsp;&nbsp;<?=(strtoupper($this->user->firstname) . ' ' . strtoupper($this->user->lastname));?> </div>
        </div>
        <div id="close-sidebar" class="text-right d-xs-block d-sm-block d-md-none d-lg-none d-xl-none" style="float: right; position: absolute; right: 1em; top: 2em;">
            <i class="fas fa-times fa-2x"></i>
        </div>
        <?php
            $daily_ears = Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'credit' AND  `subtype` != 'recharge' AND `user_id` = '{$this->user->id}' AND `bonus_cod` = 3")[0]->value
            - Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'debit' AND `user_id` = '{$this->user->id}' AND `bonus_cod` = 3")[0]->value;;
        ?>

        <?php /* <div class="dropdown-menu">
            <!--<a class="dropdown-item" href="<?=site_url('backoffice/settings/profile');?>"><?=$this->lang->line('application_module_principal');?></a>-->
            <!--<a class="dropdown-item" href="<?//=site_url('backoffice/settings/link');?>"><?//=$this->lang->line('application_module_Link');?></a>--> 
            <a class="dropdown-item" href="<?=site_url('backoffice/settings/bitcoin');?>"><?=$this->lang->line('application_module_bitcoin');?></a>
            <a class="dropdown-item" href="<?=site_url('backoffice/settings/password');?>"><?=$this->lang->line('application_module_senha');?></a>
            <!-- <a class="dropdown-item btnAddWsp" href="#" id="">Agregar Whatsapp</a> -->
            <!-- <?php if ($daily_ears != 0 && $this->user->status != "inactive"){?>
            <a class="dropdown-item" href="<?=site_url('admin/users/delete/' . $this->user->id);?>">Inactivar Cuenta</a>
            <?php }?>
            <a class="dropdown-item" href="<?=site_url('backoffice/auth/logout');?>"><?=$this->lang->line('application_module_Logout');?></a> -->
        </div> */ ?>
    </div>


    <ul class="navigation">
        <!-- <li class="<?php if ($act_uri == 'home'){ echo 'navigation__active';}else{echo '@@indexactive';} ?>">
            <a href="<?=site_url('backoffice/home');?>"><i class="zmdi zmdi-home"></i> <?=$this->lang->line('application_module_home');?></a>
        </li> -->
    
        <li class="<?php if ($act_uri == 'Resumen'){ echo 'navigation__active';}else{echo '@@indexactive';} ?>">
            <a href="<?=site_url('backoffice/resume');?>">
                <i class="zmdi zmdi-assignment-o"></i>
                <span>Resumen</span>
            </a>
        </li>
        <li class="<?php if ($act_uri == 'deposit') { echo "active"; } ?>">
            <a href="<?=site_url('backoffice/depositFounds');?>">
                <i class="zmdi zmdi-balance-wallet"></i>
                <span>Depositar fondos</span>
            </a>
        </li>
        <li class="<?php if ($act_uri == 'notification') { echo "active"; } ?>">
            <a href="<?=site_url('backoffice/depositFounds/notification');?>">
                <i class="zmdi zmdi-notifications-active"></i>
                <span>Notificar deposito</span>
            </a>
        </li>
        <li class="<?php if ($act_uri == 'historic') { echo "active"; } ?>">
            <a href="<?=site_url('backoffice/investment/deposits');?>">
                <i class="zmdi zmdi-view-list-alt"></i>
                <span>Mis depósitos</span>
            </a>
        </li>
        <li class="<?php if ($act_uri == 'investment') { echo "active"; } ?>">
            <a href="<?=site_url('backoffice/investment');?>">
                <i class="zmdi zmdi-map"></i>
                <span>Mis planes de inversión</span>
            </a>
        </li>
        <li class="<?php if ($act_uri == 'dailyPay') { echo "active"; } ?>">
            <a href="<?=site_url('backoffice/investment/dailyPay');?>">
                <i class="zmdi zmdi-balance"></i>
                <span>Pagos diarios</span>
            </a>
        </li>
        <li class="<?php if ($act_uri == 'myBond') { echo "active"; } ?>">
            <a href="<?=site_url('backoffice/investment/myBonds');?>">
                <i class="zmdi zmdi-money"></i>
                <span>Mis bonos</span>
            </a>
        </li>
        <li class="<?php if ($act_uri == 'withdrawal') { echo "active"; } ?>">
            <a href="<?=site_url('backoffice/investment/withdrawal');?>">
                <i class="zmdi zmdi-money-box"></i>
                <span>Solicitar retiro</span>
            </a>
        </li>
        <li class="<?php if ($act_uri == 'historic') { echo "active"; } ?>">
            <a href="<?=site_url('backoffice/investment/historic');?>">
                <i class="zmdi zmdi-view-list-alt"></i>
                <span>Historial de retiros</span>
            </a>
        </li>
        <li class="<?php if ($act_uri == 'active') { echo "active"; } ?>">
            <a href="<?=site_url('backoffice/referrals');?>">
                <i class="zmdi zmdi-accounts-list-alt"></i>
                <span>Referidos Activos</span>
            </a>
        </li>
        <li class="<?php if ($act_uri == 'inactives') { echo "active"; } ?>">
            <a href="<?=site_url('backoffice/referrals/inactive');?>">
                <i class="zmdi zmdi-accounts-outline"></i>
                <span>Referidos No Activos</span>
            </a>
        </li>
        <li class="<?php if ($act_uri == 'walletConfiguration') { echo "active"; } ?>">
            <a href="<?=site_url('backoffice/Wallet');?>">
                <i class="zmdi zmdi-balance-wallet"></i>
                <span>Configuración</span>
            </a>
        </li>
        <li >
            <a href="<?=site_url('backoffice/auth/logout');?>">
                <i class="zmdi zmdi-sign-in"></i>
                <span>Salir</span>
            </a>
        </li>

<?php /*
        <?php if($this->user->status == 'active') { ?>

        <?php } ?>
        <li class="<?php if ($act_uri == 'invoices'){ echo 'navigation__active';}else{echo '@@typeactive';} ?>">
            <a href="<?=site_url('backoffice/invoices');?>"><i class="zmdi zmdi-receipt"></i> <?=$this->lang->line('application_module_Faturas');?></a></li>
        <?php if($this->user->status == 'active') { ?>
            <li class="<?php if ($act_uri_submenu == 'my_indicated' or $act_uri_submenu == 'linear' or $act_uri_submenu == 'binary'){ echo 'navigation__sub navigation__sub--active navigation__sub--toggled';}else{echo 'navigation__sub @@tableactive';} ?>">
                <a href="#"><i class="zmdi zmdi-group-work"></i> <?=$this->lang->line('application_module_rede');?></a>
                <ul>
                    <li class="
                                    <?php
                    if ($act_uri_submenu == 'my_indicated')
                    {
                        echo 'navigation__active';
                    }else{
                        echo '@@normaltableactive';
                    }
                    ?>">
                        <a href="<?=site_url('backoffice/tree/my_indicated');?>">
                            <?=$this->lang->line('application_module_indicados')?>
                        </a>
                    </li>
         
              
              
               
              
              

                </ul>


            </li>
        <?php } ?>
        <?php if($this->user->status == 'active') { ?>
            <li class="<?php if ($act_uri_submenu == 'payout' or $act_uri_submenu == 'withdrawal' or $act_uri_submenu == 'extract' or $act_uri_submenu == 'transfer'){ echo 'navigation__sub navigation__sub--active navigation__sub--toggled';}else{echo 'navigation__sub @@tableactive';} ?>">
                <a href="#"><i class="zmdi zmdi-trending-up"></i> <?=$this->lang->line('application_module_financeiro');?></a>
                <ul>
                    <li class="
                                    <?php
                    if ($act_uri_submenu == 'extract')
                    {
                        echo 'navigation__active';
                    }else{
                        echo '@@normaltableactive';
                    }
                    ?>">
                        <a href="<?=site_url('backoffice/ewallet/extract');?>">
                            <?=$this->lang->line('application_module_extrato')?>
                        </a>
                    </li>
                    <li class="<?php
                    if ($act_uri_submenu == 'withdrawal')
                    {
                        echo 'navigation__active';
                    }else{
                        echo '@@normaltableactive';
                    }
                    ?>">
                        <a href="<?=site_url('backoffice/ewallet/withdrawal');?>">
                            <?=$this->lang->line('application_module_saques');?>
                        </a>

                    </li>

                </ul>
            </li>
        <?php } ?>
        <li class="d-none <?php if ($act_uri == 'school'){ echo 'navigation__active';}else{echo '@@typeactive';} ?>">
            <?php if($this->user->status == 'active') { ?>
            <a href="<?=site_url('backoffice/school');?>"><i class="zmdi zmdi-receipt"></i> <?=$this->lang->line('application_module_audiobooks');?></a>
        </li>
    <?php } ?>

        <?php if($this->user->first_recharge == 'Y'):?>
            <li class="<?=$act_uri == 'upgrade_plan' ? 'navigation__active' : '@@typeactive';?>">
                <a href="<?=site_url('backoffice/ewallet/upgrade_plan')?>">
                    <i class="zmdi zmdi-upload"></i>
                    <?=$this->lang->line('application_module_upgrade_plan');?>
                </a>
            </li>
        <?php endif;?> */?>

      
    </ul>
</div>