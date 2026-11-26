<?php
/**
 * Base class for the Nesavu Weaves Elementor widgets.
 *
 * Child classes only describe their fields in mh_fields(); this class turns them into
 * Elementor controls and renders inc/elementor/views/{view}.php with the settings.
 *
 * Field spec: 'key' => array( type, label, default, extra[] )
 * Types: text, textarea, url, media, icon, select, number, switch, cats, cat, repeater.
 * Repeater extra: array( 'fields' => array( ...same spec... ), 'title' => 'key' ).
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Widget_Base;

/**
 * Base widget.
 */
abstract class MH_Widget extends Widget_Base {

	/**
	 * View file name (inc/elementor/views/{view}.php).
	 *
	 * @var string
	 */
	protected $view = '';

	/**
	 * Default section padding / background (used by sec()).
	 *
	 * @var array
	 */
	protected $layout = array( 'py-16 md:py-20', '' );

	/**
	 * Field definitions grouped by panel section.
	 *
	 * @return array section label => fields
	 */
	abstract protected function mh_fields();

	/**
	 * Widget category.
	 *
	 * @return string[]
	 */
	public function get_categories() {
		return array( 'meenatchi' );
	}

	/**
	 * Search keywords.
	 *
	 * @return string[]
	 */
	public function get_keywords() {
		return array( 'meenatchi', 'saree', 'heritage' );
	}

