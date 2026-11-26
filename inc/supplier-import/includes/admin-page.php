<?php
/**
 * Products → Supplier Import: upload page, preview, settings, AJAX and REST (for the Chrome extension).
 *
 * @package Nesavu_Supplier_Import
 */

defined( 'ABSPATH' ) || exit;

const NWS_CAP = 'edit_products';

/**
 * Admin page URL.
 *
 * @param array $args Query args.
 * @return string
 */
function nws_page_url( $args = array() ) {
	return add_query_arg( $args, admin_url( 'edit.php?post_type=product&page=nws-import' ) );
}

add_action(
	'admin_menu',
	function () {
		add_submenu_page( 'edit.php?post_type=product', __( 'Supplier Import', 'nesavu-supplier-import' ), __( 'Supplier Import', 'nesavu-supplier-import' ), NWS_CAP, 'nws-import', 'nws_render_page' );
	}
);

add_action(
	'admin_enqueue_scripts',
	function ( $hook ) {
		if ( 'product_page_nws-import' !== $hook ) {
			return;
		}
		wp_enqueue_style( 'nws-admin', NWS_URL . 'assets/admin.css', array(), NWS_VERSION );
		wp_enqueue_script( 'nws-admin', NWS_URL . 'assets/admin.js', array(), NWS_VERSION, true );
		wp_localize_script(
			'nws-admin',
			'NWS',
			array(
				'ajax'  => admin_url( 'admin-ajax.php' ),
				'nonce' => wp_create_nonce( 'nws' ),
				'page'  => nws_page_url(),
			)
		);
	}
);

/* -------------------------------------------------------------------------
 * Page router
 * ---------------------------------------------------------------------- */

/**
 * Render the admin page.
 */
function nws_render_page() {
	if ( ! current_user_can( NWS_CAP ) ) {
		return;
	}
	// phpcs:disable WordPress.Security.NonceVerification.Recommended
	$tab   = isset( $_GET['tab'] ) ? sanitize_key( $_GET['tab'] ) : 'import';
	$batch = isset( $_GET['batch'] ) ? sanitize_key( $_GET['batch'] ) : '';
	// phpcs:enable
	echo '<div class="wrap nws">';
	echo '<h1>' . esc_html__( 'Supplier Import', 'nesavu-supplier-import' ) . '</h1>';
	echo '<nav class="nav-tab-wrapper">';
	foreach ( array(
		'import'   => __( 'Import', 'nesavu-supplier-import' ),
		'settings' => __( 'Settings', 'nesavu-supplier-import' ),
	) as $k => $label ) {
		printf( '<a class="nav-tab %s" href="%s">%s</a>', $k === $tab ? 'nav-tab-active' : '', esc_url( nws_page_url( array( 'tab' => $k ) ) ), esc_html( $label ) );
	}
	echo '</nav>';

	if ( ! class_exists( 'WooCommerce' ) ) {
		echo '<div class="notice notice-error"><p>' . esc_html__( 'Please activate WooCommerce first.', 'nesavu-supplier-import' ) . '</p></div></div>';
		return;
	}
	if ( 'settings' === $tab ) {
		nws_render_settings();
	} elseif ( $batch && nws_get_batch( $batch ) ) {
		nws_render_preview( $batch );
	} else {
		if ( $batch ) {
			echo '<div class="notice notice-warning"><p>' . esc_html__( 'That upload has already been used or has expired. Start a new one below.', 'nesavu-supplier-import' ) . '</p></div>';
		}
		nws_render_upload();
	}
	echo '</div>';
}

/**
 * Number of products without fingerprints yet.
 *
 * @return int
 */
function nws_unindexed_count() {
	global $wpdb;
	return (int) $wpdb->get_var( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		"SELECT COUNT(*) FROM {$wpdb->posts} p
		 LEFT JOIN {$wpdb->postmeta} m ON m.post_id = p.ID AND m.meta_key = '_nws_sigs'
		 WHERE p.post_type = 'product' AND p.post_status NOT IN ('trash','auto-draft') AND m.meta_id IS NULL"
	);
}

/**
 * Step 1: upload images + paste message.
 */
