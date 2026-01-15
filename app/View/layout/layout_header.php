<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="Default-Style" content="text/css" />
    <meta name="robots" content="noindex, nofollow, noarchive" />
    <meta name="GOOGLEBOT" content="nosnippet" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!--[if IE]><link rel="stylesheet" href="theme/css/main_ie.css" type="text/css" /><![endif]-->
    <link href="/theme/css/main.css" rel="stylesheet" type="text/css" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.css" />
	<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.umd.js"></script>

	<link rel="icon" type="image/png" href="/assets/img/favicon/favicon-96x96.png" sizes="96x96" />
	<link rel="icon" type="image/svg+xml" href="/assets/img/favicon/favicon.svg" />
	<link rel="shortcut icon" href="/assets/img/favicon/favicon.ico" />
	<link rel="apple-touch-icon" sizes="180x180" href="/assets/img/favicon/apple-touch-icon.png" />
	<meta name="apple-mobile-web-app-title" content="SDL GmbH" />
	<link rel="manifest" href="/assets/img/favicon/site.webmanifest" />
  <title><?= isset($title) ? htmlspecialchars($title) : 'Fleet CMS' ?></title>
    <script>
      $(function(){
        $('.menu-toggle').click(function(){
          $('body').toggleClass('menu-open');
        });
      });
    </script>
    <script>
      $(document).ready(function() {
        $("a#example2").fancybox({
          'overlayShow' : false,
          'transitionIn' : 'elastic',
          'transitionOut' : 'elastic'
        });
      });
    </script>
</head>
<body id="minwidth-body content">
    <div id="border-top" class="h_blue">
        <span class="logo"></span>
        <span class="title">SDL Service & Dienstleistungs GmbH
</span>
    </div>
    <div id="header-box">
	<?php
		require __DIR__ . '/layout_navbar.php';
	?>
    </div>
    <div id="content-box">
        <div id="element-box">
            <div class="m">
                <div class="adminform">
