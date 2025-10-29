<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class MSP_Admin {

    private static $instance = null;
    private $option_name = 'msp_options';

    private function __construct() {
        add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
        add_action( 'admin_init', array( $this, 'register_settings' ) );
    }

    public static function get_instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function add_admin_menu() {
        add_options_page(
            __( 'MSP Settings', 'my-secure-plugin' ),
            __( 'MSP Settings', 'my-secure-plugin' ),
            'manage_options',
            'msp-settings',
            array( $this, 'settings_page_html' )
        );
    }

    public function register_settings() {
        register_setting( 'msp_options_group', $this->option_name, array( $this, 'sanitize_options' ) );

        add_settings_section(
            'msp_main_section',
            __( 'Main Settings', 'my-secure-plugin' ),
            null,
            'msp-settings'
        );

        add_settings_field(
            'msp_text_field',
            __( 'Example Text', 'my-secure-plugin' ),
            array( $this, 'field_text_html' ),
            'msp-settings',
            'msp_main_section'
        );
    }

    public function sanitize_options( $input ) {
        $output = array();
        if ( isset( $input['msp_text_field'] ) ) {
            $output['msp_text_field'] = sanitize_text_field( $input['msp_text_field'] );
        }
        return $output;
    }

    public function field_text_html() {
        $options = get_option( $this->option_name );
        $value = isset( $options['msp_text_field'] ) ? esc_attr( $options['msp_text_field'] ) : '';
        ?>
        <input type="text" name="<?php echo esc_attr( $this->option_name ); ?>[msp_text_field]" value="<?php echo $value; ?>" class="regular-text" />
        <?php
    }

    public function settings_page_html() {
        if ( ! current_user_can( 'manage_options' ) ) {
            return;
        }
        ?>
        <div class="wrap">
            <h1><?php esc_html_e( 'MSP Settings', 'my-secure-plugin' ); ?></h1>
            <form method="post" action="options.php">
                <?php
                settings_fields( 'msp_options_group' ); // nonce + option group
                do_settings_sections( 'msp-settings' );
                submit_button();
                ?>
            </form>
        </div>
        <?php
    }
}
