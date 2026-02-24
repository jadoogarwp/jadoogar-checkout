<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class JWC_Frontend {
    
    private $options;

    public function __construct() {
        $this->options = JWC_Options::get_all();
        
        add_action( 'wp', [ $this, 'load_frontend_hooks' ] );
        add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_assets' ], 999 );
    }

    public function enqueue_assets() {
        if ( is_cart() || is_checkout() || is_wc_endpoint_url( 'order-received' ) ) {
            
            $css_path = JWC_PLUGIN_DIR . 'assets/css/jwc-style.css';
            $css_ver  = file_exists( $css_path ) ? filemtime( $css_path ) : JWC_VERSION;
            wp_enqueue_style( 'jwc-style', JWC_PLUGIN_URL . 'assets/css/jwc-style.css', [], $css_ver );
            
            // داینامیک کردن تمام رنگ‌ها (لایت و دارک)
            $brand_color = sanitize_hex_color( $this->options['primary_color'] );
            list($r, $g, $b) = sscanf($brand_color, "#%02x%02x%02x");
            $sticky_bottom = absint( $this->options['sticky_bottom_margin'] ) . 'px';
            
            $dark_mode = $this->options['dark_mode'];
            $dark_bg   = sanitize_hex_color( $this->options['dark_bg_color'] );
            $dark_card = sanitize_hex_color( $this->options['dark_card_color'] );
            $dark_text = sanitize_hex_color( $this->options['dark_text_color'] );

            $inline_css = ":root { 
                --jwc-primary-color: {$brand_color}; 
                --jwc-primary-rgb: {$r}, {$g}, {$b}; 
                --jwc-sticky-bottom: {$sticky_bottom};
                
                --jwc-light-bg: #f9fafb;
                --jwc-light-surface: #ffffff;
                --jwc-light-text: #111827;
                --jwc-light-text-muted: #6b7280;
                --jwc-light-border: #e5e7eb;

                --jwc-dark-bg: {$dark_bg};
                --jwc-dark-surface: {$dark_card};
                --jwc-dark-text: {$dark_text};
                --jwc-dark-text-muted: #9ca3af;
                --jwc-dark-border: #374151;
            }";

            // اعمال وضعیت دارک مود
            if ( $dark_mode === 'dark' ) {
                $inline_css .= " :root { --jwc-bg: var(--jwc-dark-bg); --jwc-surface: var(--jwc-dark-surface); --jwc-text: var(--jwc-dark-text); --jwc-text-muted: var(--jwc-dark-text-muted); --jwc-border: var(--jwc-dark-border); }";
            } elseif ( $dark_mode === 'light' ) {
                $inline_css .= " :root { --jwc-bg: var(--jwc-light-bg); --jwc-surface: var(--jwc-light-surface); --jwc-text: var(--jwc-light-text); --jwc-text-muted: var(--jwc-light-text-muted); --jwc-border: var(--jwc-light-border); }";
            } else {
                // Auto (سیستم کاربر)
                $inline_css .= "
                :root { --jwc-bg: var(--jwc-light-bg); --jwc-surface: var(--jwc-light-surface); --jwc-text: var(--jwc-light-text); --jwc-text-muted: var(--jwc-light-text-muted); --jwc-border: var(--jwc-light-border); }
                @media (prefers-color-scheme: dark) {
                    :root { --jwc-bg: var(--jwc-dark-bg); --jwc-surface: var(--jwc-dark-surface); --jwc-text: var(--jwc-dark-text); --jwc-text-muted: var(--jwc-dark-text-muted); --jwc-border: var(--jwc-dark-border); }
                }";
            }
            
            wp_add_inline_style( 'jwc-style', $inline_css );

            $js_path = JWC_PLUGIN_DIR . 'assets/js/jwc-script.js';
            $js_ver  = file_exists( $js_path ) ? filemtime( $js_path ) : JWC_VERSION;
            wp_enqueue_script( 'jwc-script', JWC_PLUGIN_URL . 'assets/js/jwc-script.js', ['jquery'], $js_ver, true );
            
            $current_step = 'cart';
            if ( is_wc_endpoint_url( 'order-received' ) ) $current_step = 'thankyou';
            elseif ( is_checkout() ) $current_step = 'checkout';

            wp_localize_script( 'jwc-script', 'jwc_data', [ 'current_step' => $current_step ] );
        }
    }

    public function load_frontend_hooks() {
        add_action( 'wp_footer', [ $this, 'render_frontend_elements' ], 1 );

        if ( is_checkout() || is_wc_endpoint_url( 'order-received' ) ) {
            add_action( 'wp_head', [ $this, 'hide_default_header_footer' ], 9999 );
        }

        if ( is_wc_endpoint_url( 'order-received' ) ) {
            add_action( 'template_redirect', [ $this, 'remove_default_thankyou' ] );
            add_action( 'woocommerce_thankyou', [ $this, 'render_thankyou_page' ], 1 );
            add_filter( 'woocommerce_thankyou_order_received_text', '__return_empty_string' );
        }
    }

    public function hide_default_header_footer() {
        echo '<style>
            header, #masthead, .site-header, #header, .header, [data-elementor-type="header"], .whb-main-header, .elementor-location-header,
            footer, #colophon, .site-footer, #footer, .footer, [data-elementor-type="footer"], .elementor-location-footer {
                display: none !important;
            }
            body { padding-top: 0 !important; margin-top: 0 !important; background-color: var(--jwc-bg) !important; color: var(--jwc-text) !important;}
        </style>';
    }

    public function render_frontend_elements() {
        $options = $this->options;
        if ( is_cart() && ! is_checkout() ) {
            echo '<div id="jwc-cart-progress-wrapper" style="margin: 40px auto 20px; max-width: 1100px; padding: 0 15px; display: none;">';
            include JWC_PLUGIN_DIR . 'templates/frontend/progress-bar.php';
            echo '</div>';
            include JWC_PLUGIN_DIR . 'templates/frontend/mobile-sticky.php';
            echo '<script>
                (function(){
                    var progressBar = document.getElementById("jwc-cart-progress-wrapper");
                    var cartContainer = document.querySelector(".wp-block-woocommerce-cart, .woocommerce");
                    if(progressBar && cartContainer) { progressBar.style.display = "block"; cartContainer.parentNode.insertBefore(progressBar, cartContainer); }
                })();
            </script>';
        } elseif ( is_checkout() || is_wc_endpoint_url( 'order-received' ) ) {
            echo '<div id="jwc-master-top-wrapper" style="width: 100%; display: none;">';
            include JWC_PLUGIN_DIR . 'templates/frontend/header-checkout.php';
            include JWC_PLUGIN_DIR . 'templates/frontend/progress-bar.php';
            echo '</div>';
            echo '<script>
                (function(){
                    var wrapper = document.getElementById("jwc-master-top-wrapper");
                    if(wrapper && document.body) { wrapper.style.display = "block"; document.body.insertBefore(wrapper, document.body.firstChild); }
                })();
            </script>';
        }
    }

    public function remove_default_thankyou() {
        remove_action( 'woocommerce_thankyou', 'woocommerce_order_details_table', 10 );
        remove_action( 'woocommerce_thankyou', 'woocommerce_order_details_table', 20 );
    }

    public function render_thankyou_page( $order_id ) {
        if ( ! $order_id ) return;
        $order = wc_get_order( $order_id );
        $options = $this->options;
        include JWC_PLUGIN_DIR . 'templates/frontend/thankyou-page.php';
    }
}