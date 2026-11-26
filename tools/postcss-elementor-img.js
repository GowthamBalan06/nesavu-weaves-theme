/**
 * PostCSS plugin: boost specificity for image sizes and radius so they beat
 * Elementor's `.elementor img { max-width: 100%; }` reset.
 *
 * Any rule whose selector targets an img and whose properties include
 * width, height, max-width, max-height, object-fit, border-radius or aspect-ratio
 * gets `:where(.mh-theme)` prepended for a specificity bump without side effects.
 *
 * This keeps Elementor's own images untouched while letting theme templates
 * and WooCommerce templates control their own image rendering.
 */

const IMG_PROPS = new Set([
	'width',
	'height',
	'max-width',
	'max-height',
	'object-fit',
	'border-radius',
	'aspect-ratio',
]);

/**
 * @type {import('postcss').PluginCreator}
 */
module.exports = () => {
	return {
		postcssPlugin: 'postcss-elementor-img',
		Rule( rule ) {
			// Only target selectors containing 'img'.
			if ( ! /\bimg\b/i.test( rule.selector ) ) {
				return;
			}
			// Only boost if at least one image property is present.
			let hasImgProp = false;
			rule.walkDecls( ( decl ) => {
				if ( IMG_PROPS.has( decl.prop ) ) {
					hasImgProp = true;
					return false; // stop walking
				}
			} );
			if ( ! hasImgProp ) {
				return;
			}
			// Avoid double-boosting.
			if ( rule.selector.includes( ':where(.mh-theme)' ) ) {
				return;
			}
			// Prepend :where(.mh-theme) to each selector.
			rule.selectors = rule.selectors.map( ( sel ) => {
				return ':where(.mh-theme) ' + sel;
			} );
		},
	};
};

module.exports.postcss = true;
