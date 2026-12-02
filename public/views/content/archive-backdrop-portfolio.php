<?php
/**
 * Portfolio archive template.
 *
 * The portfolio index, like luthemes.com/portfolio: just the grid of
 * themes with the caption overlaid on each screenshot, and pagination.
 * No heading and no sidebar.
 *
 * @package   Workfolio
 * @author    Benjamin Lu <benlumia007@gmail.com>
 * @copyright 2026 Benjamin Lu
 * @license   https://www.gnu.org/licenses/gpl-2.0.html
 * @link      https://luthemes.com/portfolio/workfolio
 */
?>

<div id="content" class="<?php echo esc_attr( Workfolio\content_class() ); ?>">
	<main id="main" class="app-main">
		<?php if ( have_posts() ) : ?>
			<ul class="grid grid--3">
				<?php while ( have_posts() ) : the_post(); ?>
					<li class="landing-portfolio__item">
						<?php if ( has_post_thumbnail() ) : ?>
							<?php the_post_thumbnail( 'large' ); ?>
						<?php endif; ?>
						<div class="landing-portfolio__caption">
							<h2 class="landing-portfolio__title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h2>
							<?php $type = get_post_meta( get_the_ID(), 'portfolio_type', true ); ?>
							<?php if ( $type ) : ?>
								<span class="landing-portfolio__type"><?php echo esc_html( $type ); ?></span>
							<?php endif; ?>
						</div>
					</li>
				<?php endwhile; ?>
			</ul>
			<?php Backdrop\View\display( 'nav/pagination', 'posts' ); ?>
		<?php else : ?>
			<?php Backdrop\View\display( 'entry', 'none' ); ?>
		<?php endif; ?>
	</main>
</div>
