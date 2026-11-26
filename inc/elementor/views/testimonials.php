<?php
/**
 * View: testimonials.
 *
 * @package Nesavu_Weaves
 * @var array     $s Settings.
 * @var MH_Widget $w Widget.
 */

defined( 'ABSPATH' ) || exit;

$count = count( (array) $s['items'] );
?>
<section class="<?php echo esc_attr( $w->sec( $s ) ); ?>"<?php echo $w->anchor( $s ); // phpcs:ignore ?>>
	<div class="max-w-[1440px] mx-auto px-4 md:px-8 lg:px-16">
		<?php include __DIR__ . '/parts/heading.php'; ?>
		<div class="flex md:grid <?php echo 2 === $count ? 'md:grid-cols-2' : ( $count >= 4 ? 'md:grid-cols-2 lg:grid-cols-4' : 'md:grid-cols-3' ); ?> gap-4 md:gap-8 overflow-x-auto md:overflow-visible snap-x snap-mandatory mh-no-scrollbar -mx-4 px-4 md:mx-0 md:px-0">
			<?php foreach ( (array) $s['items'] as $item ) : ?>
				<div class="group shrink-0 w-[82%] sm:w-[60%] md:w-auto snap-start bg-surface-container-lowest rounded-lg overflow-hidden border border-outline-variant/30 hover:shadow-lg transition-all">
					<?php if ( 'yes' === $s['show_img'] ) : ?>
						<div class="relative aspect-[4/5] bg-surface-container overflow-hidden">
							<?php echo mh_el_img( $item['image'], 'mh-portrait', 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-500', $item['name'] ); // phpcs:ignore ?>
							<?php if ( $item['place'] ) : ?>
								<span class="absolute top-3 right-3 px-2 py-1 rounded bg-black/50 text-white font-label-sm text-label-sm backdrop-blur-sm"><?php echo esc_html( $item['place'] ); ?></span>
							<?php endif; ?>
						</div>
					<?php endif; ?>
					<div class="p-5">
						<?php $stars = max( 0, min( 5, (int) $item['rating'] ) ); ?>
						<?php if ( $stars ) : ?>
							<div class="flex items-center gap-0.5 text-secondary mb-2" aria-label="<?php echo esc_attr( sprintf( /* translators: %d stars */ __( '%d out of 5 stars', 'nesavu-weaves' ), $stars ) ); ?>">
								<?php for ( $i = 0; $i < $stars; $i++ ) { mh_the_icon( 'star-fill', 'text-sm' ); } ?>
							</div>
						<?php endif; ?>
						<p class="font-body-md text-body-md text-on-surface italic"><?php echo esc_html( $item['quote'] ); ?></p>
						<div class="mt-4 pt-3 border-t border-outline-variant/20">
							<p class="font-title-md text-title-md text-primary"><?php echo esc_html( $item['name'] ); ?></p>
							<?php if ( $item['meta'] ) : ?>
								<p class="font-body-sm text-body-sm text-outline"><?php echo esc_html( $item['meta'] ); ?></p>
							<?php endif; ?>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
		<?php if ( mh_el_has( $s, 'link_text' ) ) : ?>
			<div class="mt-10 md:mt-12 text-center">
				<a class="inline-flex items-center gap-2 text-primary font-label-lg text-label-lg uppercase tracking-wider hover:text-primary-container transition-colors" <?php echo mh_el_link( $s['link'] ); // phpcs:ignore ?>><?php mh_the_icon( 'photo_camera', 'text-base' ); ?><?php echo esc_html( $s['link_text'] ); ?></a>
			</div>
		<?php endif; ?>
	</div>
</section>