function nws_render_upload() {
	$s        = nws_settings();
	$missing  = nws_unindexed_count();
	$suppliers = (array) $s['suppliers'];
	?>
	<?php if ( ! nws_gd_ok() ) : ?>
		<div class="notice notice-error"><p><strong><?php esc_html_e( 'Photos cannot be read on this server: the PHP "gd" extension is switched off.', 'nesavu-supplier-import' ); ?></strong><br>
		<?php esc_html_e( 'XAMPP: open C:\xampp\php\php.ini, find ;extension=gd, remove the ; at the start, save, then Stop and Start Apache in the XAMPP Control Panel. On live hosting ask your host to enable "GD".', 'nesavu-supplier-import' ); ?></p></div>
	<?php elseif ( $missing ) : ?>
		<div class="notice notice-info nws-scan-box">
			<p>
				<?php
				/* translators: %d: number of products */
				printf( esc_html__( '%d existing products are not checked yet. Scan them once so designs already on your website are skipped automatically.', 'nesavu-supplier-import' ), (int) $missing );
				?>
				<button type="button" class="button" id="nws-scan" data-total="<?php echo (int) $missing; ?>"><?php esc_html_e( 'Scan existing products', 'nesavu-supplier-import' ); ?></button>
				<span class="nws-scan-status"></span>
			</p>
		</div>
	<?php endif; ?>

	<form id="nws-upload-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="nws_analyze">
		<input type="hidden" name="batch" id="nws-batch" value="">
		<?php wp_nonce_field( 'nws_analyze' ); ?>

		<div class="nws-card">
			<h2>1. <?php esc_html_e( 'Saree photos', 'nesavu-supplier-import' ); ?></h2>
			<label class="nws-drop" id="nws-drop">
				<input type="file" id="nws-files" accept="image/jpeg,image/png,image/webp,.zip" multiple>
				<strong><?php esc_html_e( 'Drop the WhatsApp photos here', 'nesavu-supplier-import' ); ?></strong>
				<span><?php esc_html_e( 'or click to choose. JPG / PNG / WEBP or a ZIP. Any number of photos.', 'nesavu-supplier-import' ); ?></span>
			</label>
			<div class="nws-progress" hidden><div class="nws-bar"><span></span></div><p class="nws-progress-text"></p></div>
			<div class="nws-thumbs" id="nws-thumbs"></div>
		</div>

		<div class="nws-card">
			<h2>2. <?php esc_html_e( 'Supplier message', 'nesavu-supplier-import' ); ?></h2>
			<p class="description"><?php esc_html_e( 'Copy the message that came with the photos (name, features, reseller price) and paste it here. The price is read from it and hidden from customers.', 'nesavu-supplier-import' ); ?></p>
			<textarea name="message" rows="9" class="large-text" placeholder="🌹 CELEBRITY INSPIRED SILK SAREES&#10;🌹 Light weight and very comfortable to wear&#10;🌹 Reseller price: ₹1300+shipping"></textarea>
			<p>
				<label><?php esc_html_e( 'Supplier', 'nesavu-supplier-import' ); ?>
					<input type="text" name="supplier" list="nws-suppliers" value="<?php echo esc_attr( $suppliers ? $suppliers[0] : '' ); ?>" placeholder="KS Textiles">
				</label>
				<datalist id="nws-suppliers">
					<?php foreach ( $suppliers as $sup ) : ?>
						<option value="<?php echo esc_attr( $sup ); ?>"></option>
					<?php endforeach; ?>
				</datalist>
				<span class="description"><?php esc_html_e( 'Only you see this – it shows on orders so you know whom to order from.', 'nesavu-supplier-import' ); ?></span>
			</p>
		</div>

		<p><button type="submit" class="button button-primary button-hero" id="nws-next" disabled><?php esc_html_e( 'Next: check the sarees →', 'nesavu-supplier-import' ); ?></button></p>
	</form>
	<?php
}

/**
 * Step 2: preview and choose.
 *
 * @param string $id Batch id.
 */
