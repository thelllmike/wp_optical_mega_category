<?php
/**
 * Frontend: shortcode rendering, asset enqueue.
 */

defined( 'ABSPATH' ) || exit;

class OCMB_Frontend {

    private static $instance = null;

    public static function instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        add_action( 'wp_enqueue_scripts', array( $this, 'register_assets' ) );
    }

    public function register_assets() {
        wp_register_style(
            'ocmb-frontend-css',
            OCMB_PLUGIN_URL . 'assets/css/frontend.css',
            array(),
            OCMB_VERSION
        );

        wp_register_script(
            'ocmb-frontend-js',
            OCMB_PLUGIN_URL . 'assets/js/frontend.js',
            array(),
            OCMB_VERSION,
            true
        );
    }

    /* ── Shortcode render ─────────────────────────────────────── */
    public function render_shortcode( $atts = array() ) {
        $atts = shortcode_atts( array(
            'show_hero' => 'yes',
        ), $atts, 'optical_category_mega_banner' );

        wp_enqueue_style( 'ocmb-frontend-css' );
        wp_enqueue_script( 'ocmb-frontend-js' );

        $categories = OCMB_DB::get_categories( true );
        $banners    = OCMB_DB::get_banners( true );

        // Preload subcategories.
        $cat_subs = array();
        foreach ( $categories as $cat ) {
            $cat_subs[ $cat['id'] ] = OCMB_DB::get_subcategories( $cat['id'], true );
        }

        ob_start();
        ?>
        <div class="ocmb-wrapper">

            <!-- ═══ Top Categories Section ═══ -->
            <section class="ocmb-top-categories">
                <div class="ocmb-container">
                    <h2 class="ocmb-section-heading">Top Categories</h2>
                    <div class="ocmb-cat-grid">
                        <?php foreach ( $categories as $cat ) :
                            $has_subs = ! empty( $cat_subs[ $cat['id'] ] );
                            $link     = ! empty( $cat['link'] ) ? $cat['link'] : '#';
                            $badge    = ! empty( $cat['badge_text'] ) ? $cat['badge_text'] : '';
                        ?>
                            <div class="ocmb-cat-card<?php echo $has_subs ? ' ocmb-has-dropdown' : ''; ?>">
                                <a href="<?php echo esc_url( $link ); ?>" class="ocmb-cat-card-link">
                                    <div class="ocmb-cat-card-img">
                                        <?php if ( ! empty( $cat['icon_url'] ) ) : ?>
                                            <img src="<?php echo esc_url( $cat['icon_url'] ); ?>" alt="<?php echo esc_attr( $cat['title'] ); ?>" loading="lazy" />
                                        <?php else : ?>
                                            <div class="ocmb-cat-card-placeholder"></div>
                                        <?php endif; ?>
                                        <?php if ( $badge ) : ?>
                                            <span class="ocmb-cat-badge"><?php echo esc_html( $badge ); ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <span class="ocmb-cat-card-title"><?php echo esc_html( $cat['title'] ); ?></span>
                                </a>

                                <?php if ( $has_subs ) : ?>
                                    <!-- Vertical dropdown list -->
                                    <div class="ocmb-dropdown">
                                        <ul class="ocmb-dropdown-list">
                                            <?php foreach ( $cat_subs[ $cat['id'] ] as $sub ) :
                                                $sub_link = ! empty( $sub['link'] ) ? $sub['link'] : '#';
                                            ?>
                                                <li>
                                                    <a href="<?php echo esc_url( $sub_link ); ?>" class="ocmb-dropdown-item">
                                                        <?php if ( ! empty( $sub['image_url'] ) ) : ?>
                                                            <img src="<?php echo esc_url( $sub['image_url'] ); ?>" alt="<?php echo esc_attr( $sub['title'] ); ?>" class="ocmb-dropdown-img" loading="lazy" />
                                                        <?php endif; ?>
                                                        <span class="ocmb-dropdown-text"><?php echo esc_html( $sub['title'] ); ?></span>
                                                    </a>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                        <?php if ( ! empty( $cat['view_all_text'] ) ) :
                                            $va_link = ! empty( $cat['view_all_link'] ) ? $cat['view_all_link'] : $link;
                                        ?>
                                            <a href="<?php echo esc_url( $va_link ); ?>" class="ocmb-dropdown-viewall">
                                                <?php echo esc_html( $cat['view_all_text'] ); ?>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>

            <?php if ( $atts['show_hero'] === 'yes' && ! empty( $banners ) ) : ?>
                <!-- ═══ Hero Banner Section ═══ -->
                <?php foreach ( $banners as $banner ) :
                    $bg_color   = esc_attr( $banner['bg_color'] ?? '#1a237e' );
                    $text_color = esc_attr( $banner['text_color'] ?? '#ffffff' );
                    $text_align = esc_attr( $banner['text_align'] ?? 'left' );
                    $has_side   = ! empty( $banner['side_image_url'] );
                    $has_bg     = ! empty( $banner['bg_image_url'] );
                ?>
                    <section class="ocmb-hero<?php echo $has_side ? ' ocmb-hero--split' : ''; ?>" style="background-color:<?php echo $bg_color; ?>;color:<?php echo $text_color; ?>;">
                        <!-- Diagonal top edge -->
                        <div class="ocmb-hero-edge"></div>

                        <?php if ( $has_bg ) : ?>
                            <div class="ocmb-hero-bg" style="background-image:url(<?php echo esc_url( $banner['bg_image_url'] ); ?>);"></div>
                        <?php endif; ?>

                        <div class="ocmb-hero-inner ocmb-container">
                            <div class="ocmb-hero-text" style="text-align:<?php echo $text_align; ?>;">
                                <?php if ( ! empty( $banner['title'] ) ) : ?>
                                    <h2 class="ocmb-hero-title"><?php echo esc_html( $banner['title'] ); ?></h2>
                                <?php endif; ?>
                                <?php if ( ! empty( $banner['subtitle'] ) ) : ?>
                                    <p class="ocmb-hero-subtitle"><?php echo esc_html( $banner['subtitle'] ); ?></p>
                                <?php endif; ?>
                                <?php if ( ! empty( $banner['cta_text'] ) ) : ?>
                                    <a href="<?php echo esc_url( $banner['cta_link'] ); ?>" class="ocmb-hero-cta">
                                        <?php echo esc_html( $banner['cta_text'] ); ?>
                                    </a>
                                <?php endif; ?>
                            </div>

                            <?php if ( $has_side ) : ?>
                                <div class="ocmb-hero-image">
                                    <img src="<?php echo esc_url( $banner['side_image_url'] ); ?>" alt="" loading="lazy" />
                                </div>
                            <?php endif; ?>
                        </div>
                    </section>
                <?php endforeach; ?>
            <?php endif; ?>

        </div>
        <?php
        return ob_get_clean();
    }
}
