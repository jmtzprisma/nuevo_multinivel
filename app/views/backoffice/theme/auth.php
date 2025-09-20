<!DOCTYPE html>
<html lang="en">
    
<!--Designed By ALpha-->
<head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
		<title>BackOffice | <?=$this->settings->company_name;?></title>

        <link href="<?=base_url('assets/vendors/bower_components/select2/dist/css/select2.min.css');?>" rel="stylesheet" type="text/css" />
		<link href="<?=base_url('assets/vendors/bower_components/material-design-iconic-font/dist/css/material-design-iconic-font.min.css');?>" rel="stylesheet" type="text/css" />
		<link href="<?=base_url('assets/vendors/bower_components/animate.css/animate.min.css');?>" rel="stylesheet" type="text/css" />
		<link href="<?=base_url('assets/vendors/bower_components/jquery.scrollbar/jquery.scrollbar.css');?>" rel="stylesheet" type="text/css" />
		<link href="<?=base_url('assets/vendors/bower_components/fullcalendar/dist/fullcalendar.min.css');?>" rel="stylesheet" type="text/css" />

        <!-- App styles -->
        <link rel="stylesheet" href="<?=base_url('assets/css/app.min.css')?>" rel="stylesheet" type="text/css" />
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css" rel="stylesheet" type="text/css" />
		
			<!-- Core JS files -->
	<script type="text/javascript" src="<?=base_url('assets/js/plugins/loaders/pace.min.js');?>"></script>
	<script type="text/javascript" src="<?=base_url('assets/js/core/libraries/jquery.min.js');?>"></script>
	<script type="text/javascript" src="<?=base_url('assets/js/core/libraries/bootstrap.min.js');?>"></script>
	<script type="text/javascript">
		jQuery.fn.bstooltip = jQuery.fn.tooltip;
		jQuery.fn.bspopover = jQuery.fn.popover;
		var base_url	= '<?=base_url();?>';
	</script>
	<script type="text/javascript" src="<?=base_url('assets/js/plugins/loaders/blockui.min.js');?>"></script>
	<!-- /core JS files -->

	<!-- Theme JS files -->
	<script type="text/javascript" src="<?=base_url('assets/js/core/libraries/jquery_ui/core.min.js');?>"></script>
	<script type="text/javascript" src="<?=base_url('assets/js/plugins/forms/wizards/form_wizard/form.min.js');?>"></script>
	<script type="text/javascript" src="<?=base_url('assets/js/plugins/forms/wizards/form_wizard/form_wizard.min.js');?>"></script>
	<script type="text/javascript" src="<?=base_url('assets/js/plugins/forms/styling/uniform.min.js');?>"></script>
	<script type="text/javascript" src="<?=base_url('assets/js/plugins/forms/validation/validate.min.js');?>"></script>
	<script type="text/javascript" src="<?=base_url('assets/js/plugins/extensions/cookie.js');?>"></script>
	<script type="text/javascript" src="<?=base_url('assets/js/plugins/meiomask/jquery.meio.mask.min.js');?>"></script>
	<script type="text/javascript" src="<?=base_url('assets/js/core/libraries/jasny_bootstrap.min.js');?>"></script>

	<script type="text/javascript" src="<?=base_url('assets/js/core/medeiros.js');?>"></script>
	<script type="text/javascript" src="<?=base_url('assets/js/pages/auth.js');?>"></script>
	<script type="text/javascript" src="<?=base_url('assets/js/core/cep.js');?>"></script>

	<script type="text/javascript" src="<?=base_url('assets/js/plugins/ui/ripple.min.js');?>"></script>
    <script type="text/javascript" src="<?=base_url('assets/js/particles.min.js');?>"></script>

    <style>
        /* Background from: https://wallpaperaccess.com/crypto */
        #particles-js {
            position: absolute;
            width: 100%;
            height: 100%;
            background-color: #b61924;
            background-image: url("<?= $type == '2fa' ? base_url('assets/img/bg/background_2FA.jpg') : base_url('assets/img/bg/background_login.png') ?>");
            opacity: 60%;
            background-repeat: no-repeat;
            background-size: cover;
            background-position: 50% 50%;
        }

        canvas {
            display: block;
            vertical-align: bottom;
        }
        .field-icon {
            float: right;
            margin-left: -30px;
            margin-top: -30px;
            position: relative;
            z-index: 2;
            color: grey;
        }
    </style>
    </head>

    <body data-sa-theme="3" >
        <div id="particles-js"></div>

        <div class="login">

		<?=$yield;?>
        </div>

        <!-- Older IE warning message -->
            <!--[if IE]>
                <div class="ie-warning">
                    <h1>Warning!!</h1>
                    <p>You are using an outdated version of Internet Explorer, please upgrade to any of the following web browsers to access this website.</p>

                    <div class="ie-warning__downloads">
                        <a href="http://www.google.com/chrome">
                            <img src="img/browsers/chrome.png" alt="">
                        </a>

                        <a href="https://www.mozilla.org/en-US/firefox/new">
                            <img src="img/browsers/firefox.png" alt="">
                        </a>

                        <a href="http://www.opera.com">
                            <img src="img/browsers/opera.png" alt="">
                        </a>

                        <a href="https://support.apple.com/downloads/safari">
                            <img src="img/browsers/safari.png" alt="">
                        </a>

                        <a href="https://www.microsoft.com/en-us/windows/microsoft-edge">
                            <img src="img/browsers/edge.png" alt="">
                        </a>

                        <a href="http://windows.microsoft.com/en-us/internet-explorer/download-ie">
                            <img src="img/browsers/ie.png" alt="">
                        </a>
                    </div>
                    <p>Sorry for the inconvenience!</p>
                </div>
            <![endif]-->

        <!-- Javascript -->
        <!-- Vendors -->
        
		<script type="text/javascript" src="<?=base_url('assets/vendors/bower_components/popper.js/dist/umd/popper.min.js');?>"></script>
		<script type="text/javascript" src="<?=base_url('assets/vendors/bower_components/bootstrap/dist/js/bootstrap.min.js');?>"></script>
		<script type="text/javascript" src="<?=base_url('assets/vendors/bower_components/jquery.scrollbar/jquery.scrollbar.min.js');?>"></script>
		<script type="text/javascript" src="<?=base_url('assets/vendors/bower_components/jquery-scrollLock/jquery-scrollLock.min.js');?>"></script>
		<script type="text/javascript" src="<?=base_url('assets/vendors/bower_components/salvattore/dist/salvattore.min.js');?>"></script>
		<script type="text/javascript" src="<?=base_url('assets/vendors/bower_components/flot/jquery.flot.js');?>"></script>
		<script type="text/javascript" src="<?=base_url('assets/vendors/bower_components/flot/jquery.flot.resize.js');?>"></script>
		<script type="text/javascript" src="<?=base_url('assets/vendors/bower_components/flot.curvedlines/curvedLines.js');?>"></script>
		<script type="text/javascript" src="<?=base_url('assets/vendors/bower_components/jqvmap/dist/jquery.vmap.min.js');?>"></script>
		<script type="text/javascript" src="<?=base_url('assets/vendors/bower_components/jqvmap/dist/maps/jquery.vmap.world.js');?>"></script>
		<script type="text/javascript" src="<?=base_url('assets/vendors/bower_components/jquery.easy-pie-chart/dist/jquery.easypiechart.min.js');?>"></script>
		<script type="text/javascript" src="<?=base_url('assets/vendors/bower_components/peity/jquery.peity.min.js');?>"></script>
		<script type="text/javascript" src="<?=base_url('assets/vendors/bower_components/moment/min/moment.min.js');?>"></script>
		<script type="text/javascript" src="<?=base_url('assets/vendors/bower_components/fullcalendar/dist/fullcalendar.min.js');?>"></script>
        <script type="text/javascript" src="<?=base_url('assets/vendors/bower_components/select2/dist/js/select2.full.min.js');?>"></script>
        <!-- Charts and maps-->

        <script type="text/javascript" src="<?=base_url('assets/js/plugins/priceformat/jquery.price_format.js');?>"></script>
        <script type="text/javascript" src="<?=base_url('assets/js/plugins/meiomask/jquery.meio.mask.min.js');?>"></script>
        <script type="text/javascript" src="<?=base_url('assets/js/plugins/notifications/toastr.js');?>"></script>
