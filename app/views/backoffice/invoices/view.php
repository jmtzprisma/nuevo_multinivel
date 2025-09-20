<?php
/** @var Invoice $invoice */
?>

<?php if($invoice->isPaid()): ?>
    <div class="card">
        <div class="card-body">
            <div class="alert alert-success alert-styled-left p-3 no-margin text-left">
                <span class="text-semibold"><?=__('invoice_is_paid')?></span>
            </div>

            <p class="label label-danger label-block mb-3"><?=$this->lang->line('application_module_VPedido');?> <b><?=display_money($invoice->sum);?></b></p>

            <p class="label label-danger label-block mb-3"><?=__('transaction_id')?> <b><?=$invoice->btc_payment_id;?></b></p>
        </div>
    </div>

<?php else: ?>



    <div class="card">




        <hr/>

        <div class="card-body">
   
            
            <h4 class="card-title"><?=__('Upload voucher')?></h4>
            <h6 class="card-subtitle"><?=__('Select the image of the receipt that the transaction was made.')?></h6>

            <p>
                <b><?=__('application_module_VPedido')?></b>
                <?=display_money($invoice->sum);?>
            </p>



            <?=print_flashdata('career_alert')?>

            <div class="custom-file">
                <form class="upload-voucher-form"
                      method="post"
                      action="<?=site_url('backoffice/invoices/voucher/' . $invoice->id);?>"
                      enctype="multipart/form-data"
                >
                    <input type="file" class="custom-file-input" id="customFile" name="document">
                </form>

                <button type="button" class="btn btn-theme-dark"><label class="custom-file-label" for="customFile"><?=__('Choose file')?></label></button>
            </div>
        </div>

        <button type="submit" class="btn btn-outline-theme btn-save"><?=__('Save')?></button>
    </div>

<?php endif; ?>

<script>
    $(function () {
        $('.btn-save').on('click', function () {
            $('.upload-voucher-form').submit();
        });
    });
</script>
