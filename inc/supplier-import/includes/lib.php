<?php
/**
 * Pure helper functions (no WordPress needed): message parsing, pricing,
 * image fingerprints, duplicate checks, colour names and category guessing.
 *
 * @package Nesavu_Supplier_Import
 */

if ( defined( 'NWS_LIB_LOADED' ) ) {
	return;
}
define( 'NWS_LIB_LOADED', true );

/* -------------------------------------------------------------------------
 * 1. Supplier message parsing
 * ---------------------------------------------------------------------- */

/**
 * Remove emojis / decorative symbols and WhatsApp formatting from one line.
 *
 * @param string $line Raw line.
 * @return string
 */
function nws_clean_line( $line ) {
	// WhatsApp bold / italic / strike markers.
	$line = str_replace( array( '*', '_', '~', '`' ), ' ', $line );
	// Keep letters, numbers, spaces and normal punctuation; drop emojis & symbols.
	$line = preg_replace( '/[^\p{L}\p{M}\p{N}\s\.,:;\-\+\/&%₹()\'"!?#]/u', ' ', $line );
	$line = preg_replace( '/\s+/u', ' ', $line );
	$line = trim( $line, " \t\n\r\0\x0B-:•.," );
	return $line;
}

/**
 * Common supplier typos → correct spelling.
 *
 * @param string $text Text.
 * @return string
 */
function nws_fix_words( $text ) {
	$map = array(
		'/\bpullu\b/i'     => 'pallu',
		'/\bpallo\b/i'     => 'pallu',
		'/\bsaree\'s\b/i'  => 'sarees',
		'/\bsarees\'s\b/i' => 'sarees',
		'/\bblouce\b/i'    => 'blouse',
		'/\bbrocket\b/i'   => 'brocade',
		'/\bzaree\b/i'     => 'zari',
		'/\bjari\b/i'      => 'zari',
	);
	return preg_replace( array_keys( $map ), array_values( $map ), $text );
}

/**
 * Should this line be hidden from customers (price, reseller, contact…)?
 *
 * @param string $line Clean line.
 * @return bool
 */
function nws_is_private_line( $line ) {
	$l = strtolower( $line );
	if ( preg_match( '/(reseller|re-seller|wholesale|whole sale|resell|b2b|dealer|shipping|courier|postage|transport|gst|payment|gpay|phonepe|paytm|upi|whatsapp|contact|call us|dm for|book now|booking|only admins|single piece|singles available|no return|no cod|cod not|market price|market rate|mrp|actual price|shop price|outside price|retail price|selling price|offer price|worth|margin|profit)/', $l ) ) {
		return true;
	}
	// A rupee amount (₹1300, Rs.1300, 1300/-, price: 1300).
	if ( preg_match( '/(₹|\brs\.?|\binr\b)\s*\d|\d+\s*\/-|(price|rate|cost)\s*[:\-=(\[]*\s*\d|\d{3,}\s*(above|\+|only|onwards)/u', $l ) ) {
		return true;
	}
	// Phone numbers.
	if ( preg_match( '/(\+?\d[\d\s\-]{8,}\d)/', $l ) ) {
		return true;
	}
	return false;
}

/**
 * Find the supplier (reseller) price in a message.
 *
 * @param string $text Message.
 * @return int 0 when not found.
 */
