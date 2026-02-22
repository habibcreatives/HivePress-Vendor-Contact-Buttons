<?php
/**
 * Plugin Name: HivePress Vendor Contact Buttons
 * Description: Adds Email / Call / WhatsApp buttons to HivePress vendor cards.
 * Author: Adnan Habib
 * Version: 1.2.7
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter(
	'hivepress/v1/templates/vendor_view_block/blocks',
	function( $blocks, $template ) {

		$vendor = $template->get_context( 'vendor' );
		if ( ! $vendor ) {
			return $blocks;
		}

		// Fetch vendor attribute values.
		$email    = trim( (string) $vendor->get_contact_email() );
		$phone    = trim( (string) $vendor->get_contact_phone() );
		$whatsapp = trim( (string) $vendor->get_contact_whatsapp() );

		if ( $email === '' && $phone === '' && $whatsapp === '' ) {
			return $blocks;
		}

		$html = '<div class="hp-vendor-contact-buttons">';

		// Email button.
		if ( $email ) {
			$html .= sprintf(
				'<a class="hp-vendor-contact-btn hp-vendor-contact-btn--email" href="mailto:%1$s">
					<span class="hp-vendor-contact-btn__icon dashicons dashicons-email"></span>
					<span class="hp-vendor-contact-btn__label">%2$s</span>
				</a>',
				esc_attr( $email ),
				esc_html__( 'Email', 'hp-vendor-contact-buttons' )
			);
		}

		// Phone button.
		if ( $phone ) {
			$tel = preg_replace( "/[^0-9\+]/", "", $phone );
			$html .= sprintf(
				'<a class="hp-vendor-contact-btn hp-vendor-contact-btn--phone" href="tel:%1$s">
					<span class="hp-vendor-contact-btn__icon dashicons dashicons-phone"></span>
					<span class="hp-vendor-contact-btn__label">%2$s</span>
				</a>',
				esc_attr( $tel ),
				esc_html__( 'Call', 'hp-vendor-contact-buttons' )
			);
		}

		// WhatsApp button.
		if ( $whatsapp ) {
			$wa = preg_replace( "/[^0-9]/", "", $whatsapp );
			$html .= sprintf(
				'<a class="hp-vendor-contact-btn hp-vendor-contact-btn--whatsapp" href="https://wa.me/%1$s" target="_blank" rel="noopener">
					<span class="hp-vendor-contact-btn__icon hp-wa-icon"> <svg width="18" height="18" viewBox="0 0 32 32" fill="currentColor" xmlns="http://www.w3.org/2000/svg"> <path d="M16.001 2.667c-7.364 0-13.334 5.97-13.334 13.333 0 2.35.613 4.646 1.781 6.667L2.667 29.333l6.889-1.75c1.93 1.03 4.102 1.573 6.445 1.573h.001c7.364 0 13.333-5.97 13.333-13.333S23.365 2.667 16.001 2.667zm0 24c-2.01 0-3.958-.542-5.667-1.573l-.406-.24-4.084 1.037 1.086-3.91-.265-.402C5.27 20.042 4.667 18.083 4.667 16c0-6.273 5.061-11.333 11.334-11.333S27.334 9.727 27.334 16c0 6.272-5.061 10.667-11.333 10.667zm6.05-8.565c-.33-.165-1.958-.966-2.261-1.079-.302-.113-.523-.165-.744.165-.22.33-.853 1.078-1.046 1.298-.192.22-.385.248-.716.083-.33-.165-1.396-.514-2.66-1.64-.983-.877-1.647-1.96-1.84-2.29-.192-.33-.02-.507.145-.672.149-.148.33-.385.495-.578.165-.192.22-.33.33-.55.11-.22.055-.412-.028-.577-.083-.165-.744-1.798-1.02-2.46-.269-.645-.543-.56-.744-.57-.192-.01-.412-.012-.632-.012-.22 0-.578.083-.88.412-.302.33-1.158 1.13-1.158 2.75s1.186 3.188 1.351 3.408c.165.22 2.334 3.565 5.656 4.857.791.341 1.408.544 1.889.694.793.252 1.513.216 2.083.131.635-.095 1.958-.799 2.236-1.57.275-.77.275-1.43.192-1.57-.083-.138-.302-.22-.632-.385z"/> </svg> </span>
					<span class="hp-vendor-contact-btn__label">%2$s</span>
				</a>',
				esc_attr( $wa ),
				esc_html__( '', 'hp-vendor-contact-buttons' )
			);
		}

		$html .= '</div>';

		$blocks = hivepress()->helper->merge_trees(
			[ 'blocks' => $blocks ],
			[
				'blocks' => [
					'vendor_footer' => [
						'blocks' => [
							'vendor_contact_buttons' => [
								'type'    => 'content',
								'content' => $html,
								'_order'  => 5,
							],
						],
					],
				],
			]
		)['blocks'];

		return $blocks;
	},
	1000,
	2
);


add_action(
	'wp_enqueue_scripts',
	function () {

		// Load dashicons on frontend (for icons).
		wp_enqueue_style( 'dashicons' );

		wp_register_style( 'hp-vendor-contact-buttons', false );
		wp_enqueue_style( 'hp-vendor-contact-buttons' );

		$css = '
		.hp-vendor__footer {
			display: flex !important;
			align-items: center;
			padding: 10px 15px;
			gap: 10px;
		}

		.hp-vendor__footer > .hp-vendor__actions {
			order: 1;
			flex-shrink: 0;
		}

		.hp-vendor__footer > .hp-vendor-contact-buttons {
			order: 2;
			margin-left: auto;
			display: inline-flex;
			gap: 8px;
			flex-wrap: nowrap;
		}

		.hp-vendor-contact-btn {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			padding: 7px 12px;
			border-radius: 4px;
			font-size: 14px;
			font-weight: 500;
			text-decoration: none;
			border: none;
			white-space: nowrap;
			box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
		}

		.hp-vendor-contact-btn__icon {
			margin-right: 4px;
			font-size: 18px;
			margin-top: 2px;
		}
		
		.hp-wa-icon svg {
			width: 22px;
		    height: 22px;
		    display: block;
		    margin-left: 3px;
		    margin-top: -2px;
		}


		.hp-vendor-contact-buttons a {
		    transition: all 0.4s;
		}

		.hp-vendor-contact-btn--email {
			background: #edf2ff;
			color: #1d4ed8;
		}

		.hp-vendor-contact-btn--email:hover {
		    background: #d9e3fb;
		}


		.hp-vendor-contact-btn--phone {
			background: #ffe5e5;
			color: #e11d48;
		}
		
		.hp-vendor-contact-btn--phone:hover {
		    background: #fcd2d2;
		    color: #ff1212 !important;
		}

		.hp-vendor-contact-btn--whatsapp {
			background: #e7f9ec;
			color: #22c55e;
		}

		.hp-vendor-contact-btn:hover {
		    opacity: 0.9;
		    color: #000DDD;
		}
		';

		wp_add_inline_style( 'hp-vendor-contact-buttons', $css );
	}
);