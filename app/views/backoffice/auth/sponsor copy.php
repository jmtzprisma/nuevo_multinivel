<link href="<?=base_url('assets/vendors/bower_components/select2/dist/css/select2.min.css');?>" rel="stylesheet" type="text/css" />
<link rel="stylesheet" href="<?=base_url('assets/css/app.min.css')?>" rel="stylesheet" type="text/css" />
<script src="<?=base_url('assets/vendors/bower_components/select2/dist/js/select2.full.min.js');?>"></script>

<!-- Login -->
<div class="login__block active login-form" id="l-login">
    <form class="form-register" id="register" action="/sponsor/<?=$sponsor->id?>" method="post">
        <div class="login__block__header">
            <i class="zmdi zmdi-account-circle"></i>
            <?=$this->settings->company_name;?>
            <div class="actions actions--inverse login__block__actions">
                <div class="dropdown">
                    <i data-toggle="dropdown" class="zmdi zmdi-more-vert actions__item"></i>

                    <div class="dropdown-menu dropdown-menu-right">
                        <a class="dropdown-item" href="<?=site_url('backoffice/forgot');?>">Forgot password?</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="login__block__body">
            <div class="form-group">
                <label for="firstname">Quien te invito? *</label>
                <input  type="text" class="form-control" value="<?=$sponsor->firstname . ' ' . $sponsor->lastname . ' - #' . (!$sponsor->link ? $sponsor->id : $sponsor->link);?>" readonly />
            </div>

            <div class="form-group">
                <label for="firstname">Nombre *</label>
                <input id="firstname" type="text" name="firstname" class="form-control" required />
            </div>

            <div class="form-group">
                <label for="lastname">Usuario *</label>
                <input id="lastname" type="text" name="lastname" class="form-control" maxlength="20" required />
            </div>

<!--            <div class="form-group">-->
<!--                <label for="birthday">Birth *</label>-->
<!--                <input id="birthday" type="text" name="birthday" class="form-control date-mask" required />-->
<!--            </div>-->

<!--            <div class="form-group">-->
<!--                <label for="">Sex *</label>-->
<!--                <div class="clearfix"></div>-->
<!--                <select class="select2" data-minimum-results-for-search="Infinity" id="gender" name="gender" style="width: 100%;">-->
<!--                    <option value="male">Male</option>-->
<!--                    <option value="female">Female</option>-->
<!--                </select>-->
<!--            </div>-->
            
            <?php /*<div class="form-group">
                <label for="">Monto de inversión</label>
                <div class="clearfix"></div>
                <input id="amount" type="number" name="amount" class="form-control" />
            </div> */ ?>

            <!--                    <div class="form-group">-->
            <!--                        <label for="address_street">Plan Test *</label>-->
            <!--                        <select class="select2">-->
            <!--                            <option>Subaru</option>-->
            <!--                            <option>Mitsubishi</option>-->
            <!--                            <option>Scion</option>-->
            <!--                            <option>Daihatsu</option>-->
            <!--                            <option>Hino</option>-->
            <!--                        </select>-->
            <!--                    </div>-->

            <div class="form-group">
                <label for="email">Correo *</label>
                <input id="email" type="email" name="email" class="form-control" required />
            </div>

            <div class="form-group">
                <label for="password">Contraseña *</label>
                <input type="password" name="password" id="password-field" class="form-control text-center" placeholder="Password" required />
                <span toggle="#password-field" class="zmdi zmdi-hc-2x zmdi-eye field-icon toggle-password"></span>
            </div>

            <div class="form-group">
                <label for="confirm_password">Confirme Contraseña *</label>
                <input type="password" name="confirm_password" id="confirm_password-field" class="form-control text-center" placeholder="Confirm Password" required />
                <span toggle="#confirm_password-field" class="zmdi zmdi-hc-2x zmdi-eye field-icon toggle-password"></span>
            </div>

            <button type="submit" class="btn btn--icon login__block__btn"><i class="zmdi zmdi-long-arrow-right"></i></button>
        </div>
    </form>
</div>

<script>
    $(document).ready(function() {
        $('.select2').select2();
    });

    $('#lastname').bind('input', function () {
        $(this).val(function (_, v) {
            return v.replace(/\s+/g, '');
        });
    });
</script>