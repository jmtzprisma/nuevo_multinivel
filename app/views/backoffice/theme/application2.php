<?php 
$act_uri = $this->uri->segment(2, 0);
$lastsec = $this->uri->total_segments();
$act_uri_submenu = $this->uri->segment($lastsec);
$act_uri_submenu = $this->uri->segment(3, 0);
if (!$act_uri)	$act_uri = 'home';
while (is_numeric($act_uri_submenu)):
--$lastsec; 
$act_uri_submenu = $this->uri->segment($lastsec);
endwhile;

$last_activity = User::find_by_id($this->user->id);
$last_activity->last_activity = date("Y-m-d H:i:s");
$last_activity->save();
?>
<!DOCTYPE html>
<html lang="en">
<head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<link rel="icon" type="image/png" href="<?=base_url('favicon.png');?>" />
<title>Escritório Virtual | <?=$this->settings->company_name;?></title>
<link href="<?=base_url('assets/vendors/bower_components/material-design-iconic-font/dist/css/material-design-iconic-font.min.css');?>" rel="stylesheet" type="text/css" />
<link href="<?=base_url('assets/vendors/bower_components/animate.css/animate.min.css');?>" rel="stylesheet" type="text/css" />
<link href="<?=base_url('assets/<link rel="stylesheet" href="vendors/bower_components/jquery.scrollbar/jquery.scrollbar.css">');?>" rel="stylesheet" type="text/css" />
<link href="<?=base_url('assets/vendors/bower_components/fullcalendar/dist/fullcalendar.min.css');?>" rel="stylesheet" type="text/css" />
<link href="<?=base_url('assets/css/binario.css');?>" rel="stylesheet" type="text/css" />
<link href="<?=base_url('assets/css/app.min.css');?>" rel="stylesheet" type="text/css" />
var base_url = '<?=base_url();?>';
</script>
</head>
<body class="navbar-top">
<!-- Main navbar -->
<div class="navbar navbar-default navbar-fixed-top header-highlight">
<div class="navbar-header">
<a class="navbar-brand" href="<?=site_url('backoffice/home');?>">
<!--<img src="</?=base_url('assets/images/logo_header.png');?>" />-->
<strong style="font-size:26px; margin-top:0px; color:white; float:left; margin-top:7px;">SUA <strong style="color:#3cbea7;">LOGO</strong> AQUI</strong>
</a>
<ul class="nav navbar-nav pull-right visible-xs-block">
<li><a data-toggle="collapse" data-target="#navbar-mobile"><i class="icon-user"></i></a></li>
<li><a class="sidebar-mobile-main-toggle"><i class="icon-paragraph-justify3"></i></a></li>
</ul>
</div>
<div class="navbar-collapse collapse" style="border-color: transparent;" id="navbar-mobile">
<ul class="nav navbar-nav">
<li><a class="sidebar-control sidebar-main-toggle hidden-xs"><i class="icon-paragraph-justify3"></i></a></li>
</ul>
<ul class="nav navbar-nav navbar-right">
<li class="dropdown dropdown-user">
	<a class="dropdown-toggle" data-toggle="dropdown">
<select onchange="javascript:window.location.href='<?php echo base_url(); ?>LanguageSwitcher/switchLang/'+this.value;">
    <option value="en" <?php if($this->session->userdata('site_lang') == 'en') echo 'selected="selected"'; ?>>English</option>
    <option value="es" <?php if($this->session->userdata('site_lang') == 'es') echo 'selected="selected"'; ?>>Es</option>
    <option value="br" <?php if($this->session->userdata('site_lang') == 'br') echo 'selected="selected"'; ?>>br</option>   
</select>

