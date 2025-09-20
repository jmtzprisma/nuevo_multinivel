<?=form_open('admin/forgot', ['role'=> 'form', 'id' => 'forgot'])?>
<div class="login__block active login-form" id="l-login">
    <div class="login__block__header">
        <i class="zmdi zmdi-account-circle"></i>
        ¿Olvidaste tu contraseña?
    </div>

    <div class="login__block__body">
        <div class="form-group">
            <input name="email" type="email" class="form-control" placeholder="Email" required />
        </div>

        <button type="submit" class="btn btn-block btn-dark btn-labeled btn-labeled-right" style="cursor:pointer;">
            <b><i class="icon-circle-right2"></i></b> Recuperar
        </button>
    </div>

    <a class="dropdown-item" href="<?=site_url('admin/login');?>">Regresar</a>
</div>
<?=form_close();?>
