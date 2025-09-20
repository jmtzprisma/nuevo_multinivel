<script type="text/javascript" src="https://www.google.com/jsapi"></script>
<!-- <script type="text/javascript" src="<?=base_url('assets/js/charts/google/lines/area.js');?>"></script> -->
<!-- BEGIN PANEL STATS -->
<div class="row">
	<!-- Usuarios activos|inactivos -->
	<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
		<a href="<?=site_url('admin/users');?>">
		<div class="dashboard-stat bg-success-800" style="background-color: #1d615c; border-color: #182237;">
			<div class="visual">
				<i class="icon-users"></i>
			</div>
			<div class="details">
				<div class="row text-right">
					<label style="margin: 0;"><?=$inactive[0]->cant;?></label>
				</div>
				<div class="row text-right">
					<label style="margin: 0;">Usuarios Inactivos</label>
					<!-- <div class="number"></div>
					<div class="desc">Usuarios Inactivos</div> -->
				</div>
			<!-- </div>
			<div class="details"> -->
				<div class="row text-right">
					<label style="margin: 0;"><?=$active[0]->cant;?></label>
				</div>
				<div class="row text-right">
					<label style="margin: 0;">Usuarios Activos</label>
					<!-- <div class="number"><?=$active[0]->cant;?></div>
					<div class="desc">Usuarios Activos</div> -->
				</div>
			</div>
		</div>
		</a>
	</div>
	<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
		<a href="<?=site_url('admin/invoices/inversion_activos');?>">
		<div class="dashboard-stat bg-primary-800" style="background-color: #1d615c; border-color: #182237;">
			<div class="visual">
				<i class="icon-coins"></i>
			</div>
			<div class="details">
				<div class="number"><?=display_money($inversion_activos);?></div>
				<div class="desc">Planes de Inversión Activos</div>
			</div>
			
		</div>
		</a>
	</div>
	<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
		<a href="<?=site_url('admin/invoices/inversion_activos');?>">
		<div class="dashboard-stat bg-danger-800" style="background-color: #1d615c; border-color: #182237;">
			<div class="visual">
				<i class="icon-users"></i>
			</div>
			<div class="details">
				<div class="number"><?=display_money($total_recibir);?></div>
				<div class="desc">Monto Total a Pagar</div>
			</div>
		</div>
		</a>
	</div>
	<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
		<a href="<?=site_url('admin/invoices/monto_pagado');?>">
		<div class="dashboard-stat bg-danger-800" style="background-color: #1d615c; border-color: #182237;">
			<div class="visual">
				<i class="icon-coins"></i>
			</div>
			<div class="details">
				<div class="number"><?=display_money($monto_pagado);?></div>
				<div class="desc">Monto Pagado</div>
			</div>
		
		</div>
		</a>
	</div>
	<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
		<a href="<?=site_url('admin/invoices/monto_pendiente');?>">
		<div class="dashboard-stat bg-purple-800" style="background-color: #bb1515; border-color: #182237;">
			<div class="visual">
				<i class="icon-wallet"></i>
			</div>
			<div class="details">
				<div class="number"><?=display_money($monto_pendiente_pagar);?></div>
				<div class="desc">Monto Pendiente por Pagar</div>
			</div>
		
		</div>
		</a>
	</div>
	<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
		<a href="<?=site_url('admin/invoices/bonos_referidos');?>">
		<div class="dashboard-stat bg-purple-800" style="background-color: #bb1515; border-color: #182237;">
			<div class="visual">
				<i class="icon-wallet"></i>
			</div>
			<div class="details">
				<div class="number"><?=display_money($bonos_referidos);?></div>
				<div class="desc">Bonos de Referidos</div>
			</div>
		
		</div>
		</a>
	</div>
	<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
		<a href="<?= site_url('admin/invoices/manuales');?>">
		<div class="dashboard-stat bg-purple-800" style="background-color: #bb1515; border-color: #182237;">
			<div class="visual">
				<i class="icon-wallet"></i>
			</div>
			<div class="details">
				<div class="number"><?=display_money($depositos_manuales);?></div>
				<div class="desc">Depósitos Manuales</div>
			</div>
		
		</div>
		</a>
	</div>
	
	
	<!-- <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
		<a href="<?//site_url('admin/invoices/bonos_referidos');?>" style="color: white;">
		<div class="dashboard-stat bg-success-800">
			<div class="visual">
				<i class="icon-users"></i>
			</div>
			<div class="details">
				<div class="row text-right">
					<label style="margin: 0;"><?//display_money($bonos_referidos);?></label>
				</div>
				<div class="row text-right">
					<label style="margin: 0;">Bonos de Referidos</label>
				</div>
				<div class="row text-right">
					<label style="margin: 0;"><?//display_money($bonos_referidos_cancelados);?></label>
				</div>
				<div class="row text-right">
					<label style="margin: 0;">Bonos / Planes Cancelados</label>
				</div>
			</div>
		</div>
		</a>
	</div>
	<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
		<a href="<?//site_url('admin/invoices/manuales');?>" style="color: white;">
		<div class="dashboard-stat bg-success-800">
			<div class="visual">
				<i class="icon-users"></i>
			</div>
			<div class="details">
				<div class="row text-right">
					<label style="margin: 0;"><?//display_money($depositos_manuales);?></label>
				</div>
				<div class="row text-right">
					<label style="margin: 0;">Depósitos Manuales</label>
				</div>
				<div class="row text-right">
					<label style="margin: 0;"><?//display_money($depositos_manuales_cancelados);?></label>
				</div>
				<div class="row text-right">
					<label style="margin: 0;">Depósitos / Planes Cancelados</label>
				</div>
			</div>
		</div>
		</a>
	</div> -->


	<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
		<a href="<?=site_url('admin/withdrawals/pendientes');?>">
		<div class="dashboard-stat bg-purple-800" style="background-color: #bb1515; border-color: #182237;">
			<div class="visual">
				<i class="icon-wallet"></i>
			</div>
			<div class="details">
				<div class="number"><?=$retiros_pendientes_count;?></div>
				<div class="desc">Retiros Pendientes</div>
			</div>
		
		</div>
		</a>
	</div>
	<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
		<a href="<?=site_url('admin/withdrawals/procesados');?>">
		<div class="dashboard-stat bg-purple-800" style="background-color: #c98606; border-color: #182237;">
			<div class="visual">
				<i class="icon-wallet"></i>
			</div>
			<div class="details">
				<div class="number"><?=display_money($retiros_procesados);?></div>
				<div class="desc">Retiros Procesados</div>
			</div>
		
		</div>
		</a>
	</div>
	<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
		<a href="<?=site_url('admin/withdrawals/pendientes');?>">
		<div class="dashboard-stat bg-purple-800" style="background-color: #c98606; border-color: #182237;">
			<div class="visual">
				<i class="icon-wallet"></i>
			</div>
			<div class="details">
				<div class="number"><?=display_money($comisiones_retiro);?></div>
				<div class="desc">Comisiones de Retiro</div>
			</div>
		
		</div>
		</a>
	</div>
	<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
		<a href="<?=site_url('admin/invoices/pendientes');?>">
		<div class="dashboard-stat bg-purple-800" style="background-color: #c98606; border-color: #182237;">
			<div class="visual">
				<i class="icon-wallet"></i>
			</div>
			<div class="details">
				<div class="number"><?=$depositos_pendientes;?></div>
				<div class="desc">Depósitos Pendientes</div>
			</div>
		
		</div>
		</a>
	</div>
	<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
		<a href="<?=site_url('admin/invoices/procesados');?>">
		<div class="dashboard-stat bg-purple-800" style="background-color: #c98606; border-color: #182237;">
			<div class="visual">
				<i class="icon-wallet"></i>
			</div>
			<div class="details">
				<div class="number"><?=display_money($depositos_aprobados);?></div>
				<div class="desc">Depósitos Aprobados</div>
			</div>
		
		</div>
		</a>
	</div>
	<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
		<a href="<?=site_url('admin/invoices/procesados');?>">
		<div class="dashboard-stat bg-purple-800" style="background-color: #00279d; border-color: #182237;">
			<div class="visual">
				<i class="icon-wallet"></i>
			</div>
			<div class="details">
				<div class="number"><?=$depositos_rechazados;?></div>
				<div class="desc">Depósitos Rechazados</div>
			</div>
		
		</div>
		</a>
	</div>
	<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
		<a href="<?=site_url('admin/invoices/procesados');?>">
		<div class="dashboard-stat bg-purple-800" style="background-color: #00279d; border-color: #182237;">
			<div class="visual">
				<i class="icon-wallet"></i>
			</div>
			<div class="details">
				<div class="number"><?=display_money($comisiones_deposito);?></div>
				<div class="desc">Comisiones de Depósito</div>
			</div>
		</div>
		</a>
	</div>
	<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
		<a href="<?=site_url('admin/invoices/expirados');?>">
		<div class="dashboard-stat bg-purple-800" style="background-color: #00279d; border-color: #182237;">
			<div class="visual">
				<i class="icon-wallet"></i>
			</div>
			<div class="details">
				<div class="number"><?=$inversion_expirados;?></div>
				<div class="desc">Planes de Inversión Expirados</div>
			</div>
		
		</div>
		</a>
	</div>
	<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
		<a href="<?=site_url('admin/invoices/cancelados');?>">
		<div class="dashboard-stat bg-purple-800" style="background-color: #00279d; border-color: #182237;">
			<div class="visual">
				<i class="icon-wallet"></i>
			</div>
			<div class="details">
				<div class="number"><?=display_money($planes_cancelados);?></div>
				<div class="desc">Planes Cancelados / Reembolsos</div>
			</div>
		
		</div>
		</a>
	</div>
	
	<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
		<a href="<?=site_url('admin/invoices/bonos_referidos');?>">
		<div class="dashboard-stat bg-purple-800" style="background-color: #3c1c95; border-color: #182237;">
			<div class="visual">
				<i class="icon-wallet"></i>
			</div>
			<div class="details">
				<div class="number"><?=display_money($bonos_referidos_cancelados);?></div>
				<div class="desc">Bonos / Planes Cancelados</div>
			</div>
		
		</div>
		</a>
	</div>
	<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
		<a href="<?= site_url('admin/invoices/manuales');?>">
		<div class="dashboard-stat bg-purple-800" style="background-color: #3c1c95; border-color: #182237;">
			<div class="visual">
				<i class="icon-wallet"></i>
			</div>
			<div class="details">
				<div class="number"><?=display_money($depositos_manuales_cancelados);?></div>
				<div class="desc">Depósitos / Planes Cancelados</div>
			</div>
		</div>
		</a>
	</div>
	<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
		<a href="<?=site_url('admin/invoices/cancelados');?>">
		<div class="dashboard-stat bg-purple-800" style="background-color: #3c1c95; border-color: #182237;">
			<div class="visual">
				<i class="icon-wallet"></i>
			</div>
			<div class="details">
				<div class="number"><?=display_money($comisiones_cancelado);?></div>
				<div class="desc">Comisiones de Cancelación</div>
			</div>
		
		</div>
		</a>
	</div>
	<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
		<a href="<?=site_url('admin/invoices/debitos');?>">
		<div class="dashboard-stat bg-purple-800" style="background-color: #3c1c95; border-color: #182237;">
			<div class="visual">
				<i class="icon-wallet"></i>
			</div>
			<div class="details">
				<div class="number"><?= display_money($montos_debitados);?></div>
				<div class="desc">Reinversiones y Débitos</div>
			</div>
		
		</div>
		</a>
	</div>
	<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
		<a href="#">
		<div class="dashboard-stat bg-purple-800" style="background-color: #3c1c95; border-color: #182237;">
			<div class="visual">
				<i class="icon-wallet"></i>
			</div>
			<div class="details">
				<div class="number"><?= display_money($comisiones_retiro_inversiones - $comisiones_retiro_inversiones_canceladas);?></div>
				<div class="desc">Comisiones de Reinversiones</div>
			</div>
		
		</div>
		</a>
	</div>
