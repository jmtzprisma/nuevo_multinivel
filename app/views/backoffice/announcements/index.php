<?php if (count($announcements) != 0): ?>
	<div class="row"><?php foreach($announcements as $announcement): ?>
		<div class="col-sm-6 col-lg-4 col-xs-12">
			<div class="panel panel-white border-left-lg border-left-<?php
				if ($announcement->priority <= 1)		echo $this->lang->line('application_module_primary');
				elseif ($announcement->priority <= 2)	echo $this->lang->line('application_module_warning');
				elseif ($announcement->priority >= 3)	echo $this->lang->line('application_module_danger');
			?>"> 
				<div class="panel-heading p-10">
					<h6 class="panel-title"><b><i class="icon-info3 position-left"></i> <?=$announcement->title;?></b></h6>
				</div>
				<div class="panel-body p-10" style="min-height: 190px;">
					<p class="text-justify"><?=character_limiter(nl2br($announcement->body), 300);?></p>
					<p class="text-right no-margin"><a href="<?=site_url('backoffice/announcements/view/' . $announcement->slug);?>"><?=$this->lang->line('application_module_lendo');?> <i class="icon-arrow-right15"></i></a></p>
				</div>
				<div class="panel-footer panel-footer-condensed text-right p-10">
				<span class="heading-text"><?=$this->lang->line('application_module_Prioridade');?> <span class="text-semibold">
				<?php
				   if($announcement->priority == 1)  echo $this->lang->line('application_module_Baixa');
				elseif($announcement->priority == 2) echo $this->lang->line('application_module_Media');
				elseif($announcement->priority == 3) echo $this->lang->line('application_module_Alta');
				?>
				</span></span> - 
					<span class="heading-text"><?=$this->lang->line('application_module_Publicado');?><span class="text-semibold"><?=date($this->settings->date_format, strtotime($announcement->date));?></span><?=$this->lang->line('application_module_as');?> <span class="text-semibold"><?=date($this->settings->date_time_format, strtotime($announcement->date));?></span></span>
				</div>
			</div>
		</div>
	<?php endforeach; ?></div>
	<div class="mb-20"><?=$paginator;?></div>
<?php else: ?>
		 <div class="alert alert-danger" role="alert">
                               <span class="text-semibold"><?=$this->lang->line('application_module_Ateno');?></span> <?=$this->lang->line('application_module_coment');?>
                            </div>
		
<?php endif; ?>