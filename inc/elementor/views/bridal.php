<?php
/**
 * View: NW – Bridal Collection.
 *
 * @package Nesavu_Weaves
 * @var array     $s Settings.
 * @var MH_Widget $w Widget.
 */

defined( 'ABSPATH' ) || exit;

$s['anchor'] = isset( $s['mh_anchor'] ) ? $s['mh_anchor'] : '';
echo nw_render_bridal( $s ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside.
