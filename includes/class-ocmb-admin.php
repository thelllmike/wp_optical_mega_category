<?php
/**
 * Admin: menu pages, category/subcategory/banner management.
 */

defined( 'ABSPATH' ) || exit;

class OCMB_Admin {

    private static $instance = null;

    public static function instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        add_action( 'admin_menu', array( $this, 'add_menu' ) );
        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
        add_action( 'admin_init', array( $this, 'handle_form_actions' ) );
    }

    /* ── Menu ─────────────────────────────────────────────────── */
    public function add_menu() {
        add_menu_page(
            __( 'Mega Banner', 'ocmb' ),
            __( 'Mega Banner', 'ocmb' ),
            'manage_options',
            'ocmb-categories',
            array( $this, 'page_categories' ),
            'dashicons-format-gallery',
            56
        );

        add_submenu_page(
            'ocmb-categories',
            __( 'Categories', 'ocmb' ),
            __( 'Categories', 'ocmb' ),
            'manage_options',
            'ocmb-categories',
            array( $this, 'page_categories' )
        );

        add_submenu_page(
            'ocmb-categories',
            __( 'Subcategories', 'ocmb' ),
            __( 'Subcategories', 'ocmb' ),
            'manage_options',
            'ocmb-subcategories',
            array( $this, 'page_subcategories' )
        );

        add_submenu_page(
            'ocmb-categories',
            __( 'Hero Banners', 'ocmb' ),
            __( 'Hero Banners', 'ocmb' ),
            'manage_options',
            'ocmb-banners',
            array( $this, 'page_banners' )
        );
    }

    /* ── Enqueue admin assets ─────────────────────────────────── */
    public function enqueue_assets( $hook ) {
        if ( strpos( $hook, 'ocmb' ) === false ) {
            return;
        }

        wp_enqueue_media();

        wp_enqueue_style(
            'ocmb-admin-css',
            OCMB_PLUGIN_URL . 'assets/css/admin.css',
            array(),
            OCMB_VERSION
        );

        wp_enqueue_script(
            'ocmb-admin-js',
            OCMB_PLUGIN_URL . 'assets/js/admin.js',
            array( 'jquery' ),
            OCMB_VERSION,
            true
        );
    }

    /* ── Handle form submissions ──────────────────────────────── */
    public function handle_form_actions() {
        if ( ! current_user_can( 'manage_options' ) ) {
            return;
        }

        // Save category.
        if ( isset( $_POST['ocmb_save_category'] ) && check_admin_referer( 'ocmb_save_category' ) ) {
            OCMB_DB::save_category( $_POST );
            wp_redirect( admin_url( 'admin.php?page=ocmb-categories&msg=saved' ) );
            exit;
        }

        // Delete category.
        if ( isset( $_GET['ocmb_delete_cat'] ) && check_admin_referer( 'ocmb_delete_cat_' . $_GET['ocmb_delete_cat'] ) ) {
            OCMB_DB::delete_category( absint( $_GET['ocmb_delete_cat'] ) );
            wp_redirect( admin_url( 'admin.php?page=ocmb-categories&msg=deleted' ) );
            exit;
        }

        // Save subcategory.
        if ( isset( $_POST['ocmb_save_subcategory'] ) && check_admin_referer( 'ocmb_save_subcategory' ) ) {
            OCMB_DB::save_subcategory( $_POST );
            wp_redirect( admin_url( 'admin.php?page=ocmb-subcategories&cat_id=' . absint( $_POST['category_id'] ) . '&msg=saved' ) );
            exit;
        }

        // Delete subcategory.
        if ( isset( $_GET['ocmb_delete_sub'] ) && check_admin_referer( 'ocmb_delete_sub_' . $_GET['ocmb_delete_sub'] ) ) {
            $sub = OCMB_DB::get_subcategory( absint( $_GET['ocmb_delete_sub'] ) );
            OCMB_DB::delete_subcategory( absint( $_GET['ocmb_delete_sub'] ) );
            $cat_id = $sub ? $sub['category_id'] : 0;
            wp_redirect( admin_url( 'admin.php?page=ocmb-subcategories&cat_id=' . $cat_id . '&msg=deleted' ) );
            exit;
        }

        // Save banner.
        if ( isset( $_POST['ocmb_save_banner'] ) && check_admin_referer( 'ocmb_save_banner' ) ) {
            OCMB_DB::save_banner( $_POST );
            wp_redirect( admin_url( 'admin.php?page=ocmb-banners&msg=saved' ) );
            exit;
        }

        // Delete banner.
        if ( isset( $_GET['ocmb_delete_banner'] ) && check_admin_referer( 'ocmb_delete_banner_' . $_GET['ocmb_delete_banner'] ) ) {
            OCMB_DB::delete_banner( absint( $_GET['ocmb_delete_banner'] ) );
            wp_redirect( admin_url( 'admin.php?page=ocmb-banners&msg=deleted' ) );
            exit;
        }
    }

    /* ── Categories page ──────────────────────────────────────── */
    public function page_categories() {
        $editing = null;
        if ( isset( $_GET['edit'] ) ) {
            $editing = OCMB_DB::get_category( absint( $_GET['edit'] ) );
        }

        $categories = OCMB_DB::get_categories();
        $wc_cats    = $this->get_wc_categories();

        ?>
        <div class="wrap ocmb-admin-wrap">
            <h1><?php esc_html_e( 'Categories', 'ocmb' ); ?></h1>

            <?php $this->show_notices(); ?>

            <div class="ocmb-admin-grid">
                <!-- Form -->
                <div class="ocmb-admin-form-card">
                    <h2><?php echo $editing ? esc_html__( 'Edit Category', 'ocmb' ) : esc_html__( 'Add Category', 'ocmb' ); ?></h2>
                    <form method="post">
                        <?php wp_nonce_field( 'ocmb_save_category' ); ?>
                        <?php if ( $editing ) : ?>
                            <input type="hidden" name="id" value="<?php echo esc_attr( $editing['id'] ); ?>" />
                        <?php endif; ?>

                        <table class="form-table">
                            <tr>
                                <th><label for="title"><?php esc_html_e( 'Title', 'ocmb' ); ?></label></th>
                                <td><input type="text" name="title" id="title" class="regular-text" value="<?php echo esc_attr( $editing['title'] ?? '' ); ?>" required /></td>
                            </tr>
                            <tr>
                                <th><label for="slug"><?php esc_html_e( 'Slug', 'ocmb' ); ?></label></th>
                                <td><input type="text" name="slug" id="slug" class="regular-text" value="<?php echo esc_attr( $editing['slug'] ?? '' ); ?>" /></td>
                            </tr>
                            <tr>
                                <th><label for="icon_url"><?php esc_html_e( 'Icon URL', 'ocmb' ); ?></label></th>
                                <td>
                                    <input type="text" name="icon_url" id="icon_url" class="regular-text ocmb-media-input" value="<?php echo esc_url( $editing['icon_url'] ?? '' ); ?>" />
                                    <button type="button" class="button ocmb-media-btn"><?php esc_html_e( 'Upload', 'ocmb' ); ?></button>
                                    <div class="ocmb-preview"><?php if ( ! empty( $editing['icon_url'] ) ) : ?><img src="<?php echo esc_url( $editing['icon_url'] ); ?>" /><?php endif; ?></div>
                                </td>
                            </tr>
                            <tr>
                                <th><label for="link"><?php esc_html_e( 'Link', 'ocmb' ); ?></label></th>
                                <td><input type="url" name="link" id="link" class="regular-text" value="<?php echo esc_url( $editing['link'] ?? '' ); ?>" /></td>
                            </tr>
                            <tr>
                                <th><label for="badge_text"><?php esc_html_e( 'Badge Text', 'ocmb' ); ?></label></th>
                                <td>
                                    <input type="text" name="badge_text" id="badge_text" class="regular-text" value="<?php echo esc_attr( $editing['badge_text'] ?? '' ); ?>" placeholder="e.g. 60% OFF" />
                                    <p class="description"><?php esc_html_e( 'Optional badge shown on category card (e.g. "60% OFF").', 'ocmb' ); ?></p>
                                </td>
                            </tr>
                            <tr>
                                <th><label for="view_all_text"><?php esc_html_e( 'View All Text', 'ocmb' ); ?></label></th>
                                <td>
                                    <input type="text" name="view_all_text" id="view_all_text" class="regular-text" value="<?php echo esc_attr( $editing['view_all_text'] ?? '' ); ?>" placeholder="e.g. View all shapes" />
                                    <p class="description"><?php esc_html_e( 'Bottom link text in dropdown (leave empty to hide).', 'ocmb' ); ?></p>
                                </td>
                            </tr>
                            <tr>
                                <th><label for="view_all_link"><?php esc_html_e( 'View All Link', 'ocmb' ); ?></label></th>
                                <td><input type="url" name="view_all_link" id="view_all_link" class="regular-text" value="<?php echo esc_url( $editing['view_all_link'] ?? '' ); ?>" /></td>
                            </tr>
                            <tr>
                                <th><label for="wc_category_id"><?php esc_html_e( 'WooCommerce Category', 'ocmb' ); ?></label></th>
                                <td>
                                    <select name="wc_category_id" id="wc_category_id">
                                        <option value="0"><?php esc_html_e( '— None —', 'ocmb' ); ?></option>
                                        <?php foreach ( $wc_cats as $wc ) : ?>
                                            <option value="<?php echo esc_attr( $wc->term_id ); ?>" <?php selected( $editing['wc_category_id'] ?? 0, $wc->term_id ); ?>>
                                                <?php echo esc_html( $wc->name ); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <th><label for="sort_order"><?php esc_html_e( 'Sort Order', 'ocmb' ); ?></label></th>
                                <td><input type="number" name="sort_order" id="sort_order" value="<?php echo esc_attr( $editing['sort_order'] ?? 0 ); ?>" min="0" /></td>
                            </tr>
                            <tr>
                                <th><label for="is_active"><?php esc_html_e( 'Active', 'ocmb' ); ?></label></th>
                                <td><input type="checkbox" name="is_active" id="is_active" value="1" <?php checked( $editing['is_active'] ?? 1, 1 ); ?> /></td>
                            </tr>
                        </table>

                        <p class="submit">
                            <button type="submit" name="ocmb_save_category" class="button button-primary"><?php esc_html_e( 'Save Category', 'ocmb' ); ?></button>
                            <?php if ( $editing ) : ?>
                                <a href="<?php echo esc_url( admin_url( 'admin.php?page=ocmb-categories' ) ); ?>" class="button"><?php esc_html_e( 'Cancel', 'ocmb' ); ?></a>
                            <?php endif; ?>
                        </p>
                    </form>
                </div>

                <!-- List -->
                <div class="ocmb-admin-list-card">
                    <h2><?php esc_html_e( 'All Categories', 'ocmb' ); ?></h2>
                    <?php if ( empty( $categories ) ) : ?>
                        <p><?php esc_html_e( 'No categories yet.', 'ocmb' ); ?></p>
                    <?php else : ?>
                        <table class="wp-list-table widefat striped">
                            <thead>
                                <tr>
                                    <th><?php esc_html_e( 'Order', 'ocmb' ); ?></th>
                                    <th><?php esc_html_e( 'Title', 'ocmb' ); ?></th>
                                    <th><?php esc_html_e( 'Subcategories', 'ocmb' ); ?></th>
                                    <th><?php esc_html_e( 'Active', 'ocmb' ); ?></th>
                                    <th><?php esc_html_e( 'Actions', 'ocmb' ); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ( $categories as $cat ) : ?>
                                    <?php $sub_count = count( OCMB_DB::get_subcategories( $cat['id'] ) ); ?>
                                    <tr>
                                        <td><?php echo esc_html( $cat['sort_order'] ); ?></td>
                                        <td><strong><?php echo esc_html( $cat['title'] ); ?></strong></td>
                                        <td>
                                            <a href="<?php echo esc_url( admin_url( 'admin.php?page=ocmb-subcategories&cat_id=' . $cat['id'] ) ); ?>">
                                                <?php echo esc_html( $sub_count ); ?> <?php esc_html_e( 'subs', 'ocmb' ); ?>
                                            </a>
                                        </td>
                                        <td><?php echo $cat['is_active'] ? '&#9989;' : '&#10060;'; ?></td>
                                        <td>
                                            <a href="<?php echo esc_url( admin_url( 'admin.php?page=ocmb-categories&edit=' . $cat['id'] ) ); ?>" class="button button-small"><?php esc_html_e( 'Edit', 'ocmb' ); ?></a>
                                            <a href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin.php?page=ocmb-categories&ocmb_delete_cat=' . $cat['id'] ), 'ocmb_delete_cat_' . $cat['id'] ) ); ?>" class="button button-small button-link-delete" onclick="return confirm('<?php esc_attr_e( 'Delete this category and all its subcategories?', 'ocmb' ); ?>');"><?php esc_html_e( 'Delete', 'ocmb' ); ?></a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>

                    <div class="ocmb-shortcode-info">
                        <h3><?php esc_html_e( 'Shortcode', 'ocmb' ); ?></h3>
                        <code>[optical_category_mega_banner]</code>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }

    /* ── Subcategories page ───────────────────────────────────── */
    public function page_subcategories() {
        $cat_id  = isset( $_GET['cat_id'] ) ? absint( $_GET['cat_id'] ) : 0;
        $editing = null;

        if ( isset( $_GET['edit_sub'] ) ) {
            $editing = OCMB_DB::get_subcategory( absint( $_GET['edit_sub'] ) );
            if ( $editing ) {
                $cat_id = $editing['category_id'];
            }
        }

        $categories = OCMB_DB::get_categories();
        $subs       = $cat_id ? OCMB_DB::get_subcategories( $cat_id ) : array();
        $parent_cat = $cat_id ? OCMB_DB::get_category( $cat_id ) : null;
        $wc_cats    = $this->get_wc_categories();

        ?>
        <div class="wrap ocmb-admin-wrap">
            <h1>
                <?php esc_html_e( 'Subcategories', 'ocmb' ); ?>
                <?php if ( $parent_cat ) : ?>
                    — <?php echo esc_html( $parent_cat['title'] ); ?>
                <?php endif; ?>
            </h1>

            <?php $this->show_notices(); ?>

            <!-- Category selector -->
            <form method="get" class="ocmb-cat-selector">
                <input type="hidden" name="page" value="ocmb-subcategories" />
                <label for="cat_id_select"><strong><?php esc_html_e( 'Parent Category:', 'ocmb' ); ?></strong></label>
                <select name="cat_id" id="cat_id_select" onchange="this.form.submit();">
                    <option value="0"><?php esc_html_e( '— Select —', 'ocmb' ); ?></option>
                    <?php foreach ( $categories as $c ) : ?>
                        <option value="<?php echo esc_attr( $c['id'] ); ?>" <?php selected( $cat_id, $c['id'] ); ?>><?php echo esc_html( $c['title'] ); ?></option>
                    <?php endforeach; ?>
                </select>
            </form>

            <?php if ( $cat_id ) : ?>
            <div class="ocmb-admin-grid">
                <!-- Form -->
                <div class="ocmb-admin-form-card">
                    <h2><?php echo $editing ? esc_html__( 'Edit Subcategory', 'ocmb' ) : esc_html__( 'Add Subcategory', 'ocmb' ); ?></h2>
                    <form method="post">
                        <?php wp_nonce_field( 'ocmb_save_subcategory' ); ?>
                        <input type="hidden" name="category_id" value="<?php echo esc_attr( $cat_id ); ?>" />
                        <?php if ( $editing ) : ?>
                            <input type="hidden" name="id" value="<?php echo esc_attr( $editing['id'] ); ?>" />
                        <?php endif; ?>

                        <table class="form-table">
                            <tr>
                                <th><label for="sub_title"><?php esc_html_e( 'Title', 'ocmb' ); ?></label></th>
                                <td><input type="text" name="title" id="sub_title" class="regular-text" value="<?php echo esc_attr( $editing['title'] ?? '' ); ?>" required /></td>
                            </tr>
                            <tr>
                                <th><label for="sub_slug"><?php esc_html_e( 'Slug', 'ocmb' ); ?></label></th>
                                <td><input type="text" name="slug" id="sub_slug" class="regular-text" value="<?php echo esc_attr( $editing['slug'] ?? '' ); ?>" /></td>
                            </tr>
                            <tr>
                                <th><label for="image_url"><?php esc_html_e( 'Image', 'ocmb' ); ?></label></th>
                                <td>
                                    <input type="text" name="image_url" id="image_url" class="regular-text ocmb-media-input" value="<?php echo esc_url( $editing['image_url'] ?? '' ); ?>" />
                                    <button type="button" class="button ocmb-media-btn"><?php esc_html_e( 'Upload', 'ocmb' ); ?></button>
                                    <div class="ocmb-preview"><?php if ( ! empty( $editing['image_url'] ) ) : ?><img src="<?php echo esc_url( $editing['image_url'] ); ?>" /><?php endif; ?></div>
                                </td>
                            </tr>
                            <tr>
                                <th><label for="sub_link"><?php esc_html_e( 'Link', 'ocmb' ); ?></label></th>
                                <td><input type="url" name="link" id="sub_link" class="regular-text" value="<?php echo esc_url( $editing['link'] ?? '' ); ?>" /></td>
                            </tr>
                            <tr>
                                <th><label for="sub_wc_cat"><?php esc_html_e( 'WC Category', 'ocmb' ); ?></label></th>
                                <td>
                                    <select name="wc_category_id" id="sub_wc_cat">
                                        <option value="0"><?php esc_html_e( '— None —', 'ocmb' ); ?></option>
                                        <?php foreach ( $wc_cats as $wc ) : ?>
                                            <option value="<?php echo esc_attr( $wc->term_id ); ?>" <?php selected( $editing['wc_category_id'] ?? 0, $wc->term_id ); ?>><?php echo esc_html( $wc->name ); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <th><label for="sub_sort"><?php esc_html_e( 'Sort Order', 'ocmb' ); ?></label></th>
                                <td><input type="number" name="sort_order" id="sub_sort" value="<?php echo esc_attr( $editing['sort_order'] ?? 0 ); ?>" min="0" /></td>
                            </tr>
                            <tr>
                                <th><label for="sub_active"><?php esc_html_e( 'Active', 'ocmb' ); ?></label></th>
                                <td><input type="checkbox" name="is_active" id="sub_active" value="1" <?php checked( $editing['is_active'] ?? 1, 1 ); ?> /></td>
                            </tr>
                        </table>

                        <p class="submit">
                            <button type="submit" name="ocmb_save_subcategory" class="button button-primary"><?php esc_html_e( 'Save Subcategory', 'ocmb' ); ?></button>
                            <?php if ( $editing ) : ?>
                                <a href="<?php echo esc_url( admin_url( 'admin.php?page=ocmb-subcategories&cat_id=' . $cat_id ) ); ?>" class="button"><?php esc_html_e( 'Cancel', 'ocmb' ); ?></a>
                            <?php endif; ?>
                        </p>
                    </form>
                </div>

                <!-- List -->
                <div class="ocmb-admin-list-card">
                    <h2><?php esc_html_e( 'Subcategories', 'ocmb' ); ?></h2>
                    <?php if ( empty( $subs ) ) : ?>
                        <p><?php esc_html_e( 'No subcategories yet.', 'ocmb' ); ?></p>
                    <?php else : ?>
                        <table class="wp-list-table widefat striped">
                            <thead>
                                <tr>
                                    <th><?php esc_html_e( 'Order', 'ocmb' ); ?></th>
                                    <th><?php esc_html_e( 'Image', 'ocmb' ); ?></th>
                                    <th><?php esc_html_e( 'Title', 'ocmb' ); ?></th>
                                    <th><?php esc_html_e( 'Active', 'ocmb' ); ?></th>
                                    <th><?php esc_html_e( 'Actions', 'ocmb' ); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ( $subs as $sub ) : ?>
                                    <tr>
                                        <td><?php echo esc_html( $sub['sort_order'] ); ?></td>
                                        <td>
                                            <?php if ( $sub['image_url'] ) : ?>
                                                <img src="<?php echo esc_url( $sub['image_url'] ); ?>" style="width:50px;height:50px;object-fit:cover;border-radius:4px;" />
                                            <?php else : ?>
                                                —
                                            <?php endif; ?>
                                        </td>
                                        <td><strong><?php echo esc_html( $sub['title'] ); ?></strong></td>
                                        <td><?php echo $sub['is_active'] ? '&#9989;' : '&#10060;'; ?></td>
                                        <td>
                                            <a href="<?php echo esc_url( admin_url( 'admin.php?page=ocmb-subcategories&cat_id=' . $cat_id . '&edit_sub=' . $sub['id'] ) ); ?>" class="button button-small"><?php esc_html_e( 'Edit', 'ocmb' ); ?></a>
                                            <a href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin.php?page=ocmb-subcategories&ocmb_delete_sub=' . $sub['id'] ), 'ocmb_delete_sub_' . $sub['id'] ) ); ?>" class="button button-small button-link-delete" onclick="return confirm('<?php esc_attr_e( 'Delete this subcategory?', 'ocmb' ); ?>');"><?php esc_html_e( 'Delete', 'ocmb' ); ?></a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
        <?php
    }

    /* ── Banners page ─────────────────────────────────────────── */
    public function page_banners() {
        $editing = null;
        if ( isset( $_GET['edit_banner'] ) ) {
            $editing = OCMB_DB::get_banner( absint( $_GET['edit_banner'] ) );
        }

        $banners = OCMB_DB::get_banners();

        ?>
        <div class="wrap ocmb-admin-wrap">
            <h1><?php esc_html_e( 'Hero Banners', 'ocmb' ); ?></h1>

            <?php $this->show_notices(); ?>

            <div class="ocmb-admin-grid">
                <!-- Form -->
                <div class="ocmb-admin-form-card">
                    <h2><?php echo $editing ? esc_html__( 'Edit Banner', 'ocmb' ) : esc_html__( 'Add Banner', 'ocmb' ); ?></h2>
                    <form method="post">
                        <?php wp_nonce_field( 'ocmb_save_banner' ); ?>
                        <?php if ( $editing ) : ?>
                            <input type="hidden" name="id" value="<?php echo esc_attr( $editing['id'] ); ?>" />
                        <?php endif; ?>

                        <table class="form-table">
                            <tr>
                                <th><label for="ban_title"><?php esc_html_e( 'Title', 'ocmb' ); ?></label></th>
                                <td><input type="text" name="title" id="ban_title" class="regular-text" value="<?php echo esc_attr( $editing['title'] ?? '' ); ?>" /></td>
                            </tr>
                            <tr>
                                <th><label for="subtitle"><?php esc_html_e( 'Subtitle', 'ocmb' ); ?></label></th>
                                <td><input type="text" name="subtitle" id="subtitle" class="regular-text" value="<?php echo esc_attr( $editing['subtitle'] ?? '' ); ?>" /></td>
                            </tr>
                            <tr>
                                <th><label for="bg_image_url"><?php esc_html_e( 'Background Image', 'ocmb' ); ?></label></th>
                                <td>
                                    <input type="text" name="bg_image_url" id="bg_image_url" class="regular-text ocmb-media-input" value="<?php echo esc_url( $editing['bg_image_url'] ?? '' ); ?>" />
                                    <button type="button" class="button ocmb-media-btn"><?php esc_html_e( 'Upload', 'ocmb' ); ?></button>
                                    <div class="ocmb-preview"><?php if ( ! empty( $editing['bg_image_url'] ) ) : ?><img src="<?php echo esc_url( $editing['bg_image_url'] ); ?>" /><?php endif; ?></div>
                                </td>
                            </tr>
                            <tr>
                                <th><label for="side_image_url"><?php esc_html_e( 'Side Image (Right)', 'ocmb' ); ?></label></th>
                                <td>
                                    <input type="text" name="side_image_url" id="side_image_url" class="regular-text ocmb-media-input" value="<?php echo esc_url( $editing['side_image_url'] ?? '' ); ?>" />
                                    <button type="button" class="button ocmb-media-btn"><?php esc_html_e( 'Upload', 'ocmb' ); ?></button>
                                    <div class="ocmb-preview"><?php if ( ! empty( $editing['side_image_url'] ) ) : ?><img src="<?php echo esc_url( $editing['side_image_url'] ); ?>" /><?php endif; ?></div>
                                    <p class="description"><?php esc_html_e( 'Product image shown on the right side of the banner.', 'ocmb' ); ?></p>
                                </td>
                            </tr>
                            <tr>
                                <th><label for="bg_color"><?php esc_html_e( 'Background Color', 'ocmb' ); ?></label></th>
                                <td><input type="color" name="bg_color" id="bg_color" value="<?php echo esc_attr( $editing['bg_color'] ?? '#1a237e' ); ?>" /></td>
                            </tr>
                            <tr>
                                <th><label for="text_color"><?php esc_html_e( 'Text Color', 'ocmb' ); ?></label></th>
                                <td><input type="color" name="text_color" id="text_color" value="<?php echo esc_attr( $editing['text_color'] ?? '#ffffff' ); ?>" /></td>
                            </tr>
                            <tr>
                                <th><label for="text_align"><?php esc_html_e( 'Text Alignment', 'ocmb' ); ?></label></th>
                                <td>
                                    <select name="text_align" id="text_align">
                                        <option value="left" <?php selected( $editing['text_align'] ?? 'left', 'left' ); ?>><?php esc_html_e( 'Left', 'ocmb' ); ?></option>
                                        <option value="center" <?php selected( $editing['text_align'] ?? 'left', 'center' ); ?>><?php esc_html_e( 'Center', 'ocmb' ); ?></option>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <th><label for="cta_text"><?php esc_html_e( 'CTA Button Text', 'ocmb' ); ?></label></th>
                                <td><input type="text" name="cta_text" id="cta_text" class="regular-text" value="<?php echo esc_attr( $editing['cta_text'] ?? 'Find Nearby Stores' ); ?>" /></td>
                            </tr>
                            <tr>
                                <th><label for="cta_link"><?php esc_html_e( 'CTA Link', 'ocmb' ); ?></label></th>
                                <td><input type="url" name="cta_link" id="cta_link" class="regular-text" value="<?php echo esc_url( $editing['cta_link'] ?? '' ); ?>" /></td>
                            </tr>
                            <tr>
                                <th><label for="ban_sort"><?php esc_html_e( 'Sort Order', 'ocmb' ); ?></label></th>
                                <td><input type="number" name="sort_order" id="ban_sort" value="<?php echo esc_attr( $editing['sort_order'] ?? 0 ); ?>" min="0" /></td>
                            </tr>
                            <tr>
                                <th><label for="ban_active"><?php esc_html_e( 'Active', 'ocmb' ); ?></label></th>
                                <td><input type="checkbox" name="is_active" id="ban_active" value="1" <?php checked( $editing['is_active'] ?? 1, 1 ); ?> /></td>
                            </tr>
                        </table>

                        <p class="submit">
                            <button type="submit" name="ocmb_save_banner" class="button button-primary"><?php esc_html_e( 'Save Banner', 'ocmb' ); ?></button>
                            <?php if ( $editing ) : ?>
                                <a href="<?php echo esc_url( admin_url( 'admin.php?page=ocmb-banners' ) ); ?>" class="button"><?php esc_html_e( 'Cancel', 'ocmb' ); ?></a>
                            <?php endif; ?>
                        </p>
                    </form>
                </div>

                <!-- List -->
                <div class="ocmb-admin-list-card">
                    <h2><?php esc_html_e( 'All Banners', 'ocmb' ); ?></h2>
                    <?php if ( empty( $banners ) ) : ?>
                        <p><?php esc_html_e( 'No banners yet.', 'ocmb' ); ?></p>
                    <?php else : ?>
                        <table class="wp-list-table widefat striped">
                            <thead>
                                <tr>
                                    <th><?php esc_html_e( 'Order', 'ocmb' ); ?></th>
                                    <th><?php esc_html_e( 'Title', 'ocmb' ); ?></th>
                                    <th><?php esc_html_e( 'Subtitle', 'ocmb' ); ?></th>
                                    <th><?php esc_html_e( 'Active', 'ocmb' ); ?></th>
                                    <th><?php esc_html_e( 'Actions', 'ocmb' ); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ( $banners as $ban ) : ?>
                                    <tr>
                                        <td><?php echo esc_html( $ban['sort_order'] ); ?></td>
                                        <td><strong><?php echo esc_html( $ban['title'] ); ?></strong></td>
                                        <td><?php echo esc_html( $ban['subtitle'] ); ?></td>
                                        <td><?php echo $ban['is_active'] ? '&#9989;' : '&#10060;'; ?></td>
                                        <td>
                                            <a href="<?php echo esc_url( admin_url( 'admin.php?page=ocmb-banners&edit_banner=' . $ban['id'] ) ); ?>" class="button button-small"><?php esc_html_e( 'Edit', 'ocmb' ); ?></a>
                                            <a href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin.php?page=ocmb-banners&ocmb_delete_banner=' . $ban['id'] ), 'ocmb_delete_banner_' . $ban['id'] ) ); ?>" class="button button-small button-link-delete" onclick="return confirm('<?php esc_attr_e( 'Delete this banner?', 'ocmb' ); ?>');"><?php esc_html_e( 'Delete', 'ocmb' ); ?></a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php
    }

    /* ── Helpers ───────────────────────────────────────────────── */
    private function show_notices() {
        if ( isset( $_GET['msg'] ) ) {
            $msg = sanitize_text_field( $_GET['msg'] );
            if ( $msg === 'saved' ) {
                echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Saved successfully.', 'ocmb' ) . '</p></div>';
            } elseif ( $msg === 'deleted' ) {
                echo '<div class="notice notice-warning is-dismissible"><p>' . esc_html__( 'Deleted.', 'ocmb' ) . '</p></div>';
            }
        }
    }

    private function get_wc_categories() {
        if ( ! function_exists( 'WC' ) ) {
            return array();
        }
        return get_terms( array(
            'taxonomy'   => 'product_cat',
            'hide_empty' => false,
            'orderby'    => 'name',
        ) );
    }
}