</a>
<a class="dropdown-toggle" data-toggle="dropdown">
<img src="<?=base_url('assets/images/user_' . $this->user->gender . '.png');?>" id="my_avatar" /></span>
<span><?=($this->user->firstname . ' ' . $this->user->lastname);?></span>
<i class="caret"></i>
</a>
<ul class="dropdown-menu dropdown-menu-right">
<li><a href="<?=site_url('backoffice/settings/profile');?>"><i class="icon-profile"></i> <?=$this->lang->line('application_module_principal');?></a></li>
<?php /*<li><a href="<?=site_url('backoffice/settings/avatar');?>"><i class="icon-user"></i> Avatar</a></li>*/ ?>
<li><a href="<?=site_url('backoffice/settings/link');?>"><i class="icon-link2"></i><?=$this->lang->line('application_module_Link');?> </a></li>
<li><a href="<?=site_url('backoffice/settings/address');?>"><i class="icon-location4"></i><?=$this->lang->line('application_module_Endereo');?></a></li>
<li><a href="<?=site_url('backoffice/settings/bank');?>"><i class="icon-library2"></i><?=$this->lang->line('application_module_Conta');?> </a></li>
<li><a href="<?=site_url('backoffice/settings/bitcoin');?>"><i class="icon-coins"></i> <?=$this->lang->line('application_module_bitcoin');?></a></li>
<li><a href="<?=site_url('backoffice/settings/password');?>"><i class="icon-lock"></i> <?=$this->lang->line('application_module_senha');?></a></li>
<li class="divider"></li>
<li><a href="<?=site_url('backoffice/logout');?>"><i class="icon-switch2"></i><?=$this->lang->line('application_module_Logout');?> </a></li>
</ul>








</li>
</ul>
</div>
</div>
<!-- /main navbar -->
<!-- Page container -->
<div class="page-container">
<!-- Page content -->
<div class="page-content">
<!-- Main sidebar -->
<div class="sidebar sidebar-main sidebar-fixed">
<div class="sidebar-content">
<!-- User menu -->
<div class="sidebar-user">
<div class="category-content">
<div class="media">
<?php /*
<a href="<?=site_url('backoffice/settings/avatar');?>" class="media-left"><img src="<?=base_url('assets/images/user_' . $this->user->gender . '.png');?>" class="img-circle img-sm" alt="" id="my_avatar2"></a>
*/ ?>
<a href="#" class="media-left"><img src="<?=base_url('assets/images/user_' . $this->user->gender . '.png');?>" class="img-circle img-sm" alt="" id="my_avatar2"></a>
<div class="media-body">
<span class="media-heading text-semibold"><?=($this->user->firstname . ' ' . $this->user->lastname);?>
<br/> ID: #<?=($this->user->id);?></span>
</div>
<div class="media-right media-middle">
<ul class="icons-list">
<li>
<a href="<?=site_url('backoffice/settings');?>"><i class="icon-cog3"></i></a>
</li>
</ul>
</div>
</div>
</div>
</div>
<!-- /user menu -->
<!-- Main navigation -->
<div class="sidebar-category sidebar-category-visible">
<div class="category-content no-padding">
<ul class="navigation navigation-main navigation-accordion">
<!-- Main -->
<li class="navigation-header"><span><?=$this->lang->line('application_module_principal');?></span> <i class="icon-menu" title="Menu principal"></i></li>
<li class="<?php if ($act_uri == 'home') { echo "active"; } ?>">
<a href="<?=site_url('backoffice/home');?>">
<i class="icon-home4"></i>
<span><?=$this->lang->line('application_module_home');?></span>
</a>
</li>

