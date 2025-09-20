<div class="panel panel-flat">
	<div class="panel-body">
		<form method="post" class="form-horizontal">
			<div class="form-group row">
				<label for="nombre" class="col-sm-3 control-label"><b>Nombre:</b></label>
				<div class="col-sm-5">
                    <input id="nombre" name="nombre" class="form-control" type="text" value="<?=$this->input->post('nombre');?>" required/>
                </div>
			</div>
			<div class="form-group row">
				<label for="valor" class="col-sm-3 control-label"><b>Valor:</b></label>
				<div class="col-sm-5">
				    <input id="valor" name="valor" class="form-control" type="text" value="<?=$this->input->post('valor');?>" required/>
				</div>
			</div>
            <div class="form-group row">
                <label for="punto" class="col-sm-3 control-label"><b>Punto:</b></label>
                <div class="col-sm-5">
                    <input id="punto" name="punto" class="form-control" type="text" value="<?=$this->input->post('punto');?>" required/>
                </div>
            </div>
            <div class="form-group row">
                <label for="porcentaje" class="col-sm-3 control-label"><b>Porcentaje(%):</b></label>
                <div class="col-sm-5">
                    <input id="porcentaje" name="porcentaje" class="form-control" type="text" value="<?=$this->input->post('porcentaje');?>" required/>
                </div>
            </div>
			<div class="text-right">
				<button type="submit" class="btn btn-primary btn-labeled"><b><i class="icon-file-plus"></i></b>Adicionar</button>
			</div>
		</form>
	</div>
</div>