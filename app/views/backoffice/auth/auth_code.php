<!-- Advanced login -->
<?php $attributes = array('role'=> 'form', 'id' => 'valid_code'); ?>

<?=form_open('backoffice/valid_code', $attributes)?>
<div class="login__block active login-form">
    <div class="login__block__body">
        <div class="form-group">
            <input type="text" name="code" class="form-control text-center" placeholder="Ingrese código de verificación" required />
            <input type="hidden" name="email" value="<?= $email ?>" >
        </div>
        <button type="submit" class="btn btn-block btn-dark btn-labeled btn-labeled-right" style="cursor:pointer;">
            <b><i class="icon-circle-right2"></i></b> Validar
        </button>
    </div>
</div>
<?=form_close();?>