<li class="<?php if ($act_uri == 'Resumen') { echo "active"; } ?>">
<a href="<?=site_url('backoffice/home');?>">
<i class="icon-home4"></i>
<span><?=$this->lang->line('Resumen');?></span>
</a>
</li>
<li class="<?php if ($act_uri == 'deposit') { echo "active"; } ?>">
<a href="<?=site_url('backoffice/home');?>">
<i class="icon-home4"></i>
<span><?=$this->lang->line('Depositar fondos');?></span>
</a>
</li>
<li class="<?php if ($act_uri == 'notification') { echo "active"; } ?>">
<a href="<?=site_url('backoffice/home');?>">
<i class="icon-home4"></i>
<span><?=$this->lang->line('Notificar depositó');?></span>
</a>
</li>
<li class="<?php if ($act_uri == 'inversion') { echo "active"; } ?>">
<a href="<?=site_url('backoffice/home');?>">
<i class="icon-home4"></i>
<span><?=$this->lang->line('Mis planes de inversión');?></span>
</a>
</li>
<li class="<?php if ($act_uri == 'daiylyPay') { echo "active"; } ?>">
<a href="<?=site_url('backoffice/home');?>">
<i class="icon-home4"></i>
<span><?=$this->lang->line('Pago diario');?></span>
</a>
</li>
<li class="<?php if ($act_uri == 'abone') { echo "active"; } ?>">
<a href="<?=site_url('backoffice/home');?>">
<i class="icon-home4"></i>
<span><?=$this->lang->line('Mis bonos');?></span>
</a>
</li>
<li class="<?php if ($act_uri == 'wallet') { echo "active"; } ?>">
<a href="<?=site_url('backoffice/home');?>">
<i class="icon-home4"></i>
<span><?=$this->lang->line('Monedero de retiro');?></span>
</a>
</li>
<li class="<?php if ($act_uri == 'history') { echo "active"; } ?>">
<a href="<?=site_url('backoffice/home');?>">
<i class="icon-home4"></i>
<span><?=$this->lang->line('Historial de retiro');?></span>
</a>
</li>
<li class="<?php if ($act_uri == 'active') { echo "active"; } ?>">
<a href="<?=site_url('backoffice/home');?>">
<i class="icon-home4"></i>
<span><?=$this->lang->line('Referidos Activos');?></span>
</a>
</li>
<li class="<?php if ($act_uri == 'inactives') { echo "active"; } ?>">
<a href="<?=site_url('backoffice/home');?>">
<i class="icon-home4"></i>
<span><?=$this->lang->line('Referidos No Activos');?></span>
</a>
</li>
<li class="<?php if ($act_uri == 'walletConfiguration') { echo "active"; } ?>">
<a href="<?=site_url('backoffice/home');?>">
<i class="icon-home4"></i>
<span><?=$this->lang->line('Configurar Wallet');?></span>
</a>
</li>
<li >
<a href="<?=site_url('backoffice/home');?>">
<i class="icon-home4"></i>
<span><?=$this->lang->line('Salir');?></span>
</a>
</li>