</div>
<!-- END PANEL STATS -->
<div class="row">
	<div class="col-sm-6">
		<div class="panel" style="background-color: #182237;">
			<div class="panel-heading p-10 border-bottom-indigo">
				<h5 class="panel-title"><i class="icon-list3 position-left"></i> Últimos Accesos</h5>
			</div>
			<!-- <div class="panel-body no-padding pl-10 pr-10"> -->
				<div class="table-responsive no-border">
					<table class="table table-xs">
						<thead><tr>
							<th class="text-center">Fecha</th>
							<th>Nombre</th>
						</tr></thead>
						<tbody><?php foreach ($last_logins as $user):?>
							<tr>
								<td class="text-center">
								<?=date($this->settings->date_format, strtotime($user->last_login));?> às <?=date($this->settings->date_time_format, strtotime($user->last_login));?>
								</td>
								<td><a href="<?=site_url('admin/users/view/' . $user->id);?>"><?=$user->firstname . ' ' . $user->lastname;?></a></td>
							</tr>
						<?php endforeach; ?></tbody>
					</table>
				</div>
			<!-- </div> -->
		</div>
	</div>
	<div class="col-sm-6">
		<div class="panel" style="background-color: #182237;">
			<div class="panel-heading p-10 border-bottom-indigo">
				<h5 class="panel-title"><i class="icon-list3 position-left"></i> Últimos Registros</h5>
			</div>
				<div class="table-responsive no-border">
					<table class="table table-xs">
						<thead><tr>
							<th class="text-center">Fecha</th>
							<th>Nombre</th>
						</tr></thead>
						<tbody><?php foreach ($last_members as $user):?>
							<tr>
								<td class="text-center"><?=date($this->settings->date_format, strtotime($user->create_date));?></td>
								<td><a href="<?=site_url('admin/users/view/' . $user->id);?>"><?=$user->firstname . ' ' . $user->lastname;?></a></td>
							</tr>
						<?php endforeach; ?></tbody>
					</table>
				</div>
		</div>
	</div>
