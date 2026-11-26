<?php
/**
 * View: contact page – centred header, enquiry form, contact / ways-to-order / hours cards, social strip.
 *
 * @package Nesavu_Weaves
 * @var array     $s Settings.
 * @var MH_Widget $w Widget.
 */

defined( 'ABSPATH' ) || exit;

$uid      = 'mhc' . wp_rand( 100, 99999 );
$input    = 'w-full px-3.5 py-2.5 bg-[#FDFBF7] border border-champagne-border rounded text-[14px] text-on-surface placeholder:text-outline focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors';
$label    = 'block font-label-caps text-[10px] uppercase tracking-[0.14em] text-charcoal-muted mb-1.5';
$subjects = mh_lines( $s['subjects'] );
$wa       = mh_opt( 'whatsapp_number' );
$rows     = array();
foreach ( mh_lines( isset( $s['hours_rows'] ) ? $s['hours_rows'] : '' ) as $line ) {
	$rows[] = array_map( 'trim', array_pad( explode( '|', $line, 2 ), 2, '' ) );
}
$socials = array_filter(
	array(
		array( 'photo_camera', 'Instagram', mh_opt( 'social_instagram' ) ),
		array( 'facebook', 'Facebook', mh_opt( 'social_facebook' ) ),
		array( 'smart_display', 'YouTube', mh_opt( 'social_youtube' ) ),
		array( 'whatsapp', 'WhatsApp', $wa ? mh_whatsapp_url() : '' ),
	),
	function ( $row ) {
		return $row[2] && '#' !== $row[2];
	}
);
?>
<section class="<?php echo esc_attr( $w->sec( $s ) ); ?>"<?php echo $w->anchor( $s ); // phpcs:ignore ?>>
	<div class="max-w-[1240px] mx-auto px-4 md:px-8">
		<?php mh_breadcrumb( 'mh-breadcrumb--sm' ); ?>

		<?php if ( mh_el_has( $s, 'title' ) ) : ?>
			<header class="text-center max-w-2xl mx-auto mt-6 mb-8 md:mb-12">
				<?php if ( mh_el_has( $s, 'pill' ) ) : ?>
					<span class="inline-flex items-center justify-center gap-2 max-w-full px-3 py-1 border border-champagne-border rounded-[9999px] bg-white font-label-caps text-[9px] sm:text-[10px] leading-snug uppercase tracking-[0.1em] sm:tracking-[0.14em] text-primary text-center mb-4"><span class="w-1.5 h-1.5 shrink-0 rounded-[9999px] bg-secondary"></span><?php echo esc_html( $s['pill'] ); ?></span>
				<?php endif; ?>
				<h1 class="font-headline-xl text-[30px] leading-10 md:text-headline-xl text-primary"><?php echo mh_el_title( $s['title'] ); // phpcs:ignore ?></h1>
				<?php if ( mh_el_has( $s, 'text' ) ) : ?>
					<p class="font-body-md text-body-sm md:text-body-md text-charcoal-muted mt-3"><?php echo esc_html( $s['text'] ); ?></p>
				<?php endif; ?>
				<div class="flex items-center justify-center gap-3 mt-4 text-secondary" aria-hidden="true"><span class="w-16 h-px bg-secondary/50"></span><?php mh_the_icon( 'temple_hindu', 'text-[16px]' ); ?><span class="w-16 h-px bg-secondary/50"></span></div>
			</header>
		<?php endif; ?>

		<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
			<div class="lg:col-span-7">
				<div class="relative bg-white p-6 md:p-8 rounded-lg border border-champagne-border shadow-sm overflow-hidden">
					<div class="absolute top-0 right-0 w-40 h-40 bg-gradient-to-bl from-[#FAF6EE] to-transparent pointer-events-none"></div>
					<div class="relative flex items-start justify-between gap-4 pb-5 mb-6 border-b border-champagne-border">
						<div>
							<span class="font-label-caps text-[10px] uppercase tracking-[0.16em] text-secondary"><?php echo esc_html( $s['form_kicker'] ); ?></span>
							<h2 class="font-headline-md text-[24px] leading-8 md:text-[28px] md:leading-9 text-primary mt-1"><?php echo esc_html( $s['form_title'] ); ?></h2>
						</div>
						<?php if ( mh_el_has( $s, 'form_note' ) ) : ?>
							<span class="hidden sm:block text-[11px] italic text-charcoal-muted text-right max-w-[200px] mt-1"><?php echo esc_html( $s['form_note'] ); ?></span>
						<?php endif; ?>
					</div>
					<form class="relative space-y-4" data-mh-contact novalidate>
						<div>
							<label class="<?php echo esc_attr( $label ); ?>" for="<?php echo esc_attr( $uid ); ?>-name"><?php esc_html_e( 'Full name', 'nesavu-weaves' ); ?> <span class="text-error">*</span></label>
							<input class="<?php echo esc_attr( $input ); ?>" id="<?php echo esc_attr( $uid ); ?>-name" name="name" placeholder="<?php esc_attr_e( 'e.g. Priya Raman', 'nesavu-weaves' ); ?>" required type="text" autocomplete="name">
						</div>
						<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
							<div>
								<label class="<?php echo esc_attr( $label ); ?>" for="<?php echo esc_attr( $uid ); ?>-email"><?php esc_html_e( 'Email address', 'nesavu-weaves' ); ?> <span class="text-error">*</span></label>
								<input class="<?php echo esc_attr( $input ); ?>" id="<?php echo esc_attr( $uid ); ?>-email" name="email" placeholder="you@example.com" required type="email" autocomplete="email">
							</div>
							<div>
								<label class="<?php echo esc_attr( $label ); ?>" for="<?php echo esc_attr( $uid ); ?>-phone"><?php esc_html_e( 'Phone number', 'nesavu-weaves' ); ?></label>
								<div class="flex">
									<span class="inline-flex items-center px-3 border border-r-0 border-champagne-border rounded-l bg-surface-container-low text-[13px] text-charcoal-muted">+91</span>
									<input class="<?php echo esc_attr( $input ); ?> rounded-l-none" id="<?php echo esc_attr( $uid ); ?>-phone" name="phone" placeholder="98765 43210" type="tel" autocomplete="tel">
								</div>
							</div>
						</div>
						<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
							<?php if ( $subjects ) : ?>
								<div>
									<label class="<?php echo esc_attr( $label ); ?>" for="<?php echo esc_attr( $uid ); ?>-subject"><?php esc_html_e( 'Subject', 'nesavu-weaves' ); ?></label>
									<span class="relative block">
										<select class="<?php echo esc_attr( $input ); ?> appearance-none pr-9" id="<?php echo esc_attr( $uid ); ?>-subject" name="subject">
											<?php foreach ( $subjects as $subject ) : ?>
												<option><?php echo esc_html( $subject ); ?></option>
											<?php endforeach; ?>
										</select>
										<?php mh_the_icon( 'expand_more', 'absolute right-2.5 top-1/2 -translate-y-1/2 text-[20px] text-outline pointer-events-none' ); ?>
									</span>
								</div>
							<?php endif; ?>
							<div>
								<label class="<?php echo esc_attr( $label ); ?>" for="<?php echo esc_attr( $uid ); ?>-order"><?php esc_html_e( 'Order number (optional)', 'nesavu-weaves' ); ?></label>
								<input class="<?php echo esc_attr( $input ); ?>" id="<?php echo esc_attr( $uid ); ?>-order" name="order" placeholder="<?php esc_attr_e( 'e.g. #1045', 'nesavu-weaves' ); ?>" type="text">
							</div>
						</div>
						<div>
							<label class="<?php echo esc_attr( $label ); ?>" for="<?php echo esc_attr( $uid ); ?>-message"><?php esc_html_e( 'Your message', 'nesavu-weaves' ); ?> <span class="text-error">*</span></label>
							<textarea class="<?php echo esc_attr( $input ); ?>" id="<?php echo esc_attr( $uid ); ?>-message" name="message" maxlength="1000" placeholder="<?php esc_attr_e( 'Tell us which saree you are looking at, the colour you have in mind, or your order question…', 'nesavu-weaves' ); ?>" required rows="5"></textarea>
						</div>
						<input type="text" name="website" value="" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">
						<?php if ( mh_el_has( $s, 'consent' ) ) : ?>
							<label class="flex items-start gap-2.5 text-[13px] text-charcoal-muted select-none cursor-pointer" for="<?php echo esc_attr( $uid ); ?>-consent">
								<input class="mt-0.5 h-4 w-4 rounded-sm text-primary focus:ring-primary border-outline-variant" id="<?php echo esc_attr( $uid ); ?>-consent" name="newsletter" value="yes" type="checkbox">
								<span><?php echo esc_html( $s['consent'] ); ?></span>
							</label>
						<?php endif; ?>
						<button class="w-full py-3.5 px-6 bg-primary text-white rounded font-label-caps text-[12px] tracking-[0.14em] uppercase hover:bg-maroon-dark transition-colors flex items-center justify-center gap-2 group disabled:opacity-60" type="submit"><span><?php echo esc_html( $s['button'] ); ?></span><?php mh_the_icon( 'east', 'text-[16px] group-hover:translate-x-1 transition-transform' ); ?></button>
						<p class="p-3 bg-surface-container-low border border-champagne-border rounded text-[13px]" data-mh-contact-msg hidden role="status"></p>
						<?php if ( mh_el_has( $s, 'note' ) ) : ?>
							<p class="text-center text-[11px] text-charcoal-muted"><?php echo esc_html( $s['note'] ); ?></p>
						<?php endif; ?>
					</form>
				</div>
			</div>

			<div class="lg:col-span-5 space-y-5">
				<div class="bg-white border border-champagne-border rounded-lg p-5 md:p-6 shadow-sm">
					<h3 class="font-headline-sm text-[19px] text-primary flex items-center gap-2 pb-3 mb-4 border-b border-champagne-border"><?php mh_the_icon( 'support_agent', 'text-[20px] text-secondary' ); ?><?php echo esc_html( $s['desk_title'] ); ?></h3>
					<div class="space-y-4">
						<?php foreach ( (array) $s['desks'] as $desk ) : ?>
							<?php
							$val    = trim( (string) $desk['value'] );
							$is_ph  = '{phone}' === $val || preg_match( '/^[+0-9 ()-]{6,}$/', $val );
							$is_em  = '{email}' === $val || is_email( $val );
							$shown  = '{phone}' === $val ? mh_opt( 'contact_phone' ) : ( '{email}' === $val ? mh_opt( 'contact_email' ) : $val );
							$href   = $is_ph ? mh_tel( $shown ) : ( $is_em ? 'mailto:' . $shown : '' );
							?>
							<div class="flex items-start gap-3">
								<span class="w-8 h-8 rounded bg-[#FAF6EE] border border-champagne-border text-primary flex items-center justify-center shrink-0"><?php mh_the_icon( $is_em ? 'mail' : 'call', 'text-[16px]' ); ?></span>
								<div class="min-w-0">
									<p class="font-label-caps text-[9px] uppercase tracking-wider text-charcoal-muted"><?php echo esc_html( $desk['label'] ); ?></p>
									<?php if ( $href ) : ?>
										<a class="text-[15px] font-semibold text-primary hover:underline break-all" href="<?php echo esc_url( $href ); ?>"><?php echo esc_html( $shown ); ?></a>
									<?php else : ?>
										<p class="text-[15px] font-semibold text-primary"><?php echo esc_html( $shown ); ?></p>
									<?php endif; ?>
									<?php if ( ! empty( $desk['note'] ) ) : ?>
										<p class="text-[11px] text-charcoal-muted"><?php echo esc_html( $desk['note'] ); ?></p>
									<?php endif; ?>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
					<?php if ( $wa ) : ?>
						<a class="mt-5 w-full py-3 px-4 bg-[#1E4338] hover:bg-[#163c31] text-white rounded font-label-caps text-[11px] tracking-wider uppercase transition-colors flex items-center justify-center gap-2" href="<?php echo esc_url( mh_whatsapp_url() ); ?>" rel="noopener" target="_blank"><?php mh_the_icon( 'whatsapp', 'text-[18px]' ); ?><span><?php echo esc_html( $s['wa_btn'] ); ?></span></a>
						<?php if ( mh_el_has( $s, 'wa_note' ) ) : ?>
							<p class="mt-2 text-center text-[11px] italic text-charcoal-muted"><?php echo esc_html( $s['wa_note'] ); ?></p>
						<?php endif; ?>
					<?php endif; ?>
				</div>

				<?php if ( ! empty( $s['channels'] ) ) : ?>
					<div class="bg-white border border-champagne-border rounded-lg p-5 md:p-6 shadow-sm">
						<h3 class="font-headline-sm text-[19px] text-primary flex items-center gap-2 pb-3 mb-4 border-b border-champagne-border"><?php mh_the_icon( 'storefront', 'text-[20px] text-secondary' ); ?><?php echo esc_html( $s['shop_title'] ); ?></h3>
						<div class="space-y-5">
							<?php foreach ( $s['channels'] as $ch ) : ?>
								<div class="pl-4 border-l-2 border-secondary">
									<?php if ( ! empty( $ch['badge'] ) ) : ?>
										<span class="inline-block px-2 py-0.5 rounded bg-surface-container font-label-caps text-[9px] uppercase tracking-wider text-primary"><?php echo esc_html( $ch['badge'] ); ?></span>
									<?php endif; ?>
									<p class="font-headline-sm text-[16px] text-primary mt-1.5"><?php echo esc_html( $ch['title'] ); ?></p>
									<p class="text-[12px] text-charcoal-muted leading-relaxed mt-0.5"><?php echo esc_html( $ch['text'] ); ?></p>
									<?php if ( ! empty( $ch['link_text'] ) ) : ?>
										<a class="inline-flex items-center gap-1 mt-1.5 text-[12px] font-semibold text-secondary hover:text-primary" <?php echo mh_el_link( $ch['link'] ); // phpcs:ignore ?>><?php echo esc_html( $ch['link_text'] ); ?><?php mh_the_icon( 'arrow_forward', 'text-[14px]' ); ?></a>
									<?php endif; ?>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endif; ?>

				<?php if ( $rows ) : ?>
					<div class="bg-white border border-champagne-border rounded-lg p-5 md:p-6 shadow-sm">
						<h3 class="font-headline-sm text-[19px] text-primary flex items-center gap-2 pb-3 mb-4 border-b border-champagne-border"><?php mh_the_icon( 'schedule', 'text-[20px] text-secondary' ); ?><?php echo esc_html( $s['hours_title'] ); ?></h3>
						<dl class="space-y-3">
							<?php foreach ( $rows as $i => $row ) : ?>
								<div class="flex items-start justify-between gap-4 text-[13px]">
									<dt class="text-on-surface"><?php echo esc_html( $row[0] ); ?></dt>
									<dd class="font-mono text-[12px] text-right <?php echo $i ? 'text-secondary' : 'text-on-surface'; ?>"><?php echo esc_html( $row[1] ); ?></dd>
								</div>
							<?php endforeach; ?>
						</dl>
						<?php if ( mh_el_has( $s, 'hours_note' ) ) : ?>
							<p class="mt-4 p-3 rounded border border-champagne-border bg-[#FAF6EE] text-[11px] text-charcoal-muted flex items-start gap-2"><?php mh_the_icon( 'local_shipping', 'text-[16px] text-secondary shrink-0' ); ?><span><?php echo esc_html( $s['hours_note'] ); ?></span></p>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>

	<?php if ( mh_el_has( $s, 'social_title' ) && $socials ) : ?>
		<div class="mt-12 md:mt-16 border-y border-champagne-border bg-white">
			<div class="max-w-[1240px] mx-auto px-4 md:px-8 py-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
				<div>
					<span class="font-label-caps text-[10px] uppercase tracking-[0.16em] text-secondary"><?php echo esc_html( $s['social_kicker'] ); ?></span>
					<p class="font-headline-sm text-[20px] text-primary"><?php echo esc_html( $s['social_title'] ); ?></p>
				</div>
				<div class="flex flex-wrap gap-2.5">
					<?php foreach ( $socials as $soc ) : ?>
						<a class="inline-flex items-center gap-2 px-4 py-2 border border-champagne-border rounded text-[12px] text-on-surface hover:border-primary hover:text-primary transition-colors" href="<?php echo esc_url( $soc[2] ); ?>" target="_blank" rel="noopener"><?php mh_the_icon( $soc[0], 'text-[16px]' ); ?><?php echo esc_html( $soc[1] ); ?></a>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	<?php endif; ?>
</section>