function nws_render_preview( $id ) {
	$batch    = nws_get_batch( $id );
	$s        = nws_settings();
	$parsed   = nws_parse_message( $batch['message'] );
	$price    = nws_calc_price( $parsed['cost'], $s['margin_type'], $s['margin_value'], $s['ship_add'], $s['rounding'] );
	$existing = nws_existing_signatures();
	$base     = nws_temp_base();
	$url      = $base['url'] . '/' . $id . '/';
	$title    = $parsed['title'] ? $parsed['title'] : __( 'Silk Saree', 'nesavu-supplier-import' );

	// Category guess.
	$terms = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => false,
		)
	);
	$leaf  = array();
	$all   = array();
	foreach ( (array) $terms as $t ) {
		if ( 'uncategorized' === $t->slug ) {
			continue;
		}
		$all[ $t->term_id ] = $t->name;
		if ( $t->parent ) {
			$leaf[ $t->term_id ] = $t->name;
		}
	}
	// The collection name (first line) decides first; the feature lines only help when it says nothing.
	$cat = nws_guess_category( $parsed['title'], $leaf ? $leaf : $all );
	if ( ! $cat && $leaf ) {
		$cat = nws_guess_category( $parsed['title'], $all );
	}
	if ( ! $cat ) {
		$cat = nws_guess_category( $parsed['title'] . "\n" . implode( "\n", $parsed['features'] ), $leaf ? $leaf : $all );
	}

	$new_count = 0;
	$cards     = array();
	foreach ( $batch['files'] as $i => $f ) {
		$match  = nws_find_existing( $f['sig'], $existing );
		$dup_in = 0;
		for ( $j = 0; $j < $i; $j++ ) {
			if ( nws_is_same( $f['sig'], $batch['files'][ $j ]['sig'] ) ) {
				$dup_in = $j + 1;
				break;
			}
		}
		if ( ! $match && ! $dup_in ) {
			$new_count++;
		}
		$cards[] = array(
			'i'      => $i,
			'file'   => $f['file'],
			'match'  => $match,
			'dup_in' => $dup_in,
			'colour' => $f['sig']['name'],
		);
	}
	?>
	<form id="nws-create-form" data-batch="<?php echo esc_attr( $id ); ?>">
		<div class="nws-summary">
			<div><strong><?php echo (int) count( $cards ); ?></strong> <?php esc_html_e( 'photos', 'nesavu-supplier-import' ); ?></div>
			<div class="nws-new"><strong><?php echo (int) $new_count; ?></strong> <?php esc_html_e( 'new', 'nesavu-supplier-import' ); ?></div>
			<div class="nws-old"><strong><?php echo (int) ( count( $cards ) - $new_count ); ?></strong> <?php esc_html_e( 'already on website – skipped', 'nesavu-supplier-import' ); ?></div>
		</div>

		<div class="nws-card nws-common">
			<h2><?php esc_html_e( 'Details for all sarees in this batch', 'nesavu-supplier-import' ); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th><label for="nws-title"><?php esc_html_e( 'Product name', 'nesavu-supplier-import' ); ?></label></th>
					<td><input type="text" id="nws-title" name="base_title" class="regular-text" value="<?php echo esc_attr( $title ); ?>">
					<p class="description"><?php esc_html_e( 'The colour is added after the name for each saree (you can change it on each card).', 'nesavu-supplier-import' ); ?></p></td>
				</tr>
				<tr>
					<th><?php esc_html_e( 'Price', 'nesavu-supplier-import' ); ?></th>
					<td>
						<label><?php esc_html_e( 'Supplier price ₹', 'nesavu-supplier-import' ); ?> <input type="number" id="nws-cost" name="cost" value="<?php echo (int) $parsed['cost']; ?>" min="0" class="small-text"></label>
						&nbsp;→&nbsp;
						<label><strong><?php esc_html_e( 'Website price ₹', 'nesavu-supplier-import' ); ?></strong> <input type="number" id="nws-price" name="price" value="<?php echo (int) $price; ?>" min="1" class="small-text nws-price"></label>
						<p class="description">
							<?php
							$m = 'percent' === $s['margin_type'] ? $s['margin_value'] . '%' : '₹' . $s['margin_value'];
							/* translators: %s: margin */
							printf( esc_html__( 'Your margin: %s (change it in Settings).', 'nesavu-supplier-import' ), esc_html( $m ) );
							if ( $parsed['shipping_extra'] ) {
								echo ' <span class="nws-warn">' . esc_html__( 'Supplier price is "+ shipping" – make sure your margin or shipping charge covers it.', 'nesavu-supplier-import' ) . '</span>';
							}
							if ( ! $parsed['cost'] ) {
								echo ' <span class="nws-warn">' . esc_html__( 'No price found in the message – please type it.', 'nesavu-supplier-import' ) . '</span>';
							}
							?>
						</p>
						<input type="hidden" id="nws-margin" data-type="<?php echo esc_attr( $s['margin_type'] ); ?>" data-value="<?php echo esc_attr( $s['margin_value'] ); ?>" data-ship="<?php echo esc_attr( $s['ship_add'] ); ?>" data-round="<?php echo esc_attr( $s['rounding'] ); ?>">
					</td>
				</tr>
				<tr>
					<th><label for="nws-cat"><?php esc_html_e( 'Category', 'nesavu-supplier-import' ); ?></label></th>
					<td>
						<?php
						wp_dropdown_categories(
							array(
								'taxonomy'         => 'product_cat',
								'hide_empty'       => false,
								'hierarchical'     => true,
								'name'             => 'category',
								'id'               => 'nws-cat',
								'selected'         => $cat,
								'show_option_none' => __( '— choose —', 'nesavu-supplier-import' ),
								'option_none_value' => 0,
							)
						);
						if ( $cat ) {
							echo ' <span class="description">' . esc_html__( '(picked from the message – check it)', 'nesavu-supplier-import' ) . '</span>';
						}
						?>
					</td>
				</tr>
				<tr>
					<th><label for="nws-features"><?php esc_html_e( 'Features (shown to customers)', 'nesavu-supplier-import' ); ?></label></th>
					<td>
						<textarea id="nws-features" name="features" rows="5" class="large-text"><?php echo esc_textarea( implode( "\n", $parsed['features'] ) ); ?></textarea>
						<?php if ( $parsed['private'] ) : ?>
							<p class="description"><?php esc_html_e( 'Hidden from customers:', 'nesavu-supplier-import' ); ?> <em><?php echo esc_html( implode( ' | ', $parsed['private'] ) ); ?></em></p>
						<?php endif; ?>
					</td>
				</tr>
				<tr>
					<th><?php esc_html_e( 'Publish', 'nesavu-supplier-import' ); ?></th>
					<td>
						<label><input type="radio" name="status" value="publish" <?php checked( 'publish', $s['status'] ); ?>> <?php esc_html_e( 'Show on website now', 'nesavu-supplier-import' ); ?></label> &nbsp;
						<label><input type="radio" name="status" value="draft" <?php checked( 'draft', $s['status'] ); ?>> <?php esc_html_e( 'Save as draft', 'nesavu-supplier-import' ); ?></label>
					</td>
				</tr>
			</table>
		</div>

		<div class="nws-card">
			<h2><?php esc_html_e( 'Sarees', 'nesavu-supplier-import' ); ?></h2>
			<p class="description"><?php esc_html_e( 'Each ticked photo becomes one product. Two photos of the SAME saree (e.g. full look + close-up)? Click "Same saree as previous" on the second one – it becomes an extra photo of that product.', 'nesavu-supplier-import' ); ?></p>
			<div class="nws-grid">
				<?php foreach ( $cards as $c ) : ?>
					<?php
					$is_new  = ! $c['match'] && ! $c['dup_in'];
					$colour  = $s['add_colour'] ? $c['colour'] : '';
					?>
					<div class="nws-item <?php echo $is_new ? '' : 'is-off'; ?>" data-i="<?php echo (int) $c['i']; ?>" data-colour="<?php echo esc_attr( $colour ); ?>">
						<label class="nws-pick">
							<input type="checkbox" class="nws-inc" <?php checked( $is_new ); ?>>
							<img src="<?php echo esc_url( $url . $c['file'] ); ?>" alt="" loading="lazy">
							<?php if ( $c['match'] ) : ?>
								<span class="nws-tag nws-tag-old"><?php esc_html_e( 'Already on website', 'nesavu-supplier-import' ); ?></span>
							<?php elseif ( $c['dup_in'] ) : ?>
								<span class="nws-tag nws-tag-old">
									<?php
									/* translators: %d: photo number */
									printf( esc_html__( 'Same as photo %d', 'nesavu-supplier-import' ), (int) $c['dup_in'] );
									?>
								</span>
							<?php else : ?>
								<span class="nws-tag nws-tag-new"><?php esc_html_e( 'New', 'nesavu-supplier-import' ); ?></span>
							<?php endif; ?>
							<span class="nws-num"><?php echo (int) ( $c['i'] + 1 ); ?></span>
						</label>
						<?php if ( $c['match'] ) : ?>
							<a class="nws-existing" href="<?php echo esc_url( get_edit_post_link( $c['match'] ) ); ?>" target="_blank"><?php echo esc_html( get_the_title( $c['match'] ) ); ?> ↗</a>
						<?php endif; ?>
						<textarea class="nws-t" rows="2" aria-label="<?php esc_attr_e( 'Product name', 'nesavu-supplier-import' ); ?>"><?php echo esc_textarea( $title . ( $colour ? ' – ' . $colour : '' ) ); ?></textarea>
						<input type="text" class="nws-code" placeholder="<?php esc_attr_e( 'Design code (optional, e.g. 5237)', 'nesavu-supplier-import' ); ?>">
						<button type="button" class="button-link nws-join" <?php disabled( 0 === $c['i'] ); ?>><?php esc_html_e( 'Same saree as previous', 'nesavu-supplier-import' ); ?></button>
						<span class="nws-joined" hidden><?php esc_html_e( '↳ extra photo of previous saree', 'nesavu-supplier-import' ); ?> <button type="button" class="button-link nws-unjoin"><?php esc_html_e( 'undo', 'nesavu-supplier-import' ); ?></button></span>
					</div>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="nws-actions">
			<button type="submit" class="button button-primary button-hero" id="nws-create"><?php esc_html_e( 'Create products', 'nesavu-supplier-import' ); ?></button>
			<a class="button button-hero" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=nws_discard&batch=' . $id ), 'nws_discard' ) ); ?>"><?php esc_html_e( 'Cancel', 'nesavu-supplier-import' ); ?></a>
			<span class="nws-create-status"></span>
		</div>
		<div class="nws-results" hidden></div>
	</form>
	<?php
}

