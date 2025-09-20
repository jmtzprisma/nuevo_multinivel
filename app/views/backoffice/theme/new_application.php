<?php
$act_uri = $this->uri->segment(2, 0);
$lastsec = $this->uri->total_segments();
$act_uri_submenu = $this->uri->segment($lastsec);
$act_uri_submenu = $this->uri->segment(3, 0);
if (!$act_uri)  $act_uri = 'home';
while (is_numeric($act_uri_submenu)) :
    --$lastsec;
    $act_uri_submenu = $this->uri->segment($lastsec);
endwhile;

$user = User::find_by_id($this->user->id);
//$user->last_activity = date("Y-m-d H:i:s");
$user->save();

$last_activity = $user;
//$last_activity->last_activity = date("Y-m-d H:i:s");
$last_activity->save();
?>

<!DOCTYPE html>
<html lang="en">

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
	<link rel="shortcut icon" type="image/png" href="<?= base_url('assets/img/ic_launcher.webp')?>">
	<link href="https://fonts.googleapis.com/css2?family=Material+Icons" rel="stylesheet">
    <!-- Chartist -->
    <link href="<?= base_url('assets_newtheme/vendor/chartist/css/chartist.min.css')?>" rel="stylesheet">
	<link href="<?= base_url('assets_newtheme/vendor/bootstrap-select/dist/css/bootstrap-select.min.css')?>" rel="stylesheet">
	<link href="<?= base_url('assets_newtheme/vendor/bootstrap-select/dist/css/bootstrap-select.min.css')?>" rel="stylesheet">
    <!-- Datatable -->
    <link href="<?= base_url('assets_newtheme/vendor/datatables/css/jquery.dataTables.min.css') ?>" rel="stylesheet">
	<link href="<?= base_url('assets_newtheme/vendor/bootstrap-select/dist/css/bootstrap-select.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets_newtheme/css/style.css?v12')?>" rel="stylesheet">
    <link href="<?= base_url('assets_newtheme/vendor/toastr/css/toastr.min.css') ?>" rel="stylesheet">

    <style>
        /* Background from: https://wallpaperaccess.com/crypto */
        #particles-js {
            position: fixed;
            z-index: -100;
            top:0;
            left:0;
            width: 100%;
            height: 100%;
            /*background-color: #b61924;*/
            background-image: url("<?= base_url('assets/img/bg/background_login.png') ?>");
            opacity: 60%;
            background-repeat: repeat;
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

