<?php
/**
 * View: NW – Try the Look (model line-up).
 *
 * @package Nesavu_Weaves
 * @var array     $s Settings.
 * @var MH_Widget $w Widget.
 */

defined( 'ABSPATH' ) || exit;

$s['anchor'] = isset( $s['mh_anchor'] ) ? $s['mh_anchor'] : '';
echo nw_render_try_look( $s ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside.
