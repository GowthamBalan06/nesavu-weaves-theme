<?php
/**
 * Story chapters: heading + alternating image / text rows.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

/**
 * Story chapters widget.
 */
class MH_Widget_Story_Chapters extends MH_Widget {
	protected $view   = 'story-chapters';
	protected $layout = array( 'py-12 md:py-16', '' );

	public function get_name() {
		return 'mh-story-chapters';
	}

	public function get_title() {
		return __( 'NW – Story Chapters (alternating image + text)', 'nesavu-weaves' );
	}

	public function get_icon() {
		return 'eicon-post-list';
	}

	protected function mh_fields() {
		return array(
			__( 'Heading', 'nesavu-weaves' )  => array(
				'kicker' => array( 'text', __( 'Small label', 'nesavu-weaves' ), 'How It All Began' ),
				'title'  => array( 'textarea', __( 'Title', 'nesavu-weaves' ), 'The Story Behind Nesavu' ),
				'text'   => array( 'textarea', __( 'Text', 'nesavu-weaves' ), 'Three simple ideas guide everything we do – the weaving town we source from, how we choose each saree, and how it reaches your home.' ),
			),
			__( 'Chapters', 'nesavu-weaves' ) => array(
				'items' => array(
					'repeater',
					__( 'Chapters', 'nesavu-weaves' ),
					array(
						array( 'label' => 'Chapter I', 'title' => 'Why Elampillai Sarees?', 'text' => 'Elampillai, a small town near Salem in Tamil Nadu, has woven sarees for generations. It is especially loved for its soft silk sarees – light to wear, easy to drape and rich with zari borders – and for its silk cotton sarees for everyday elegance.', 'text2' => 'Being based in Salem, we know how much these sarees are loved – and how hard it can be to buy genuine Elampillai sarees online with confidence. Nesavu Weaves was started to make that simple.', 'tag' => 'Elampillai, Salem, Tamil Nadu', 'quote' => '' ),
						array( 'label' => 'Chapter II', 'title' => 'How We Choose Every Saree', 'text' => 'We visit weaving units in Elampillai and pick designs one by one – checking the fabric, the zari, the border and the finishing. Only sarees we would happily gift to our own family make it to the website.', 'text2' => 'Every saree is photographed in natural light so that what you see is what you receive. Fabric, length and blouse details are listed on every product.', 'tag' => '', 'quote' => '“If we would not gift it to our own mother, we will not sell it to you.”' ),
						array( 'label' => 'Chapter III', 'title' => 'From Elampillai to Your Doorstep', 'text' => 'Once you order, we check the saree again, fold it carefully and pack it securely. It ships with a trusted courier partner and you receive a tracking link by email.', 'text2' => 'Have a question before you buy? Message us on WhatsApp – we are happy to share more photos or a video of any saree.', 'tag' => 'Pan-India Delivery', 'quote' => '' ),
					),
					array(
						'title'  => 'title',
						'fields' => array(
							'image' => array( 'media', __( 'Image (landscape)', 'nesavu-weaves' ), '' ),
							'label' => array( 'text', __( 'Small label', 'nesavu-weaves' ), '' ),
							'title' => array( 'text', __( 'Title', 'nesavu-weaves' ), '' ),
							'text'  => array( 'textarea', __( 'Paragraph 1', 'nesavu-weaves' ), '' ),
							'text2' => array( 'textarea', __( 'Paragraph 2', 'nesavu-weaves' ), '' ),
							'quote' => array( 'textarea', __( 'Quote (optional)', 'nesavu-weaves' ), '' ),
							'tag'   => array( 'text', __( 'Location / tag line (optional)', 'nesavu-weaves' ), '' ),
						),
					),
				),
			),
		);
	}
}
