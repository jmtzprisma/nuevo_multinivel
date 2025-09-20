<!-- Login -->
<div class="login__block active login-form" id="l-login">
<form id="login" action="<?=site_url('backoffice/login');?>" method="post">
    <div class="login__block__header">
        <i class="zmdi zmdi-account-circle"></i>
        <?=$this->settings->company_name;?>
        <div class="actions actions--inverse login__block__actions" style="visibility: hidden;">
            <div class="dropdown">
                <i data-toggle="dropdown" class="zmdi zmdi-more-vert actions__item"></i>

                <div class="dropdown-menu dropdown-menu-right">
                    <a class="dropdown-item" href="<?=site_url('backoffice/forgot');?>">Olvido su Contraseña?</a>
                </div>
            </div>
        </div>
    </div>

    <div class="login__block__body">
        <div class="form-group">
            <input type="text" name="email" id="email" class="form-control text-center" placeholder="Email" required />
        </div>

        <div class="form-group">
            <input type="password" name="password" id="password-field" class="form-control text-center" placeholder="Password" required />
            <span toggle="#password-field" class="zmdi zmdi-hc-2x zmdi-eye field-icon toggle-password"></span>
         </div>

     <!--   <button type="submit" class="btn btn--icon login__block__btn"><i class="zmdi zmdi-long-arrow-right">
            </i></button>
           !-->

        <button type="submit" class="btn btn-block btn-dark btn-labeled btn-labeled-right" style="cursor:pointer;">
            <b><i class="icon-circle-right2"></i></b> Entrar
        </button>
    </div>

    <a class="dropdown-item" href="<?=site_url('backoffice/forgot');?>">¿Olvidaste tu contraseña?</a>
</form>
</div>