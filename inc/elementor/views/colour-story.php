<?php
/**
 * View: One weave, many colours.
 *
 * @package Nesavu_Weaves
 * @var array     $s Settings.
 * @var MH_Widget $w Widget.
 */

defined( 'ABSPATH' ) || exit;

$mh_out = nw_render_colour_story(
	array(
		'title'  => isset( $s['title'] ) ? $s['title'] : '',
		'text'   => isset( $s['text'] ) ? $s['text'] : '',
		'cat'    => isset( $s['cat'] ) ? (int) $s['cat'] : 0,
		'ids'    => isset( $s['ids'] ) ? $s['ids'] : '',
		'max'    => ! empty( $s['max'] ) ? (int) $s['max'] : 10,
		'anchor' => isset( $s['mh_anchor'] ) ? $s['mh_anchor'] : '',
	)
);
if ( $mh_out ) {
	echo $mh_out; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside.
} elseif ( class_exists( '\Elementor\Plugin' ) && \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
	echo '<p style="padding:24px;text-align:center">' . esc_html__( 'No sarees with photos found yet. Add products, or choose another category.', 'nesavu-weaves' ) . '</p>';
}