function nws_find_cost( $text ) {
	$text  = str_replace( array( '*', '_' ), ' ', $text );
	$lines = preg_split( '/\R/u', $text );
	$best  = 0;
	$score = -1;
	foreach ( $lines as $line ) {
		$l = strtolower( $line );
		if ( ! preg_match_all( '/(?:₹|\brs\.?|\binr\b|price|rate|cost)\s*[:\-=]?\s*(?:₹|rs\.?)?\s*(\d[\d,]*)(?:\.\d+)?|(\d[\d,]*)\s*\/-/u', $l, $m, PREG_SET_ORDER ) ) {
			continue;
		}
		foreach ( $m as $hit ) {
			$num = (int) str_replace( ',', '', ! empty( $hit[1] ) ? $hit[1] : ( isset( $hit[2] ) ? $hit[2] : '0' ) );
			if ( $num < 50 || $num > 200000 ) {
				continue;
			}
			$s = 1;
			if ( false !== strpos( $l, 'reseller' ) || false !== strpos( $l, 'resell' ) ) {
				$s += 3;
			}
			if ( false !== strpos( $l, 'price' ) || false !== strpos( $l, 'rate' ) ) {
				$s += 2;
			}
			if ( preg_match( '/market|mrp|actual|outside|retail|worth|selling/', $l ) ) {
				$s -= 6; // "Market price 1500" is not what you pay.
			}
			if ( false !== strpos( $l, 'ship' ) && false === strpos( $l, 'price' ) ) {
				$s -= 2; // "shipping 80" is not the saree price.
			}
			if ( $s > $score ) {
				$score = $s;
				$best  = $num;
			}
		}
	}
	return $best;
}

/**
 * Does the supplier price exclude shipping ("1300+shipping")?
 *
 * @param string $text Message.
 * @return bool
 */
function nws_cost_excludes_shipping( $text ) {
	return (bool) preg_match( '/\+\s*(shipping|ship|courier|postage)|(shipping|courier)\s*(extra|charges? extra)/i', $text );
}

/**
 * Turn "CELEBRITY INSPIRED SILK SAREES" into "Celebrity Inspired Silk Saree".
 *
 * @param string $line Line.
 * @return string
 */
function nws_make_title( $line ) {
	$line = mb_convert_case( mb_strtolower( $line ), MB_CASE_TITLE );
	$line = preg_replace_callback( '/\b\d+d\b/iu', function ( $m ) { return strtoupper( $m[0] ); }, $line );
	// Product name is one saree.
	$line = preg_replace( '/\bSarees\b/u', 'Saree', $line );
	$line = preg_replace( '/\bsarees\b/u', 'saree', $line );
	$line = preg_replace( '/\s+/u', ' ', trim( $line ) );
	if ( ! preg_match( '/saree|mundu|dhoti|blouse|lehenga|kurti|dupatta|set/i', $line ) ) {
		$line .= ' Saree';
	}
	return $line;
}

/**
 * Parse a supplier message.
 *
 * @param string $text Raw message (can contain emojis).
 * @return array {title, features[], cost, shipping_extra, private[]}
 */
function nws_parse_message( $text ) {
	$text = nws_fix_words( (string) $text );
	// Emoji bullets (🌹 ✅ • ➤ …) start a new line – also when the copied text lost its line breaks.
	$text  = preg_replace( '/[ \t]*[\x{1F000}-\x{1FAFF}\x{2600}-\x{27BF}\x{2B50}\x{2022}\x{25AA}\x{25B6}\x{27A4}\x{2705}\x{FE0F}]+[ \t]*/u', "\n", $text );
	$lines = preg_split( '/\R/u', $text );
	$keep     = array();
	$private  = array();
	foreach ( $lines as $raw ) {
		$line = nws_clean_line( $raw );
		if ( '' === $line || mb_strlen( $line ) < 3 ) {
			continue;
		}
		if ( preg_match( '/^(this message was deleted|joined using|joined via|<media omitted>|image omitted)/i', $line ) ) {
			continue;
		}
		if ( nws_is_private_line( $line ) ) {
			$private[] = $line;
			continue;
		}
		$keep[] = $line;
	}
	$keep = array_values( array_unique( $keep ) );

	$title    = '';
	$features = array();
	if ( $keep ) {
		$title    = nws_make_title( array_shift( $keep ) );
		foreach ( $keep as $f ) {
			$features[] = mb_strtoupper( mb_substr( $f, 0, 1 ) ) . mb_substr( $f, 1 );
		}
	}
	return array(
		'title'          => $title,
		'features'       => $features,
		'cost'           => nws_find_cost( $text ),
		'shipping_extra' => nws_cost_excludes_shipping( $text ),
		'private'        => $private,
	);
}