	/**
	 * Register controls from mh_fields().
	 */
	protected function register_controls() {
		$i = 0;
		foreach ( $this->mh_fields() as $section => $fields ) {
			$this->start_controls_section(
				'mh_section_' . $i++,
				array(
					'label' => $section,
					'tab'   => Controls_Manager::TAB_CONTENT,
				)
			);
			foreach ( $fields as $key => $spec ) {
				if ( 'repeater' === $spec[0] ) {
					$repeater = new Repeater();
					foreach ( $spec[3]['fields'] as $rkey => $rspec ) {
						$repeater->add_control( $rkey, $this->control_args( $rspec ) );
					}
					$this->add_control(
						$key,
						array(
							'label'       => $spec[1],
							'type'        => Controls_Manager::REPEATER,
							'fields'      => $repeater->get_controls(),
							'default'     => $spec[2],
							'title_field' => '{{{ ' . ( isset( $spec[3]['title'] ) ? $spec[3]['title'] : 'title' ) . ' }}}',
						)
					);
					continue;
				}
				$this->add_control( $key, $this->control_args( $spec ) );
			}
			$this->end_controls_section();
		}

		// Layout section (all widgets).
		$this->start_controls_section(
			'mh_layout',
			array(
				'label' => __( 'Section Layout', 'nesavu-weaves' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);
		$this->add_control(
			'mh_spacing',
			array(
				'label'   => __( 'Top & bottom spacing', 'nesavu-weaves' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'default',
				'options' => array(
					'default' => __( 'Design default', 'nesavu-weaves' ),
					'large'   => __( 'Large', 'nesavu-weaves' ),
					'small'   => __( 'Small', 'nesavu-weaves' ),
					'none'    => __( 'None', 'nesavu-weaves' ),
				),
			)
		);
		$this->add_control(
			'mh_bg',
			array(
				'label'   => __( 'Background', 'nesavu-weaves' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'default',
				'options' => array(
					'default' => __( 'Design default', 'nesavu-weaves' ),
					'surface' => __( 'Ivory', 'nesavu-weaves' ),
					'white'   => __( 'White', 'nesavu-weaves' ),
					'cream'   => __( 'Cream', 'nesavu-weaves' ),
					'sand'    => __( 'Sand', 'nesavu-weaves' ),
				),
			)
		);
		$this->add_control(
			'mh_anchor',
			array(
				'label'       => __( 'Anchor ID (for #links)', 'nesavu-weaves' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'description' => __( 'e.g. bridal – then link to #bridal', 'nesavu-weaves' ),
			)
		);
		$this->end_controls_section();
	}

	/**
	 * Map a field spec to Elementor control args.
	 *
	 * @param array $spec Spec.
	 * @return array
	 */
	protected function control_args( $spec ) {
		list( $type, $label ) = $spec;
		$default              = isset( $spec[2] ) ? $spec[2] : '';
		$extra                = isset( $spec[3] ) ? $spec[3] : array();
		$args                 = array(
			'label'       => $label,
			'label_block' => true,
		);
		switch ( $type ) {
			case 'textarea':
				$args['type'] = Controls_Manager::TEXTAREA;
				$args['rows'] = 3;
				break;
			case 'url':
				$args['type']    = Controls_Manager::URL;
				$default         = is_array( $default ) ? $default : array( 'url' => $default );
				$args['options'] = array( 'url', 'is_external', 'nofollow' );
				break;
			case 'media':
				$args['type'] = Controls_Manager::MEDIA;
				$default      = is_array( $default ) ? $default : array( 'url' => $default );
				break;
			case 'icon':
				$args['type']    = Controls_Manager::SELECT2;
				$args['options'] = mh_icon_choices();
				break;
			case 'select':
				$args['type']    = Controls_Manager::SELECT;
				$args['options'] = isset( $extra['options'] ) ? $extra['options'] : array();
				break;
			case 'number':
				$args['type']        = Controls_Manager::NUMBER;
				$args['label_block'] = false;
				break;
			case 'switch':
				$args['type']         = Controls_Manager::SWITCHER;
				$args['return_value'] = 'yes';
				$args['label_block']  = false;
				break;
			case 'cats':
				$args['type']     = Controls_Manager::SELECT2;
				$args['multiple'] = true;
				$args['options']  = mh_el_product_cats();
				break;
			case 'cat':
				$args['type']    = Controls_Manager::SELECT2;
				$args['options'] = array( '' => __( '— All products —', 'nesavu-weaves' ) ) + mh_el_product_cats();
				break;
			default:
				$args['type'] = Controls_Manager::TEXT;
		}
		$args['default'] = $default;
		if ( ! empty( $extra['desc'] ) ) {
			$args['description'] = $extra['desc'];
		}
		if ( ! empty( $extra['condition'] ) ) {
			$args['condition'] = $extra['condition'];
		}
		return $args;
	}

	/**
	 * Padding classes honouring the "Top & bottom spacing" control.
	 *
	 * @param array  $s   Settings.
	 * @param string $def Default padding classes (null = widget default).
	 * @return string
	 */
	public function pad( $s, $def = null ) {
		$def  = null === $def ? $this->layout[0] : $def;
		$pads = array(
			'large' => 'py-20 md:py-28',
			'small' => 'py-8 md:py-10',
			'none'  => 'py-0',
		);
		$sp   = isset( $s['mh_spacing'] ) ? $s['mh_spacing'] : 'default';
		return isset( $pads[ $sp ] ) ? $pads[ $sp ] : $def;
	}

	/**
	 * Background classes honouring the "Background" control.
	 *
	 * @param array  $s   Settings.
	 * @param string $def Default background classes (null = widget default).
	 * @return string
	 */
	public function bg( $s, $def = null ) {
		$def = null === $def ? $this->layout[1] : $def;
		$bgs = array(
			'surface' => 'bg-surface',
			'white'   => 'bg-surface-container-lowest',
			'cream'   => 'bg-surface-container-low',
			'sand'    => 'bg-surface-container',
		);
		$b   = isset( $s['mh_bg'] ) ? $s['mh_bg'] : 'default';
		return isset( $bgs[ $b ] ) ? $bgs[ $b ] : $def;
	}

	/**
	 * Padding + background.
	 *
	 * @param array $s Settings.
	 * @return string
	 */
	public function sec( $s ) {
		return trim( $this->pad( $s ) . ' ' . $this->bg( $s ) );
	}

	/**
	 * Optional id attribute.
	 *
	 * @param array $s Settings.
	 * @return string
	 */
	public function anchor( $s ) {
		return ! empty( $s['mh_anchor'] ) ? ' id="' . esc_attr( sanitize_title( $s['mh_anchor'] ) ) . '"' : '';
	}

	/**
	 * Render the view.
	 */
	protected function render() {
		$s    = $this->get_settings_for_display();
		$w    = $this;
		$file = MH_DIR . '/inc/elementor/views/' . $this->view . '.php';
		if ( file_exists( $file ) ) {
			echo '<div class="mh-el mh-el--' . esc_attr( $this->view ) . '">';
			include $file;
			echo '</div>';
		}
	}
}
