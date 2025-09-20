<div class="panel panel-<?php
                            if($withdrawal->status == 'open')       echo 'primary';
                        elseif($withdrawal->status == 'paid')       echo 'success';
                        elseif($withdrawal->status == 'chargeback') echo 'danger';
                        elseif($withdrawal->status == 'cancel')     echo 'danger';
                        ?> panel-bordered">
    <div class="panel-heading p-10">
        <h6 class="panel-title"><b><i class="icon-coins position-left"></i>   <?php echo ucfirst($beneficiario->firstname)?> <?php echo ucfirst($beneficiario->lastname)?> - <?php echo ucfirst($withdrawal->gateway);?></b></h6>
    </div>
    <div class="panel-body p-10">
        <center>
            <h3>Withdrawal Request <br>
                Beneficiary: <?php echo ucfirst($beneficiario->firstname)?> <?php echo ucfirst($beneficiario->lastname)?><br>
                Receipt Form: <?php echo ucfirst($withdrawal->gateway)?><br>
                Value: <?php echo display_money($withdrawal->value);?> </h3>
            <br>
            <span class="label label-<?php
                            if($withdrawal->status == 'open')       echo 'primary';
                        elseif($withdrawal->status == 'paid')       echo 'success';
                        elseif($withdrawal->status == 'chargeback') echo 'danger';
                        elseif($withdrawal->status == 'cancel')     echo 'danger';
                        ?> col-md-6 col-md-offset-3" style="font-size: 20px; margin-bottom:20px;">
                        <?php
                            if($withdrawal->status == 'open')       echo 'PROCESSING';
                        elseif($withdrawal->status == 'paid')       echo 'PAY';
                        elseif($withdrawal->status == 'chargeback') echo 'ESTORNADO';
                        elseif($withdrawal->status == 'cancel')     echo 'CANCELADO';
                        ?>
            </span>
            <br/><br>
            <table class="table table-responsive text-left" style="width: 600px;">
               
                <tr>
                    <td class="field-title">Name:</td>
                    <td><?php echo ucfirst($beneficiario->firstname)?> <?php echo ucfirst($beneficiario->lastname)?></td>
                </tr>
                <tr>
                    <td class="field-title">Receipt Form:</td>
                    <td><?php echo ucfirst($withdrawal->gateway)?></td>
                </tr>
                <tr>
                    <td class="field-title">Value:</td>
                    <td><?php echo display_money($withdrawal->value);?> (Amount already discounted rate)</td>
                </tr>
                <tr>
                    <td class="field-title">Rate:</td>
                    <td><?php echo display_money($withdrawal->tax);?></td>
                </tr>
                <tr>
                    <td class="field-title">Status:</td>
                    <td>
                        <span class="label label-<?php
                            if($withdrawal->status == 'open')       echo 'primary';
                        elseif($withdrawal->status == 'paid')       echo 'success';
                        elseif($withdrawal->status == 'chargeback') echo 'danger';
                        elseif($withdrawal->status == 'cancel')     echo 'danger';
                        ?>"><?php
                            if($withdrawal->status == 'open')       echo 'PROCESSING';
                        elseif($withdrawal->status == 'paid')       echo 'PAY';
                        elseif($withdrawal->status == 'chargeback') echo 'ESTORNADO';
                        elseif($withdrawal->status == 'cancel')     echo 'CANCELADO';
                        ?>
                        </span>
                    </td>
                </tr>
                <tr>
                    <td class="field-title">Withdraw Date:</td>
                    <td><?php echo date($this->settings->date_format, strtotime($withdrawal->date));?> - <?php echo date($this->settings->date_time_format, strtotime($withdrawal->date));?></td>
                </tr>
                <tr>
                    <td class="field-title">Payment Date:</td>
                    <td>
                        <?php if($withdrawal->status != 'open'): ?>
                        <?php echo date($this->settings->date_format, strtotime($withdrawal->payment_date));?> - <?php echo date($this->settings->date_time_format, strtotime($withdrawal->payment_date));?>
                        <?php else: ?>-<?php endif; ?>
                    </td>
                </tr>
                <?php if ($withdrawal->gateway == 'bitcoin') { ?>
                <tr>
                    <td class="field-title">Wallet bitcoin:</td>
                    <td><?php echo $withdrawal->bitcoin_address?></td>
                </tr>
                    <tr>
                        <td class="field-title">Wallet Operations:</td>
                        <td><a href="https://www.blockchain.com/es/btc/address/<?=$withdrawal->bitcoin_address?>" target="_blank">View</a></td>
                    </tr>
                <?php } elseif($withdrawal->gateway == 'transferencia') { ?>
                <tr>
                    <td class="field-title">Banco:</td>
                    <td>
                        <?php echo $withdrawal->bank_code?> - <?php echo $bank->name?>
                    </td>
                </tr>
                <tr>
                    <td class="field-title">Agência:</td>
                    <td>
                        <?php echo $withdrawal->bank_agency?>
                    </td>
                </tr>
                <tr>
                    <td class="field-title">Conta:</td>
                    <td>
                        <?php echo $withdrawal->bank_account?>
                    </td>
                </tr>
                <tr>
                    <td class="field-title">Tipo conta:</td>
                    <td>
                        <?php echo ucfirst($withdrawal->bank_account_type)?>
                    </td>
                </tr>
                <?php } ?>
            </table>
        </center>
    </div>
</div>
