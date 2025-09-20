
<ul class="metismenu" id="menu">
    <!-- <li class="menu-title"><?= $this->settings->company_name ?></li> -->
    <li class="<?php if ($act_uri == 'resume') { echo "mm-active"; } ?>">
        <a href="<?=site_url('backoffice/resume');?>" class="" aria-expanded="false">
            <div class="menu-icon">
                <svg width="24" viewBox="0 0 24 24"><path d="M3,4H24V2H3C1.346,2,0,3.346,0,5v14c0,1.654,1.346,3,3,3H24V6H3c-.552,0-1-.449-1-1s.448-1,1-1Zm0,4H22v12H3c-.552,0-1-.449-1-1V7.829c.312,.111,.649,.171,1,.171Zm15,6c0-.552,.448-1,1-1s1,.448,1,1-.448,1-1,1-1-.448-1-1Z"/></svg>
            </div>	
            <span class="nav-text"><?= $this->lang->line('resumen'); ?></span>
        </a>
    </li>
    <li class="<?php if ($act_uri == 'depositFounds') { echo "mm-active"; } ?>">
        <a href="<?=site_url('backoffice/depositFounds');?>" class="" aria-expanded="false">
            <div class="menu-icon">
                <svg width="24" viewBox="0 0 24 24"><path d="m9 9a1 1 0 0 1 1-1h1v-1a1 1 0 0 1 2 0v1h1a1 1 0 0 1 0 2h-1v1a1 1 0 0 1 -2 0v-1h-1a1 1 0 0 1 -1-1zm7 5h-8a1 1 0 0 0 0 2h8a1 1 0 0 0 0-2zm-4 4h-4a1 1 0 0 0 0 2h4a1 1 0 0 0 0-2zm9-11v12a5.006 5.006 0 0 1 -5 5h-8a5.006 5.006 0 0 1 -5-5v-12a5.006 5.006 0 0 1 5-5h.171a3.006 3.006 0 0 1 2.829-2h2a3.006 3.006 0 0 1 2.829 2h.171a5.006 5.006 0 0 1 5 5zm-2 0a3 3 0 0 0 -3-3h-1a1 1 0 0 1 -1-1 1 1 0 0 0 -1-1h-2a1 1 0 0 0 -1 1 1 1 0 0 1 -1 1h-1a3 3 0 0 0 -3 3v12a3 3 0 0 0 3 3h8a3 3 0 0 0 3-3z"/></svg>
            </div>	
            <span class="nav-text"><?= $this->lang->line('depositar_fondos'); ?></span>
        </a>
    </li>
    <li class="<?php if ($act_uri == 'notification') { echo "mm-active"; } ?>">
        <a href="<?=site_url('backoffice/depositFounds/notification');?>" class="" aria-expanded="false">
            <div class="menu-icon">
                <svg width="24" viewBox="0 0 24 24"><path d="M23.91,16.51l-1.73-8.3c-.87-3.12-3.44-5.43-6.53-6.05-1.56-1.4-3.56-2.17-5.65-2.17C5.99,0,2.58,2.73,1.71,6.66L.07,14.6c-.18,.83,.02,1.69,.55,2.36,.53,.67,1.33,1.05,2.18,1.05h1.33c.1,.34,.26,.67,.49,.95,.53,.67,1.33,1.05,2.18,1.05h2.75c.25,2.24,2.14,4,4.45,4s4.2-1.76,4.45-4h2.75c.83,0,1.6-.36,2.13-.98l.1-.12c.53-.7,.7-1.59,.48-2.38Zm-19.72-.51h-1.39c-.25,0-.47-.11-.62-.3s-.21-.44-.16-.69l1.64-7.93c.67-2.99,3.27-5.08,6.33-5.08,.63,0,1.25,.09,1.85,.27-3.03,.78-5.43,3.19-6.14,6.39l-1.52,7.34Zm9.81,6c-1.21,0-2.22-.86-2.45-2h4.9c-.23,1.14-1.24,2-2.45,2Zm7.86-4.34l-.02,.02c-.16,.2-.38,.32-.64,.32H6.8c-.24,0-.47-.11-.62-.3-.15-.19-.21-.44-.15-.69l1.64-7.93c.67-2.99,3.27-5.08,6.33-5.08,2.9,0,5.48,1.95,6.24,4.69l1.73,8.3c.07,.24,.02,.48-.12,.68Z"/></svg>
            </div>	
            <span class="nav-text"><?= $this->lang->line('notificar_deposito'); ?></span>
        </a>
    </li>
    <li class="<?php if ($act_uri == 'deposits') { echo "mm-active"; } ?>">
        <a href="<?=site_url('backoffice/investment/deposits');?>" class="" aria-expanded="false">
            <div class="menu-icon">
                <svg width="24" viewBox="0 0 24 24"><path d="M14,11h3.105c-.195,.145-.392,.288-.569,.465l-1.535,1.535h-1v-2ZM21,2H3C1.346,2,0,3.346,0,5V22H9v-2H2V5c0-.551,.448-1,1-1H21c.552,0,1,.449,1,1v4.107c.714,.145,1.393,.462,2,.921V5c0-1.654-1.346-3-3-3ZM7,17h2c1.654,0,3-1.346,3-3h-2c0,.551-.448,1-1,1h-2c-.552,0-1-.449-1-1v-1h3v-2h-3v-1c0-.551,.448-1,1-1h2c.552,0,1,.449,1,1h2c0-1.654-1.346-3-3-3h-2c-1.654,0-3,1.346-3,3v1h-1v2h1v1c0,1.654,1.346,3,3,3ZM20,7h-6v2h6v-2Zm3.121,4.879c.566,.566,.879,1.32,.879,2.121s-.313,1.555-.879,2.122l-7.879,7.878h-4.242v-4.243l7.879-7.878c1.17-1.17,3.072-1.17,4.242,0Zm-1.121,2.121c0-.267-.104-.518-.293-.707-.391-.391-1.023-.39-1.414,0l-7.293,7.292v1.415h1.414l7.293-7.293c.189-.189,.293-.44,.293-.707Z"/></svg>
            </div>	
            <span class="nav-text"><?= $this->lang->line('mis_depositos'); ?></span>
        </a>
    </li>
    <li class="<?php if ($act_uri == 'investment') { echo "mm-active"; } ?>">
        <a href="<?=site_url('backoffice/investment');?>" class="" aria-expanded="false">
            <div class="menu-icon">
                <svg width="24" viewBox="0 0 24 24"><path d="M16.5,0c-4.206,0-7.5,1.977-7.5,4.5v2.587c-.484-.057-.985-.087-1.5-.087C3.294,7,0,8.977,0,11.5v8c0,2.523,3.294,4.5,7.5,4.5,3.416,0,6.231-1.304,7.167-3.146,.597,.087,1.207,.146,1.833,.146,4.206,0,7.5-1.977,7.5-4.5V4.5c0-2.523-3.294-4.5-7.5-4.5Zm0,2c3.148,0,5.5,1.32,5.5,2.5s-2.352,2.5-5.5,2.5-5.5-1.32-5.5-2.5,2.352-2.5,5.5-2.5ZM7.5,9c3.148,0,5.5,1.32,5.5,2.5s-2.352,2.5-5.5,2.5-5.5-1.32-5.5-2.5,2.352-2.5,5.5-2.5ZM2,14.582c1.36,.875,3.303,1.418,5.5,1.418s4.14-.543,5.5-1.418v.918c0,1.18-2.352,2.5-5.5,2.5s-5.5-1.32-5.5-2.5v-.918Zm5.5,7.418c-3.148,0-5.5-1.32-5.5-2.5v-.918c1.36,.875,3.303,1.418,5.5,1.418s4.14-.543,5.5-1.418v.918c0,1.18-2.352,2.5-5.5,2.5Zm9-3c-.514,0-1.012-.047-1.5-.116v-1.98c.492,.058,.99,.096,1.5,.096,2.197,0,4.14-.543,5.5-1.418v.918c0,1.18-2.352,2.5-5.5,2.5Zm0-4c-.514,0-1.012-.047-1.5-.116v-1.98c.492,.058,.99,.096,1.5,.096,2.197,0,4.14-.543,5.5-1.418v.918c0,1.18-2.352,2.5-5.5,2.5Zm0-4c-.542,0-1.066-.051-1.578-.127-.198-.887-.809-1.684-1.721-2.321,.992,.285,2.106,.449,3.299,.449,2.197,0,4.14-.543,5.5-1.418v.918c0,1.18-2.352,2.5-5.5,2.5Z"/></svg>
            </div>	
            <span class="nav-text"><?= $this->lang->line('mis_planes'); ?></span>
        </a>
    </li>
    <li class="<?php if ($act_uri == 'dailyPay') { echo "mm-active"; } ?>">
        <a href="<?=site_url('backoffice/investment/dailyPay');?>" class="" aria-expanded="false">
            <div class="menu-icon">
                <svg width="24" viewBox="0 0 24 24"><path d="M16,12.5v.5h-1v-.5c0-.827-.673-1.5-1.5-1.5h-3c-.827,0-1.5,.673-1.5,1.5,0,.876,.627,1.612,1.493,1.751l3.173,.51c1.353,.217,2.334,1.369,2.334,2.739,0,1.378-1.122,2.5-2.5,2.5h-1v2h-1v-2h-1c-1.378,0-2.5-1.122-2.5-2.5v-.5h1v.5c0,.827,.673,1.5,1.5,1.5h3c.827,0,1.5-.673,1.5-1.5,0-.876-.627-1.612-1.493-1.751l-3.173-.51c-1.353-.217-2.334-1.369-2.334-2.739,0-1.378,1.122-2.5,2.5-2.5h1v-2h1v2h1c1.378,0,2.5,1.122,2.5,2.5Zm6.974,5.75c0,3.17-2.58,5.75-5.75,5.75H6.724c-3.17,0-5.75-2.58-5.75-5.75C.974,13.043,5.297,6.494,10.292,5.233c-1.41-.831-3.292-2.378-3.292-4.733V0h10V.5c0,2.358-1.906,3.906-3.332,4.736,4.989,1.268,9.306,7.811,9.306,13.014ZM11.975,4.962c.736-.305,3.613-1.64,3.985-3.962h-7.921c.367,2.321,3.207,3.655,3.936,3.962Zm9.999,13.288c0-5.324-4.85-12.187-9.974-12.25-5.124,.064-10.026,6.926-10.026,12.25,0,2.619,2.131,4.75,4.75,4.75h10.5c2.619,0,4.75-2.131,4.75-4.75Z"/></svg>
            </div>	
            <span class="nav-text"><?= $this->lang->line('pagos_diarios'); ?></span>
        </a>
    </li>
    <li class="<?php if ($act_uri == 'myBonds') { echo "mm-active"; } ?>">
        <a href="<?=site_url('backoffice/investment/myBonds');?>" class="" aria-expanded="false">
            <div class="menu-icon">
                <svg width="24" viewBox="0 0 24 24"><path d="M23.02,8.79c-.59-.54-1.36-.81-2.17-.78-.8,.04-1.54,.39-2.09,.98l-3.22,3.53c-.55-.91-1.55-1.52-2.69-1.52h-3.86v-1h.38c1.45,0,2.62-1.18,2.62-2.62,0-1.29-.92-2.38-2.19-2.59l-3.29-.55c-.3-.05-.52-.31-.52-.62,0-.34,.28-.62,.62-.62h2.38c.55,0,1,.45,1,1h2c0-1.65-1.35-3-3-3V0h-2V1h-.38c-1.45,0-2.62,1.18-2.62,2.62,0,1.29,.92,2.38,2.19,2.59l3.29,.55c.3,.05,.52,.31,.52,.62,0,.34-.28,.62-.62,.62h-2.38c-.55,0-1-.45-1-1h-2c0,1.65,1.35,3,3,3v1H3c-1.65,0-3,1.35-3,3v7c0,1.65,1.35,3,3,3H13.45l9.79-10.99c1.09-1.23,.99-3.12-.22-4.23Zm-1.27,2.9l-9.19,10.32H3c-.55,0-1-.45-1-1v-7c0-.55,.45-1,1-1H12.86c.63,0,1.14,.51,1.14,1.14,0,.56-.42,1.05-.98,1.13l-5.16,.74,.28,1.98,5.16-.74c1.18-.17,2.13-.99,2.51-2.06l4.43-4.86c.18-.2,.43-.32,.7-.33,.27,0,.53,.08,.73,.26,.41,.37,.44,1.01,.07,1.42Z"/></svg>
            </div>	
            <span class="nav-text"><?= $this->lang->line('mis_bonos'); ?></span>
        </a>
    </li>
    <li class="<?php if ($act_uri == 'withdrawal') { echo "mm-active"; } ?>">
        <a href="<?=site_url('backoffice/investment/withdrawal');?>" class="" aria-expanded="false">
            <div class="menu-icon">
                <svg width="24" viewBox="0 0 24 24"><path d="M12,8c-2.21,0-4,1.79-4,4s1.79,4,4,4,4-1.79,4-4-1.79-4-4-4Zm0,7c-1.65,0-3-1.35-3-3s1.35-3,3-3,3,1.35,3,3-1.35,3-3,3Z"/><circle cx="8" cy="20" r="1"/><circle cx="16" cy="20" r="1"/><path d="M21.5,0H2.5C1.12,0,0,1.12,0,2.5v5.5H4V24H20V8h4V2.5c0-1.38-1.12-2.5-2.5-2.5Zm1.5,7h-3V3h-1V23H5V3h-1V7H1V2.5c0-.83,.67-1.5,1.5-1.5H21.5c.83,0,1.5,.67,1.5,1.5V7Z"/></svg>
            </div>	
            <span class="nav-text"><?= $this->lang->line('solicitar_retiro'); ?></span>
        </a>
    </li>
    <li class="<?php if ($act_uri == 'historic') { echo "mm-active"; } ?>">
        <a href="<?=site_url('backoffice/investment/historic');?>" class="" aria-expanded="false">
            <div class="menu-icon">
                <svg width="24" viewBox="0 0 24 24"><path d="M22,24H2V2.5C2,1.122,3.122,0,4.5,0h15c1.378,0,2.5,1.122,2.5,2.5V24Zm-19-1H21V2.5c0-.827-.673-1.5-1.5-1.5H4.5c-.827,0-1.5,.673-1.5,1.5V23ZM18,5h-7v1h7v-1Zm0,6h-7v1h7v-1Zm0,6h-7v1h7v-1ZM9,7h-3v-3h3v3Zm-2-1h1v-1h-1v1Zm2,7h-3v-3h3v3Zm-2-1h1v-1h-1v1Zm2,7h-3v-3h3v3Zm-2-1h1v-1h-1v1Z"/></svg>
            </div>	
            <span class="nav-text"><?= $this->lang->line('historial_retiros'); ?></span>
        </a>
    </li>
    
    <li class="<?php if ($act_uri == 'referrals' || $act_uri == 'inactive') { echo "mm-active"; } ?>">
        <a class="has-arrow" href="javascript:void(0);" aria-expanded="false">
        <div class="menu-icon">
            <svg width="24" viewBox="0 0 24 24"><path d="M12,16a4,4,0,1,1,4-4A4,4,0,0,1,12,16Zm0-6a2,2,0,1,0,2,2A2,2,0,0,0,12,10Zm6,13A6,6,0,0,0,6,23a1,1,0,0,0,2,0,4,4,0,0,1,8,0,1,1,0,0,0,2,0ZM18,8a4,4,0,1,1,4-4A4,4,0,0,1,18,8Zm0-6a2,2,0,1,0,2,2A2,2,0,0,0,18,2Zm6,13a6.006,6.006,0,0,0-6-6,1,1,0,0,0,0,2,4,4,0,0,1,4,4,1,1,0,0,0,2,0ZM6,8a4,4,0,1,1,4-4A4,4,0,0,1,6,8ZM6,2A2,2,0,1,0,8,4,2,2,0,0,0,6,2ZM2,15a4,4,0,0,1,4-4A1,1,0,0,0,6,9a6.006,6.006,0,0,0-6,6,1,1,0,0,0,2,0Z"/></svg>
        </div>	
            <span class="nav-text"><?= $this->lang->line('mis_referidos'); ?></span>
        </a>
        <ul aria-expanded="false">
            <li class="<?php if ($act_uri == 'referrals') { echo "mm-active"; } ?>"><a href="<?=site_url('backoffice/referrals');?>"><?= $this->lang->line('activos'); ?></a></li>
            <li class="<?php if ($act_uri == 'inactive') { echo "mm-active"; } ?>"><a href="<?=site_url('backoffice/referrals/inactive');?>"><?= $this->lang->line('no_activos'); ?></a></li>
        </ul>
    </li>

    <li>
        <a class="has-arrow" href="javascript:void(0);" aria-expanded="false">
        <div class="menu-icon">
        <svg width="24" viewBox="0 0 24 24"><path d="M22,24H2V2.5C2,1.122,3.122,0,4.5,0h15c1.378,0,2.5,1.122,2.5,2.5V24Zm-19-1H21V2.5c0-.827-.673-1.5-1.5-1.5H4.5c-.827,0-1.5,.673-1.5,1.5V23ZM18,5h-7v1h7v-1Zm0,6h-7v1h7v-1Zm0,6h-7v1h7v-1ZM9,7h-3v-3h3v3Zm-2-1h1v-1h-1v1Zm2,7h-3v-3h3v3Zm-2-1h1v-1h-1v1Zm2,7h-3v-3h3v3Zm-2-1h1v-1h-1v1Z"/></svg>
        </div>	
            <span class="nav-text">Legal</span>
        </a>
        <ul aria-expanded="false">
            <li><a target="_blank" href="<?= base_url('assets/docs/Términos_y_condiciones_-_Progresses_v1.5_1.pdf');?>">Términos y condiciones</a></li>
            <li><a target="_blank" href="<?= base_url('assets/docs/Política_de_Privacidad_-_Progresses.pdf');?>">Política de Privacidad</a></li>
            <li><a target="_blank" href="<?= base_url('assets/docs/Política_de_Cookies_-_Progresses.pdf');?>">Política de Cookies</a></li>
            <li><a target="_blank" href="<?= base_url('assets/docs/Preguntas_-_Progresses_v5.pdf');?>">Preguntas frecuentes</a></li>
        </ul>
    </li>
    <li>
        <a class="has-arrow" href="javascript:void(0);" aria-expanded="false">
        <div class="menu-icon">
        <svg width="24" viewBox="0 0 24 24"><path d="M22,24H2V2.5C2,1.122,3.122,0,4.5,0h15c1.378,0,2.5,1.122,2.5,2.5V24Zm-19-1H21V2.5c0-.827-.673-1.5-1.5-1.5H4.5c-.827,0-1.5,.673-1.5,1.5V23ZM18,5h-7v1h7v-1Zm0,6h-7v1h7v-1Zm0,6h-7v1h7v-1ZM9,7h-3v-3h3v3Zm-2-1h1v-1h-1v1Zm2,7h-3v-3h3v3Zm-2-1h1v-1h-1v1Zm2,7h-3v-3h3v3Zm-2-1h1v-1h-1v1Z"/></svg>
        </div>	
            <span class="nav-text">Comunidad</span>
        </a>
        <ul aria-expanded="false">
            <li><a target="_blank" href="https://chat.whatsapp.com/EqyY1Ckyvmj9cwXjy7NxVB">Grupo de Whatsapp</a></li>
            <li><a target="_blank" href="https://t.me/progresses_global">Grupo de Telegram</a></li>
        </ul>
    </li>


    <?php /*<li class="<?php if ($act_uri == 'referrals') { echo "mm-active"; } ?>">
        <a href="<?=site_url('backoffice/referrals');?>" class="" aria-expanded="false">
            <div class="menu-icon">
            <svg width="24" viewBox="0 0 24 24"><path d="M12,16a4,4,0,1,1,4-4A4,4,0,0,1,12,16Zm0-6a2,2,0,1,0,2,2A2,2,0,0,0,12,10Zm6,13A6,6,0,0,0,6,23a1,1,0,0,0,2,0,4,4,0,0,1,8,0,1,1,0,0,0,2,0ZM18,8a4,4,0,1,1,4-4A4,4,0,0,1,18,8Zm0-6a2,2,0,1,0,2,2A2,2,0,0,0,18,2Zm6,13a6.006,6.006,0,0,0-6-6,1,1,0,0,0,0,2,4,4,0,0,1,4,4,1,1,0,0,0,2,0ZM6,8a4,4,0,1,1,4-4A4,4,0,0,1,6,8ZM6,2A2,2,0,1,0,8,4,2,2,0,0,0,6,2ZM2,15a4,4,0,0,1,4-4A1,1,0,0,0,6,9a6.006,6.006,0,0,0-6,6,1,1,0,0,0,2,0Z"/></svg>
            </div>	
            <span class="nav-text"><?= $this->lang->line('referidos_activos'); ?></span>
        </a>
    </li>
    <li class="<?php if ($act_uri == 'inactive') { echo "mm-active"; } ?>">
        <a href="<?=site_url('backoffice/referrals/inactive');?>" class="" aria-expanded="false">
            <div class="menu-icon">
                <svg width="24" viewBox="0 0 24 24">
                    <path d="m18,8c2.206,0,4-1.794,4-4s-1.794-4-4-4-4,1.794-4,4,1.794,4,4,4Zm0-6c1.103,0,2,.897,2,2s-.897,2-2,2-2-.897-2-2,.897-2,2-2Zm-.12,20.801c.11.542-.24,1.069-.781,1.179-.067.014-.134.02-.2.02-.466,0-.883-.327-.979-.801-.376-1.854-2.025-3.199-3.92-3.199s-3.543,1.345-3.92,3.199c-.11.541-.637.893-1.179.781-.541-.11-.891-.638-.781-1.179.565-2.782,3.038-4.801,5.88-4.801s5.315,2.019,5.88,4.801Zm.12-13.801c2.842,0,5.315,2.019,5.88,4.801.11.542-.24,1.069-.781,1.179-.067.014-.134.02-.2.02-.466,0-.883-.327-.979-.801-.376-1.854-2.025-3.199-3.92-3.199-.552,0-1-.448-1-1s.448-1,1-1Zm-12.016.902c.099.543-.262,1.064-.805,1.163-1.591.29-2.877,1.549-3.199,3.134-.096.474-.513.801-.979.801-.066,0-.133-.006-.2-.02-.542-.11-.891-.638-.781-1.179.483-2.38,2.412-4.271,4.801-4.705.549-.098,1.064.262,1.163.805Zm17.723,12.391l-7.94-7.94c.153-.428.233-.884.233-1.353,0-1.068-.416-2.073-1.172-2.828-1.085-1.085-2.749-1.391-4.16-.918l-2.148-2.148c.917-.746,1.48-1.879,1.48-3.106,0-2.206-1.794-4-4-4-1.226,0-2.36.563-3.106,1.48L1.707.293C1.316-.098.684-.098.293.293S-.098,1.316.293,1.707l22,22c.195.195.451.293.707.293s.512-.098.707-.293c.391-.391.391-1.023,0-1.414ZM6,2c1.103,0,2,.897,2,2,0,.686-.352,1.313-.909,1.677l-2.768-2.768c.363-.557.991-.909,1.677-.909Zm3.367,13.633c-.665-.665-1.044-1.506-1.141-2.373-.049-.441.482-.7.796-.386l3.104,3.104c.314.314.055.846-.386.796-.867-.097-1.708-.476-2.373-1.141Z"/>
                </svg>
            </div>	
            <span class="nav-text"><?= $this->lang->line('referidos_no_activos'); ?></span>
        </a>
    </li> */?>
    <!-- <li class="<?php if ($act_uri == 'investment') { echo "mm-active"; } ?>">
        <a href="<?=site_url('backoffice/resume');?>" class="" aria-expanded="false">
            <div class="menu-icon">
                <i class="fa fa-home"></i>
            </div>	
            <span class="nav-text"><?= $this->lang->line('negocios'); ?></span>
        </a>
    </li> -->
    <li class="<?php if ($act_uri == 'investment') { echo "mm-active"; } ?>">
        <a href="<?=site_url('backoffice/Wallet');?>" class="" aria-expanded="false">
            <div class="menu-icon">
                <svg width="24" viewBox="0 0 24 24">
                    <path d="m22,17V5h-3v2h1v10h-4.914l-1,1h-4.172l-1-1h-4.914V7h1v-2h-3v12H0v3c0,1.654,1.346,3,3,3h18c1.654,0,3-1.346,3-3v-3h-2Zm0,3c0,.552-.449,1-1,1H3c-.551,0-1-.448-1-1v-1h6.086l1,1h5.828l1-1h6.086v1ZM7.304,9.866l1.41-.814c.604.65,1.392,1.122,2.286,1.327v1.621h2v-1.621c.895-.204,1.682-.677,2.286-1.327l1.41.814,1-1.732-1.416-.817c.129-.419.219-.855.219-1.317s-.09-.897-.219-1.317l1.416-.817-1-1.732-1.41.814c-.604-.65-1.392-1.122-2.286-1.327V0h-2v1.621c-.895.204-1.682.677-2.286,1.327l-1.41-.814-1,1.732,1.416.817c-.129.419-.219.855-.219,1.317s.09.897.219,1.317l-1.416.817,1,1.732Zm4.696-6.366c1.378,0,2.5,1.121,2.5,2.5s-1.122,2.5-2.5,2.5-2.5-1.121-2.5-2.5,1.122-2.5,2.5-2.5Z"/>
                </svg>
            </div>	
            <span class="nav-text"><?= $this->lang->line('configuracion'); ?></span>
        </a>
    </li>
    <li>
        <a href="<?=site_url('backoffice/auth/logout');?>" class="" aria-expanded="false">
            <div class="menu-icon">
                <svg width="24" viewBox="0 0 24 24"><path d="M11.476,15a1,1,0,0,0-1,1v3a3,3,0,0,1-3,3H5a3,3,0,0,1-3-3V5A3,3,0,0,1,5,2H7.476a3,3,0,0,1,3,3V8a1,1,0,0,0,2,0V5a5.006,5.006,0,0,0-5-5H5A5.006,5.006,0,0,0,0,5V19a5.006,5.006,0,0,0,5,5H7.476a5.006,5.006,0,0,0,5-5V16A1,1,0,0,0,11.476,15Z"/><path d="M22.867,9.879,18.281,5.293a1,1,0,1,0-1.414,1.414l4.262,4.263L6,11a1,1,0,0,0,0,2H6l15.188-.031-4.323,4.324a1,1,0,1,0,1.414,1.414l4.586-4.586A3,3,0,0,0,22.867,9.879Z"/></svg>
            </div>	
            <span class="nav-text"><?= $this->lang->line('salir'); ?></span>
        </a>
    </li>
</ul>