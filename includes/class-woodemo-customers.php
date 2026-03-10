<?php
/**
 * Customer data generator — produces realistic customers using built-in
 * country datasets (no external API required).
 *
 * @package WooDemo_Orders
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WooDemo_Customers {

	/** @var array|null Cached country data */
	private static $countries = null;

	/**
	 * Transliteration map for Cyrillic (Ukrainian) → Latin.
	 */
	private static $cyrillic_map = [
		'А' => 'A',  'Б' => 'B',  'В' => 'V',  'Г' => 'H',  'Ґ' => 'G',
		'Д' => 'D',  'Е' => 'E',  'Є' => 'Ye', 'Ж' => 'Zh', 'З' => 'Z',
		'И' => 'Y',  'І' => 'I',  'Ї' => 'Yi', 'Й' => 'Y',  'К' => 'K',
		'Л' => 'L',  'М' => 'M',  'Н' => 'N',  'О' => 'O',  'П' => 'P',
		'Р' => 'R',  'С' => 'S',  'Т' => 'T',  'У' => 'U',  'Ф' => 'F',
		'Х' => 'Kh', 'Ц' => 'Ts', 'Ч' => 'Ch', 'Ш' => 'Sh', 'Щ' => 'Shch',
		'Ь' => '',   'Ю' => 'Yu', 'Я' => 'Ya',
		'а' => 'a',  'б' => 'b',  'в' => 'v',  'г' => 'h',  'ґ' => 'g',
		'д' => 'd',  'е' => 'e',  'є' => 'ye', 'ж' => 'zh', 'з' => 'z',
		'и' => 'y',  'і' => 'i',  'ї' => 'yi', 'й' => 'y',  'к' => 'k',
		'л' => 'l',  'м' => 'm',  'н' => 'n',  'о' => 'o',  'п' => 'p',
		'р' => 'r',  'с' => 's',  'т' => 't',  'у' => 'u',  'ф' => 'f',
		'х' => 'kh', 'ц' => 'ts', 'ч' => 'ch', 'ш' => 'sh', 'щ' => 'shch',
		'ь' => '',   'ю' => 'yu', 'я' => 'ya', 'ъ' => '',   ''  => '',
	];

	/**
	 * Diacritics → ASCII map for Latin-based scripts.
	 */
	private static $diacritics_map = [
		'ä' => 'ae', 'ö' => 'oe', 'ü' => 'ue', 'ß' => 'ss',
		'Ä' => 'Ae', 'Ö' => 'Oe', 'Ü' => 'Ue',
		'á' => 'a',  'à' => 'a',  'â' => 'a',  'ã' => 'a',  'å' => 'a',
		'é' => 'e',  'è' => 'e',  'ê' => 'e',  'ë' => 'e',
		'í' => 'i',  'ì' => 'i',  'î' => 'i',  'ï' => 'i',
		'ó' => 'o',  'ò' => 'o',  'ô' => 'o',  'õ' => 'o',  'ø' => 'o',
		'ú' => 'u',  'ù' => 'u',  'û' => 'u',
		'ý' => 'y',  'ÿ' => 'y',
		'ñ' => 'n',  'ç' => 'c',
		'ş' => 's',  'ğ' => 'g',  'ı' => 'i',
		'ą' => 'a',  'ć' => 'c',  'ę' => 'e',  'ł' => 'l',  'ń' => 'n',
		'ś' => 's',  'ź' => 'z',  'ż' => 'z',
		'č' => 'c',  'ď' => 'd',  'ě' => 'e',  'ň' => 'n',  'ř' => 'r',
		'š' => 's',  'ť' => 't',  'ů' => 'u',  'ž' => 'z',
		'ă' => 'a',  'ș' => 's',  'ț' => 't',
		'Á' => 'A',  'À' => 'A',  'Â' => 'A',  'Ã' => 'A',  'Å' => 'A',
		'É' => 'E',  'È' => 'E',  'Ê' => 'E',  'Ë' => 'E',
		'Í' => 'I',  'Ì' => 'I',  'Î' => 'I',  'Ï' => 'I',
		'Ó' => 'O',  'Ò' => 'O',  'Ô' => 'O',  'Õ' => 'O',  'Ø' => 'O',
		'Ú' => 'U',  'Ù' => 'U',  'Û' => 'U',
		'Ñ' => 'N',  'Ç' => 'C',
		'Ş' => 'S',  'Ğ' => 'G',  'İ' => 'I',
		'Ą' => 'A',  'Ć' => 'C',  'Ę' => 'E',  'Ł' => 'L',  'Ń' => 'N',
		'Ś' => 'S',  'Ź' => 'Z',  'Ż' => 'Z',
		'Č' => 'C',  'Ď' => 'D',  'Ě' => 'E',  'Ň' => 'N',  'Ř' => 'R',
		'Š' => 'S',  'Ť' => 'T',  'Ů' => 'U',  'Ž' => 'Z',
		'Ă' => 'A',  'Ș' => 'S',  'Ț' => 'T',
	];

	/* ---------------------------------------------------------------
	 * Public API
	 * ------------------------------------------------------------- */

	/**
	 * Return loaded country datasets keyed by ISO code.
	 */
	public static function get_countries_data(): array {
		if ( self::$countries === null ) {
			self::$countries = require WOODEMO_PLUGIN_DIR . 'includes/countries.php';
		}
		return self::$countries;
	}

	/**
	 * Return [ 'US' => 'United States', … ] list for UI.
	 */
	public static function get_available_countries(): array {
		$data   = self::get_countries_data();
		$result = [];
		foreach ( $data as $code => $info ) {
			$result[ $code ] = $info['name'];
		}
		asort( $result );
		return $result;
	}

	/**
	 * Generate a single realistic customer for the given country code.
	 *
	 * @param string $country_code ISO 2-letter code.
	 * @return array WooCommerce-compatible address array.
	 */
	public static function generate( string $country_code ): array {
		$data = self::get_countries_data();
		if ( ! isset( $data[ $country_code ] ) ) {
			$country_code = array_rand( $data );
		}
		$c = $data[ $country_code ];

		// Pick gender randomly
		$gender     = wp_rand( 0, 1 ) ? 'male' : 'female';
		$first_name = $c[ $gender . '_first_names' ][ array_rand( $c[ $gender . '_first_names' ] ) ];
		$last_name  = $c['last_names'][ array_rand( $c['last_names'] ) ];

		// Email
		$email = self::generate_email( $first_name, $last_name, $c['email_domains'] );

		// Phone
		$phone = self::generate_from_format(
			$c['phone_formats'][ array_rand( $c['phone_formats'] ) ]
		);

		// Address
		$street_num = wp_rand( 1, 200 );
		$street     = $c['street_names'][ array_rand( $c['street_names'] ) ];
		$suffix     = $c['street_suffixes'][ array_rand( $c['street_suffixes'] ) ];
		$address_1  = str_replace(
			[ '{n}', '{s}', '{t}' ],
			[ $street_num, $street, $suffix ],
			$c['address_format']
		);
		// Clean up double spaces, trailing/leading commas
		$address_1 = trim( preg_replace( '/\s{2,}/', ' ', $address_1 ), ' ,' );

		// City
		$city = $c['cities'][ array_rand( $c['cities'] ) ];

		// State
		$state = '';
		if ( ! empty( $c['states'] ) ) {
			$state = $c['states'][ array_rand( $c['states'] ) ];
		}

		// Postcode
		$postcode = self::generate_from_format(
			$c['postcode_formats'][ array_rand( $c['postcode_formats'] ) ]
		);

		return [
			'first_name' => $first_name,
			'last_name'  => $last_name,
			'email'      => $email,
			'phone'      => $phone,
			'address_1'  => $address_1,
			'city'       => $city,
			'state'      => $state,
			'postcode'   => $postcode,
			'country'    => $country_code,
		];
	}

	/* ---------------------------------------------------------------
	 * Internal helpers
	 * ------------------------------------------------------------- */

	/**
	 * Produce a realistic-looking e-mail address.
	 */
	private static function generate_email( string $first, string $last, array $domains ): string {
		$f      = self::to_ascii( mb_strtolower( $first, 'UTF-8' ) );
		$l      = self::to_ascii( mb_strtolower( $last, 'UTF-8' ) );
		$domain = $domains[ array_rand( $domains ) ];

		// Remove spaces/hyphens for the local part variants
		$f = preg_replace( '/[^a-z]/', '', $f );
		$l = preg_replace( '/[^a-z]/', '', $l );

		if ( empty( $f ) ) {
			$f = 'user';
		}
		if ( empty( $l ) ) {
			$l = 'demo';
		}

		$patterns = [
			$f . '.' . $l,
			$f . $l,
			$f[0] . '.' . $l,
			$f . '.' . substr( $l, 0, 1 ),
			$f . wp_rand( 1, 99 ),
			$f . '.' . $l . wp_rand( 1, 99 ),
		];

		return $patterns[ array_rand( $patterns ) ] . '@' . $domain;
	}

	/**
	 * Convert a format string to a value. # → digit, A → uppercase letter.
	 */
	private static function generate_from_format( string $format ): string {
		$result = '';
		$len    = strlen( $format );
		for ( $i = 0; $i < $len; $i++ ) {
			$ch = $format[ $i ];
			if ( '#' === $ch ) {
				$result .= wp_rand( 0, 9 );
			} elseif ( 'A' === $ch ) {
				$result .= chr( wp_rand( 65, 90 ) );
			} else {
				$result .= $ch;
			}
		}
		return $result;
	}

	/**
	 * Transliterate any string to ASCII-safe characters.
	 */
	private static function to_ascii( string $str ): string {
		// Cyrillic first
		$str = strtr( $str, self::$cyrillic_map );
		// Then diacritics
		$str = strtr( $str, self::$diacritics_map );
		return $str;
	}
}
