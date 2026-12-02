<li id="comment-<?php comment_ID(); ?>" <?php comment_class( 'comment--callback', $data->comment ); ?>>

	<header class="comment-meta">
		<?php Backdrop\Theme\Comment\display_parent_link( [
			// Translators: %s is the parent comment link.
			'text'   => __( 'In reply to %s', 'workfolio' ),
			'depth'  => 3,
			'class'  => 'comment__parent-link',
			'after'  => '<br />',
		] ) ?>

		<?php echo get_avatar( $data->comment, $data->args['avatar_size'], '', '', [
			'class' => 'comment__avatar'
		] ) ?>

		<?php Backdrop\Theme\Comment\display_author_link( [
			'class' => 'comment-author-link',
			'after' => '<br />',
		] ) ?>

		<?php
		Backdrop\Theme\Comment\display_permalink( [
			'text' => Backdrop\Theme\Comment\render_date()
		] );
		?>
		<?php Backdrop\Theme\Comment\display_edit_link( [ 'before' => Workfolio\sep() ] ) ?>
		<?php Backdrop\Theme\Comment\display_reply_link( [ 'before' => Workfolio\sep(), 'depth' => $data->depth, 'max_depth' => $data->args['max_depth'] ] ) ?>
	</header>

	<div class="comment-content">

		<?php if ( ! Backdrop\Theme\Comment\is_approved( $data->comment ) ) : ?>

			<p class="comment-moderation">
				<?php esc_html_e( 'Your comment is awaiting moderation.', 'workfolio' ) ?>
			</p>

		<?php endif ?>

		<?php comment_text( $data->comment ) ?>
	</div>

<?php /* No closing </li> is needed.  ClassicPress will know where to add it. */ ?>
