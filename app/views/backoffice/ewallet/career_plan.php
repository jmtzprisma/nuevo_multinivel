<div class="panel panel-default">

    <div class="card">
        <div class="card-body">
            <h4 class="card-title"><i class="icon-coins position-left"></i> <?=__('application_module_Career_plan');?></h4>

            <?php $points = (int)$this->user->career_bonus;?>
            <p><b>Points:</b> <?=number_format($points, 0, ',', '.');?></p>

            <?=print_flashdata('career_alert')?>

            <!-- Creates the bootstrap modal where the image will appear -->
            <div class="modal fade" id="imagemodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
                            <h4 class="modal-title" id="myModalLabel"></h4>
                        </div>
                        <div class="modal-body">
                            <img src="" id="imagepreview" style="max-width: 400px;" class="img img-responsive">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>

            <script>
                $(function() {
                    $('img.image_modal').on('click', function () {
                        console.log('oie cy m3n');
                        $('#imagepreview').attr('src', $(this).attr('src'));
                        $('#imagemodal').modal('show');
                        $('#myModalLabel').text($(this).data('name') + ` (${$(this).data('points')} points)`);
                    });
                });
            </script>

            <div class="table-responsive">
                <table id="data-table" class="table">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th></th>
                        <th><?=$this->lang->line('application_module_Nome');?></th>
                        <th>Points</th>
                        <th>Award</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($awards as $award): ?>
                        <tr>
                        <?php
                            $code = sprintf('%03d', $award[0]);
                            $pointsNeed = number_format($award[2], 0, ',', '.');
                        ?>
                            <td><?=$award[0]?></td>
                            <td>
                                <img src="<?=base_url("assets/images/career_plan/{$code}.png");?>" alt="<?=$award[1];?>" class="img img-responsive image_modal"
                                     data-name="<?=$award[1];?>"
                                     data-points="<?=$pointsNeed?>"
                                     style="max-width: 100px; cursor: pointer; max-height: 100px;">
                            </td>
                            <td><?=$award[1];?></td>
                            <td><?=$pointsNeed?></td>
                            <td><?=$award[3];?></td>
                            <td>
                                <?php if($points >= $award[2]):?>
                                    <a href="<?=site_url("backoffice/ewallet/career_plan_select/{$award[0]}")?>" class="btn bg-primary-800 btn-labeled">
                                        Claim now!
                                    </a>
                                <?php else:?>
                                    <span>You need <?=number_format($award[2] - $points, 0, ',', '.')?> points.</span>
                                <?php endif?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>