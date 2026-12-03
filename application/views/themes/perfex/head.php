<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="<?= e($locale); ?>">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<?php
	$pageTitle = trim(strip_tags($title ?? 'Client Portal'));
	$metaTitle = stripos($pageTitle, APP_META_BRAND) !== false
		? $pageTitle
		: $pageTitle . ' | ' . APP_META_BRAND;
	?>
	<title><?= e($metaTitle); ?></title>
	<meta name="description" content="<?= e(APP_META_DESCRIPTION); ?>">
	<meta name="keywords" content="<?= e(APP_META_KEYWORDS); ?>">
	<meta name="author" content="<?= e(APP_META_BRAND); ?>">
	<meta property="og:type" content="website">
	<meta property="og:site_name" content="<?= e(APP_META_BRAND); ?>">
	<meta property="og:title" content="<?= e($metaTitle); ?>">
	<meta property="og:description" content="<?= e(APP_META_DESCRIPTION); ?>">
	<meta property="og:image" content="<?= e(base_url('uploads/company/truefoxaiinc-full-logo.webp')); ?>">
	<meta name="twitter:card" content="summary">
	<meta name="twitter:title" content="<?= e($metaTitle); ?>">
	<meta name="twitter:description" content="<?= e(APP_META_DESCRIPTION); ?>">
	<meta name="twitter:image" content="<?= e(base_url('uploads/company/truefoxaiinc-full-logo.webp')); ?>">
	<?= compile_theme_css(); ?>
	<script
		src="<?= base_url('assets/plugins/jquery/jquery.min.js'); ?>">
	</script>
	<?php app_customers_head(); ?>
</head>

<body
	class="customers <?= strtolower($this->agent->browser()); ?><?= is_mobile() ? ' mobile' : ''; ?><?= isset($bodyclass) ? ' ' . $bodyclass : ''; ?>"
	<?= $isRTL == 'true' ? 'dir="rtl"' : ''; ?>>

	<?php hooks()->do_action('customers_after_body_start'); ?>
