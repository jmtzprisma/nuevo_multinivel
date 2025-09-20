<!DOCTYPE html>
<html lang="en" class="h-100">

<head>
    <meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="keywords" content="">
	<meta name="author" content="">
	<meta name="robots" content="">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="description" content="Un ecosistema de negocios diseñado para quienes desean generar ingresos pasivos con tranquilidad.">
	<meta property="og:title" content="PROGRESSES GLOBAL INVESTMENTS, S.R.L">
	<meta property="og:description" content="Un ecosistema de negocios diseñado para quienes desean generar ingresos pasivos con tranquilidad.">
	<meta property="og:image" content="<?= base_url('assets/templates/perfil_v1.png?v1') ?>">
	<meta name="format-detection" content="telephone=no">
	
	<!-- PAGE TITLE HERE -->
	<title><?= $this->settings->company_name ?></title>
	
	<!-- FAVICONS ICON -->
	<link rel="shortcut icon" type="image/png" href="<?= base_url('assets/img/favicon.png')?>">

    <!-- FAVICONS ICON -->
    <link rel="shortcut icon" type="image/png" href="images/favicon.png">
    <link href="<?= base_url('assets_newtheme/css/style.css?v11')?>" rel="stylesheet">

    <link href="<?= base_url('assets_newtheme/vendor/toastr/css/toastr.min.css') ?>" rel="stylesheet">
</head>

<body class="vh-100" style="background-image:url('<?=base_url('assets/img/bg/new_auth.jpg')?>'); background-position:center; background-size: cover;">
    <div class="authincation h-100">
        <div class="container h-100">
            <div class="row justify-content-center h-100 align-items-center">
                <div class="col-md-6">
                    <div class="authincation-content">
                        <div class="row no-gutters">
                            <div class="col-xl-12">
                                <div class="auth-form">
                                    <div class="text-center mb-3">
                                        <a href="index.html"><img src="<?=base_url('assets_newtheme/images/ic_launcher.webp')?>" alt=""></a>
                                    </div>
                                    <form action="<?=site_url('sponsor/') . $sponsor->id?>" id="register" method="post">
                                        <div class="mb-3">
                                            <label class="mb-1"><strong>Quien te invito? *</strong></label>
                                            <input type="text" class="form-control" value="<?=$sponsor->firstname . ' ' . $sponsor->lastname . ' - #' . (!$sponsor->link ? $sponsor->id : $sponsor->link);?>" readonly />
                                        </div>
                                        <div class="mb-3">
                                            <label class="mb-1"><strong>Nombre y apellido *</strong></label>
                                            <input id="firstname" type="text" name="firstname" class="form-control" required />
                                        </div>
                                        <div class="mb-3">
                                            <label class="mb-1"><strong>Usuario *</strong></label>
                                            <input id="lastname" type="text" name="lastname" class="form-control" maxlength="20" required />
                                        </div>
                                        <div class="mb-3">
                                            <label class="mb-1"><strong>Correo *</strong></label>
                                            <input id="email" type="email" name="email" class="form-control" required />
                                        </div>


                                        
                                        <div class="mb-3">
                                            <label class="mb-1"><strong>Contraseña *</strong></label>
                                            <div class="input-group mb-3">
                                                <input type="password" name="password" id="password-field" class="form-control text-center" placeholder="Password" required />&nbsp;&nbsp;
                                                <span toggle="#password-field" class="fa fa-2x fa-eye field-icon toggle-password"></span>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="mb-1"><strong>Confirme Contraseña *</strong></label>
                                            <div class="input-group mb-3">
                                                <input type="password" name="confirm_password" id="confirm_password-field" class="form-control text-center" placeholder="Confirm Password" required />&nbsp;&nbsp;
                                                <span toggle="#confirm_password-field" class="fa fa-2x fa-eye field-icon toggle-password"></span>
                                            </div>
                                        </div>
                                        <div class="text-center mt-4">
                                            <button type="submit" class="btn btn-primary btn-block">Continuar</button>
                                        </div>
                                    </form>
                                    <div class="new-account mt-3">
                                        <p>¿Tienes una cuenta? <a class="text-primary" href="<?=site_url('backoffice/login')?>">Iniciar sesión</a></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--**********************************
	Scripts
    ***********************************-->
    <!-- Required vendors -->
    <script src="<?= base_url('assets_newtheme/vendor/global/global.min.js')?>"></script>
    <script src="<?= base_url('assets_newtheme/js/custom.js')?>"></script>
    <script src="<?= base_url('assets_newtheme/js/deznav-init.js')?>"></script>
    
    <!-- Toastr -->
    <script src="<?= base_url('assets_newtheme/vendor/toastr/js/toastr.min.js') ?>"></script>

    <!-- All init script -->
    <script src="<?= base_url('assets_newtheme/js/plugins-init/toastr-init.js') ?>"></script>

    <script type="text/javascript">
    $(document).ready(function() {

        $(".toggle-password").click(function() {
            $(this).toggleClass("fa-eye fa-eye-slash");
            var input = $($(this).attr("toggle"));
            if (input.attr("type") == "password") {
            input.attr("type", "text");
            } else {
            input.attr("type", "password");
            }
        });

        
            
        
	var registerForm = $('#register');
	if (registerForm.length)
	{
		registerForm.on('submit', function(e) {
			e.preventDefault();
			$.ajax({
				url:		registerForm.attr('action'),
				data:		registerForm.serialize(),
				type:		'POST',
				dataType:	'json',
				timeout:	5000,
				success:	function(response) {
					if (!response.success) {
						$('input, button', registerForm).removeAttr('disabled');
						if (response.message)
							toastr['error'](response.message);
					} else {
						if (response.message)
							toastr['success'](response.message);
					}
					if (response.redirect) {
						var redirect = setTimeout(function() {
							window.location = response.redirect;
							clearTimeout(redirect);
						}, 3000);
					}
				}
			});
			$('input, button', registerForm).attr('disabled', true);
		});
	}

    });
    </script>
</body>

</html>