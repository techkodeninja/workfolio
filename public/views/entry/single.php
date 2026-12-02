<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<header class="entry__header">
		<?php Backdrop\Theme\Entry\display_title( [ 'class' => 'entry__title' ] ); ?>
		<div class="entry__metadata">
			<?php Backdrop\Theme\Entry\display_date(); ?>
			<?php Backdrop\Theme\Entry\display_author( [ 'before' => Workfolio\sep() ] ); ?>
			<?php Backdrop\Theme\Entry\display_comments_link( [ 'before' => Workfolio\sep() ] ); ?>
		</div>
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
	<footer class="entry__terms">
		<?php Backdrop\Theme\Entry\display_terms( [
			// Translators: %s is the category list.
			'text'     => __( 'Posted in %s', 'workfolio' ),
			'taxonomy' => 'category',
		] ); ?>
		<?php Backdrop\Theme\Entry\display_terms( [
			// Translators: %s is the tag list.
			'text'     => __( 'Tagged %s', 'workfolio' ),
			'taxonomy' => 'post_tag',
			'before'   => Workfolio\sep(),
		] ); ?>
	</footer>
</article>
<?php the_post_navigation(); ?>
