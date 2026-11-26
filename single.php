<?php
/**
 * Single blog post.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	if ( mh_is_elementor_page() ) {
		the_content();
		continue;
	}
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
		<header class="border-b border-outline-variant/30">
			<div class="max-w-4xl mx-auto px-5 md:px-8 pt-6 pb-10 md:pb-14 text-center">
				<?php mh_breadcrumb( 'mb-8 justify-center' ); ?>
				<span class="font-label-md text-label-md text-secondary uppercase tracking-widest"><?php echo esc_html( get_the_date() ); ?></span>
				<h1 class="font-headline-lg text-headline-lg-mobile md:text-headline-lg text-primary mt-3"><?php the_title(); ?></h1>
			</div>
		</header>
		<div class="max-w-4xl mx-auto px-5 md:px-8 py-12 md:py-16">
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="mb-10 rounded-xl overflow-hidden"><?php the_post_thumbnail( 'mh-banner', array( 'class' => 'w-full h-auto' ) ); ?></div>
			<?php endif; ?>
			<div class="mh-prose mx-auto max-w-3xl">
				<?php
				the_content();
				wp_link_pages();
				?>
			</div>
			<?php
			if ( comments_open() || get_comments_number() ) {
				echo '<div class="max-w-3xl mx-auto mt-16">';
				comments_template();
				echo '</div>';
			}
			?>
		</div>
	</article>
	<?php
endwhile;

get_footer();
