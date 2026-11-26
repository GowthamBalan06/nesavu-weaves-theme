<?php
/**
 * View: FAQ.
 *
 * @package Nesavu_Weaves
 * @var array     $s Settings.
 * @var MH_Widget $w Widget.
 */

defined( 'ABSPATH' ) || exit;

$uid    = 'mhf' . wp_rand( 100, 99999 );
$groups = array();
foreach ( (array) $s['groups'] as $g ) {
	$key            = sanitize_title( $g['key'] ? $g['key'] : $g['title'] );
	$groups[ $key ] = array( $g, array() );
}
$ungrouped = array();
foreach ( (array) $s['items'] as $item ) {
	$key = sanitize_title( $item['group'] );
	if ( isset( $groups[ $key ] ) ) {
		$groups[ $key ][1][] = $item;
	} else {
		$ungrouped[] = $item;
	}
}
if ( $ungrouped ) {
	$groups['more'] = array( array( 'key' => 'more', 'icon' => 'help', 'title' => __( 'More Questions', 'nesavu-weaves' ), 'text' => '' ), $ungrouped );
}
$groups  = array_filter(
	$groups,
	function ( $g ) {
		return ! empty( $g[1] );
	}
);
$allowed = array(
	'strong' => array(),
	'b'      => array(),
	'em'     => array(),
	'i'      => array(),
	'br'     => array(),
	'a'      => array( 'href' => array(), 'target' => array(), 'rel' => array() ),
	'ul'     => array(),
	'ol'     => array(),
	'li'     => array(),
);
$chips   = mh_lines( isset( $s['chips'] ) ? $s['chips'] : '' );
$checks  = mh_lines( isset( $s['badge_list'] ) ? $s['badge_list'] : '' );
$wa      = mh_opt( 'whatsapp_number' );
$schema  = array();
$tab     = 'mh-faq-tab whitespace-nowrap inline-flex items-center gap-2 px-1 py-3 border-b-2 border-transparent font-label-caps text-[11px] uppercase tracking-wider text-charcoal-muted hover:text-primary transition-colors';
?>
<div data-mh-faq>
	<?php if ( 'yes' === $s['show_header'] ) : ?>
		<section class="bg-[#FDFBF7] border-b border-champagne-border">
			<div class="max-w-[1240px] mx-auto px-4 md:px-8 pt-5 md:pt-6 pb-10 md:pb-12">
				<?php mh_breadcrumb( 'mh-breadcrumb--sm' ); ?>
				<div class="max-w-3xl mx-auto text-center mt-6">
					<?php if ( mh_el_has( $s, 'kicker' ) ) : ?>
						<span class="inline-flex items-center justify-center gap-2 max-w-full px-3 py-1 border border-champagne-border rounded-[9999px] bg-white font-label-caps text-[9px] sm:text-[10px] leading-snug uppercase tracking-[0.1em] sm:tracking-[0.14em] text-primary text-center mb-4"><span class="w-1.5 h-1.5 shrink-0 rounded-[9999px] bg-secondary"></span><?php echo esc_html( $s['kicker'] ); ?></span>
					<?php endif; ?>
					<h1 class="font-headline-xl text-[30px] leading-10 md:text-headline-xl text-primary"><?php echo mh_el_title( $s['title'] ); // phpcs:ignore ?></h1>
					<?php if ( mh_el_has( $s, 'text' ) ) : ?>
						<p class="font-body-md text-body-sm md:text-body-md text-charcoal-muted mt-3 max-w-2xl mx-auto"><?php echo esc_html( $s['text'] ); ?></p>
					<?php endif; ?>
					<form class="relative max-w-[600px] mx-auto mt-7" role="search">
						<label class="sr-only" for="<?php echo esc_attr( $uid ); ?>-q"><?php esc_html_e( 'Search questions', 'nesavu-weaves' ); ?></label>
						<?php mh_the_icon( 'search', 'absolute left-4 top-1/2 -translate-y-1/2 text-secondary text-[20px] pointer-events-none' ); ?>
						<input class="w-full bg-white text-on-surface border border-champagne-border focus:border-primary focus:ring-1 focus:ring-primary rounded pl-12 pr-4 py-3.5 text-[14px] shadow-sm placeholder:text-outline" id="<?php echo esc_attr( $uid ); ?>-q" placeholder="<?php echo esc_attr( $s['placeholder'] ); ?>" type="search" data-mh-faq-search>
					</form>
					<?php if ( $chips ) : ?>
						<div class="flex flex-wrap items-center justify-center gap-2 mt-4">
							<span class="font-label-caps text-[10px] uppercase tracking-wider text-charcoal-muted mr-1"><?php echo esc_html( $s['chips_label'] ); ?></span>
							<?php foreach ( $chips as $chip ) : ?>
								<button type="button" class="px-3 py-1 rounded-[9999px] border border-champagne-border bg-[#FAF6EE] text-[11px] text-on-surface hover:border-primary hover:text-primary transition-colors" data-mh-faq-chip="<?php echo esc_attr( $chip ); ?>"><?php echo esc_html( $chip ); ?></button>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<section class="<?php echo esc_attr( $w->sec( $s ) ); ?>"<?php echo $w->anchor( $s ); // phpcs:ignore ?>>
		<div class="max-w-[1240px] mx-auto px-4 md:px-8">
			<?php if ( count( $groups ) > 1 ) : ?>
				<div class="flex items-center gap-6 md:gap-8 overflow-x-auto mh-no-scrollbar border-b border-champagne-border mb-8">
					<button type="button" class="<?php echo esc_attr( $tab ); ?> is-active" data-mh-faq-filter="all"><?php mh_the_icon( 'apps', 'text-[16px]' ); ?><?php echo esc_html( $s['all_label'] ); ?></button>
					<?php $i = 0; foreach ( $groups as $key => $g ) : ?>
						<button type="button" class="<?php echo esc_attr( $tab ); ?>" data-mh-faq-filter="<?php echo esc_attr( $key ); ?>"><?php mh_the_icon( $g[0]['icon'] ? $g[0]['icon'] : 'help', 'text-[16px] text-secondary' ); ?><?php echo esc_html( ( ++$i ) . '. ' . $g[0]['title'] ); ?></button>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">
				<div class="lg:col-span-8 space-y-10">
					<?php $n = 0; foreach ( $groups as $key => $g ) : ?>
						<section class="scroll-mt-28" id="<?php echo esc_attr( $uid . '-' . $key ); ?>" data-mh-faq-group="<?php echo esc_attr( $key ); ?>">
							<div class="flex items-center gap-3 mb-4">
								<span class="w-9 h-9 rounded bg-[#FAF6EE] border border-champagne-border text-primary flex items-center justify-center shrink-0"><?php mh_the_icon( $g[0]['icon'] ? $g[0]['icon'] : 'help', 'text-[18px]' ); ?></span>
								<div>
									<h2 class="font-headline-sm text-[20px] leading-7 text-primary"><?php echo esc_html( $g[0]['title'] ); ?></h2>
									<?php if ( ! empty( $g[0]['text'] ) ) : ?>
										<p class="text-[12px] text-charcoal-muted"><?php echo esc_html( $g[0]['text'] ); ?></p>
									<?php endif; ?>
								</div>
							</div>
							<div class="space-y-3">
								<?php foreach ( $g[1] as $item ) : ?>
									<?php
									++$n;
									$answer   = wpautop( wp_kses( $item['a'], $allowed ) );
									$schema[] = array(
										'@type'          => 'Question',
										'name'           => wp_strip_all_tags( $item['q'] ),
										'acceptedAnswer' => array(
											'@type' => 'Answer',
											'text'  => wp_strip_all_tags( $answer ),
										),
									);
									?>
									<details class="mh-faq-item group bg-white border border-champagne-border rounded shadow-sm transition-all" data-mh-accordion-item <?php echo 'yes' === $item['open'] ? 'open' : ''; ?>>
										<summary class="flex items-center justify-between gap-3 px-4 md:px-5 py-4 cursor-pointer select-none list-none hover:bg-[#FDFBF7] transition-colors">
											<span class="flex items-start gap-3 md:gap-4">
												<span class="shrink-0 mt-0.5 px-1.5 py-0.5 rounded-sm border border-champagne-border font-label-caps text-[9px] tracking-wider text-secondary">Q<?php echo (int) $n; ?></span>
												<span class="font-headline-sm text-[16px] md:text-[18px] leading-6 text-primary"><?php echo esc_html( $item['q'] ); ?></span>
											</span>
											<?php mh_the_icon( 'expand_more', 'mh-faq-chevron transition-transform duration-200 text-secondary shrink-0' ); ?>
										</summary>
										<div class="px-4 md:px-5 pb-5 pt-1 md:pl-[4.25rem] text-[14px] leading-relaxed text-charcoal-muted space-y-3 mh-faq-answer"><?php echo $answer; // phpcs:ignore ?></div>
									</details>
								<?php endforeach; ?>
							</div>
						</section>
					<?php endforeach; ?>
					<p class="hidden text-center text-[14px] text-charcoal-muted py-10 border border-dashed border-champagne-border rounded" data-mh-faq-empty><?php esc_html_e( 'No questions match your search. Try another word or message us on WhatsApp.', 'nesavu-weaves' ); ?></p>
				</div>

				<aside class="lg:col-span-4 lg:sticky lg:top-28 space-y-5">
					<?php if ( mh_el_has( $s, 'badge_title' ) ) : ?>
						<div class="bg-white border border-champagne-border rounded p-6 text-center shadow-sm">
							<span class="mx-auto w-12 h-12 rounded border border-secondary/50 bg-[#FAF6EE] text-primary flex items-center justify-center"><?php mh_the_icon( 'verified_user', 'text-[24px]' ); ?></span>
							<h3 class="font-headline-sm text-[19px] text-primary mt-3"><?php echo esc_html( $s['badge_title'] ); ?></h3>
							<?php if ( mh_el_has( $s, 'badge_text' ) ) : ?>
								<p class="text-[12px] leading-relaxed text-charcoal-muted mt-2"><?php echo esc_html( $s['badge_text'] ); ?></p>
							<?php endif; ?>
							<?php if ( $checks ) : ?>
								<ul class="text-left space-y-2.5 mt-5 pt-5 border-t border-champagne-border">
									<?php foreach ( $checks as $c ) : ?>
										<li class="flex items-start gap-2 text-[12px] text-on-surface"><?php mh_the_icon( 'check_circle', 'text-[16px] text-secondary shrink-0' ); ?><span><?php echo esc_html( $c ); ?></span></li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
							<?php if ( mh_el_has( $s, 'badge_link' ) ) : ?>
								<a class="inline-flex items-center gap-1.5 mt-5 pt-4 border-t border-champagne-border w-full justify-center font-label-caps text-[10px] uppercase tracking-wider text-primary hover:text-secondary" <?php echo mh_el_link( $s['badge_url'] ); // phpcs:ignore ?>><span><?php echo esc_html( $s['badge_link'] ); ?></span><?php mh_the_icon( 'arrow_forward', 'text-[14px]' ); ?></a>
							<?php endif; ?>
						</div>
					<?php endif; ?>
					<?php if ( mh_el_has( $s, 'help_title' ) ) : ?>
						<div class="bg-[#FAF6EE] border border-champagne-border rounded p-5">
							<h4 class="font-headline-sm text-[17px] text-primary flex items-center gap-2"><?php mh_the_icon( 'videocam', 'text-[20px] text-secondary' ); ?><?php echo esc_html( $s['help_title'] ); ?></h4>
							<p class="text-[12px] leading-relaxed text-charcoal-muted mt-2"><?php echo esc_html( $s['help_text'] ); ?></p>
							<?php if ( mh_el_has( $s, 'help_btn' ) ) : ?>
								<a class="mt-4 w-full inline-flex items-center justify-center gap-2 py-2.5 px-4 border border-primary text-primary rounded font-label-caps text-[10px] uppercase tracking-wider hover:bg-primary hover:text-white transition-colors" <?php echo mh_el_link( $s['help_link'] ); // phpcs:ignore ?>><?php mh_the_icon( 'whatsapp', 'text-[16px]' ); ?><?php echo esc_html( $s['help_btn'] ); ?></a>
							<?php endif; ?>
						</div>
					<?php endif; ?>
					<?php if ( mh_el_has( $s, 'tip_text' ) ) : ?>
						<div class="bg-white border border-champagne-border border-l-2 border-l-secondary rounded p-5">
							<p class="font-label-caps text-[10px] uppercase tracking-wider text-secondary flex items-center gap-1.5"><?php mh_the_icon( 'lightbulb', 'text-[15px]' ); ?><?php echo esc_html( $s['tip_title'] ); ?></p>
							<p class="text-[12px] leading-relaxed text-charcoal-muted mt-2"><?php echo esc_html( $s['tip_text'] ); ?></p>
						</div>
					<?php endif; ?>
				</aside>
			</div>

			<?php if ( mh_el_has( $s, 'cta_title' ) ) : ?>
				<div class="relative mt-12 md:mt-16 bg-[#FAF6EE] border border-champagne-border rounded p-6 md:p-10 overflow-hidden mh-corners">
					<?php mh_the_icon( 'temple_hindu', 'absolute -right-4 -bottom-6 text-[160px] text-secondary/10 pointer-events-none hidden md:block' ); ?>
					<div class="relative max-w-2xl">
						<?php if ( mh_el_has( $s, 'cta_kicker' ) ) : ?>
							<span class="inline-flex items-center gap-2 px-3 py-1 border border-champagne-border rounded-[9999px] bg-white font-label-caps text-[10px] uppercase tracking-[0.14em] text-primary"><?php mh_the_icon( 'support_agent', 'text-[14px] text-secondary' ); ?><?php echo esc_html( $s['cta_kicker'] ); ?></span>
						<?php endif; ?>
						<h2 class="font-headline-md text-[24px] leading-8 md:text-[28px] md:leading-9 text-primary mt-3"><?php echo esc_html( $s['cta_title'] ); ?></h2>
						<p class="text-[14px] text-charcoal-muted mt-2"><?php echo esc_html( $s['cta_text'] ); ?></p>
						<div class="flex flex-col sm:flex-row gap-3 mt-6">
							<?php if ( mh_el_has( $s, 'cta_btn1' ) ) : ?>
								<a class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-primary text-white rounded font-label-caps text-[11px] uppercase tracking-wider hover:bg-maroon-dark transition-colors" <?php echo mh_el_link( $s['cta_link1'] ); // phpcs:ignore ?>><?php mh_the_icon( 'mail', 'text-[16px]' ); ?><?php echo esc_html( $s['cta_btn1'] ); ?></a>
							<?php endif; ?>
							<?php if ( $wa && mh_el_has( $s, 'cta_btn2' ) ) : ?>
								<a class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-[#1E4338] text-white rounded font-label-caps text-[11px] uppercase tracking-wider hover:bg-[#163c31] transition-colors" href="<?php echo esc_url( mh_whatsapp_url() ); ?>" target="_blank" rel="noopener"><?php mh_the_icon( 'whatsapp', 'text-[16px]' ); ?><?php echo esc_html( $s['cta_btn2'] ); ?></a>
							<?php endif; ?>
						</div>
						<?php if ( mh_el_has( $s, 'cta_note' ) ) : ?>
							<p class="text-[11px] text-charcoal-muted mt-3"><?php echo esc_html( $s['cta_note'] ); ?></p>
						<?php endif; ?>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</section>
	<?php if ( $schema && ! ( class_exists( '\Elementor\Plugin' ) && \Elementor\Plugin::$instance->editor->is_edit_mode() ) ) : ?>
		<script type="application/ld+json"><?php echo wp_json_encode( array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $schema ) ); ?></script>
	<?php endif; ?>
</div>
