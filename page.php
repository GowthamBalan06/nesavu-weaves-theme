<?php
/**
 * Default page template.
 *
 * - Pages built with Elementor render full width (Elementor controls the layout).
 * - Cart, Checkout, My Account and Wishlist pages render the theme's WooCommerce templates.
 * - Normal pages get the editorial page header + readable content column.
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

	$is_shop_page = function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() || ( function_exists( 'mh_is_wishlist_page' ) && mh_is_wishlist_page() ) );
	if ( $is_shop_page ) {
		echo '<div class="mh-wc-page">';
		the_content();
		echo '</div>';
		continue;
	}
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'mh-page' ); ?>>
		<header class="border-b border-outline-variant/30 bg-surface">
			<div class="max-w-[1240px] mx-auto px-4 md:px-8 pt-6 pb-10 md:pb-14">
				<?php mh_breadcrumb( 'mb-8' ); ?>
				<h1 class="font-headline-lg text-headline-lg-mobile md:text-headline-lg text-primary max-w-4xl"><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="font-body-lg text-body-lg text-on-surface-variant mt-4 max-w-2xl"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
			</div>
		</header>
		<div class="max-w-[1240px] mx-auto px-4 md:px-8 py-12 md:py-16">
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="mb-10 rounded-xl overflow-hidden border border-outline-variant/30"><?php the_post_thumbnail( 'mh-banner', array( 'class' => 'w-full h-auto object-cover' ) ); ?></div>
			<?php endif; ?>
			<div class="mh-prose max-w-3xl">
				<?php
				the_content();
				wp_link_pages();
				?>
			</div>
		</div>
	</article>
	<?php
endwhile;

get_footer();