<li class="<?php if ($act_uri == 'announcements') { echo "active"; } ?>">
<a href="<?=site_url('backoffice/announcements');?>">
<i class="icon-info3"></i>
<span><?=$this->lang->line('application_module_home_comunicado');?> <span class="pull-right-container">
<small class="label bg-blue pull-right" data-toggle="tooltip" title="Comunicados"><?=$this->contcomu?></small>
</span></span>
</a>
</li>
<li class="<?php if ($act_uri == 'recharge') { echo "active"; } ?>">
<?php /*<a href="<?=site_url('backoffice/recharge');?>">*/ ?>
<a href="javascript:void(0);" data-toggle="modal" data-target="#modal-investment">
<i class="icon-coins"></i>
<span><?=$this->lang->line('application_module_Investimento');?></span>
</a>
</li>
<li class="<?php if ($act_uri == 'invoices') { echo "active"; } ?>">
<a href="<?=site_url('backoffice/invoices');?>">
<i class="icon-file-text"></i>
<span><?=$this->lang->line('application_module_Faturas');?></span>
</a>
</li>
<li class="<?php if ($act_uri == 'tree') { echo "active"; } ?>">
<a href="#">
<i class="icon-tree7"></i>
<span><?=$this->lang->line('application_module_rede');?></span>
</a>
<ul>
<li class="<?php if ($act_uri == 'tree' && $act_uri_submenu == 'my_indicated') { echo "active"; } ?>">
<a href="<?=site_url('backoffice/tree/my_indicated');?>"><?=$this->lang->line('application_module_indicados');?></a>
</li>
<li class="<?php if ($act_uri == 'tree' && $act_uri_submenu == 'linear') { echo "active"; } ?>">
<a href="<?=site_url('backoffice/tree/linear');?>"><?=$this->lang->line('application_module_linear');?></a>
</li>
<li class="<?php if ($act_uri == 'tree' && $act_uri_submenu == 'binary') { echo "active"; } ?>">
<a href="<?=site_url('backoffice/tree/binary');?>"><?=$this->lang->line('application_module_binaria');?></a>
</li>
</ul>
</li>
<li class="<?php if ($act_uri == 'ewallet') { echo "active"; } ?>">
<a href="#">
<i class="icon-library2"></i>
<span><?=$this->lang->line('application_module_financeiro');?></span>
</a>
<ul>
<li class="<?php if ($act_uri == 'ewallet' && $act_uri_submenu == 'extract') { echo "active"; } ?>">
<a href="<?=site_url('backoffice/ewallet/extract');?>"><?=$this->lang->line('application_module_extrato');?></a>
</li>
<li class="<?php if ($act_uri == 'ewallet' && ($act_uri_submenu == 'withdrawal' OR $act_uri_submenu == 'view')) { echo "active"; } ?>">
<a href="<?=site_url('backoffice/ewallet/withdrawal');?>"><?=$this->lang->line('application_module_saques');?></a>
</li>
<?php if($this->settings->lock_transfer != 'Y'): ?>
<li class="<?php if ($act_uri == 'ewallet' && $act_uri_submenu == 'transfer') { echo "active"; } ?>">
<a href="<?=site_url('backoffice/ewallet/transfer');?>"><?=$this->lang->line('application_module_saldo');?></a>
</li>
<?php endif; ?>
<?php if($this->settings->lock_payout != 'Y'): ?>
<li class="<?php if ($act_uri == 'ewallet' && $act_uri_submenu == 'payout') { echo "active"; } ?>">
<a href="<?=site_url('backoffice/ewallet/payout');?>"><?=$this->lang->line('application_module_pagar');?></a>
</li>
<?php endif; ?>
</ul>
</li>
<li class="<?php if ($act_uri == 'lotterys') { echo "active"; } ?>">
<a href="<?=site_url('backoffice/lotterys');?>">
<i class="icon-ticket" style="color: gold;"></i>
<span><font color="gold"><b><?=$this->lang->line('application_module_loteria');?></b> <span class="label label-warning"><?=$this->lang->line('application_module_novidade');?></span></font></span>
</a>
</li>
<li class="<?php if ($act_uri == 'school') { echo "active"; } ?>">
<a href="<?=site_url('backoffice/school');?>">
<i class="icon-books"></i>
<span><?=$this->lang->line('application_module_audiobooks');?></span>
</a>
</li>
<li class="<?php if ($act_uri == 'statistics') { echo "active"; } ?>">
<a href="<?=site_url('backoffice/statistics');?>">
<i class="icon-graph"></i>
<span><?=$this->lang->line('application_module_Estatisticas');?></span>
</a>
</li>
<li class="<?php if ($act_uri == 'support' && $act_uri_submenu == 'ads') { echo "active"; } ?>">
<a href="<?=site_url('backoffice/support/ads');?>">
<i class="icon-flag3"></i>
<span><?=$this->lang->line('application_module_material');?></span>
</a>
</li>
<li class="<?php if ($act_uri == 'support' && $act_uri_submenu == 'faq') { echo "active"; } ?>">
<a href="<?=site_url('backoffice/support/faq');?>">
<i class="icon-headset"></i>
<span><?=$this->lang->line('application_module_faq');?></span>
</a>
</li>
<!-- /main -->
</ul>
</div>
</div>
<!-- /main navigation -->
</div>
</div>
<!-- /main sidebar -->
<!-- Main content -->
<div class="content-wrapper ">
<!-- Page header -->
<div class="page-header panel noPrint no-border-top no-border-left no-border-right border-bottom-lg border-bottom-teal-400" style="padding-bottom: 0;">
<div class="page-header-content">
<div class="page-title">
<h4><i class="icon-arrow-left52 position-left"></i> <span class="text-semibold"><?=$module_name;?></span><?=($page_name ? ' - ' . $page_name : '');?></h4>
</div>
<?php if ($header_button != FALSE): ?><div class="heading-elements">
<?=$header_button;?>
</div><?php endif; ?>
</div>
<div class="breadcrumb-line breadcrumb-line-wide no-margin no-border-bottom" style="box-shadow: none;">
<?=$this->breadcrumbs->show();?>
</div>
</div>
<!-- /page header -->
<!-- Content area -->
<div class="content">
<?=$yield;?>
</div>
<!-- /content area -->
</div>
<!-- /main content -->

