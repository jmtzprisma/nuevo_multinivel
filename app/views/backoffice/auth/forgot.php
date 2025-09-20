<!-- Login -->
<div class="login__block active login-form" id="l-login">
    <?=form_open('backoffice/forgot', ['role'=> 'form', 'id' => 'forgot'])?>
    <div class="login__block__header">
        <i class="zmdi zmdi-account-circle"></i>
        Olvido su contraseña?
        <div class="actions actions--inverse login__block__actions" style="visibility: hidden;">
            <div class="dropdown">
                <i data-toggle="dropdown" class="zmdi zmdi-more-vert actions__item"></i>

                <div class="dropdown-menu dropdown-menu-right">
                    <a class="dropdown-item" href="<?=site_url('backoffice/login');?>">Voltar</a>
                </div>
            </div>
        </div>
    </div>

    <div class="login__block__body">
        <div class="form-group">
            <input type="text" name="username" class="form-control text-center" placeholder="Usuario" required />
        </div>
        <div class="form-group">
            <input type="email" name="email" class="form-control text-center" placeholder="Email" required />
        </div>

        <button type="submit" class="btn btn--icon login__block__btn"><i class="zmdi zmdi-long-arrow-right"></i></button>
    </div>

    <a class="dropdown-item" href="<?=site_url('backoffice/login');?>">Volver</a>
    </form>
</div>