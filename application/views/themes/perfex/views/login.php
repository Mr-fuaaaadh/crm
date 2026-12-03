<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<style>
.customers.authentication .header{margin-bottom:0;border:0;box-shadow:0 1px 0 rgba(15,23,42,.08)}
.tf-client-login{display:grid;grid-template-columns:1fr 1fr;min-height:620px;margin:38px 0 54px;background:#fff;border:1px solid #e7ebf0;border-radius:24px;box-shadow:0 24px 70px rgba(15,23,42,.11);overflow:hidden}
.tf-client-visual{position:relative;display:flex;align-items:center;padding:60px;background:radial-gradient(circle at 10% 10%,rgba(255,121,0,.28),transparent 38%),linear-gradient(145deg,#111827,#0b0f17);overflow:hidden}
.tf-client-visual:after{content:"";position:absolute;width:360px;height:360px;right:-210px;bottom:-210px;border:1px solid rgba(255,121,0,.32);border-radius:50%}
.tf-client-message{position:relative;z-index:1;max-width:450px}
.tf-client-kicker{display:inline-block;margin-bottom:18px;color:#ff9a3d;font-size:12px;font-weight:800;letter-spacing:.15em;text-transform:uppercase}
.tf-client-title{margin:0 0 20px;color:#fff;font-size:44px;font-weight:800;line-height:1.1;letter-spacing:-.04em}
.tf-client-title span{color:#ff7900}
.tf-client-copy{margin:0;color:#aeb8c8;font-size:16px;line-height:1.75}
.tf-client-points{display:grid;gap:14px;margin:38px 0 0;padding:0;list-style:none;color:#d7dde7}
.tf-client-points li{display:flex;align-items:center;gap:12px}
.tf-client-points i{display:inline-grid;place-items:center;width:25px;height:25px;color:#ff7900;background:rgba(255,121,0,.13);border-radius:50%}
.tf-client-form-side{display:flex;align-items:center;justify-content:center;padding:54px clamp(35px,5vw,72px)}
.tf-client-form-wrap{width:100%;max-width:420px}
.tf-client-heading{margin:0 0 9px;color:#111827;font-size:32px;font-weight:800;letter-spacing:-.03em}
.tf-client-subtitle{margin:0 0 32px;color:#64748b;line-height:1.6}
.tf-client-form .form-group{margin-bottom:22px}
.tf-client-form label{margin-bottom:9px;color:#334155;font-size:13px;font-weight:700}
.tf-client-form .form-control,.tf-client-form .bootstrap-select>.dropdown-toggle{height:52px;padding:12px 15px;background:#f8fafc;border:1px solid #dbe2ea;border-radius:10px;box-shadow:none}
.tf-client-form .form-control:focus{background:#fff;border-color:#ff7900;box-shadow:0 0 0 4px rgba(255,121,0,.12)}
.tf-client-submit{height:52px;border:0!important;border-radius:10px!important;background:linear-gradient(135deg,#ff8a1f,#e96500)!important;box-shadow:0 12px 24px rgba(255,121,0,.24);font-weight:800!important}
.tf-client-submit:hover,.tf-client-submit:focus{box-shadow:0 16px 30px rgba(255,121,0,.32)}
.tf-client-register{height:48px;padding-top:13px!important;border-radius:10px!important}
.tf-client-forgot{display:inline-block;margin-top:14px;color:#e96500!important;font-weight:600}
.tf-client-form .checkbox label{color:#64748b;font-weight:500}
@media(max-width:991px){.tf-client-login{grid-template-columns:1fr;margin:24px 0 40px}.tf-client-visual{padding:44px}.tf-client-title{font-size:36px}.tf-client-points{display:none}.tf-client-form-side{padding:46px 32px}}
@media(max-width:600px){.tf-client-login{margin:16px -8px 30px;border-radius:16px}.tf-client-visual{display:none}.tf-client-form-side{padding:38px 22px}.tf-client-heading{font-size:28px}}
</style>

<div class="col-md-12">
    <div class="tf-client-login">
        <section class="tf-client-visual">
            <div class="tf-client-message">
                <div class="tf-client-kicker">Truefox AI Client Portal</div>
                <h1 class="tf-client-title">Welcome to your <span>workspace.</span></h1>
                <p class="tf-client-copy">Stay connected with your projects, documents, invoices, and support—all in one secure place.</p>
                <ul class="tf-client-points">
                    <li><i class="fa fa-check"></i><span>Track projects and important updates</span></li>
                    <li><i class="fa fa-check"></i><span>Access documents and invoices securely</span></li>
                    <li><i class="fa fa-check"></i><span>Keep every conversation organized</span></li>
                </ul>
            </div>
        </section>

        <section class="tf-client-form-side">
            <div class="tf-client-form-wrap">
                <h2 class="tf-client-heading">
                    <?= _l(get_option('allow_registration') == 1 ? 'clients_login_heading_register' : 'clients_login_heading_no_register'); ?>
                </h2>
                <p class="tf-client-subtitle">Enter your details to access your account.</p>

                <?= form_open($this->uri->uri_string(), ['class' => 'login-form tf-client-form']); ?>
                <?php hooks()->do_action('clients_login_form_start'); ?>

                <?php if (! is_language_disabled()) { ?>
                <div class="form-group">
                    <label for="language" class="control-label"><?= _l('language'); ?></label>
                    <select name="language" id="language" class="form-control selectpicker"
                        onchange="change_contact_language(this)"
                        data-none-selected-text="<?= _l('dropdown_non_selected_tex'); ?>" data-live-search="true">
                        <?php $selected = (get_contact_language() != '') ? get_contact_language() : get_option('active_language'); ?>
                        <?php foreach ($this->app->get_available_languages() as $availableLanguage) { ?>
                        <option value="<?= e($availableLanguage); ?>" <?= ($availableLanguage == $selected) ? 'selected' : '' ?>>
                            <?= e(ucfirst($availableLanguage)); ?>
                        </option>
                        <?php } ?>
                    </select>
                </div>
                <?php } ?>

                <div class="form-group">
                    <label for="email"><?= _l('clients_login_email'); ?></label>
                    <input type="email" autofocus="true" class="form-control" name="email" id="email" autocomplete="username">
                    <?= form_error('email'); ?>
                </div>

                <div class="form-group">
                    <label for="password"><?= _l('clients_login_password'); ?></label>
                    <input type="password" class="form-control" name="password" id="password" autocomplete="current-password">
                    <?= form_error('password'); ?>
                </div>

                <?php if (show_recaptcha_in_customers_area()) { ?>
                <div class="g-recaptcha tw-mb-4" data-sitekey="<?= get_option('recaptcha_site_key'); ?>"></div>
                <?= form_error('g-recaptcha-response'); ?>
                <?php } ?>

                <div class="checkbox">
                    <input type="checkbox" name="remember" id="remember">
                    <label for="remember"><?= _l('clients_login_remember'); ?></label>
                </div>

                <div class="form-group tw-mt-6">
                    <button type="submit" class="btn btn-primary btn-block tf-client-submit">
                        <?= _l('clients_login_login_string'); ?>
                    </button>
                    <?php if (get_option('allow_registration') == 1) { ?>
                    <a href="<?= site_url('authentication/register'); ?>" class="btn btn-default btn-block tf-client-register">
                        <?= _l('clients_register_string'); ?>
                    </a>
                    <?php } ?>
                </div>

                <div class="text-center">
                    <a href="<?= site_url('authentication/forgot_password'); ?>" class="tf-client-forgot">
                        <?= _l('customer_forgot_password'); ?>
                    </a>
                </div>
                <?php hooks()->do_action('clients_login_form_end'); ?>
                <?= form_close(); ?>
            </div>
        </section>
    </div>
</div>
