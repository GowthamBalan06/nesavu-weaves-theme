<?php
/**
 * View: Pick a Silk.
 *
 * @package Nesavu_Weaves
 * @var array     $s Settings.
 * @var MH_Widget $w Widget.
 */

defined( 'ABSPATH' ) || exit;

echo nw_render_silk_picker( // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside.
	array(
		'title'     => isset( $s['title'] ) ? $s['title'] : '',
		'text'      => isset( $s['text'] ) ? $s['text'] : '',
		'cats'      => isset( $s['cats'] ) ? (array) $s['cats'] : array(),
		'limit'     => ! empty( $s['limit'] ) ? (int) $s['limit'] : 6,
		'link_text' => isset( $s['link_text'] ) ? $s['link_text'] : '',
		'anchor'    => isset( $s['mh_anchor'] ) ? $s['mh_anchor'] : '',
	)
);
