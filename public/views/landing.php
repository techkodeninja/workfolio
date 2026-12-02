<?php
/**
 * Landing page template.
 *
 * Template Name: Landing
 *
 * The home page, like luthemes.com: a hero with the page title and intro
 * over the header image, the flagship theme, then the portfolio grid and
 * the latest posts.
 *
 * The hero shows the page content up to the first heading. The flagship is
 * the portfolio item linked in that heading, with its screenshot, type and
 * links; the Download and GitHub buttons are built from the item's slug.
 *
 * @package   Workfolio
 * @author    Benjamin Lu <benlumia007@gmail.com>
 * @copyright 2026 Benjamin Lu
 * @license   https://www.gnu.org/licenses/gpl-2.0.html
 * @link      https://luthemes.com/portfolio/workfolio
 */

// Access the view template engine.
$engine = Backdrop\App::resolve( Backdrop\View\Engine::class );

// Load header/* template.
$engine->display( 'header', Backdrop\Template\Hierarchy\hierarchy() );
?>

<?php while ( have_posts() ) : the_post(); ?>
	<?php
	$content = get_the_content();

	// The hero is the page title and everything before the first heading.
	$intro = strstr( $content, '<h2', true );
	if ( false === $intro ) {
		$intro = $content;
	}

	// The flagship is the portfolio item linked in the first heading.
	$flagship = null;
	if ( preg_match( '/<h2[^>]*>\s*<a[^>]*href="([^"]+)"[^>]*>(.*?)<\/a>\s*<\/h2>/is', $content, $match ) ) {
		$slug = basename( untrailingslashit( wp_parse_url( $match[1], PHP_URL_PATH ) ) );
		$item = $slug ? get_page_by_path( $slug, OBJECT, 'backdrop-portfolio' ) : null;

		if ( $item ) {
			// The description is the first paragraph after the heading.
			$desc  = '';
			$after = strstr( $content, $match[0] );
			if ( $after && preg_match( '/<p>(.*?)<\/p>/is', substr( $after, strlen( $match[0] ) ), $d ) ) {
				$desc = $d[1];
			}

			$flagship = [
				'post'  => $item,
				'title' => wp_strip_all_tags( $match[2] ),
				'type'  => get_post_meta( $item->ID, 'portfolio_type', true ),
				'desc'  => $desc,
				'url'   => get_permalink( $item ),
				'slug'  => $slug,
			];
		}
	}

	$hero_image = get_header_image();
	?>

	<section class="landing-hero"<?php if ( $hero_image ) : ?> style="background-image: url( <?php echo esc_url( $hero_image ); ?> );"<?php endif; ?>>
		<div class="container">
			<h1 class="landing-hero__title"><?php the_title(); ?></h1>
			<div class="landing-hero__intro">
				<?php echo apply_filters( 'the_content', $intro ); ?>
			</div>
		</div>
	</section>

	<?php if ( $flagship ) : ?>
		<section class="landing-flagship section--muted" aria-labelledby="landing-flagship-title">
			<div class="container">
				<div class="grid grid--2">
					<?php if ( has_post_thumbnail( $flagship['post'] ) ) : ?>
						<figure class="landing-flagship__thumbnail">
							<a href="<?php echo esc_url( $flagship['url'] ); ?>">
								<?php echo get_the_post_thumbnail( $flagship['post'], 'large' ); ?>
							</a>
						</figure>
					<?php endif; ?>
					<div class="landing-flagship__content">
						<span class="badge badge--large"><?php esc_html_e( 'Flagship Theme', 'workfolio' ); ?></span>
						<h2 id="landing-flagship-title" class="landing-flagship__title"><?php echo esc_html( $flagship['title'] ); ?></h2>
						<?php if ( $flagship['type'] ) : ?>
							<span class="landing-flagship__type"><?php echo esc_html( $flagship['type'] ); ?></span>
						<?php endif; ?>
						<?php if ( $flagship['desc'] ) : ?>
							<p class="landing-flagship__description"><?php echo wp_kses_post( $flagship['desc'] ); ?></p>
						<?php endif; ?>
						<div class="buttons landing-flagship__actions">
							<a class="button button--primary" href="<?php echo esc_url( $flagship['url'] ); ?>"><?php esc_html_e( 'View Theme', 'workfolio' ); ?></a>
							<a class="button" href="<?php echo esc_url( 'https://directory.classicpress.net/themes/' . $flagship['slug'] ); ?>"><?php esc_html_e( 'Download', 'workfolio' ); ?></a>
							<a class="button" href="<?php echo esc_url( 'https://github.com/luthemes/' . $flagship['slug'] ); ?>"><?php esc_html_e( 'GitHub', 'workfolio' ); ?></a>
						</div>
					</div>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<div id="content" class="app-content container">
		<main id="main" class="app-main">

			<?php
			$portfolio = new WP_Query( [
				'post_type'      => 'backdrop-portfolio',
				'posts_per_page' => -1,
				'no_found_rows'  => true,
			] );

			if ( $portfolio->have_posts() ) : ?>
				<section class="landing__section" aria-labelledby="landing-portfolio-title">
					<header class="section-header">
						<h2 id="landing-portfolio-title" class="section-header__title"><?php esc_html_e( 'Portfolio', 'workfolio' ); ?></h2>
						<span class="section-header__description"><?php esc_html_e( 'Some of our latest works!', 'workfolio' ); ?></span>
					</header>
					<ul class="grid grid--3">
						<?php while ( $portfolio->have_posts() ) : $portfolio->the_post(); ?>
							<li class="landing-portfolio__item">
								<?php if ( has_post_thumbnail() ) : ?>
									<?php the_post_thumbnail( 'large' ); ?>
								<?php endif; ?>
								<div class="landing-portfolio__caption">
									<h3 class="landing-portfolio__title">
										<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
									</h3>
									<?php $type = get_post_meta( get_the_ID(), 'portfolio_type', true ); ?>
									<?php if ( $type ) : ?>
										<span class="landing-portfolio__type"><?php echo esc_html( $type ); ?></span>
									<?php endif; ?>
								</div>
							</li>
						<?php endwhile; ?>
						<?php wp_reset_postdata(); ?>
					</ul>
				</section>
			<?php endif; ?>

			<?php
			$latest = new WP_Query( [
				'posts_per_page' => 3,
				'no_found_rows'  => true,
			] );

			if ( $latest->have_posts() ) : ?>
				<section class="landing__section" aria-labelledby="landing-posts-title">
					<header class="section-header">
						<h2 id="landing-posts-title" class="section-header__title"><?php esc_html_e( 'Latest Posts', 'workfolio' ); ?></h2>
						<span class="section-header__description"><?php esc_html_e( 'News, releases, and thoughts on ClassicPress.', 'workfolio' ); ?></span>
					</header>
					<ul class="grid grid--3">
						<?php while ( $latest->have_posts() ) : $latest->the_post(); ?>
							<li>
								<article class="card">
									<h3 class="landing-posts__title">
										<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
									</h3>
									<div class="landing-posts__date"><?php echo esc_html( get_the_date() ); ?></div>
									<div class="landing-posts__excerpt"><?php the_excerpt(); ?></div>
								</article>
							</li>
						<?php endwhile; ?>
						<?php wp_reset_postdata(); ?>
					</ul>
					<p class="landing-posts__more">
						<a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>"><?php esc_html_e( 'View all posts', 'workfolio' ); ?></a>
					</p>
				</section>
			<?php endif; ?>

		</main>
	</div>
<?php endwhile; ?>

<?php
// Load footer/* template.
$engine->display( 'footer', Backdrop\Template\Hierarchy\hierarchy() );
