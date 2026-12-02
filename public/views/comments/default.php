<?php
if ( post_password_required() ) {
	return;
}
?>

<?php if ( have_comments() || comments_open() ) { ?>
	<section id="comments" class="comments-area">
		<?php if ( have_comments() ) { ?>
			<h2 class="comments-area__title">
				<?php $count = get_comments_number(); ?>
				<?php
				if ( '1' === $count ) {
					printf( esc_html_x( 'One Comment', 'comments title', 'workfolio' ) );
				} else {
					// Translators: 1 = counts.
					printf( _nx( '%1$s Comment', '%1$s Comments', absint( $count ), 'comments title', 'workfolio' ), number_format_i18n( $count ) ); // phpcs:ignore
				}
				?>
			</h2>
		<?php } ?>
		<ol class="comments-area__list">
			<?php
			wp_list_comments( [
				'avatar_size' => 60,
				'callback'    => function( $comment, $args, $depth ) {
					Backdrop\View\display( 'comment', Backdrop\Theme\Comment\hierarchy(), compact( 'comment', 'args', 'depth' ) );
				}
			] );
			?>
		</ol>
		<?php if ( get_comment_pages_count() > 1 && get_option( 'page_comments' ) ) { ?>
			<nav id="comment-nav-below" class="comments-area__navigation" aria-label="<?php esc_attr_e( 'Comments', 'workfolio' ); ?>">
				<div class="comments-area__previous"><?php previous_comments_link( esc_html__( '&larr; Older Comments', 'workfolio' ) ); ?></div>
				<div class="comments-area__next"><?php next_comments_link( esc_html__( 'Newer Comments &rarr;', 'workfolio' ) ); ?></div>
			</nav>
		<?php } ?>
		<?php if ( ! comments_open() ) : ?>
			<p class="comments-closed"><?php esc_html_e( 'Comments are closed.', 'workfolio' ); ?></p>
		<?php endif; ?>
		<?php comment_form(); ?>
	</section>
<?php } ?>