<div class="modal fade" id="modal-investment">
<div class="modal-dialog">
<div class="modal-content">
<div class="modal-header bg-primary">
<button type="button" class="close" data-dismiss="modal">
<span aria-hidden="true">
<i class="icon-x icon-fw"></i>
</span>
</button>
<h4 class="modal-title">
<?=$this->lang->line('application_module_realizar');?>
</h4>
</div>
<form id="f-eWallet-investment" action="<?=site_url('backoffice/recharge');?>" onsubmit="return false;" method="post">
<div class="modal-body">
<div class="form-group">
<label for="value"><?=$this->lang->line('application_module_valor');?></label>
<input type="text" name="value" id="value" class="form-control money-mask" placeholder="<?php echo display_money(mt_rand(100,1000)); ?>" required />
</div>
<div class="form-group">
<p><?=$this->lang->line('application_module_Regras');?></p>
<ul class="clist clist-angle">
<li><?=$this->lang->line('application_module_minimo');?> <b><?=display_money($this->settings->min_recharge)?></b>.</li>
<li><?=$this->lang->line('application_module_maximo');?></li>
</ul>
</div>
</div>
<div class="modal-footer">
<input type="submit" class="btn btn-success" value="Investir" />
</div>
</form>
</div>
</div>
</div>


</div>
<!-- /page content -->
</div>
<!-- /page container -->

<!-- Core JS files -->
<script type="text/javascript" src="<?=base_url('assets/js/plugins/loaders/pace.min.js');?>"></script>
<script type="text/javascript" src="<?=base_url('assets/js/plugins/loaders/blockui.min.js');?>"></script>
<script type="text/javascript" src="<?=base_url('assets/js/plugins/notifications/sweet_alert.min.js');?>"></script>
<script type="text/javascript" src="<?=base_url('assets/js/plugins/notifications/toastr.js');?>"></script>
<!-- /core JS files -->
<!-- Theme JS files -->
<script type="text/javascript" src="<?=base_url('assets/js/core/libraries/jquery_ui/interactions.min.js');?>"></script>
<script type="text/javascript" src="<?=base_url('assets/js/core/libraries/jquery_ui/widgets.min.js');?>"></script>
<script type="text/javascript" src="<?=base_url('assets/js/core/libraries/jquery_ui/effects.min.js');?>"></script>
<script type="text/javascript" src="<?=base_url('assets/js/plugins/extensions/mousewheel.min.js');?>"></script>
<script type="text/javascript" src="<?=base_url('assets/js/plugins/ui/nicescroll.min.js');?>"></script>
<script type="text/javascript" src="<?=base_url('assets/js/plugins/notifications/toastr.js');?>"></script>
<script type="text/javascript" src="<?=base_url('assets/js/plugins/tables/datatables/datatables.min.js');?>"></script>
<script type="text/javascript" src="<?=base_url('assets/js/plugins/visualization/d3/d3.min.js');?>"></script>
<script type="text/javascript" src="<?=base_url('assets/js/plugins/visualization/d3/d3_tooltip.js');?>"></script>
<script type="text/javascript" src="<?=base_url('assets/js/plugins/counterup/waypoints.min.js');?>"></script>
<script type="text/javascript" src="<?=base_url('assets/js/plugins/counterup/jquery.counterup.min.js');?>"></script>
<script type="text/javascript" src="<?=base_url('assets/js/plugins/meiomask/jquery.meio.mask.min.js');?>"></script>
<script type="text/javascript" src="<?=base_url('assets/js/plugins/priceformat/jquery.price_format.js');?>"></script>
<script type="text/javascript" src="<?=base_url('assets/js/jqueryrotate.js');?>"></script>

