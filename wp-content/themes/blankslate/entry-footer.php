<footer class="entry-footer">
<?php 
	$permalink = get_permalink();
	$bptitle = get_the_title();
	if(is_home()){ echo 
	'<ul class="social">
				<li><a class="fb-share" href="https://www.facebook.com/sharer/sharer.php?u='.$permalink.'" target="_blank"><i class="fa fa-facebook"></i></a></li>
				<li><a class="twitter-share" href="https://twitter.com/intent/tweet?url='.$permalink.'&text='.$bptitle.'" target="_blank"><i class="fa fa-twitter"></i></a></li>
				<li><a href="mailto:?Subject='.$bptitle.'&body='.$permalink.'" target="_blank"><i class="fa fa-envelope"></i></a></li>
				<li><a class="tooltip" href="#"><input type="text" class="tooltipvalue" value="'.$permalink.'"></input><span class="tooltiptext" id="myTooltip">Copied to clipboard</span><i class="fa fa-link"></i></a></li>
			</ul>'; } ?>
<?php #if ( comments_open() ) { echo '<span class="meta-sep">|</span> <span class="comments-link"><a href="' . get_comments_link() . '">' . sprintf( __( 'Comments', 'blankslate' ) ) . '</a></span>';} ?>
</footer> 