/**
 * Settings tab.
 */
function nws_render_settings() {
	$s = nws_settings();
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( isset( $_GET['saved'] ) ) {
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Settings saved.', 'nesavu-supplier-import' ) . '</p></div>';
	}
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( isset( $_GET['expired'] ) ) {
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Fresh-shop job finished – see the result below.', 'nesavu-supplier-import' ) . '</p></div>';
	}
	?>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="nws-card">
		<input type="hidden" name="action" value="nws_settings">
		<?php wp_nonce_field( 'nws_settings' ); ?>
		<table class="form-table" role="presentation">
			<tr>
				<th><?php esc_html_e( 'Your margin', 'nesavu-supplier-import' ); ?></th>
				<td>
					<input type="number" step="0.01" min="0" name="margin_value" value="<?php echo esc_attr( $s['margin_value'] ); ?>" class="small-text">
					<select name="margin_type">
						<option value="fixed" <?php selected( 'fixed', $s['margin_type'] ); ?>><?php esc_html_e( '₹ per saree', 'nesavu-supplier-import' ); ?></option>
						<option value="percent" <?php selected( 'percent', $s['margin_type'] ); ?>><?php esc_html_e( '% of supplier price', 'nesavu-supplier-import' ); ?></option>
					</select>
				</td>
			</tr>
			<tr>
				<th><?php esc_html_e( 'Add for shipping', 'nesavu-supplier-import' ); ?></th>
				<td><input type="number" min="0" name="ship_add" value="<?php echo esc_attr( $s['ship_add'] ); ?>" class="small-text"> ₹
				<p class="description"><?php esc_html_e( 'Supplier charges you shipping and you offer free shipping? Add that amount here. Keep 0 if your checkout already charges shipping.', 'nesavu-supplier-import' ); ?></p></td>
			</tr>
			<tr>
				<th><?php esc_html_e( 'Round the price', 'nesavu-supplier-import' ); ?></th>
				<td>
					<select name="rounding">
						<option value="9" <?php selected( '9', $s['rounding'] ); ?>><?php esc_html_e( 'End in 9 (₹1,600 → ₹1,599)', 'nesavu-supplier-import' ); ?></option>
						<option value="99" <?php selected( '99', $s['rounding'] ); ?>><?php esc_html_e( 'End in 99 (₹1,650 → ₹1,699)', 'nesavu-supplier-import' ); ?></option>
						<option value="none" <?php selected( 'none', $s['rounding'] ); ?>><?php esc_html_e( 'No rounding', 'nesavu-supplier-import' ); ?></option>
					</select>
					<p class="description">
						<?php
						$ex = nws_calc_price( 1300, $s['margin_type'], $s['margin_value'], $s['ship_add'], $s['rounding'] );
						/* translators: %s: price */
						printf( esc_html__( 'Example: supplier ₹1,300 → website ₹%s', 'nesavu-supplier-import' ), esc_html( number_format_i18n( $ex ) ) );
						?>
					</p>
				</td>
			</tr>
			<tr>
				<th><?php esc_html_e( 'New products', 'nesavu-supplier-import' ); ?></th>
				<td>
					<select name="status">
						<option value="publish" <?php selected( 'publish', $s['status'] ); ?>><?php esc_html_e( 'Show on website straight away', 'nesavu-supplier-import' ); ?></option>
						<option value="draft" <?php selected( 'draft', $s['status'] ); ?>><?php esc_html_e( 'Save as draft', 'nesavu-supplier-import' ); ?></option>
					</select>
				</td>
			</tr>
			<tr>
				<th><?php esc_html_e( 'Badge on new products', 'nesavu-supplier-import' ); ?></th>
				<td><input type="text" name="badge" value="<?php echo esc_attr( $s['badge'] ); ?>" class="regular-text"><p class="description"><?php esc_html_e( 'Leave empty for no badge.', 'nesavu-supplier-import' ); ?></p></td>
			</tr>
			<tr>
				<th><?php esc_html_e( 'Colour in product name', 'nesavu-supplier-import' ); ?></th>
				<td><label><input type="checkbox" name="add_colour" value="1" <?php checked( $s['add_colour'] ); ?>> <?php esc_html_e( 'Add the saree colour (guessed from the photo) to the name', 'nesavu-supplier-import' ); ?></label></td>
			</tr>
			<tr>
				<th><?php esc_html_e( 'Note at the end of every description', 'nesavu-supplier-import' ); ?></th>
				<td><input type="text" name="care_note" value="<?php echo esc_attr( $s['care_note'] ); ?>" class="large-text"></td>
			</tr>
			<tr>
				<th><?php esc_html_e( 'Shrink photos', 'nesavu-supplier-import' ); ?></th>
				<td><label><input type="checkbox" name="compress" value="1" <?php checked( $s['compress'] ); ?>> <?php esc_html_e( 'Resize new photos to max 1600 px (quality 82) – uses 3–4× less storage, looks the same on the website', 'nesavu-supplier-import' ); ?></label></td>
			</tr>
		</table>

		<h2><?php esc_html_e( 'Keep the shop fresh', 'nesavu-supplier-import' ); ?></h2>
		<p class="description"><?php esc_html_e( 'Runs once a day, only on products created by Supplier Import. Never touches: products that sold, products with "Keep on website" ticked (on the product page), products you published again after they were hidden, or your other products.', 'nesavu-supplier-import' ); ?></p>
		<table class="form-table" role="presentation">
			<tr>
				<th><?php esc_html_e( 'Remove the badge after', 'nesavu-supplier-import' ); ?></th>
				<td><input type="number" min="0" name="badge_days" value="<?php echo esc_attr( $s['badge_days'] ); ?>" class="small-text"> <?php esc_html_e( 'days (0 = keep the badge)', 'nesavu-supplier-import' ); ?></td>
			</tr>
			<tr>
				<th><?php esc_html_e( 'Hide unsold sarees after', 'nesavu-supplier-import' ); ?></th>
				<td><input type="number" min="0" name="hide_days" value="<?php echo esc_attr( $s['hide_days'] ); ?>" class="small-text"> <?php esc_html_e( 'days (0 = never)', 'nesavu-supplier-import' ); ?>
				<p class="description"><?php esc_html_e( 'They become drafts: not on the website, but nothing is lost. Publish one again any time and it stays.', 'nesavu-supplier-import' ); ?></p></td>
			</tr>
			<tr>
				<th><?php esc_html_e( 'Delete hidden sarees after', 'nesavu-supplier-import' ); ?></th>
				<td><input type="number" min="0" name="delete_days" value="<?php echo esc_attr( $s['delete_days'] ); ?>" class="small-text"> <?php esc_html_e( 'days since import (0 = never)', 'nesavu-supplier-import' ); ?>
				<p class="description"><strong><?php esc_html_e( 'Permanent:', 'nesavu-supplier-import' ); ?></strong> <?php esc_html_e( 'deletes the product and its photos to free storage. Must be more than the hide days (the gap is your time to rescue a saree). 0 = never.', 'nesavu-supplier-import' ); ?></p></td>
			</tr>
		</table>
		<?php submit_button(); ?>
	</form>

	<div class="nws-card">
		<h2><?php esc_html_e( 'Fresh-shop status', 'nesavu-supplier-import' ); ?></h2>
		<?php
		$prev = nws_expire_preview();
		$last = get_option( 'nws_expire_last' );
		?>
		<p>
			<?php
			/* translators: 1: badge count 2: hide count 3: delete count */
			printf( esc_html__( 'Next run: remove badge from %1$d · hide %2$d · delete %3$d products.', 'nesavu-supplier-import' ), (int) $prev['badge'], (int) $prev['hide'], (int) $prev['delete'] );
			?>
		</p>
		<?php if ( is_array( $last ) ) : ?>
			<p class="description">
				<?php
				/* translators: 1: date 2: badges 3: hidden 4: deleted 5: photos */
				printf( esc_html__( 'Last run %1$s: %2$d badges removed, %3$d hidden, %4$d deleted (%5$d photos).', 'nesavu-supplier-import' ), esc_html( $last['time'] ), (int) $last['log']['badge'], (int) $last['log']['hidden'], (int) $last['log']['deleted'], (int) $last['log']['photos'] );
				?>
			</p>
		<?php endif; ?>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="nws_expire_now">
			<?php wp_nonce_field( 'nws_expire_now' ); ?>
			<button class="button"><?php esc_html_e( 'Run now', 'nesavu-supplier-import' ); ?></button>
		</form>
	</div>

	<div class="nws-card">
		<h2><?php esc_html_e( 'Chrome extension connection', 'nesavu-supplier-import' ); ?></h2>
		<?php if ( defined( 'NWS_BUNDLED' ) && file_exists( NWS_DIR . '/extension/nesavu-whatsapp-extension.zip' ) ) : ?>
			<p>
				<a class="button" href="<?php echo esc_url( NWS_URL . 'extension/nesavu-whatsapp-extension.zip' ); ?>"><?php esc_html_e( 'Download the Chrome extension', 'nesavu-supplier-import' ); ?></a>
			</p>
			<p class="description"><?php esc_html_e( 'Install: unzip it, open chrome://extensions, turn on Developer mode, click "Load unpacked" and choose the nesavu-whatsapp-extension folder. Then open the extension settings and fill in the details below.', 'nesavu-supplier-import' ); ?></p>
		<?php endif; ?>
		<ol>
			<li><?php esc_html_e( 'Website address for the extension:', 'nesavu-supplier-import' ); ?> <code><?php echo esc_html( home_url() ); ?></code></li>
			<li><?php esc_html_e( 'Username:', 'nesavu-supplier-import' ); ?> <code><?php echo esc_html( wp_get_current_user()->user_login ); ?></code></li>
			<li>
				<?php esc_html_e( 'Password: create an "Application Password" (not your login password) here:', 'nesavu-supplier-import' ); ?>
				<a href="<?php echo esc_url( admin_url( 'profile.php#application-passwords-section' ) ); ?>"><?php esc_html_e( 'Users → Profile → Application Passwords', 'nesavu-supplier-import' ); ?></a>.
				<?php esc_html_e( 'Name it "WhatsApp", click Add, and copy the password into the extension.', 'nesavu-supplier-import' ); ?>
			</li>
		</ol>
		<?php if ( function_exists( 'wp_is_application_passwords_available' ) && ! wp_is_application_passwords_available() ) : ?>
			<p class="nws-warn"><?php esc_html_e( 'Application Passwords are switched off on this site (they need HTTPS, or a security plugin has disabled them). The extension will not be able to connect until they are on.', 'nesavu-supplier-import' ); ?></p>
		<?php endif; ?>
	</div>
	<?php
}

