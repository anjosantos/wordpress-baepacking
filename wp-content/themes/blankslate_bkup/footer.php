<div class="clear"></div>
</div>
<footer id="footer" role="contentinfo">
<div id="mainfooter">
	<div id="brandingdiv">
		<img id="medbrandlogo" src="/wp-content/uploads/2018/03/logoblue.png"/>
		
		<div id="site-title"><?php if ( is_front_page() || is_home() || is_front_page() && is_home() ) { echo '<h1>'; } ?><a href="<?php echo esc_url( home_url( '/' ) ); ?>" title="<?php echo esc_html( get_bloginfo( 'name' ) ); ?>" rel="home"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></a><?php if ( is_front_page() || is_home() || is_front_page() && is_home() ) { echo '</h1>'; } ?></div>
		<div id="site-description"><?php bloginfo( 'description' ); ?></div>
	</div>
	
	<div id="copyright">
		<div class="footer-nav-menu">
			<ul id="menu-footer" class="menu">
				<li>
					<a href="/about">ABOUT</a>
				</li>
				<li>
					<a href="/blog">BLOG</a>
				</li>
				<li>
					<a id="footercontactus" href="/contact">Contact Us</a>
				</li>
			</ul>
		</div>
	<ul class="social">
		<li><a href="https://fb.me/baepacking/" target="_blank"><i class="fa fa-facebook"></i></a></li>
		<li><a href="https://www.instagram.com/baepacking/" target="_blank"><i class="fa fa-instagram"></i></a></li>
		<li><a href="https://www.youtube.com/channel/UCkgdywiXE5KxtPWF53_VVKg?view_as=subscriber" target="_blank"><i class="fa fa-youtube-play"></i></a></li>
	</ul>
	<div>
		<?php echo sprintf( __( '%1$s %2$s %3$s. ALL RIGHTS RESERVED.', 'blankslate' ), 'COPYRIGHT &copy;', strtoupper(esc_html( get_bloginfo( 'name' ) )), date( 'Y' ) ); ?></div> 	  <div><?php echo sprintf( __( ' WEBSITE BY: %1$s.', 'blankslate' ), '<a href="https://www.anjosantos.com/">CBAS</a>' ); ?></div>
	</div>
	<div class="clear"></div>
</div>
	<?php echo do_shortcode( '[instagram-feed]' );?>
</footer>
</div>
<?php wp_footer(); ?>

<script type='text/javascript' src='//www.amcharts.com/lib/3/ammap.js?ver=1.1.6'></script>
<script type='text/javascript' src='//www.amcharts.com/lib/3/maps/js/philippinesLow.js?ver=1.1.6'></script>
<script>
	var isHome = jQuery("body").hasClass("home");
	var isCategory = jQuery("body").hasClass("category");
	var isTag = jQuery("body").hasClass("tag");
	var isBlog = jQuery("body").hasClass("blog");
	var isError = jQuery("body").hasClass("error404");
	var isSearch = jQuery("body").hasClass("search");
	jQuery(document).ready(function(){
		jQuery("#mobilemenu").click(function(e){
			jQuery("div.menu-primary-menu-container").slideToggle();
			jQuery("ul.social").slideToggle("fast", function() {
			  	var visibility = jQuery("ul.social").css("display");
				var scrollPos = jQuery(document).scrollTop();
				var windowwidth = jQuery(window).width();
				if(isCategory == false && isTag == false && isBlog == false && isError == false && isSearch == false){
					if(isHome && windowwidth < 768){
					}else{
						if(visibility == "none" && scrollPos==0){
							jQuery('#headerbg').css('opacity','0');
						}else{
							jQuery('#headerbg').css('opacity','1');
						}
					}
				}
			});
		});
		//About button
		jQuery(".homebanneraboutbtn a").click(function(e){
			jQuery('html, body').animate({
				scrollTop: jQuery("#aboutsection").offset().top - 79
			}, 2000);
		});
		jQuery( window ).scroll(function() {
			var scrollPos = jQuery(document).scrollTop();
		  
			if(isCategory == false && isTag == false && isBlog == false && isError == false && isSearch == false){
				if(scrollPos>0){
					jQuery('#headerbg').css('opacity','1');
				}else{
					var windowwidth = jQuery(window).width();
					var visibility = jQuery("div.menu-primary-menu-container").css("display");
					if(isHome && windowwidth < 768){
					}else{
						if(windowwidth > 875){
						   jQuery('#headerbg').css('opacity','0');
						}else{
							if(visibility == "none"){
								jQuery('#headerbg').css('opacity','0');
							}
						}
					}
				}
			}
		});
		//CATEGORY/TAGS SECTION
		jQuery("body.category .as-half").click(function(e) {
			jQuery(this).find('.entry-title a')[0].click();
		});
		
		jQuery("body.tag .as-half").click(function(e) {
			jQuery(this).find('.entry-title a')[0].click();
		});
		
		//Copy Clipboard logic
		jQuery('.tooltip').click(function(e) {
			e.preventDefault();
			jQuery(this).children('.tooltiptext').show().delay(1500).fadeOut();
			jQuery(this).children('.tooltipvalue').select();
			document.execCommand("Copy");
		});
		
		//Image Styles in Post
		jQuery('body.single section.entry-content img').parent().addClass('anchorimg');
		jQuery('body.single section.entry-content img.size-full').parent().addClass('size-full');
		jQuery('body.single section.entry-content img.size-large').parent().addClass('size-large');
		jQuery('body.single section.entry-content img.size-medium').parent().addClass('size-medium');
		jQuery('body.single section.entry-content p').has('img').addClass('phasimage');
	});
	
</script>
</body>
</html>