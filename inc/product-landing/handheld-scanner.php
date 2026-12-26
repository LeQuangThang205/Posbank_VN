<?php
/**
 * Dá»¯ liá»‡u Landing Page 1:1 posbank.com (Ä‘Ă£ Viá»‡t hĂ³a 100%) cho HANDHELD SCANNER.
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'slug' => 'handheld-scanner',
	'css_class' => 'handheld-scanner',
	'model' => 'HANDHELD SCANNER',
	'cat_label' => 'THIáº¾T Bá» NGOáº I VI',
	'cat_icon' => 'assets/image/ico/ico-hardware-list03.png',
	'datasheet_url' => '',
	'datasheet_title' => 'TĂ i liá»‡u thĂ´ng sá»‘ MĂ¡y quĂ©t mĂ£ váº¡ch cáº§m tay POSBANK',
	'datasheet_desc' => 'ThĂ´ng tin ká»¹ thuáº­t cho dĂ²ng mĂ¡y quĂ©t mĂ£ váº¡ch cáº§m tay chĂ­nh hĂ£ng POSBANK.',
	'datasheet_date' => '01/03/2026',
	'hero' => array(
		'title' => 'MĂY QUĂ‰T MĂƒ Váº CH Cáº¦M TAY',
		'desc' => 'MĂ¡y quĂ©t mĂ£ váº¡ch cáº§m tay chĂ­nh hĂ£ng POSBANK sá»Ÿ há»¯u thiáº¿t káº¿ cĂ´ng thĂ¡i há»c vá»«a tay, tá»‘c Ä‘á»™ giáº£i mĂ£ 1D & 2D cá»±c nhanh ngay cáº£ trĂªn mĂ n hĂ¬nh Ä‘iá»‡n thoáº¡i hoáº·c tem nhĂ£n bá»‹ má», káº¿t ná»‘i Plug & Play tiá»‡n lá»£i vá»›i toĂ n bá»™ há»‡ sinh thĂ¡i POS vĂ  Kiosk POSBANK.',
		'bg' => 'products/handheld-scanner/bg-fea-intro-handheld-scanner.jpg',
	),
	'versatile' => array(
		'slogan' => 'QUĂ‰T NHANH Â· CHĂNH XĂC Â· THIáº¾T Káº¾ CĂ”NG THĂI Há»ŒC',
		'desc' => '',
		'items' => array(
			array(
				'icon' => 'assets/image/ico/ico-versatile-list02.png',
				'label' => 'Giáº£i mĂ£ nháº¡y cáº£ mĂ£ váº¡ch<br>1D vĂ  2D (QR Code, PDF417)',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list03.png',
				'label' => 'Äá»c tá»‘t mĂ£ trĂªn giáº¥y<br>vĂ  mĂ n hĂ¬nh Ä‘iá»‡n thoáº¡i',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list07.png',
				'label' => 'Káº¿t ná»‘i USB Plug & Play<br>khĂ´ng cáº§n cĂ i Ä‘áº·t phá»©c táº¡p',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list08.png',
				'label' => 'TĂ¹y chá»n chĂ¢n Ä‘áº¿ ráº£nh tay<br>tá»± Ä‘á»™ng cáº£m biáº¿n quĂ©t',
			),
		),
	),
	'design' => array(
		'title' => 'THIáº¾T Káº¾ & á»¨NG Dá»¤NG',
		'headline' => 'Gá»n nháº¹, bá»n bá»‰ cho thu ngĂ¢n & kiá»ƒm kho',
		'paragraphs' => array(
			'Tay cáº§m cĂ´ng thĂ¡i há»c giáº£m má»i khi quĂ©t hĂ ng hĂ³a liĂªn tá»¥c suá»‘t ca lĂ m viá»‡c. Khung vá» chá»‘ng va Ä‘áº­p tá»‘t, Ä‘á»“ng bá»™ mĂ u sáº¯c vĂ  kiá»ƒu dĂ¡ng hiá»‡n Ä‘áº¡i cĂ¹ng mĂ¡y POS POSBANK táº¡i quáº§y bĂ¡n láº», siĂªu thá»‹ mini, nhĂ  thuá»‘c vĂ  kho váº­n.',
		),
		'image' => 'products/etc-all-list-handheld-scanner.jpg',
	),
	'proc_rows' => array(),
	'specs' => array(
		array(
			'group' => 'Kháº£ nÄƒng giáº£i mĂ£ (Decoding)',
			'rows' => array(
				array(
					'key' => 'Loáº¡i mĂ£ váº¡ch há»— trá»£',
					'val' => '1D (EAN-13, EAN-8, UPC-A, UPC-E, Code 128, Code 39, ITF...) & 2D (QR Code, Data Matrix, PDF417)',
				),
				array(
					'key' => 'Nguá»“n Ä‘á»c',
					'val' => 'Äá»c mÆ°á»£t trĂªn tem nhĂ£n giáº¥y, tháº» thĂ nh viĂªn vĂ  mĂ n hĂ¬nh Ä‘iá»‡n thoáº¡i thĂ´ng minh',
				),
			),
		),
		array(
			'group' => 'Giao tiáº¿p (Interface)',
			'rows' => array(
				array(
					'key' => 'Cá»•ng káº¿t ná»‘i',
					'val' => 'USB HID / USB Virtual COM (Plug & Play)',
				),
				array(
					'key' => 'Há»‡ Ä‘iá»u hĂ nh tÆ°Æ¡ng thĂ­ch',
					'val' => 'Windows, Android, Linux',
				),
			),
		),
		array(
			'group' => 'Cháº¿ Ä‘á»™ hoáº¡t Ä‘á»™ng (Operation)',
			'rows' => array(
				array(
					'key' => 'Cháº¿ Ä‘á»™ quĂ©t',
					'val' => 'Nháº¥n nĂºt thá»§ cĂ´ng hoáº·c quĂ©t tá»± Ä‘á»™ng ráº£nh tay khi Ä‘áº·t trĂªn chĂ¢n Ä‘áº¿',
				),
				array(
					'key' => 'TĂ­n hiá»‡u bĂ¡o',
					'val' => 'ÄĂ¨n LED hiá»ƒn thá»‹ tráº¡ng thĂ¡i & cĂ²i bĂ­p xĂ¡c nháº­n Ä‘á»c thĂ nh cĂ´ng',
				),
			),
		),
		array(
			'group' => 'Váº­t lĂ½ & Äá»™ bá»n (Physical)',
			'rows' => array(
				array(
					'key' => 'Thiáº¿t káº¿',
					'val' => 'Cáº§m tay cĂ´ng thĂ¡i há»c gá»n nháº¹, chá»‘ng va Ä‘áº­p chuáº©n thÆ°Æ¡ng máº¡i',
				),
				array(
					'key' => 'MĂ u sáº¯c',
					'val' => 'Äen tiĂªu chuáº©n POSBANK',
				),
			),
		),
		array(
			'group' => 'á»¨ng dá»¥ng (Applications)',
			'rows' => array(
				array(
					'key' => 'LÄ©nh vá»±c phĂ¹ há»£p',
					'val' => 'Quáº§y thu ngĂ¢n siĂªu thá»‹, cá»­a hĂ ng bĂ¡n láº», nhĂ  thuá»‘c, quĂ©t mĂ£ voucher/thanh toĂ¡n QR táº¡i chuá»—i F&B',
				),
			),
		),
	),
);