<script type="text/javascript" src="<?=base_url('assets/js/core/app.js');?>"></script>
<script type="text/javascript" src="<?=base_url('assets/js/e-wallet.js');?>"></script>
<script type="text/javascript" src="<?=base_url('assets/js/core/medeiros.js');?>"></script>
<script type="text/javascript" src="<?=base_url('assets/js/core/cep.js');?>"></script>
<script type="text/javascript" src="<?=base_url('assets/js/layout_fixed_custom.js');?>"></script>
<!-- /theme JS files -->
<script>
(function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
(i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
})(window,document,'script','https://www.google-analytics.com/analytics.js','ga');

ga('create', 'UA-39808340-8', 'auto');
ga('send', 'pageview');
</script>
<script type="text/javascript">
window.block_form	= function (form, status) {
if (status)
$('input, textarea, button', form).attr('disabled', true);
else
$('input, textarea, button', form).removeAttr('disabled');
};

$.extend($.fn.dataTable.defaults, {
autoWidth: false,
dom: '<"datatable-header"fl><"datatable-scroll"tr><"datatable-footer"ip>',
info: false,
iDisplayLength: 10,
bLengthChange: false,
language: {
sEmptyTable: "Nenhum registro encontrado",
sInfo: "Exibindo _START_ até _END_ de _TOTAL_ registros",
sInfoEmpty: "Exibindo 0 até 0 de 0 registros",
sInfoFiltered: "(Filtrados de _MAX_ registros)",
sInfoPostFix: "",
sInfoThousands: ".",
sLengthMenu: "_MENU_",
sLoadingRecords: "Carregando...",
sProcessing: '<i class="fa fa-spinner fa-pulse fa-4x fa-fw"></i>',
sZeroRecords: "Nenhum registro encontrado",
sSearch: "",
oPaginate: {
sNext: '<i class=" icon-arrow-right15"></i>',
sPrevious: '<i class=" icon-arrow-left15"></i>',
sFirst: "Primeiro",
sLast: "Último"
},
oAria: {
sSortAscending: ": Ordenar colunas de forma ascendente",
sSortDescending: ": Ordenar colunas de forma descendente"
}
}
});
$.extend($.fn.dataTable.ext.classes, {
sFilterInput:	"form-control",
sLengthSelect:	"form-control"
});
$(document).ready(function() {
$('.counter').counterUp({
delay: 100,
time: 1200
});

$('.date-mask').setMask('99/99/9999');
$('.cpf-mask').setMask('999.999.999-99');
$('.cep-mask').setMask('99999-999');
$('.phone-mask').setMask('(99) 9999-9999');
$('.mobilephone-mask').setMask('(99) 99999-9999');

$('.money-mask').priceFormat({
prefix: '',
<?php
switch ($this->settings->money_format)
{
case 1:
?>
centsSeparator: '.',
thousandsSeparator: ','
<?php
break;
case 2:
?>
centsSeparator: '.',
thousandsSeparator: ','
<?php
break;
case 3:        
?>
centsSeparator: '.',
thousandsSeparator: ''
<?php
break;
case 4:
?>
centsSeparator: ',',
thousandsSeparator: ''
<?php
break;
default:
?>
centsSeparator: '.',
thousandsSeparator: ','
<?php
break;
}
?>
});

<?php
$message = $message ? $message : $this->session->flashdata('message');
if ($message):
$title	= $message['title']	? $message['title']	: FALSE;
$text	= $message['text']	? $message['text']	: "<?=$this->lang->line('application_module_desconhecido');?>";
$type	= $message['type']	? $message['type']	: "<?=$this->lang->line('application_module_errorxd');?>";
echo 'toastr["'.$type.'"]("'.$text.'", '.(!$title ? 'false' : '"'.$title.'"').')';
endif;
?>
});

/*
var angle = 0;
setInterval(function(){
angle+=3;
$("#my_avatar2").rotate(angle);
},50);
*/
</script>
</body>
</html>