<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<header class="entry__header">
		<?php Backdrop\Theme\Entry\display_title( [ 'class' => 'entry__title' ] ); ?>
	</header>
	<?php if ( has_post_thumbnail() ) : ?>
		<figure class="entry__thumbnail">
			<?php the_post_thumbnail( Workfolio\Tools\Mod::get( 'theme_content_feature_image', Workfolio\Tools\Mod::fallback( 'featured_image_size' ) ) ); ?>
		</figure>
	<?php endif; ?>
	<div class="entry__content">
		<?php the_content(); ?>
		<?php Backdrop\View\display( 'nav/pagination', 'post' ); ?>
	</div>
</article>
