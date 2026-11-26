<?php
/**
 * View: visit / map.
 *
 * @package Nesavu_Weaves
 * @var array     $s Settings.
 * @var MH_Widget $w Widget.
 */

defined( 'ABSPATH' ) || exit;

$map = trim( (string) $s['map'] );
if ( preg_match( '/src="([^"]+)"/', $map, $m ) ) {
	$map = $m[1]; // Full iframe code pasted → keep only the link.
}
ob_start();
if ( mh_el_has( $s, 'btn' ) ) :
	?>
	<a class="inline-flex items-center gap-2 px-5 md:px-6 py-3 bg-surface-container-lowest text-primary border border-secondary/50 rounded-lg font-label-lg text-label-lg uppercase tracking-wider hover:bg-surface-container-highest transition-colors shadow-sm w-max" <?php echo mh_el_link( $s['btn_link'] ); // phpcs:ignore ?> target="_blank" rel="noopener"><?php mh_the_icon( 'directions', 'text-[18px]' ); ?><span><?php echo esc_html( $s['btn'] ); ?></span></a>
	<?php
endif;
$mh_heading_aside = ob_get_clean();
$s['align']       = 'left';
?>
<section class="<?php echo esc_attr( $w->sec( $s ) ); ?> border-y border-outline-variant/30"<?php echo $w->anchor( $s ); // phpcs:ignore ?>>
	<div class="max-w-[1440px] mx-auto px-4 md:px-8 lg:px-16">
		<?php include __DIR__ . '/parts/heading.php'; ?>
		<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 md:gap-8 items-stretch">
			<div class="lg:col-span-7 rounded-lg overflow-hidden border border-secondary/30 bg-surface shadow-sm relative min-h-[360px] md:min-h-[440px] flex flex-col">
				<?php if ( $map && 0 === strpos( $map, 'http' ) ) : ?>
					<iframe class="w-full h-full min-h-[360px] md:min-h-[440px] flex-1 border-0" src="<?php echo esc_url( $map ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="<?php echo esc_attr( $s['pin'] ); ?>" allowfullscreen></iframe>
				<?php else : ?>
					<div class="relative w-full h-full min-h-[360px] md:min-h-[440px] flex-1 bg-[#E8E4DA] overflow-hidden flex items-center justify-center p-6">
						<div class="absolute inset-0 opacity-40 bg-[radial-gradient(#4a0012_1px,transparent_1px)] [background-size:16px_16px]"></div>
						<svg class="absolute inset-0 w-full h-full fill-none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
							<path class="stroke-primary/5" d="M-50,200 Q200,100 400,280 T800,220" stroke-width="28"></path>
							<path class="stroke-secondary/20" d="M120,-20 L120,600" stroke-width="4"></path>
							<path class="stroke-secondary/20" d="M-20,380 L900,380" stroke-width="3"></path>
							<path class="stroke-outline-variant/40" d="M340,-20 L340,600" stroke-width="6"></path>
						</svg>
						<?php foreach ( array( array( 'landmark1', 'top-12 left-[12%] md:left-1/4' ), array( 'landmark2', 'hidden md:flex md:bottom-28 md:right-16' ) ) as $lm ) : ?>
							<?php if ( mh_el_has( $s, $lm[0] ) ) : ?>
								<div class="absolute <?php echo esc_attr( $lm[1] ); ?> flex-col items-center <?php echo false === strpos( $lm[1], "hidden" ) ? "flex" : ""; ?>">
									<span class="px-2.5 py-1 bg-surface-container-lowest text-on-surface text-[10px] font-label-sm font-semibold rounded shadow border border-outline-variant/40 mb-1 flex items-center gap-1"><?php mh_the_icon( 'temple_hindu', 'text-[12px] text-secondary' ); ?><?php echo esc_html( $s[ $lm[0] ] ); ?></span>
									<div class="w-3 h-3 rounded-full bg-secondary border-2 border-white shadow"></div>
								</div>
							<?php endif; ?>
						<?php endforeach; ?>
						<div class="relative z-10 flex flex-col items-center -mt-16 md:mt-0">
							<div class="px-4 py-2 bg-primary-container text-on-primary text-xs font-label-lg font-semibold rounded-lg shadow-xl border border-secondary-fixed flex items-center gap-2"><?php mh_the_icon( 'stars', 'text-[16px] text-secondary-fixed' ); ?><span><?php echo esc_html( $s['pin'] ); ?></span></div>
							<div class="w-0 h-0 border-l-[8px] border-l-transparent border-r-[8px] border-r-transparent border-t-[10px] border-t-primary-container"></div>
							<div class="w-4 h-4 rounded-full bg-primary-container border-2 border-secondary-fixed shadow-lg mt-1"></div>
						</div>
						<?php if ( mh_el_has( $s, 'card_title' ) ) : ?>
							<div class="absolute bottom-4 md:bottom-6 left-4 md:left-6 right-4 md:right-auto md:max-w-xs bg-surface-container-lowest/95 backdrop-blur-md p-4 rounded-lg border border-secondary/30 shadow-md">
								<div class="font-label-sm text-[10px] text-secondary uppercase font-semibold"><?php echo esc_html( $s['card_kick'] ); ?></div>
								<div class="font-title-md text-title-md text-primary font-semibold mt-0.5"><?php echo esc_html( $s['card_title'] ); ?></div>
								<p class="text-xs text-on-surface-variant mt-1"><?php echo esc_html( $s['card_text'] ); ?></p>
							</div>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>
			<div class="lg:col-span-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-4">
				<?php foreach ( (array) $s['items'] as $item ) : ?>
					<div class="bg-surface-container-lowest rounded-lg overflow-hidden border border-outline-variant/40 flex items-center group">
						<?php $mh_has_img = is_array( $item['image'] ) && ( ! empty( $item['image']['id'] ) || ( ! empty( $item['image']['url'] ) && false === strpos( $item['image']['url'], 'placeholder.png' ) ) ); ?>
						<?php if ( $mh_has_img ) : ?>
							<div class="w-28 md:w-32 h-28 flex-shrink-0 overflow-hidden relative"><?php echo mh_el_img( $item['image'], 'mh-tile', 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-500', $item['title'], 'square' ); // phpcs:ignore ?></div>
						<?php else : ?>
							<div class="ml-4 w-12 h-12 rounded border border-champagne-border bg-[#FAF6EE] text-secondary flex items-center justify-center flex-shrink-0"><?php mh_the_icon( 'temple_hindu', 'text-[22px]' ); ?></div>
						<?php endif; ?>
						<div class="p-4 flex-grow min-w-0">
							<span class="font-label-sm text-[10px] text-secondary uppercase"><?php echo esc_html( $item['label'] ); ?></span>
							<h3 class="font-headline-sm text-title-md text-primary"><?php echo esc_html( $item['title'] ); ?></h3>
							<p class="text-xs text-on-surface-variant mt-1"><?php echo esc_html( $item['text'] ); ?></p>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
