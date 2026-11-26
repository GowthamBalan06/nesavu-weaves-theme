<?php
/**
 * Blog index / archives / search fallback.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

get_header();

$title = __( 'Journal', 'nesavu-weaves' );
if ( is_search() ) {
	/* translators: %s: search query */
	$title = sprintf( __( 'Search results for “%s”', 'nesavu-weaves' ), get_search_query() );
} elseif ( is_archive() ) {
	$title = wp_strip_all_tags( get_the_archive_title() );
} elseif ( is_home() && get_option( 'page_for_posts' ) ) {
	$title = get_the_title( (int) get_option( 'page_for_posts' ) );
}
?>
<section class="border-b border-outline-variant/30">
	<div class="max-w-[1240px] mx-auto px-4 md:px-8 pt-6 pb-10 md:pb-14">
		<?php mh_breadcrumb( 'mb-8' ); ?>
		<?php mh_kicker( __( 'Stories from the loom', 'nesavu-weaves' ), 'mb-3' ); ?>
		<h1 class="font-headline-lg text-headline-lg-mobile md:text-headline-lg text-primary"><?php echo esc_html( $title ); ?></h1>
		<?php if ( is_archive() && get_the_archive_description() ) : ?>
			<div class="font-body-lg text-body-lg text-on-surface-variant mt-4 max-w-2xl"><?php echo wp_kses_post( get_the_archive_description() ); ?></div>
		<?php endif; ?>
	</div>
</section>

<div class="max-w-[1240px] mx-auto px-4 md:px-8 py-12 md:py-16">
	<?php if ( have_posts() ) : ?>
		<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'group bg-surface-container-lowest border border-outline-variant/30 rounded-xl overflow-hidden flex flex-col hover:shadow-[0_12px_32px_-8px_rgba(107,17,36,0.08)] transition-shadow' ); ?>>
					<a class="block aspect-[16/10] overflow-hidden bg-surface-container" href="<?php the_permalink(); ?>">
						<?php
						if ( has_post_thumbnail() ) {
							the_post_thumbnail( 'large', array( 'class' => 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-500' ) );
						} else {
							echo mh_img( '', 'large', 'w-full h-full object-cover', '', 'landscape' ); // phpcs:ignore
						}
						?>
					</a>
					<div class="p-6 flex flex-col gap-3 flex-1">
						<span class="font-label-sm text-label-sm text-secondary uppercase tracking-widest"><?php echo esc_html( get_the_date() ); ?></span>
						<h2 class="font-headline-sm text-headline-sm text-primary leading-snug"><a class="hover:underline underline-offset-4" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<p class="font-body-md text-body-md text-on-surface-variant"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
						<a class="mh-link mt-auto pt-2" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read story', 'nesavu-weaves' ); ?> <?php mh_the_icon( 'arrow_forward', 'text-[14px]' ); ?></a>
					</div>
				</article>
			<?php endwhile; ?>
		</div>
		<div class="mt-12 mh-pagination">
			<?php
			the_posts_pagination(
				array(
					'prev_text' => mh_icon( 'chevron_left', 'text-[18px]' ),
					'next_text' => mh_icon( 'chevron_right', 'text-[18px]' ),
				)
			);
			?>
		</div>
	<?php else : ?>
		<div class="max-w-xl mx-auto text-center py-16">
			<h2 class="font-headline-md text-headline-md text-primary mb-3"><?php esc_html_e( 'Nothing found', 'nesavu-weaves' ); ?></h2>
			<p class="text-on-surface-variant mb-6"><?php esc_html_e( 'Try a different search.', 'nesavu-weaves' ); ?></p>
			<?php get_search_form(); ?>
		</div>
	<?php endif; ?>
</div>
<?php
get_footer();
