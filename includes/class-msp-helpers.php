<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class MSP_Helpers {

    /**
     * Get option helper
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    public static function get_option( $key, $default = '' ) {
        $opts = get_option( 'msp_options', array() );
        return isset( $opts[ $key ] ) ? $opts[ $key ] : $default;
    }

    /**
     * Shortcode callback
     *
     * Usage: [msp_message]
     *
     * @param array $atts
     * @return string
     */
    public static function shortcode_message( $atts ) {
        // allow attributes later if needed
        $atts = shortcode_atts( array(
            'before' => '',
            'after'  => '',
        ), $atts, 'msp_message' );

        $text = self::get_option( 'msp_text_field', 'Default MSP message' );

        // Escape late (on output)
        return esc_html( $atts['before'] . $text . $atts['after'] );
    }

    /**
     * Register shortcode
     */
    public static function init_shortcodes() {
        add_shortcode( 'msp_message', array( __CLASS__, 'shortcode_message' ) );
    }

}

// Initialize shortcodes when plugins_loaded (safe)
add_action( 'plugins_loaded', array( 'MSP_Helpers', 'init_shortcodes' ) );