</div>
<div class="row">
	<div class="col-sm-8">
		<div class="panel">
			<div class="panel-heading p-10 border-bottom-indigo">
				<h5 class="panel-title"><i class="icon-chart position-left"></i> Crecimiento de la Red</h5>
			</div>
				<div class="chart-container">
					<div class="chart" id="members-chart"></div>
				</div>
		</div>
	</div>
	<?php /*<div class="col-sm-offset-1 col-sm-3">
		<a href="//=site_url('admin/invoices/manuales');">
		<div class="dashboard-stat bg-purple-800" style="background-color: #3c1c95; border-color: #182237;">
			<div class="visual">
				<i class="icon-wallet"></i>
			</div>
			<div class="details">
				<div class="number"><?=display_money($comisiones_retiro_inversiones);?></div>
				<div class="desc">Comisiones de reinversiones </div>
			</div>
		</div>
		</a>
	</div>*/?>
</div>
<script type="text/javascript">
	// Initialize chart
	google.load("visualization", "1", {
		packages:["corechart"]
	});
	google.setOnLoadCallback(drawMembersChart);

	<?php
		$months					= [];
		$months[date('Y-m')]	= 0;
		for ($i = 1; $i < 6; $i++)
			$months[date('Y-m', strtotime("-$i month"))] = 0;

		foreach ($members_graph as $value)
			$months[$value->date_formatted]	= $value->amount;
		$data = array_reverse($months);
	?>

	// Members chart
	function drawMembersChart() {
		// Data
		var data = google.visualization.arrayToDataTable([
			['Ano', 'Total'],
			<?php foreach ($data as $key => $value):
				$meses = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Set', 'Oct', 'Nov', 'Dic'];
				list($year, $month) = explode('-', $key);
				$legend = $meses[((int)$month) - 1];
				echo "['" . str_replace('-', '/', $legend) . "', {$value}],\r\n";
			endforeach; ?>
		]);

		// Options
		var options = {
			color: "#fff",
			backgroundColor: '#182237',
			height: 300,
			curveType: 'function',
			areaOpacity: 0.4,
			chartArea: {
				left: '10%',
				right: '5%',
				width: '95%',
				height: '70%',
				// height: 250
			},
			colors: ['#1565C0', '#2E7D32', '#C62828'],
			pointSize: 4,
			vAxis: {
				title: 'Crecimiento de Red',
				titleTextStyle: {
					fontSize: 13,
					italic: false,
					color: "#fff",
					bold: true
				},
				format: 'short'
			},
			hAxis: {
				title: 'Últimos 6 meses',
				titleTextStyle: {
					fontSize: 12,
					alignment: 'end',
					color: "#fff",
					italic: false,
					bold: true
				}
			},
			legend: {
				position: 'top',
				alignment: 'end',
				textStyle: {
					fontSize: 12
				}
			}
		};

		// Draw chart
		var members_chart = new google.visualization.AreaChart($('#members-chart')[0]);
		members_chart.draw(data, options);
	}
	// Resize chart
	// ------------------------------
	$(function () {
		// Resize chart on sidebar width change and window resize
		$(window).on('resize', function() {
			drawMembersChart();
		});
	});
</script>