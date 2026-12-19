<?php

/**
 * Class Es_My_Entities_Shortcode.
 */
abstract class Es_My_Entities_Shortcode extends Es_Shortcode {

	/**
	 * @var WP_Query
	 */
	protected $_query;

	/**
	 * Return query args array for WP_Query object.
	 *
	 * @return mixed
	 */
	abstract public function get_query_args();

	/**
	 * @param $attributes
	 */
	public function merge_shortcode_attr( $attributes ) {
		$request_attributes = empty( $attributes['ignore_search'] ) ? $this->get_request_attributes() : array();

		if ( ! empty( $request_attributes ) ) {
			$attributes = es_parse_args( $request_attributes, $attributes );
		}

		$default = $this->get_default_attributes();
		$this->_attributes = ! empty( $attributes ) ? es_parse_args( $attributes, $default ) : $default; // ?????
	}

	/**
	 * Return the URL parameters that may override the shortcode attributes.
	 *
	 * Only search fields, sort and layout are taken from the URL. Display attributes
	 * (classes, titles, styles and so on) always come from the shortcode itself.
	 *
	 * @return array
	 */
	public function get_request_attributes() {
		$request = es_clean( $_GET );
		$default = $this->get_default_attributes();
		$attributes = array();

		if ( empty( $request ) || ! is_array( $request ) ) {
			return $attributes;
		}

		foreach ( $request as $key => $value ) {
			if ( 'layout' === $key ) {
				if ( is_string( $value ) ) {
					$attributes[ $key ] = sanitize_key( $value );
				}
			} else if ( in_array( $key, $this->get_request_attribute_keys(), true ) ) {
				$attributes[ $key ] = $value;
			} else if ( ! array_key_exists( $key, $default ) && $this->is_search_field( $key ) ) {
				$attributes[ $key ] = $value;
			}
		}

		return $attributes;
	}

	/**
	 * Return the non-field URL parameters that may override the shortcode attributes.
	 *
	 * @return array
	 */
	protected function get_request_attribute_keys() {
		return array( 'sort' );
	}

	/**
	 * Check whether a URL parameter is a search field of the entity.
	 *
	 * @param $key string
	 *
	 * @return bool
	 */
	protected function is_search_field( $key ) {
		$field = es_property_get_field_info( $key );

		return ! empty( $field ) && empty( $field['system'] );
	}

	/**
	 * @param $query
	 */
	public function set_query( $query ) {
		$this->_query = $query;
	}

	/**
	 * @return WP_Query
	 */
	public function get_query() {
		if ( ! $this->_query ) {
			$this->set_loop_uid();
			$query_args = $this->get_query_args();
			$this->_query = new WP_Query( $query_args );
			$this->_query->query_vars['loop_uid'] = $this->_attributes['loop_uid'];
		}

		return $this->_query;
	}

	/**
	 * Set loop id for correct work of pagination & sort.
	 *
	 * @return void
	 */
	protected function set_loop_uid() {
		if ( empty( $this->_attributes['loop_uid'] ) ) {
			global $agencies_shortcode_counter;
			$agencies_shortcode_counter++;
			$this->_attributes['loop_uid'] = $agencies_shortcode_counter;
		}
	}
}