/* -------------------------------------------------------------------------
 * 2. Pricing
 * ---------------------------------------------------------------------- */

/**
 * Website price from supplier price.
 *
 * @param int    $cost      Supplier price.
 * @param string $type      fixed|percent.
 * @param float  $value     Margin (₹ or %).
 * @param int    $ship_add  ₹ added to cover shipping (0 = none).
 * @param string $rounding  none|9|99.
 * @return int
 */
function nws_calc_price( $cost, $type, $value, $ship_add = 0, $rounding = '9' ) {
	$cost = (float) $cost;
	if ( $cost <= 0 ) {
		return 0;
	}
	$price = 'percent' === $type ? $cost * ( 1 + (float) $value / 100 ) : $cost + (float) $value;
	$price += (float) $ship_add;
	$price  = (int) ceil( $price );
	if ( '9' === (string) $rounding ) {
		// 1600 → 1599, 1612 → 1619.
		$price = (int) ( ceil( $price / 10 ) * 10 ) - 1;
	} elseif ( '99' === (string) $rounding ) {
		// 1600 → 1599, 1650 → 1699.
		$price = (int) ( ceil( $price / 100 ) * 100 ) - 1;
	}
	return $price;
}

/* -------------------------------------------------------------------------
 * 3. Image fingerprints (duplicate check) and colour names
 * ---------------------------------------------------------------------- */

/**
 * Is PHP's GD image module available? (Needed to read photos.)
 *
 * @return bool
 */
function nws_gd_ok() {
	return function_exists( 'imagecreatefromstring' ) && function_exists( 'imagecreatetruecolor' );
}

/**
 * Load an image file with GD.
 *
 * @param string $path File path.
 * @return resource|\GdImage|false
 */