/* -------------------------------------------------------------------------
 * Form handlers
 * ---------------------------------------------------------------------- */

add_action(
	'admin_post_nws_settings',
	function () {
		if ( ! current_user_can( NWS_CAP ) || ! check_admin_referer( 'nws_settings' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'nesavu-supplier-import' ) );
		}
		nws_save_settings( $_POST );
		wp_safe_redirect( nws_page_url( array( 'tab' => 'settings', 'saved' => 1 ) ) );
		exit;
	}
);

add_action(
	'admin_post_nws_analyze',
	function () {
		if ( ! current_user_can( NWS_CAP ) || ! check_admin_referer( 'nws_analyze' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'nesavu-supplier-import' ) );
		}
		$id    = isset( $_POST['batch'] ) ? sanitize_key( $_POST['batch'] ) : '';
		$batch = nws_get_batch( $id );
		if ( ! $batch || ! $batch['files'] ) {
			wp_safe_redirect( nws_page_url() );
			exit;
		}
		$batch['message']  = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';
		$batch['supplier'] = isset( $_POST['supplier'] ) ? sanitize_text_field( wp_unslash( $_POST['supplier'] ) ) : '';
		nws_put_batch( $id, $batch );
		nws_remember_supplier( $batch['supplier'] );
		wp_safe_redirect( nws_page_url( array( 'batch' => $id ) ) );
		exit;
	}
);

