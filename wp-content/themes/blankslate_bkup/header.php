<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>" />
<meta name="viewport" content="width=device-width" />
<link rel="stylesheet" type="text/css" href="<?php echo get_stylesheet_uri(); ?>" />
<?php wp_head(); ?>
<link type="text/css" media="all" href="/wp-includes/css/ammap.css" rel="stylesheet" />
<script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
<script>
  (adsbygoogle = window.adsbygoogle || []).push({
    google_ad_client: "ca-pub-2627269971244338",
    enable_page_level_ads: true
  });
</script>
</head>
<body <?php body_class(); ?>>
<div id="wrapper" class="hfeed">
<header id="header" role="banner">
<section id="branding">
	
	<div id="brandingdiv">
		<img id="brandlogo" src="/wp-content/uploads/2018/03/logowhite.png"/>
		<div id="brandnamediv">
<div id="site-title"><?php if ( is_front_page() || is_home() || is_front_page() && is_home() ) { echo '<h1>'; } ?><a href="<?php echo esc_url( home_url( '/' ) ); ?>" title="<?php echo esc_html( get_bloginfo( 'name' ) ); ?>" rel="home"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></a><?php if ( is_front_page() || is_home() || is_front_page() && is_home() ) { echo '</h1>'; } ?></div>
<div id="site-description"><?php bloginfo( 'description' ); ?></div>
		</div>
	</div>
	<div id="mobilemenu" ><i id="mobilemenuicon" class="fa fa-bars"></i></div>
	<?php wp_nav_menu( array( 'theme_location' => 'main-menu' ) ); ?>
</section>
<nav id="menu" role="navigation">

<div id="search">
<?php # get_search_form(); ?>
	<ul class="social">
		<li><a href="https://fb.me/baepacking/" target="_blank"><i class="fa fa-facebook"></i></a></li>
		<li><a href="https://www.instagram.com/baepacking/" target="_blank"><i class="fa fa-instagram"></i></a></li>
		<li><a href="https://www.youtube.com/channel/UCkgdywiXE5KxtPWF53_VVKg?view_as=subscriber" target="_blank"><i class="fa fa-youtube-play"></i></a></li>
	</ul>
	<form role="search" method="get" id="searchform" class="searchform" action="https://www.baepacking.com/">
		<div><i id="searchicon" class="fa fa-search"></i>
			<input type="text" name="s" id="s" value="Search" onfocus="if (this.value == 'Search') this.value = '';" onblur="if (this.value == '') this.value = 'Search';">
		</div>
	</form>
</div>
</nav>
	<div id="headerbg"></div>
</header>
<div id="container">