<!--		<script type="text/javascript" src="--><?//=base_url('assets/js/pages/auth.js');?><!--"></script>-->


        <!-- App functions and actions -->
		<script type="text/javascript">
		$(document).ready(function() {

            $(".toggle-password").click(function() {
                $(this).toggleClass("zmdi-eye zmdi-eye-off");
                var input = $($(this).attr("toggle"));
                if (input.attr("type") == "password") {
                input.attr("type", "text");
                } else {
                input.attr("type", "password");
                }
            });

		$('.date-mask').setMask('99/99/9999');
		$('.cpf-mask').setMask('999.999.999-99');
		$('.cep-mask').setMask('99999-999');
		$('.phone-mask').setMask('(99) 9999-9999');
		$('.mobilephone-mask').setMask('(99) 99999-9999');

		<?php
		$message = $message ? $message : $this->session->flashdata('message');
		if ($message):
			$title	= $message['title']	? $message['title']	: FALSE;
			$text	= $message['text']	? $message['text']	: 'Erro desconhecido! Contate o administrador do sistema.';
			$type	= $message['type']	? $message['type']	: 'error';
			echo 'toastr["'.$type.'"]("'.$text.'", '.(!$title ? 'false' : '"'.$title.'"').')';
		endif;
		?>
		});
		</script>


        <!-- particles.js -->
        <script type="text/javascript">
            $(document).ready(function() {
                /* particlesJS.load(@dom-id, @path-json, @callback (optional)); */
                particlesJS.load('particles-js', '<?=base_url("assets/particles.json")?>', function() {
                    console.log('callback - particles.js config loaded');
                });
            });
        </script>

        <!-- Global site tag (gtag.js) - Google Analytics -->
        <script async src="https://www.googletagmanager.com/gtag/js?id=UA-148269124-1"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());

            gtag('config', 'UA-148269124-1');
        </script>
    </body>

<!--Designed By ALpha-->
</html>