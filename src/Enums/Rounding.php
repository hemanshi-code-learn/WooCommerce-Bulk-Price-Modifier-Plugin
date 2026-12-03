<?php
/**
 * Rounding Enum
 *
 * Controls how the final price is rounded to a whole number.
 */

declare( strict_types=1 );

namespace WCBulkPriceManager\Enums;

enum Rounding: string {
	case NONE    = 'none';
	case NEAREST = 'nearest';
	case UP      = 'up';
	case DOWN    = 'down';

	public function label(): string {
		return match ( $this ) {
			self::NONE    => __( 'No rounding', 'wc-bulk-price-manager' ),
			self::NEAREST => __( 'Round to nearest', 'wc-bulk-price-manager' ),
			self::UP      => __( 'Round up', 'wc-bulk-price-manager' ),
			self::DOWN    => __( 'Round down', 'wc-bulk-price-manager' ),
		};
	}

	/**
	 * Apply this rounding mode to a price.
	 */
	public function apply( float $price ): float {
		return match ( $this ) {
			self::NONE    => $price,
			self::NEAREST => round( $price ),
			// round() first removes float noise (e.g. 30.0000000001 -> 30).
			self::UP      => ceil( round( $price, 4 ) ),
			self::DOWN    => floor( round( $price, 4 ) ),
		};
	}
}
