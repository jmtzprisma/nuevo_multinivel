<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="theme-color" content="#00695C" />
    <link rel="icon" type="image/png" href="<?=base_url('favicon.png');?>" />
    <title><?=$page_name;?> | <?=$this->settings->company_name;?></title>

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
    </script>
    <script type="text/javascript" src="<?=base_url('assets/js/plugins/loaders/blockui.min.js');?>"></script>
    <!-- /core JS files -->

    <!-- Theme JS files -->
    <script type="text/javascript" src="<?=base_url('assets/js/plugins/forms/wizards/steps.min.js');?>"></script>
    <script type="text/javascript" src="<?=base_url('assets/js/plugins/forms/selects/select2.min.js');?>"></script>
    <script type="text/javascript" src="<?=base_url('assets/js/plugins/forms/styling/uniform.min.js');?>"></script>
    <script type="text/javascript" src="<?=base_url('assets/js/plugins/notifications/toastr.js');?>"></script>
    <script type="text/javascript" src="<?=base_url('assets/js/plugins/notifications/sweet_alert.min.js');?>"></script>
    <script type="text/javascript" src="<?=base_url('assets/js/plugins/forms/validation/validate.min.js');?>"></script>
    <script type="text/javascript" src="<?=base_url('assets/js/plugins/extensions/cookie.js');?>"></script>
    <script type="text/javascript" src="<?=base_url('assets/js/core/libraries/jasny_bootstrap.min.js');?>"></script>

    <script type="text/javascript" src="<?=base_url('assets/js/core/app.js');?>"></script>
    <script type="text/javascript" src="<?=base_url('assets/js/core/medeiros.js');?>"></script>
    <script type="text/javascript" src="<?=base_url('assets/js/pages/auth.js?v1');?>"></script>

    <script type="text/javascript" src="<?=base_url('assets/js/plugins/ui/ripple.min.js');?>"></script>
    <!-- /theme JS files -->
    <style>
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

<body data-sa-theme="2">
<div class="login">
    <?=$yield;?>
</div>

<div class="page-container"></div>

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
<!-- /page container -->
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
</body>
</html>