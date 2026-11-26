<?php
/**
 * View: NW – Feel the Drape.
 *
 * @package Nesavu_Weaves
 * @var array     $s Settings.
 * @var MH_Widget $w Widget.
 */

defined( 'ABSPATH' ) || exit;

$s['anchor'] = isset( $s['mh_anchor'] ) ? $s['mh_anchor'] : '';
echo nw_render_drape( $s ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside.