add_action(
	'admin_post_nws_discard',
	function () {
		if ( ! current_user_can( NWS_CAP ) || ! check_admin_referer( 'nws_discard' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'nesavu-supplier-import' ) );
		}
		nws_delete_batch( isset( $_GET['batch'] ) ? sanitize_key( $_GET['batch'] ) : '' );
		wp_safe_redirect( nws_page_url() );
		exit;
	}
);

/* -------------------------------------------------------------------------
 * AJAX (admin page)
 * ---------------------------------------------------------------------- */

/**
 * Check AJAX permission.
 */
function nws_ajax_guard() {
	if ( ! current_user_can( NWS_CAP ) || ! check_ajax_referer( 'nws', 'nonce', false ) ) {
		wp_send_json_error( array( 'message' => __( 'Not allowed. Reload the page.', 'nesavu-supplier-import' ) ), 403 );
	}
}

// Upload one file (image or zip).
add_action(
	'wp_ajax_nws_upload',
	function () {
		nws_ajax_guard();
		$id = isset( $_POST['batch'] ) ? sanitize_key( $_POST['batch'] ) : '';
		if ( ! $id || ! nws_get_batch( $id ) ) {
			$id = nws_new_batch();
		}
		if ( empty( $_FILES['file']['tmp_name'] ) || ! is_uploaded_file( $_FILES['file']['tmp_name'] ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
			wp_send_json_error( array( 'message' => __( 'Upload failed (file too big for the server?).', 'nesavu-supplier-import' ), 'batch' => $id ) );
		}
		$name = isset( $_FILES['file']['name'] ) ? sanitize_file_name( wp_unslash( $_FILES['file']['name'] ) ) : 'image.jpg';
		$r    = nws_batch_add_upload( $id, $_FILES['file']['tmp_name'], $name ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		if ( is_wp_error( $r ) ) {
			wp_send_json_error( array( 'message' => $r->get_error_message(), 'batch' => $id ) );
		}
		$b = nws_get_batch( $id );
		wp_send_json_success(
			array(
				'batch' => $id,
				'count' => count( $b['files'] ),
			)
		);
	}
);

// Fingerprint existing products, 8 at a time.
add_action(
	'wp_ajax_nws_scan',
	function () {
		nws_ajax_guard();
		if ( ! nws_gd_ok() ) {
			wp_send_json_error( array( 'message' => 'GD missing' ) );
		}
		$ids = get_posts(
			array(
				'post_type'      => 'product',
				'post_status'    => array( 'publish', 'draft', 'pending', 'private', 'future' ),
				'posts_per_page' => 8,
				'fields'         => 'ids',
				'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
					array(
						'key'     => '_nws_sigs',
						'compare' => 'NOT EXISTS',
					),
				),
			)
		);
		foreach ( $ids as $pid ) {
			nws_index_product( $pid );
		}
		wp_send_json_success( array( 'left' => nws_unindexed_count() ) );
	}
);

// Create one product (one group of photos).
add_action(
	'wp_ajax_nws_create',
	function () {
		nws_ajax_guard();
		@set_time_limit( 300 ); // phpcs:ignore
		if ( function_exists( 'wp_raise_memory_limit' ) ) {
			wp_raise_memory_limit( 'image' );
		}
		$id    = isset( $_POST['batch'] ) ? sanitize_key( $_POST['batch'] ) : '';
		$batch = nws_get_batch( $id );
		if ( ! $batch ) {
			wp_send_json_error( array( 'message' => __( 'Upload session expired.', 'nesavu-supplier-import' ) ) );
		}
		$idx    = isset( $_POST['images'] ) ? array_map( 'intval', (array) $_POST['images'] ) : array();
		$images = array();
		foreach ( $idx as $i ) {
			if ( isset( $batch['files'][ $i ] ) ) {
				$images[] = array(
					'path' => nws_batch_dir( $id ) . '/' . $batch['files'][ $i ]['file'],
					'sig'  => $batch['files'][ $i ]['sig'],
				);
			}
		}
		$title = isset( $_POST['title'] ) ? sanitize_text_field( wp_unslash( $_POST['title'] ) ) : '';
		$price = isset( $_POST['price'] ) ? (int) $_POST['price'] : 0;
		if ( ! $images || '' === $title || $price <= 0 ) {
			wp_send_json_error( array( 'message' => __( 'Name, price and at least one photo are needed.', 'nesavu-supplier-import' ) ) );
		}
		$features = isset( $_POST['features'] ) ? array_filter( array_map( 'trim', explode( "\n", sanitize_textarea_field( wp_unslash( $_POST['features'] ) ) ) ) ) : array();
		$colour   = '';
		if ( preg_match( '/\s[–-]\s([^–-]+)$/u', $title, $m ) ) {
			$colour = trim( $m[1] );
		}
		$code = isset( $_POST['code'] ) ? preg_replace( '/[^A-Za-z0-9\-]/', '', wp_unslash( $_POST['code'] ) ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		$cat  = isset( $_POST['category'] ) ? (int) $_POST['category'] : 0;

		// Last safety net: same saree added since the preview was opened?
		$existing = nws_existing_signatures();
		$match    = nws_find_existing( $images[0]['sig'], $existing );
		if ( $match ) {
			wp_send_json_success(
				array(
					'skipped' => true,
					'title'   => html_entity_decode( get_the_title( $match ), ENT_QUOTES, 'UTF-8' ),
					'edit'    => get_edit_post_link( $match, 'raw' ),
				)
			);
		}

		try {
			$pid = nws_create_product(
			array(
				'title'        => $title,
				'price'        => $price,
				'cost'         => isset( $_POST['cost'] ) ? (int) $_POST['cost'] : 0,
				'category_ids' => $cat > 0 ? array( $cat ) : array(),
				'features'     => array_values( $features ),
				'colour'       => $colour,
				'sku'          => $code ? 'NW-' . $code : 'NW-' . strtoupper( substr( md5( $images[0]['sig']['d'] . $images[0]['sig']['c'] ), 0, 8 ) ),
				'supplier'     => $batch['supplier'],
				'status'       => ( isset( $_POST['status'] ) && 'draft' === $_POST['status'] ) ? 'draft' : 'publish',
				'images'       => $images,
			)
		);
		} catch ( Throwable $e ) {
			$pid = new WP_Error( 'nws_crash', $e->getMessage() );
		}
		if ( is_wp_error( $pid ) ) {
			wp_send_json_error( array( 'message' => $pid->get_error_message() ) );
		}
		wp_send_json_success(
			array(
				'id'    => $pid,
				'title' => html_entity_decode( get_the_title( $pid ), ENT_QUOTES, 'UTF-8' ),
				'edit'  => get_edit_post_link( $pid, 'raw' ),
				'view'  => get_permalink( $pid ),
				'thumb' => get_the_post_thumbnail_url( $pid, 'thumbnail' ),
			)
		);
	}
);

// Finished: remove the temporary photos.
add_action(
	'wp_ajax_nws_finish',
	function () {
		nws_ajax_guard();
		nws_delete_batch( isset( $_POST['batch'] ) ? sanitize_key( $_POST['batch'] ) : '' );
		wp_send_json_success();
	}
);

/* -------------------------------------------------------------------------
 * REST API for the Chrome extension (login with an Application Password)
 * ---------------------------------------------------------------------- */

/**
 * Is this request for our REST routes? (Checked very early, before WordPress sets REST_REQUEST.)
 *
 * @return bool
 */
function nws_is_our_rest_request() {
	// phpcs:disable WordPress.Security.NonceVerification.Recommended, WordPress.Security.ValidatedSanitizedInput
	$route = isset( $_GET['rest_route'] ) ? (string) wp_unslash( $_GET['rest_route'] ) : '';
	$uri   = isset( $_SERVER['REQUEST_URI'] ) ? (string) wp_unslash( $_SERVER['REQUEST_URI'] ) : '';
	// phpcs:enable
	return 0 === strpos( ltrim( $route, '/' ), 'nws/v1' ) || false !== strpos( $uri, '/nws/v1/' ) || false !== strpos( $uri, '%2Fnws%2Fv1' );
}

// Some plugins check the logged-in user before WordPress knows this is an API call – tell it early.
add_filter(
	'application_password_is_api_request',
	function ( $is_api ) {
		return $is_api || nws_is_our_rest_request();
	}
);

/*
 * Many Apache / XAMPP / shared hosts drop the "Authorization" header before PHP sees it,
 * so the extension sends the same login in "X-NWS-Auth" too. It is checked with
 * WordPress's own Application Password check – nothing weaker.
 */
/**
 * Login sent by the extension: X-NWS-Auth, or the normal Basic Authorization header.
 *
 * @return array|null [ login, password ] or null when nothing was sent.
 */
function nws_request_credentials() {
	// phpcs:disable WordPress.Security.ValidatedSanitizedInput
	if ( ! empty( $_SERVER['HTTP_X_NWS_AUTH'] ) ) {
		$raw = base64_decode( (string) wp_unslash( $_SERVER['HTTP_X_NWS_AUTH'] ), true ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions
		if ( $raw && false !== strpos( $raw, ':' ) ) {
			return explode( ':', $raw, 2 );
		}
	}
	if ( ! empty( $_SERVER['PHP_AUTH_USER'] ) ) {
		return array( wp_unslash( $_SERVER['PHP_AUTH_USER'] ), isset( $_SERVER['PHP_AUTH_PW'] ) ? wp_unslash( $_SERVER['PHP_AUTH_PW'] ) : '' );
	}
	foreach ( array( 'HTTP_AUTHORIZATION', 'REDIRECT_HTTP_AUTHORIZATION' ) as $key ) {
		if ( ! empty( $_SERVER[ $key ] ) && 0 === stripos( $_SERVER[ $key ], 'basic ' ) ) {
			$raw = base64_decode( substr( (string) wp_unslash( $_SERVER[ $key ] ), 6 ), true ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions
			if ( $raw && false !== strpos( $raw, ':' ) ) {
				return explode( ':', $raw, 2 );
			}
		}
	}
	// phpcs:enable
	return null;
}

/*
 * Log the extension in with its Application Password on our routes.
 * Runs after WordPress's own checks (priority 200), because when you are also logged in to
 * wp-admin in the same Chrome, WordPress sees the login cookie without a security key and
 * logs the request out ("Sorry, you are not allowed to do that"). Also gives a clear reason
 * when the login is wrong. Uses WordPress's own Application Password check – nothing weaker.
 */
add_filter(
	'rest_authentication_errors',
	function ( $result ) {
		if ( ! nws_is_our_rest_request() ) {
			return $result;
		}
		$cred = nws_request_credentials();
		if ( ! $cred ) {
			if ( is_user_logged_in() && true === $result ) {
				return $result;
			}
			return new WP_Error( 'nws_no_login', __( 'The website did not receive the login from the extension. Reload the extension and try again.', 'nesavu-supplier-import' ), array( 'status' => 401 ) );
		}
		$user = wp_authenticate_application_password( null, trim( $cred[0] ), preg_replace( '/\s+/', '', $cred[1] ) );
		if ( $user instanceof WP_User ) {
			wp_set_current_user( $user->ID );
			return true;
		}
		if ( is_wp_error( $user ) ) {
			$msg = $user->get_error_message();
			if ( 'invalid_username' === $user->get_error_code() || 'invalid_email' === $user->get_error_code() ) {
				$msg = __( 'Username / email not found on this website.', 'nesavu-supplier-import' );
			} elseif ( 'incorrect_password' === $user->get_error_code() ) {
				$msg = __( 'Wrong application password. Create a new one in Users → Profile → Application Passwords and paste it.', 'nesavu-supplier-import' );
			}
			return new WP_Error( $user->get_error_code(), $msg, array( 'status' => 401 ) );
		}
		if ( ! wp_is_application_passwords_available() ) {
			return new WP_Error( 'nws_app_pw_off', __( 'Application Passwords are switched off on this website (on localhost add define( \'WP_ENVIRONMENT_TYPE\', \'local\' ); to wp-config.php).', 'nesavu-supplier-import' ), array( 'status' => 401 ) );
		}
		return new WP_Error( 'nws_login_failed', __( 'Login failed.', 'nesavu-supplier-import' ), array( 'status' => 401 ) );
	},
	200
);

add_action(
	'rest_api_init',
	function () {
		$perm = function () {
			return current_user_can( NWS_CAP ) && current_user_can( 'upload_files' );
		};
		register_rest_route(
			'nws/v1',
			'/ping',
			array(
				'methods'             => 'GET',
				'permission_callback' => $perm,
				'callback'            => function () {
					return array(
						'ok'   => true,
						'site' => get_bloginfo( 'name' ),
						'user' => wp_get_current_user()->display_name,
					);
				},
			)
		);
		register_rest_route(
			'nws/v1',
			'/batch',
			array(
				'methods'             => 'POST',
				'permission_callback' => $perm,
				'callback'            => function () {
					return array( 'batch' => nws_new_batch() );
				},
			)
		);
		register_rest_route(
			'nws/v1',
			'/batch/(?P<id>[a-z0-9]{16})/image',
			array(
				'methods'             => 'POST',
				'permission_callback' => $perm,
				'callback'            => function ( WP_REST_Request $req ) {
					$id   = $req['id'];
					$data = (string) $req->get_param( 'data' );
					if ( ! nws_get_batch( $id ) ) {
						return new WP_Error( 'nws_batch', 'Batch not found', array( 'status' => 404 ) );
					}
					if ( preg_match( '/^data:image\/[a-z]+;base64,/', $data ) ) {
						$data = substr( $data, strpos( $data, ',' ) + 1 );
					}
					$bin = base64_decode( $data, true ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions
					if ( ! $bin || strlen( $bin ) > 20 * MB_IN_BYTES ) {
						return new WP_Error( 'nws_data', 'Bad image data', array( 'status' => 400 ) );
					}
					$tmp = nws_tempnam( 'nws' );
					file_put_contents( $tmp, $bin ); // phpcs:ignore WordPress.WP.AlternativeFunctions
					$r = nws_batch_add_image( $id, $tmp, 'whatsapp.jpg' );
					@unlink( $tmp ); // phpcs:ignore
					if ( is_wp_error( $r ) ) {
						return new WP_Error( $r->get_error_code(), $r->get_error_message(), array( 'status' => 400 ) );
					}
					$b = nws_get_batch( $id );
					return array( 'count' => count( $b['files'] ) );
				},
			)
		);
		register_rest_route(
			'nws/v1',
			'/batch/(?P<id>[a-z0-9]{16})/finish',
			array(
				'methods'             => 'POST',
				'permission_callback' => $perm,
				'callback'            => function ( WP_REST_Request $req ) {
					$id    = $req['id'];
					$batch = nws_get_batch( $id );
					if ( ! $batch ) {
						return new WP_Error( 'nws_batch', 'Batch not found', array( 'status' => 404 ) );
					}
					$batch['message']  = sanitize_textarea_field( (string) $req->get_param( 'message' ) );
					$batch['supplier'] = sanitize_text_field( (string) $req->get_param( 'supplier' ) );
					nws_put_batch( $id, $batch );
					nws_remember_supplier( $batch['supplier'] );
					return array(
						'count'   => count( $batch['files'] ),
						'preview' => nws_page_url( array( 'batch' => $id ) ),
					);
				},
			)
		);
	}
);
