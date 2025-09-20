<div class="alert alert-warning alert-styled-left alert-bordered">
	<span class="text-semibold"><?=$this->lang->line('settings_link_title');?></span> <?=$this->lang->line('settings_link_change_password');?>
</div>
<div class="panel panel-default">
	<div class="panel-body">
		<form method="post" class="form-horizontal">
		

			<div class="form-group row">
				<label for="password" class="col-sm-3 control-label"><b><?=$this->lang->line('settings_link_current_password');?></b></label>
				<div class="col-sm-5">
					<input id="password" class="form-control" type="password" name="password" required />
				</div>
				<div class="col-sm-1">
					<span toggle="#password" class="zmdi zmdi-hc-2x zmdi-eye field-icon toggle-password"></span>
				</div>
			</div>
			<div class="form-group row">
				<label for="new_password" class="col-sm-3 control-label"><b><?=$this->lang->line('settings_link_new_password');?></b></label>
				<div class="col-sm-5"><input id="new_password" class="form-control" type="password" name="new_password" required /></div>
				<div class="col-sm-1">
					<span toggle="#new_password" class="zmdi zmdi-hc-2x zmdi-eye field-icon toggle-password"></span>
				</div>
			</div>
			<div class="form-group row">
				<label for="confirm_new_password" class="col-sm-3 control-label"><b><?=$this->lang->line('settings_link_confirm_password');?></b></label>
				<div class="col-sm-5"><input id="confirm_new_password" class="form-control" type="password" name="confirm_new_password" required /></div>
				<div class="col-sm-1">
					<span toggle="#confirm_new_password" class="zmdi zmdi-hc-2x zmdi-eye field-icon toggle-password"></span>
				</div>
			</div>
			<div class="text-right">
				<button type="submit" class="btn btn-primary"><?=$this->lang->line('settings_link_save_changes');?> <i class="icon-floppy-disk position-right"></i></button>
			</div>
		</form>
	</div>
</div>