<?php
/**
 * Template Name: Policy Page (index + numbered sections)
 * Template Post Type: page
 *
 * Write the policy in the normal editor: every Heading 2 becomes a numbered section
 * and appears in the "Table of Contents" sidebar automatically.
 * The tabs at the top come from Appearance → Menus → "Policy Pages Tabs"
 * (if no menu is set, all pages using this template are listed).
 * The page excerpt (if set) shows as the intro paragraph under the title.
 *
 * Optional styled blocks you can paste in a Custom HTML block:
 *   <div class="mh-note"><p class="mh-note__title">Title</p><p>Text</p></div>
 *   <ol class="mh-steps"><li><strong>Step title</strong><span>Step text</span></li></ol>
 *   A List block with the extra CSS class "mh-checks" shows as a ticked checklist.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	// Content with ids + numbers on every H2.
	$mh_content = apply_filters( 'the_content', get_the_content() );
	$mh_toc     = array();
	$mh_n       = 0;
	$mh_content = preg_replace_callback(
		'/<h2([^>]*)>(.*?)<\/h2>/is',
		function ( $m ) use ( &$mh_toc, &$mh_n ) {
			++$mh_n;
			$text = trim( wp_strip_all_tags( $m[2] ) );
			$id   = 'section-' . $mh_n . '-' . sanitize_title( $text );
			if ( preg_match( '/id="([^"]+)"/', $m[1], $idm ) ) {
				$id = $idm[1];
			}
			$mh_toc[] = array( $id, $text );
			$attrs    = preg_replace( '/\s(id|class)="[^"]*"/', '', $m[1] );
			return sprintf( '<h2%1$s id="%2$s" class="mh-policy-h2 scroll-mt-32"><span class="mh-policy-num">%3$s</span><span>%4$s</span></h2>', $attrs, esc_attr( $id ), str_pad( (string) $mh_n, 2, '0', STR_PAD_LEFT ), $m[2] );
		},
		$mh_content
	);

	// Tabs.
	$mh_tabs     = array();
	$mh_locs     = get_nav_menu_locations();
	$mh_policy_m = ! empty( $mh_locs['policy'] ) ? wp_get_nav_menu_items( $mh_locs['policy'] ) : array();
	if ( $mh_policy_m ) {
		foreach ( $mh_policy_m as $mh_item ) {
			if ( ! $mh_item->menu_item_parent ) {
				$mh_tabs[] = array( $mh_item->url, $mh_item->title, (int) $mh_item->object_id === get_the_ID() );
			}
		}
	} else {
		$mh_pages = get_pages(
			array(
				'meta_key'    => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_value'  => 'page-templates/policy.php', // phpcs:ignore WordPress.DB.SlowDBQuery
				'sort_column' => 'menu_order,post_title',
			)
		);
		foreach ( $mh_pages as $mh_pg ) {
			$mh_tabs[] = array( get_permalink( $mh_pg ), get_the_title( $mh_pg ), $mh_pg->ID === get_the_ID() );
		}
	}
	$mh_wa = mh_opt( 'whatsapp_number' );
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'mh-policy bg-[#FDFBF7]' ); ?>>
		<div class="max-w-[1240px] mx-auto px-4 md:px-8 pt-5 md:pt-6">
			<?php mh_breadcrumb( 'mh-breadcrumb--sm' ); ?>

			<?php if ( count( $mh_tabs ) > 1 ) : ?>
				<nav class="mt-5 flex gap-3 overflow-x-auto mh-no-scrollbar print:hidden" aria-label="<?php esc_attr_e( 'Policies', 'nesavu-weaves' ); ?>">
					<?php foreach ( $mh_tabs as $mh_i => $mh_tab ) : ?>
						<a class="flex-1 min-w-[180px] flex items-center gap-2.5 px-4 py-3 rounded border text-[12px] font-semibold leading-tight transition-colors <?php echo $mh_tab[2] ? 'bg-primary border-primary text-white shadow-sm' : 'bg-white border-champagne-border text-on-surface hover:border-primary hover:text-primary'; ?>" href="<?php echo esc_url( $mh_tab[0] ); ?>" <?php echo $mh_tab[2] ? 'aria-current="page"' : ''; ?>>
							<span class="w-6 h-6 rounded-sm border flex items-center justify-center text-[10px] shrink-0 <?php echo $mh_tab[2] ? 'border-white/40 text-white' : 'border-champagne-border text-secondary'; ?>"><?php echo (int) $mh_i + 1; ?></span>
							<span><?php echo esc_html( $mh_tab[1] ); ?></span>
						</a>
					<?php endforeach; ?>
				</nav>
			<?php endif; ?>

			<header class="relative mt-5 bg-white border border-champagne-border rounded p-6 md:p-10 shadow-sm mh-corners">
				<span class="inline-flex items-center justify-center gap-2 max-w-full px-3 py-1 border border-champagne-border rounded-[9999px] bg-[#FAF6EE] font-label-caps text-[9px] sm:text-[10px] leading-snug uppercase tracking-[0.1em] sm:tracking-[0.14em] text-primary text-center"><span class="w-1.5 h-1.5 shrink-0 rounded-[9999px] bg-secondary"></span><?php esc_html_e( 'Customer Policy · Nesavu Weaves', 'nesavu-weaves' ); ?></span>
				<h1 class="font-headline-xl text-[30px] leading-10 md:text-headline-xl text-primary mt-4"><?php the_title(); ?></h1>
				<div class="flex flex-wrap items-center gap-x-6 gap-y-2 mt-4 text-[12px] text-charcoal-muted">
					<span class="inline-flex items-center gap-1.5"><?php mh_the_icon( 'schedule', 'text-[15px] text-secondary' ); ?><?php esc_html_e( 'Last updated:', 'nesavu-weaves' ); ?> <strong class="text-on-surface"><?php echo esc_html( get_the_modified_date() ); ?></strong></span>
					<span class="inline-flex items-center gap-1.5"><?php mh_the_icon( 'storefront', 'text-[15px] text-secondary' ); ?><?php echo esc_html( get_bloginfo( 'name' ) ); ?><?php echo mh_opt( 'contact_address' ) ? ' · ' . esc_html( wp_strip_all_tags( mh_opt( 'contact_address' ) ) ) : ''; ?></span>
					<button type="button" onclick="window.print()" class="inline-flex items-center gap-1.5 hover:text-primary transition-colors print:hidden"><?php mh_the_icon( 'print', 'text-[15px] text-secondary' ); ?><?php esc_html_e( 'Print / Save as PDF', 'nesavu-weaves' ); ?></button>
				</div>
				<?php if ( has_excerpt() ) : ?>
					<p class="text-[14px] md:text-[15px] leading-7 text-charcoal-muted mt-5 pt-5 border-t border-champagne-border max-w-4xl"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
			</header>
		</div>

		<div class="max-w-[1240px] mx-auto px-4 md:px-8 py-8 md:py-12">
			<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">
				<aside class="lg:col-span-4 xl:col-span-3 space-y-5 lg:sticky lg:top-28 print:hidden">
					<?php if ( $mh_toc ) : ?>
						<nav class="bg-white border border-champagne-border rounded p-5 shadow-sm" data-mh-toc aria-label="<?php esc_attr_e( 'On this page', 'nesavu-weaves' ); ?>">
							<p class="font-headline-sm text-[17px] text-primary flex items-center justify-between pb-3 mb-3 border-b border-champagne-border"><?php esc_html_e( 'Table of Contents', 'nesavu-weaves' ); ?><?php mh_the_icon( 'list_alt', 'text-[18px] text-secondary' ); ?></p>
							<ol class="space-y-0.5">
								<?php foreach ( $mh_toc as $mh_i => $mh_t ) : ?>
									<li><a class="mh-toc-link flex items-start gap-2.5 px-2.5 py-2 rounded-sm text-[12px] leading-5 text-charcoal-muted hover:bg-[#FAF6EE] hover:text-primary transition-colors" href="#<?php echo esc_attr( $mh_t[0] ); ?>"><span class="mh-toc-num w-5 h-5 rounded-sm bg-surface-container text-[10px] font-bold flex items-center justify-center shrink-0"><?php echo esc_html( str_pad( (string) ( $mh_i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span><span><?php echo esc_html( $mh_t[1] ); ?></span></a></li>
								<?php endforeach; ?>
							</ol>
						</nav>
					<?php endif; ?>

					<div class="bg-[#FAF6EE] border border-champagne-border rounded p-5">
						<p class="font-headline-sm text-[16px] text-primary flex items-center gap-2"><?php mh_the_icon( 'support_agent', 'text-[18px] text-secondary' ); ?><?php esc_html_e( 'Need Help?', 'nesavu-weaves' ); ?></p>
						<p class="text-[12px] leading-5 text-charcoal-muted mt-2"><?php esc_html_e( 'Questions about this policy or your order? We are happy to help.', 'nesavu-weaves' ); ?></p>
						<?php if ( mh_opt( 'contact_phone' ) ) : ?>
							<a class="inline-flex items-center gap-1.5 mt-3 text-[13px] font-semibold text-primary hover:underline" href="<?php echo esc_url( mh_tel( mh_opt( 'contact_phone' ) ) ); ?>"><?php mh_the_icon( 'call', 'text-[15px]' ); ?><?php echo esc_html( mh_opt( 'contact_phone' ) ); ?></a>
						<?php endif; ?>
						<?php if ( mh_opt( 'contact_hours' ) ) : ?>
							<p class="text-[11px] text-charcoal-muted mt-1"><?php echo esc_html( mh_opt( 'contact_hours' ) ); ?></p>
						<?php endif; ?>
					</div>
				</aside>

				<div class="lg:col-span-8 xl:col-span-9 min-w-0">
					<div class="bg-white border border-champagne-border rounded p-5 md:p-10 shadow-sm">
						<div class="mh-prose mh-policy-content max-w-none">
							<?php echo $mh_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="border-t border-champagne-border bg-white print:hidden">
			<div class="max-w-[1240px] mx-auto px-4 md:px-8 py-8 flex flex-col md:flex-row md:items-center justify-between gap-5">
				<div>
					<span class="font-label-caps text-[10px] uppercase tracking-[0.16em] text-secondary"><?php esc_html_e( 'Customer Support', 'nesavu-weaves' ); ?></span>
					<p class="font-headline-sm text-[20px] md:text-[22px] text-primary mt-1"><?php esc_html_e( 'Received a Damaged or Wrong Saree?', 'nesavu-weaves' ); ?></p>
					<?php if ( mh_opt( 'contact_hours' ) ) : ?>
						<p class="text-[12px] text-charcoal-muted mt-1"><?php echo esc_html( mh_opt( 'contact_hours' ) ); ?></p>
					<?php endif; ?>
				</div>
				<div class="flex flex-col sm:flex-row gap-3 shrink-0">
					<?php if ( $mh_wa ) : ?>
						<a class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-primary text-white rounded font-label-caps text-[11px] uppercase tracking-wider hover:bg-maroon-dark transition-colors" href="<?php echo esc_url( mh_whatsapp_url() ); ?>" target="_blank" rel="noopener"><?php mh_the_icon( 'whatsapp', 'text-[16px]' ); ?><?php esc_html_e( 'Report It on WhatsApp', 'nesavu-weaves' ); ?></a>
					<?php endif; ?>
					<?php if ( mh_opt( 'contact_email' ) ) : ?>
						<a class="inline-flex items-center justify-center gap-2 px-5 py-3 border border-primary text-primary rounded font-label-caps text-[11px] uppercase tracking-wider hover:bg-primary hover:text-white transition-colors" href="mailto:<?php echo esc_attr( mh_opt( 'contact_email' ) ); ?>"><?php mh_the_icon( 'mail', 'text-[16px]' ); ?><?php esc_html_e( 'Email Us', 'nesavu-weaves' ); ?></a>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</article>
	<?php
endwhile;

get_footer();
