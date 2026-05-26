<!doctype html>
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<?php echo mxGetMeta(); ?>
	<link href="<?php echo UPLOADURL; ?>/setting/<?php echo $MXSETTINGS['FAVICON']; ?>" rel="SHORTCUT ICON" type="images/icon" />
	<link rel="stylesheet" type="text/css" href="<?php echo mxGetUrl(SITEURL . '/css/style.css'); ?>" />
	<script language="javascript" type="text/javascript" src="<?php echo mxGetUrl(SITEURL . '/'.LIBDIR.'/js/jquery-3.3.1.min.js'); ?>"></script>
	<script language="javascript" type="text/javascript" src="<?php echo mxGetUrl(COREURL . '/config.js.php', getJsVars()); ?>"></script>
	<script language="javascript" type="text/javascript" src="<?php echo mxGetUrl(COREURL . '/js/dialog.inc.js'); ?>"></script>
	<script language="javascript" type="text/javascript" src="<?php echo mxGetUrl(COREURL . '/js/common.inc.js'); ?>"></script>
	<script language="javascript" type="text/javascript" src="<?php echo mxGetUrl(COREURL . '/js/validate.inc.js'); ?>"></script>
	<script language="javascript" type="text/javascript" src="<?php echo mxGetUrl(COREURL . '/js/form.inc.js'); ?>"></script>
	<script language="javascript" type="text/javascript" src="<?php echo mxGetUrl(SITEURL . '/inc/js/site.inc.js'); ?>"></script>
</head>

<body>
	<header>
		<h1><?php echo realpath(__DIR__) . "/" . basename(__FILE__); ?></h1>
	</header>
	<?php
	echo "<pre>" . htmlentities(print_r($TPL, true)) . "</pre>";
	?>