<section class="entry-meta">
	<span class="entry-date"><?php the_time( get_option( 'date_format' ) ); ?></span>
	<span class="meta-sep"><?php if( has_category() ){ echo '|'; }; ?></span>
	<span class="cat-links"><?php the_category( ', ' ); ?></span>
	<span class="meta-sep"><?php if( has_tag() ){ echo '|'; }; ?></span>
	<span class="tag-links"><?php the_tags(); ?></span>
</section>