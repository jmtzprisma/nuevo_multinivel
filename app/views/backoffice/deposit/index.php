    <div style="margin-bottom: 30px;">
        <h3><?= $this->lang->line('depositar_fondos'); ?></h3>
        <p class="m-0 subtitle"><?= $this->lang->line('small_depositar_fondos'); ?></p>
    </div>

    <div class="card-demo">
        <div class="card">
            <div class="card-body">
                <h3 class="">Binance Pay</h3>
                <p class="m-0 subtitle"><?= $this->lang->line('enviar_pago_binance'); ?></p>
                <div class="row">
                    <div class="col-lg-8">
                        <div class="input-group mb-3">
                            <input style="font-size: 15px; color: #3366FF;" class="form-control text-center" type="text" id="actionsResource" value="153928719" readonly onclick="this.select();" />
                            <button type="button" class="btn btn-outline-info" onclick="copyTxt('actionsResource')"><?= $this->lang->line('copiar'); ?></button>
                        </div>
                    </div>
                </div>
                <div class="p-3"></div>
            </div>
        </div>
    </div>

    <div class="card-demo">
        <div class="card">
            <div class="card-body">
                <h3><?= $this->lang->line('title_usdt'); ?></h3>
                <p class="m-0 subtitle"><?= $this->lang->line('enviar_pago_usdt'); ?></p>
                <div class="row">
                    <div class="col-lg-8">
                        <div class="input-group mb-3">
                            <input style="font-size: 15px; color: #3366FF;" class="form-control text-center" type="text" id="actionsResourceTrc" value="TQXbMUNYXAZT9YyCPp3PZqGUmB1tbRcW59" readonly onclick="this.select();" />
                            <button type="button" class="btn btn-outline-info" onclick="copyTxt('actionsResourceTrc')"><?= $this->lang->line('copiar'); ?></button>
                        </div>
                    </div>
                </div>
                <div class="p-3"></div>
            </div>
        </div>
    </div>

    <div class="card-demo">
        <div class="card">
            <div class="card-body">
                <h3>Bitcoin (BTC)</h3>
                <p class="m-0 subtitle">Asegúrate de solo enviar Bitcoin a ésta dirección, a través de la red de Bitcoin.</p>
                <div class="row">
                    <div class="col-lg-8">
                        <div class="input-group mb-3">
                            <input style="font-size: 15px; color: #3366FF;" class="form-control text-center" type="text" id="actionsResourceBtc" value="1LsQ1tLWojr115bTfsPtjnaMtiWdz8Paf1" readonly onclick="this.select();" />
                            <button type="button" class="btn btn-outline-info" onclick="copyTxt('actionsResourceBtc')"><?= $this->lang->line('copiar'); ?></button>
                        </div>
                    </div>
                </div>
                <div class="p-3"></div>
            </div>
        </div>
    </div>

    <div style="margin-bottom: 30px;">
        <h3><?= $this->lang->line('important'); ?></h3>
        <p class="m-0 subtitle"><?= $this->lang->line('important_message'); ?></p>
    </div>
    <div style="margin-bottom: 30px;">
        <h3><?= $this->lang->line('next_step'); ?></h3>
        <p class="m-0 subtitle"><?= $this->lang->line('next_step_message'); ?></p>
    </div>

    <?php $this->load->view('backoffice/_partials/questions'); ?>

    <script>
        $(function() {
            let resource = $('#actionsResource').val();

            $('#actionsFacebook').on('click', function() {
                let url = 'https://www.facebook.com/sharer/sharer.php?u=' + resource;
                window.open(url, 'Octopus', "width=500,height=500");

                // var url = 'https://www.facebook.com/sharer/sharer.php?u='+document.getElementById($(v).attr('data-url')).value;
                // window.open(url,'Octopus', "width=500,height=500");
                //
                // var url = 'https://api.whatsapp.com/send?text='+document.getElementById($(v).attr('data-url')).value;
                // window.open(url,'Octopus', "width=500,height=500");
            });


            $('#actionsWhatsApp').on('click', function() {
                let url = 'https://api.whatsapp.com/send?text=' + resource;
                window.open(url, 'Octopus', "width=500,height=500");
            });

            new Clipboard('#actionsCopy');
            new Clipboard('#actionsCopyTrc');

        });
    </script>