<?php
/**
 * Site footer.
 *
 * Edit texts in Appearance → Customize → Theme Options → Footer,
 * and the link columns in Appearance → Menus (Footer – Column 1/2/3).
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;
?>
</main><!-- #primary -->

<?php get_template_part( 'template-parts/footer/main' ); ?>

<?php
if ( mh_opt( 'mobile_bottom_nav' ) ) {
	get_template_part( 'template-parts/footer/bottom-nav' );
}
?>

<?php if ( mh_opt( 'whatsapp_float' ) && mh_opt( 'whatsapp_number' ) ) : ?>
	<a class="mh-wa-float fixed z-[60] right-4 lg:right-6 bottom-[calc(5rem+env(safe-area-inset-bottom))] lg:bottom-8 w-12 h-12 lg:w-14 lg:h-14 rounded-xl bg-[#25D366] text-white shadow-lg flex items-center justify-center hover:scale-105 active:scale-95 transition-transform" href="<?php echo esc_url( mh_whatsapp_url() ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( mh_opt( 'whatsapp_label' ) ); ?>">
		<?php mh_the_icon( 'whatsapp', 'text-[26px] lg:text-[30px]' ); ?>
	</a>
<?php endif; ?>

<div class="mh-toasts fixed z-[80] bottom-20 lg:bottom-6 left-1/2 -translate-x-1/2 lg:left-auto lg:right-24 lg:translate-x-0 flex flex-col gap-2 w-[calc(100%-2rem)] max-w-sm pointer-events-none" aria-live="polite" data-mh-toasts></div>

<?php wp_footer(); ?>
</body>
</html>