function nws_load_image( $path ) {
	if ( ! function_exists( 'imagecreatefromstring' ) || ! is_readable( $path ) ) {
		return false;
	}
	$data = file_get_contents( $path ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	if ( false === $data ) {
		return false;
	}
	if ( function_exists( 'wp_raise_memory_limit' ) ) {
		wp_raise_memory_limit( 'image' );
	}
	$img = @imagecreatefromstring( $data ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
	return $img ? $img : false;
}

/**
 * Fingerprint = design shape (64-bit difference hash) + colour layout (4×4 RGB).
 * A small crop is taken off every edge so frames / watermarks / code numbers matter less.
 *
 * @param string $path Image file.
 * @return array|false { d: 16 hex chars, c: 96 hex chars, name: colour name }
 */
function nws_signature( $path ) {
	$img = nws_load_image( $path );
	if ( ! $img ) {
		return false;
	}
	$w  = imagesx( $img );
	$h  = imagesy( $img );
	$cx = (int) round( $w * 0.06 );
	$cy = (int) round( $h * 0.06 );
	$cw = max( 1, $w - 2 * $cx );
	$ch = max( 1, $h - 2 * $cy );

	// Difference hash (9×8 grey).
	$small = imagecreatetruecolor( 9, 8 );
	imagecopyresampled( $small, $img, 0, 0, $cx, $cy, 9, 8, $cw, $ch );
	$bits = '';
	for ( $y = 0; $y < 8; $y++ ) {
		$prev = null;
		for ( $x = 0; $x < 9; $x++ ) {
			$rgb  = imagecolorat( $small, $x, $y );
			$grey = ( ( $rgb >> 16 ) & 255 ) * 0.299 + ( ( $rgb >> 8 ) & 255 ) * 0.587 + ( $rgb & 255 ) * 0.114;
			if ( null !== $prev ) {
				$bits .= $grey > $prev ? '1' : '0';
			}
			$prev = $grey;
		}
	}
	$dhash = '';
	foreach ( str_split( $bits, 4 ) as $nib ) {
		$dhash .= dechex( bindec( $nib ) );
	}

	// Colour layout 4×4.
	$tiny = imagecreatetruecolor( 4, 4 );
	imagecopyresampled( $tiny, $img, 0, 0, $cx, $cy, 4, 4, $cw, $ch );
	$col = '';
	for ( $y = 0; $y < 4; $y++ ) {
		for ( $x = 0; $x < 4; $x++ ) {
			$rgb  = imagecolorat( $tiny, $x, $y );
			$col .= sprintf( '%02x%02x%02x', ( $rgb >> 16 ) & 255, ( $rgb >> 8 ) & 255, $rgb & 255 );
		}
	}

	$name = nws_colour_name_from_image( $img );
	imagedestroy( $small );
	imagedestroy( $tiny );
	imagedestroy( $img );
	return array(
		'd'    => $dhash,
		'c'    => $col,
		'name' => $name,
	);
}

/**
 * Bits that differ between two hex hashes.
 *
 * @param string $a Hash.
 * @param string $b Hash.
 * @return int
 */
function nws_hamming( $a, $b ) {
	$dist = 0;
	$len  = min( strlen( $a ), strlen( $b ) );
	for ( $i = 0; $i < $len; $i++ ) {
		$x = hexdec( $a[ $i ] ) ^ hexdec( $b[ $i ] );
		while ( $x ) {
			$dist += $x & 1;
			$x   >>= 1;
		}
	}
	return $dist;
}

/**
 * Average colour difference (0–255) between two colour layouts.
 *
 * @param string $a Colour layout hex.
 * @param string $b Colour layout hex.
 * @return float
 */
function nws_colour_distance( $a, $b ) {
	$n = (int) ( min( strlen( $a ), strlen( $b ) ) / 2 );
	if ( ! $n ) {
		return 255.0;
	}
	$sum = 0;
	for ( $i = 0; $i < $n; $i++ ) {
		$sum += abs( hexdec( substr( $a, $i * 2, 2 ) ) - hexdec( substr( $b, $i * 2, 2 ) ) );
	}
	return $sum / $n;
}

/**
 * Biggest colour difference in any one of the 16 areas (0–255).
 * A different saree on the same stand / background changes the middle areas a lot,
 * even when most of the photo (background) is identical.
 *
 * @param string $a Colour layout hex.
 * @param string $b Colour layout hex.
 * @return float
 */
function nws_colour_max_cell( $a, $b ) {
	$cells = (int) ( min( strlen( $a ), strlen( $b ) ) / 6 );
	$max   = 0.0;
	for ( $i = 0; $i < $cells; $i++ ) {
		$d = 0;
		for ( $k = 0; $k < 3; $k++ ) {
			$o  = $i * 6 + $k * 2;
			$d += abs( hexdec( substr( $a, $o, 2 ) ) - hexdec( substr( $b, $o, 2 ) ) );
		}
		$max = max( $max, $d / 3 );
	}
	return $cells ? $max : 255.0;
}

/**
 * Same saree (same photo, maybe resized / re-sent)?
 * Strict on purpose: a re-sent photo differs by only a few points everywhere,
 * while a different saree in the same photoshoot differs strongly in some areas.
 *
 * @param array $a Signature.
 * @param array $b Signature.
 * @return bool
 */
function nws_is_same( $a, $b ) {
	if ( empty( $a['d'] ) || empty( $b['d'] ) || empty( $a['c'] ) || empty( $b['c'] ) ) {
		return false;
	}
	return nws_hamming( $a['d'], $b['d'] ) <= 8
		&& nws_colour_distance( $a['c'], $b['c'] ) <= 8
		&& nws_colour_max_cell( $a['c'], $b['c'] ) <= 18;
}

/**
 * RGB → HSL (h 0–360, s/l 0–1).
 *
 * @param int $r R.
 * @param int $g G.
 * @param int $b B.
 * @return array
 */
function nws_rgb_to_hsl( $r, $g, $b ) {
	$r  /= 255;
	$g  /= 255;
	$b  /= 255;
	$max = max( $r, $g, $b );
	$min = min( $r, $g, $b );
	$l   = ( $max + $min ) / 2;
	if ( $max === $min ) {
		return array( 0, 0, $l );
	}
	$d = $max - $min;
	$s = $l > 0.5 ? $d / ( 2 - $max - $min ) : $d / ( $max + $min );
	if ( $max === $r ) {
		$h = ( $g - $b ) / $d + ( $g < $b ? 6 : 0 );
	} elseif ( $max === $g ) {
		$h = ( $b - $r ) / $d + 2;
	} else {
		$h = ( $r - $g ) / $d + 4;
	}
	return array( $h * 60, $s, $l );
}

/**
 * Friendly saree colour name for one pixel colour.
 *
 * @param int $r R.
 * @param int $g G.
 * @param int $b B.
 * @return string
 */
function nws_colour_name( $r, $g, $b ) {
	list( $h, $s, $l ) = nws_rgb_to_hsl( $r, $g, $b );
	if ( $l < 0.13 ) {
		return 'Black';
	}
	if ( $s < 0.16 ) {
		if ( $l > 0.82 ) {
			return 'White';
		}
		if ( $l > 0.66 ) {
			return 'Off-White';
		}
		return 'Grey';
	}
	if ( $h < 12 || $h >= 345 ) {
		if ( $l < 0.32 ) {
			return 'Maroon';
		}
		return ( $l > 0.58 || ( $s < 0.5 && $l > 0.45 ) ) ? 'Pink' : 'Red';
	}
	if ( $h < 28 ) {
		if ( $l < 0.30 ) {
			return 'Brown';
		}
		if ( $l > 0.70 ) {
			return 'Peach';
		}
		return $s < 0.45 ? 'Copper' : 'Orange';
	}
	if ( $h < 52 ) {
		if ( $l < 0.30 ) {
			return 'Brown';
		}
		if ( $l > 0.72 ) {
			return 'Cream';
		}
		return $s < 0.55 ? 'Gold' : 'Mustard';
	}
	if ( $h < 68 ) {
		return $l > 0.75 ? 'Cream' : 'Yellow';
	}
	if ( $h < 160 ) {
		if ( $l < 0.28 ) {
			return 'Bottle Green';
		}
		return $h < 95 ? 'Parrot Green' : 'Green';
	}
	if ( $h < 195 ) {
		return 'Teal';
	}
	if ( $h < 250 ) {
		if ( $l < 0.30 ) {
			return 'Navy Blue';
		}
		return $l > 0.68 ? 'Sky Blue' : 'Blue';
	}
	if ( $h < 290 ) {
		return $l > 0.68 ? 'Lavender' : 'Purple';
	}
	if ( $l < 0.30 ) {
		return 'Wine';
	}
	return $s > 0.6 && $l < 0.55 ? 'Magenta' : 'Pink';
}

/**
 * Main colour(s) of the saree: looks at the middle of the photo, ignores the far edges.
 *
 * @param resource|\GdImage $img Image.
 * @return string e.g. "Pink" or "Pink & Green".
 */
function nws_colour_name_from_image( $img ) {
	$w    = imagesx( $img );
	$h    = imagesy( $img );
	$grid = imagecreatetruecolor( 10, 12 );
	imagecopyresampled( $grid, $img, 0, 0, (int) ( $w * 0.22 ), (int) ( $h * 0.15 ), 10, 12, (int) ( $w * 0.56 ), (int) ( $h * 0.75 ) );
	$count = array();
	for ( $y = 0; $y < 12; $y++ ) {
		for ( $x = 0; $x < 10; $x++ ) {
			$rgb  = imagecolorat( $grid, $x, $y );
			$name = nws_colour_name( ( $rgb >> 16 ) & 255, ( $rgb >> 8 ) & 255, $rgb & 255 );
			$count[ $name ] = isset( $count[ $name ] ) ? $count[ $name ] + 1 : 1;
		}
	}
	imagedestroy( $grid );
	// Skin / background tones are less likely to be "the saree" – weigh them down.
	foreach ( array( 'Peach', 'Grey', 'Brown', 'White', 'Black' ) as $soft ) {
		if ( isset( $count[ $soft ] ) ) {
			$count[ $soft ] *= 0.6;
		}
	}
	arsort( $count );
	$names = array_keys( $count );
	$first = $names[0];
	if ( isset( $names[1] ) && $count[ $names[1] ] >= 0.45 * $count[ $first ] && $count[ $names[1] ] >= 18 ) {
		return $first . ' & ' . $names[1];
	}
	return $first;
}

/* -------------------------------------------------------------------------
 * 4. Category guessing
 * ---------------------------------------------------------------------- */

/**
 * Words of a name, simplified for matching.
 *
 * @param string $text Text.
 * @return array
 */
function nws_words( $text ) {
	$stop  = array( 'saree', 'sarees', 'sari', 'the', 'and', 'with', 'for', 'very', 'style', 'look', 'wear', 'new', 'collection', 'premium', 'available', 'rich', 'a', 'of', 'in', 'to', 'at', 'light', 'weight', 'lightweight', 'comfortable', 'party', 'royal', 'double', 'shade', 'affordable', 'price', 'uniform', 'design', 'designs', 'colour', 'color', 'colours', 'beautiful', 'trending', 'latest', 'arrival', 'quality', 'best', 'all', 'over', 'body', 'designer', 'pallu', 'blouse', 'border', 'with' );
	$words = preg_split( '/[^a-z0-9]+/', strtolower( $text ) );
	$out   = array();
	foreach ( $words as $w ) {
		if ( strlen( $w ) < 3 || in_array( $w, $stop, true ) ) {
			continue;
		}
		$w = preg_replace( '/(ies)$/', 'y', $w );
		$w = preg_replace( '/(?<=[a-z]{3})s$/', '', $w );
		// Small spelling family.
		$w = str_replace( array( 'inspired', 'kanjeevaram', 'kanchi' ), array( 'celebrity', 'kanchipuram', 'kanchipuram' ), $w );
		$out[ $w ] = true;
	}
	return array_keys( $out );
}

/**
 * Best matching category for a message.
 *
 * @param string $text       Message (title + features).
 * @param array  $categories id => name (leaf categories preferred).
 * @return int 0 = no confident match.
 */
function nws_guess_category( $text, $categories ) {
	$msg = array_flip( nws_words( $text ) );
	$df  = array();
	$cat_words = array();
	foreach ( $categories as $id => $name ) {
		$cat_words[ $id ] = nws_words( $name );
		foreach ( $cat_words[ $id ] as $w ) {
			$df[ $w ] = isset( $df[ $w ] ) ? $df[ $w ] + 1 : 1;
		}
	}
	$best    = 0;
	$best_sc = 0;
	foreach ( $cat_words as $id => $words ) {
		if ( ! $words ) {
			continue;
		}
		$sc  = 0;
		$hit = 0;
		foreach ( $words as $w ) {
			if ( isset( $msg[ $w ] ) ) {
				$sc += 1 / $df[ $w ];
				$hit++;
			}
		}
		$sc = $sc * ( $hit / count( $words ) + 0.5 );
		if ( $sc > $best_sc ) {
			$best_sc = $sc;
			$best    = (int) $id;
		}
	}
	return $best_sc >= 0.3 ? $best : 0;
}
