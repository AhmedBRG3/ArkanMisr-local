<?php if ( ! defined( 'UB' ) ) die( 'Forbidden' );

/**
 * @since 2.4.10
 */
abstract class UB_Type {
	/**
	 * @return string Unique type
	 */
	abstract public function get_type();
}