<body>
    <div id="particles-js"></div>

    <!--*******************
        Preloader start
    ********************-->
	<div id="preloader">
		<div>
            <center>
			<!-- <img src="<?= base_url('assets_newtheme/images/pre_.gif')?>" alt=""> <br> -->
			<!-- <img src="<?= base_url('assets_newtheme/images/progress.png')?>" alt="" width="250">  -->
            <h3 style="color: #3366FF">PROGRESSES GLOBAL</h3>
            </center>
		</div>
    </div>
    <!--*******************
        Preloader end
    ********************-->


    <!--**********************************
        Scripts
    ***********************************-->
    <!-- Required vendors -->
    <script src="<?= base_url('assets_newtheme/vendor/global/global.min.js')?>"></script>
    <script src="<?= base_url('assets_newtheme/vendor/chart.js/Chart.bundle.min.js')?>"></script>
	<!-- Apex Chart -->
	<script src="<?= base_url('assets_newtheme/vendor/apexchart/apexchart.js')?>"></script>
	
	<!-- Chartist -->
    <script src="<?= base_url('assets_newtheme/vendor/chartist/js/chartist.min.js')?>"></script>
    <script src="<?= base_url('assets_newtheme/vendor/chartist-plugin-tooltips/js/chartist-plugin-tooltip.min.js')?>"></script>
    
	<!-- Flot -->
    <script src="<?= base_url('assets_newtheme/vendor/flot/jquery.flot.js')?>"></script>
    <script src="<?= base_url('assets_newtheme/vendor/flot/jquery.flot.pie.js')?>"></script>
    <script src="<?= base_url('assets_newtheme/vendor/flot/jquery.flot.resize.js')?>"></script>
    <script src="<?= base_url('assets_newtheme/vendor/flot-spline/jquery.flot.spline.min.js')?>"></script>
	
	<!-- Chart sparkline plugin files -->
    <script src="<?= base_url('assets_newtheme/vendor/jquery-sparkline/jquery.sparkline.min.js')?>"></script>
	<script src="<?= base_url('assets_newtheme/js/plugins-init/sparkline-init.js')?>"></script>
	
	<!-- Chart piety plugin files -->
     <script src="<?= base_url('assets_newtheme/vendor/peity/jquery.peity.min.js')?>"></script>
	<script src="<?= base_url('assets_newtheme/js/plugins-init/piety-init.js')?>"></script>
	
    <!-- Toastr -->
    <script src="<?= base_url('assets_newtheme/vendor/toastr/js/toastr.min.js') ?>"></script>

    <!-- All init script -->
    <script src="<?= base_url('assets_newtheme/js/plugins-init/toastr-init.js') ?>"></script>

    <!-- Init file -->
    <script src="<?= base_url('assets_newtheme/js/plugins-init/widgets-script-init.js')?>"></script>

	<script src="<?= base_url('assets_newtheme/vendor/bootstrap-select/dist/js/bootstrap-select.min.js')?>"></script>
	
    <script src="<?= base_url('assets_newtheme/js/custom.js?v2')?>"></script>
	<script src="<?= base_url('assets_newtheme/js/deznav-init.js')?>"></script>
	
    <!-- Datatable -->
    <script src="<?= base_url('assets_newtheme/vendor/datatables/js/jquery.dataTables.min.js') ?>"></script>
    <script src="<?= base_url('assets_newtheme/js/plugins-init/datatables.init.js') ?>"></script>
    <script type="text/javascript" src="<?=base_url('assets/js/particles.min.js');?>"></script>

    <script type="text/javascript" src="<?= base_url('assets/js/plugins/priceformat/jquery.price_format.js'); ?>"></script>
    <!--**********************************
        Main wrapper start
    ***********************************-->
    <div id="main-wrapper">

        <!--**********************************
            Nav header start
        ***********************************-->
          <div class="nav-header">
            <a href="<?=site_url('backoffice/resume');?>" class="brand-logo">
                <img src="<?= base_url('assets_newtheme/images/logo_.webp')?>" alt="" style="width: 95%;">
				<!-- <svg class="logo-abbr" width="32" height="30" viewBox="0 0 32 30" fill="none" xmlns="http://www.w3.org/2000/svg">
					<path d="M31.3287 2.96046L26.3411 0.0805375C26.1549 -0.0268458 25.9256 -0.0268458 25.7394 0.0805375C19.754 3.53731 12.3785 3.53785 6.39259 0.0816161L6.39043 0.0805375C6.20426 -0.0268458 5.97493 -0.0268458 5.78876 0.0805375L0.801104 2.95992C0.614937 3.0673 0.5 3.26588 0.5 3.48119V9.24049C0.5 9.4558 0.614937 9.65438 0.801104 9.76176C6.78759 13.2169 10.4753 19.6038 10.4753 26.5162V26.5184C10.4753 26.7332 10.5903 26.9323 10.7764 27.0397L15.7641 29.9196C15.8574 29.9736 15.961 30 16.0652 30C16.1693 30 16.2729 29.973 16.3663 29.9196L21.3539 27.0397C21.5401 26.9323 21.655 26.7337 21.655 26.5184C21.6545 19.6059 25.3422 13.2185 31.3287 9.7623L31.3298 9.76176C31.516 9.65438 31.6309 9.4558 31.6309 9.24049V3.48173C31.6293 3.26642 31.5149 3.06784 31.3287 2.96046ZM30.4259 8.89352L15.7635 17.359C15.5774 17.4664 15.4624 17.665 15.4624 17.8803V22.4168C14.9876 22.651 14.6692 23.1534 14.7043 23.7259C14.7458 24.3993 15.2854 24.9471 15.9589 24.9978C16.7591 25.0582 17.4272 24.4263 17.4272 23.639C17.4272 23.1026 17.1169 22.6386 16.6663 22.4163C16.6663 19.824 18.0493 17.4286 20.2941 16.1324L20.4496 16.0429L20.4501 26.1714L16.0641 28.7038L11.6781 26.1714V9.24103C11.6781 9.02627 11.5632 8.82715 11.377 8.71976L7.44754 6.45123C7.4497 6.42155 7.45078 6.39187 7.45078 6.36165C7.45078 5.59162 6.81187 4.97052 6.03537 5.0002C5.32901 5.02718 4.75378 5.60241 4.7268 6.30877C4.69712 7.08527 5.31822 7.72471 6.08825 7.72471C6.36885 7.72471 6.62948 7.63999 6.84587 7.49484C9.09066 8.79099 10.4737 11.1863 10.4737 13.7786V13.9573L1.70172 8.89406V3.82978L6.08771 1.29737L20.7501 9.76284C20.9363 9.87022 21.1656 9.87022 21.3518 9.76284L25.2807 7.4943C25.4993 7.64108 25.7631 7.72579 26.0464 7.72417C26.7895 7.71986 27.3998 7.10686 27.4009 6.36381C27.4019 5.60997 26.7916 4.99912 26.0383 4.99912C25.2856 4.99912 24.6758 5.60943 24.6758 6.36165C24.6758 6.39187 24.6769 6.42155 24.6791 6.45123C22.4337 7.74738 19.6676 7.74738 17.4223 6.45123L17.268 6.36219L26.0383 1.29737L30.4243 3.82978V8.89352H30.4259Z" fill="white"/>
				</svg> -->
                <!-- <svg class="brand-title" version="1.0" xmlns="http://www.w3.org/2000/svg" width="111" height="24" viewBox="0 0 700.000000 150.000000"  preserveAspectRatio="xMidYMid meet">
                    <g transform="translate(0.000000,244.000000) scale(0.100000,-0.100000)"
                    fill="#000000" stroke="none">
                    <path d="M2374 1740 c-104 -15 -186 -75 -225 -167 -26 -62 -41 -167 -34 -238
                    21 -203 105 -293 280 -303 96 -5 147 7 212 51 94 65 143 219 123 385 -26 203
                    -153 300 -356 272z m150 -100 c77 -37 107 -106 108 -246 1 -112 -19 -178 -69
                    -228 -75 -75 -206 -75 -285 1 -88 84 -83 362 8 445 58 52 164 65 238 28z"/>
                    <path d="M3129 1739 c-112 -12 -208 -82 -258 -188 -23 -50 -26 -68 -26 -171 0
                    -133 15 -178 84 -253 79 -85 223 -118 361 -83 115 30 111 21 108 209 l-3 162
                    -130 0 -130 0 0 -35 0 -35 88 -3 87 -3 0 -99 0 -99 -56 -17 c-93 -27 -183 -5
                    -244 60 -66 69 -88 200 -54 315 43 145 208 204 362 131 35 -17 68 -30 73 -30
                    6 0 9 19 7 42 -3 39 -7 44 -48 65 -54 27 -144 41 -221 32z"/>
                    <path d="M4825 1740 c-57 -10 -86 -24 -117 -56 -52 -56 -63 -136 -28 -204 24
                    -48 61 -76 166 -128 95 -48 124 -79 124 -132 0 -104 -130 -141 -262 -75 -55
                    28 -68 24 -68 -22 0 -87 226 -125 337 -57 107 67 125 217 36 300 -15 14 -68
                    46 -117 71 -113 57 -136 79 -136 133 0 82 75 116 177 80 101 -36 93 -37 93 9
                    0 40 -2 43 -42 60 -52 22 -109 29 -163 21z"/>
                    <path d="M5323 1739 c-103 -19 -155 -77 -156 -173 -1 -92 42 -145 168 -206
                    117 -56 151 -96 139 -159 -17 -84 -121 -114 -235 -67 -35 15 -68 28 -74 29
                    -18 4 -18 -64 1 -84 22 -25 104 -49 166 -49 148 0 239 77 240 204 1 93 -31
                    131 -168 199 -128 64 -164 113 -133 180 24 54 120 67 197 28 23 -11 46 -21 51
                    -21 16 0 24 46 12 68 -20 38 -132 65 -208 51z"/>
                    <path d="M6357 1739 c-100 -16 -157 -81 -157 -179 0 -92 33 -130 178 -205 78
                    -41 101 -58 117 -87 18 -34 19 -40 5 -79 -29 -83 -137 -103 -251 -46 -30 14
                    -57 23 -62 18 -5 -5 -7 -24 -5 -42 4 -48 65 -81 163 -87 115 -7 202 33 243
                    113 23 45 25 111 4 156 -26 58 -50 79 -159 134 -104 53 -132 78 -139 126 -12
                    71 64 118 155 98 25 -6 56 -17 69 -25 13 -9 30 -13 38 -10 20 8 18 60 -3 78
                    -36 32 -126 48 -196 37z"/>
                    <path d="M1018 1730 c-17 -10 -18 -38 -18 -350 l0 -340 45 0 45 0 0 99 c0 54
                    3 112 6 128 6 30 7 30 82 36 97 6 154 29 196 78 95 111 64 275 -61 331 -52 23
                    -267 36 -295 18z m250 -94 c40 -21 66 -78 59 -129 -11 -81 -72 -127 -169 -127
                    l-58 0 0 141 0 142 69 -6 c38 -3 83 -13 99 -21z"/>
                    <path d="M1588 1730 c-17 -10 -18 -38 -18 -350 l0 -340 45 0 45 0 0 155 0 155
                    40 0 c48 0 98 -19 123 -47 9 -11 39 -73 65 -139 l48 -119 47 -3 c38 -2 47 0
                    47 13 0 9 -21 68 -47 133 -32 78 -60 129 -84 154 l-35 37 27 11 c59 25 99 89
                    99 161 0 77 -39 133 -115 165 -49 20 -261 31 -287 14z m219 -81 c53 -14 83
                    -53 83 -111 0 -78 -82 -125 -192 -110 l-38 5 0 113 0 114 51 0 c27 0 71 -5 96
                    -11z"/>
                    <path d="M3598 1734 c-10 -3 -20 -15 -23 -27 -3 -12 -4 -166 -3 -342 l3 -320
                    45 0 45 0 3 153 3 152 40 0 c93 0 126 -36 194 -212 l38 -98 49 0 c26 0 48 4
                    48 10 0 5 -21 62 -46 125 -46 116 -94 195 -117 195 -6 0 7 11 30 25 128 77
                    117 265 -19 320 -43 17 -252 31 -290 19z m213 -84 c69 -19 103 -87 75 -153
                    -22 -54 -77 -75 -183 -69 l-33 2 0 115 0 115 53 0 c28 0 68 -5 88 -10z"/>
                    <path d="M4187 1728 c-16 -12 -17 -40 -15 -348 l3 -335 187 -3 188 -2 6 25
                    c12 49 -5 55 -157 55 l-139 0 0 120 0 119 123 3 122 3 3 38 3 37 -125 0 -126
                    0 0 104 c0 85 3 105 16 110 9 3 74 6 145 6 l130 0 -3 38 -3 37 -170 3 c-126 2
                    -175 -1 -188 -10z"/>
                    <path d="M5729 1733 c-10 -2 -20 -14 -23 -26 -10 -40 -7 -627 4 -648 10 -18
                    23 -19 196 -19 l185 0 -3 38 -3 37 -142 3 -143 3 0 119 0 119 123 3 122 3 0
                    35 0 35 -122 3 -123 3 0 104 c0 124 -14 114 165 118 117 2 120 3 123 25 7 48
                    -8 52 -182 51 -88 -1 -168 -3 -177 -6z"/>
                    </g>
                </svg> -->
            </a>
            <div class="nav-control">
                <div class="hamburger">
                    <span class="line">
						<svg width="21" height="20" viewBox="0 0 21 20" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M10.7468 5.58925C11.0722 5.26381 11.0722 4.73617 10.7468 4.41073C10.4213 4.0853 9.89369 4.0853 9.56826 4.41073L4.56826 9.41073C4.25277 9.72622 4.24174 10.2342 4.54322 10.5631L9.12655 15.5631C9.43754 15.9024 9.96468 15.9253 10.3039 15.6143C10.6432 15.3033 10.6661 14.7762 10.3551 14.4369L6.31096 10.0251L10.7468 5.58925Z" fill="#452B90"/>
							<path opacity="0.3" d="M16.5801 5.58924C16.9056 5.26381 16.9056 4.73617 16.5801 4.41073C16.2547 4.0853 15.727 4.0853 15.4016 4.41073L10.4016 9.41073C10.0861 9.72622 10.0751 10.2342 10.3766 10.5631L14.9599 15.5631C15.2709 15.9024 15.798 15.9253 16.1373 15.6143C16.4766 15.3033 16.4995 14.7762 16.1885 14.4369L12.1443 10.0251L16.5801 5.58924Z" fill="#452B90"/>
						</svg>
					</span>
                </div>
            </div>
        </div>
        <!--**********************************
            Nav header end
        ***********************************-->
		
        <!--**********************************
            Header start
        ***********************************-->
        <div class="header">
            <div class="header-content">
                <?php $this->load->view('backoffice/theme/_partials/header'); ?>
			</div>
		</div>
        <!--**********************************
            Header end ti-comment-alt
        ***********************************-->

        <!--**********************************
            Sidebar start
        ***********************************-->
        <div class="deznav">
            <div class="deznav-scroll">
                <?php $this->load->view('backoffice/theme/_partials/sidebar'); ?>
			</div>
        </div>
        <!--**********************************
            Sidebar end
        ***********************************-->

        <!--**********************************
            Content body start
        ***********************************-->
        <div class="content-body">
            <div class="container-fluid">
                <!-- row -->
                <?= $yield; ?>
            </div>
        </div>
        <!--**********************************
            Content body end
        ***********************************-->

        <!--**********************************
            Footer start
        ***********************************-->
        <div class="footer out-footer">
            <div class="copyright">
                <?php $this->load->view('backoffice/theme/_partials/footer'); ?>
            </div>
        </div>
        <!--**********************************
            Footer end
        ***********************************-->
    </div>
    <!--**********************************
        Main wrapper end
    ***********************************-->

	<script>
        
        <?php
            $message = $message ? $message : $this->session->flashdata('message');
            if ($message) :
                $title  = $message['title'] ? $message['title'] : FALSE;
                $text   = $message['text']  ? $message['text']  : "<?=$this->lang->line('application_module_desconhecido');?>";
                $type   = $message['type']  ? $message['type']  : "<?=$this->lang->line('application_module_errorxd');?>";
                echo 'toastr["' . $type . '"]("' . $text . '", ' . (!$title ? 'false' : '"' . $title . '"') . ')';
            endif;
        ?>
            
		jQuery(document).ready(function(){
			setTimeout(function(){
				dzSettingsOptions.version = 'dark';
				new dzSettings(dzSettingsOptions);
			},1000)
		});

        
        function copyTxt(id)
        {
            navigator.clipboard.writeText($("#" + id).val());
            console.log($("#" + id).val());
        }

        <?php if ($act_uri != 'resume'):?>
        var table = $('.table').DataTable({
            createdRow: function ( row, data, index ) {
            $(row).addClass('selected')
            } ,
            language: {
                "decimal":        "",
                "emptyTable":     "No hay información disponible",
                "info":           "Mostrar _START_ a _END_ de _TOTAL_ registros",
                "infoEmpty":      "Mostrar 0 a 0 de 0 registros",
                "infoFiltered":   "(filtrado de _MAX_ total de registros)",
                "infoPostFix":    "",
                "thousands":      ",",
                "lengthMenu":     "Mostrar _MENU_ registros",
                "loadingRecords": "Cargando...",
                "processing":     "",
                "search":         "Buscar:",
                "zeroRecords":    "No se encontraron registros",
                "paginate": {
                    "first":      "Primero",
                    "last":       "Último",
                    "next": '<i class="fa-solid fa-angle-right"></i>',
                    "previous": '<i class="fa-solid fa-angle-left"></i>' 
                },
                "aria": {
                    "sortAscending":  ": activate to sort column ascending",
                    "sortDescending": ": activate to sort column descending"
                }
            }
        });
        <?php endif; ?>
	</script>
	
    <!-- particles.js -->
    <script type="text/javascript">
        $(document).ready(function() {
            /* particlesJS.load(@dom-id, @path-json, @callback (optional)); */
            particlesJS.load('particles-js', '<?=base_url("assets/particles.json")?>', function() {
                console.log('callback - particles.js config loaded');
            });
        });

        
        $('.money-mask').priceFormat({
                prefix: '',
                <?php
                switch ($this->settings->money_format) {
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

    </script>


   
</body>
</html>