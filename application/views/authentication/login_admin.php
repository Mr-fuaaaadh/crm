<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php $this->load->view('authentication/includes/head.php'); ?>

<style>
:root{--tf-orange:#ff7900;--tf-orange-dark:#e96500;--tf-ink:#111827;--tf-slate:#64748b}
body.login_admin{min-height:100vh;background:#f8fafc;overflow-x:hidden}
.tf-login-shell{min-height:100vh;display:grid;grid-template-columns:minmax(380px,.92fr) minmax(520px,1.08fr)}
.tf-brand-panel{position:relative;display:flex;align-items:center;padding:72px clamp(44px,6vw,96px);color:#fff;background:radial-gradient(circle at 15% 15%,rgba(255,121,0,.24),transparent 35%),radial-gradient(circle at 90% 85%,rgba(255,121,0,.16),transparent 38%),linear-gradient(145deg,#111827 0%,#171d2a 52%,#0b0f17 100%);overflow:hidden}
.tf-brand-panel:before,.tf-brand-panel:after{content:"";position:absolute;border:1px solid rgba(255,121,0,.22);border-radius:50%}
.tf-brand-panel:before{width:440px;height:440px;right:-250px;top:-170px}
.tf-brand-panel:after{width:280px;height:280px;left:-170px;bottom:-140px}
.tf-brand-content{position:relative;z-index:2;max-width:540px}
.tf-brand-logo{display:inline-flex;align-items:center;min-height:64px;margin-bottom:58px}
.tf-brand-logo img{display:block;width:auto;max-width:300px;max-height:82px;object-fit:contain}
.tf-eyebrow{display:inline-flex;align-items:center;gap:9px;margin-bottom:22px;color:#ffb066;font-size:12px;font-weight:800;letter-spacing:.16em;text-transform:uppercase}
.tf-eyebrow:before{content:"";width:28px;height:2px;background:var(--tf-orange)}
.tf-brand-title{max-width:500px;margin:0 0 20px;color:#fff;font-size:clamp(38px,4vw,58px);font-weight:800;line-height:1.08;letter-spacing:-.045em}
.tf-brand-title span{color:var(--tf-orange)}
.tf-brand-copy{max-width:470px;margin:0;color:#aeb8c8;font-size:16px;line-height:1.75}
.tf-brand-footer{display:flex;align-items:center;gap:12px;margin-top:58px;color:#8994a6;font-size:12px;letter-spacing:.04em}
.tf-brand-footer i{color:var(--tf-orange)}
.tf-form-panel{position:relative;display:flex;align-items:center;justify-content:center;padding:56px clamp(28px,7vw,110px);background:linear-gradient(rgba(255,255,255,.88),rgba(255,255,255,.88)),radial-gradient(circle at 80% 15%,#ffead7 0,transparent 34%)}
.tf-form-wrap{width:100%;max-width:460px}
.tf-mobile-logo{display:none;margin-bottom:32px}
.tf-mobile-logo img{max-width:230px;max-height:70px}
.tf-form-heading{margin:0 0 10px;color:var(--tf-ink);font-size:34px;font-weight:800;line-height:1.2;letter-spacing:-.035em}
.tf-form-subtitle{margin:0 0 36px;color:var(--tf-slate);font-size:15px;line-height:1.6}
.tf-login-card{padding:34px;background:#fff;border:1px solid #e8edf3;border-radius:20px;box-shadow:0 24px 65px rgba(15,23,42,.09)}
.tf-login-card .form-group{margin-bottom:24px}
.tf-login-card .control-label{margin-bottom:9px!important;color:#334155;font-size:13px;font-weight:700}
.tf-login-card .form-control{height:52px;padding:12px 15px;color:var(--tf-ink);background:#f8fafc;border:1px solid #dbe2ea;border-radius:10px;box-shadow:none;transition:border-color .2s ease,box-shadow .2s ease,background .2s ease}
.tf-login-card .form-control:focus{background:#fff;border-color:var(--tf-orange);box-shadow:0 0 0 4px rgba(255,121,0,.12)}
.tf-login-card a{color:var(--tf-orange-dark);font-weight:600}
.tf-login-card a:hover,.tf-login-card a:focus{color:#bd5100}
.tf-login-card .checkbox label{color:#64748b;font-size:13px}
.tf-login-card .checkbox input[type=checkbox]:checked+label:before{background-color:var(--tf-orange);border-color:var(--tf-orange)}
.tf-login-button{height:52px;border:0!important;border-radius:10px!important;color:#fff!important;background:linear-gradient(135deg,#ff8a1f,var(--tf-orange-dark))!important;box-shadow:0 12px 24px rgba(255,121,0,.24);font-size:14px;font-weight:800!important;transition:transform .2s ease,box-shadow .2s ease!important}
.tf-login-button:hover,.tf-login-button:focus{transform:translateY(-1px);box-shadow:0 16px 30px rgba(255,121,0,.32)}
.tf-login-card .alert{border:0;border-radius:10px}
@media(max-width:991px){.tf-login-shell{grid-template-columns:1fr}.tf-brand-panel{display:none}.tf-form-panel{min-height:100vh;padding:48px 22px}.tf-mobile-logo{display:block}}
@media(max-width:480px){.tf-form-panel{align-items:flex-start;padding:34px 16px}.tf-form-heading{font-size:29px}.tf-login-card{padding:26px 20px;border-radius:16px}}
</style>

<body class="login_admin">
<main class="tf-login-shell">
    <section class="tf-brand-panel" aria-label="Truefox AI">
        <div class="tf-brand-content">
            <div class="tf-brand-logo"><?php get_dark_company_logo(); ?></div>
            <div class="tf-eyebrow">Intelligent workspace</div>
            <h1 class="tf-brand-title">Turn ambition into <span>impact.</span></h1>
            <p class="tf-brand-copy">One secure place to manage your customers, projects, conversations, and growth.</p>
            <div class="tf-brand-footer"><i class="fa fa-shield" aria-hidden="true"></i><span>Secure access to your Truefox AI workspace</span></div>
        </div>
    </section>

    <section class="tf-form-panel">
        <div class="tf-form-wrap">
            <div class="tf-mobile-logo"><?php get_dark_company_logo(); ?></div>
            <h2 class="tf-form-heading"><?= _l('admin_auth_login_heading'); ?></h2>
            <p class="tf-form-subtitle"><?= _l('welcome_back_sign_in'); ?></p>

            <div class="tf-login-card">
                <?php $this->load->view('authentication/includes/alerts'); ?>
                <?= form_open($this->uri->uri_string()); ?>
                <?= validation_errors('<div class="alert alert-danger text-center">', '</div>'); ?>
                <?php hooks()->do_action('after_admin_login_form_start'); ?>

                <div class="form-group">
                    <label for="email" class="control-label"><?= _l('admin_auth_login_email'); ?></label>
                    <input type="email" id="email" name="email" class="form-control" autocomplete="username" autofocus="1">
                </div>

                <div class="form-group">
                    <span class="tw-inline-flex tw-justify-between tw-items-end tw-w-full tw-mb-3">
                        <label for="password" class="control-label !tw-m-0"><?= _l('admin_auth_login_password'); ?></label>
                        <a href="<?= admin_url('authentication/forgot_password'); ?>"><?= _l('admin_auth_login_fp'); ?></a>
                    </span>
                    <input type="password" id="password" name="password" class="form-control" autocomplete="current-password">
                </div>

                <?php if (show_recaptcha()) { ?>
                <div class="g-recaptcha tw-mb-4" data-sitekey="<?= get_option('recaptcha_site_key'); ?>"></div>
                <?php } ?>

                <div class="form-group">
                    <div class="checkbox checkbox-inline">
                        <input type="checkbox" id="remember" name="remember">
                        <label for="remember"><?= _l('admin_auth_login_remember_me'); ?></label>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-block tf-login-button"><?= _l('admin_auth_login_button'); ?></button>
                <?php hooks()->do_action('before_admin_login_form_close'); ?>
                <?= form_close(); ?>
            </div>
        </div>
    </section>
</main>
</body>
</html>
