<?php
/**
 * Database: tables, CRUD, seeding.
 */

defined( 'ABSPATH' ) || exit;

class OCMB_DB {

    /* ── Table names ──────────────────────────────────────────── */
    public static function categories_table() {
        global $wpdb;
        return $wpdb->prefix . 'ocmb_categories';
    }

    public static function subcategories_table() {
        global $wpdb;
        return $wpdb->prefix . 'ocmb_subcategories';
    }

    public static function banners_table() {
        global $wpdb;
        return $wpdb->prefix . 'ocmb_banners';
    }

    /* ── Create tables ────────────────────────────────────────── */
    public static function create_tables() {
        global $wpdb;
        $charset = $wpdb->get_charset_collate();

        $cat_table = self::categories_table();
        $sub_table = self::subcategories_table();
        $ban_table = self::banners_table();

        $sql = "
            CREATE TABLE {$cat_table} (
                id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                title VARCHAR(255) NOT NULL,
                slug VARCHAR(255) NOT NULL,
                icon_url VARCHAR(500) DEFAULT '',
                link VARCHAR(500) DEFAULT '#',
                badge_text VARCHAR(100) DEFAULT '',
                view_all_text VARCHAR(100) DEFAULT '',
                view_all_link VARCHAR(500) DEFAULT '',
                sort_order INT DEFAULT 0,
                is_active TINYINT(1) DEFAULT 1,
                wc_category_id BIGINT UNSIGNED DEFAULT 0,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (id)
            ) {$charset};

            CREATE TABLE {$sub_table} (
                id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                category_id BIGINT UNSIGNED NOT NULL,
                title VARCHAR(255) NOT NULL,
                slug VARCHAR(255) NOT NULL,
                image_url VARCHAR(500) DEFAULT '',
                link VARCHAR(500) DEFAULT '#',
                sort_order INT DEFAULT 0,
                is_active TINYINT(1) DEFAULT 1,
                wc_category_id BIGINT UNSIGNED DEFAULT 0,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (id),
                KEY category_id (category_id)
            ) {$charset};

            CREATE TABLE {$ban_table} (
                id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                title VARCHAR(255) NOT NULL DEFAULT '',
                subtitle VARCHAR(500) DEFAULT '',
                bg_image_url VARCHAR(500) DEFAULT '',
                side_image_url VARCHAR(500) DEFAULT '',
                bg_color VARCHAR(20) DEFAULT '#1a237e',
                cta_text VARCHAR(100) DEFAULT 'Find Nearby Stores',
                cta_link VARCHAR(500) DEFAULT '#',
                text_color VARCHAR(20) DEFAULT '#ffffff',
                text_align VARCHAR(20) DEFAULT 'left',
                is_active TINYINT(1) DEFAULT 1,
                sort_order INT DEFAULT 0,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (id)
            ) {$charset};
        ";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta( $sql );
    }

    /* ── Seed defaults ────────────────────────────────────────── */
    public static function seed_defaults() {
        global $wpdb;

        $cat_table = self::categories_table();
        $sub_table = self::subcategories_table();
        $ban_table = self::banners_table();

        // Only seed if empty.
        $count = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$cat_table}" );
        if ( $count > 0 ) {
            return;
        }

        // Demo categories.
        $categories = array(
            array( 'title' => 'Eyeglasses',    'slug' => 'eyeglasses',    'sort_order' => 1, 'badge_text' => '',         'view_all_text' => 'View all shapes' ),
            array( 'title' => 'Sunglasses',     'slug' => 'sunglasses',     'sort_order' => 2, 'badge_text' => '',         'view_all_text' => 'View all shapes' ),
            array( 'title' => 'Special Power',  'slug' => 'special-power',  'sort_order' => 3, 'badge_text' => '',         'view_all_text' => 'View all' ),
            array( 'title' => 'Contact Lenses', 'slug' => 'contact-lenses', 'sort_order' => 4, 'badge_text' => '',         'view_all_text' => 'View all' ),
            array( 'title' => 'Kids Glasses',   'slug' => 'kids-glasses',   'sort_order' => 5, 'badge_text' => '',         'view_all_text' => 'View all' ),
            array( 'title' => 'Sale',           'slug' => 'sale',           'sort_order' => 6, 'badge_text' => '60% OFF',  'view_all_text' => '' ),
        );

        foreach ( $categories as $cat ) {
            $wpdb->insert( $cat_table, array(
                'title'         => $cat['title'],
                'slug'          => $cat['slug'],
                'sort_order'    => $cat['sort_order'],
                'badge_text'    => $cat['badge_text'],
                'view_all_text' => $cat['view_all_text'],
                'is_active'     => 1,
            ) );
        }

        // Demo subcategories for Eyeglasses.
        $eyeglasses_id = $wpdb->get_var( "SELECT id FROM {$cat_table} WHERE slug = 'eyeglasses'" );
        if ( $eyeglasses_id ) {
            $subs = array(
                array( 'title' => 'Square',    'slug' => 'square',    'sort_order' => 1 ),
                array( 'title' => 'Rectangle', 'slug' => 'rectangle', 'sort_order' => 2 ),
                array( 'title' => 'Round',     'slug' => 'round',     'sort_order' => 3 ),
                array( 'title' => 'Geometric', 'slug' => 'geometric', 'sort_order' => 4 ),
            );
            foreach ( $subs as $sub ) {
                $wpdb->insert( $sub_table, array(
                    'category_id' => $eyeglasses_id,
                    'title'       => $sub['title'],
                    'slug'        => $sub['slug'],
                    'sort_order'  => $sub['sort_order'],
                    'is_active'   => 1,
                ) );
            }
        }

        // Demo subcategories for Sunglasses.
        $sunglasses_id = $wpdb->get_var( "SELECT id FROM {$cat_table} WHERE slug = 'sunglasses'" );
        if ( $sunglasses_id ) {
            $subs = array(
                array( 'title' => 'Square',    'slug' => 'square-sun',    'sort_order' => 1 ),
                array( 'title' => 'Rectangle', 'slug' => 'rectangle-sun', 'sort_order' => 2 ),
                array( 'title' => 'Aviator',   'slug' => 'aviator-sun',   'sort_order' => 3 ),
                array( 'title' => 'Geometric', 'slug' => 'geometric-sun', 'sort_order' => 4 ),
            );
            foreach ( $subs as $sub ) {
                $wpdb->insert( $sub_table, array(
                    'category_id' => $sunglasses_id,
                    'title'       => $sub['title'],
                    'slug'        => $sub['slug'],
                    'sort_order'  => $sub['sort_order'],
                    'is_active'   => 1,
                ) );
            }
        }

        // Demo subcategories for Special Power.
        $sp_id = $wpdb->get_var( "SELECT id FROM {$cat_table} WHERE slug = 'special-power'" );
        if ( $sp_id ) {
            $subs = array(
                array( 'title' => 'Zero Power',  'slug' => 'zero-power',  'sort_order' => 1 ),
                array( 'title' => 'Progressive',  'slug' => 'progressive',  'sort_order' => 2 ),
                array( 'title' => 'Reading',       'slug' => 'reading',      'sort_order' => 3 ),
                array( 'title' => 'Power Sun',     'slug' => 'power-sun',    'sort_order' => 4 ),
            );
            foreach ( $subs as $sub ) {
                $wpdb->insert( $sub_table, array(
                    'category_id' => $sp_id,
                    'title'       => $sub['title'],
                    'slug'        => $sub['slug'],
                    'sort_order'  => $sub['sort_order'],
                    'is_active'   => 1,
                ) );
            }
        }

        // Demo subcategories for Contact Lenses.
        $cl_id = $wpdb->get_var( "SELECT id FROM {$cat_table} WHERE slug = 'contact-lenses'" );
        if ( $cl_id ) {
            $subs = array(
                array( 'title' => 'Clear',       'slug' => 'clear',       'sort_order' => 1 ),
                array( 'title' => 'Color',       'slug' => 'color',       'sort_order' => 2 ),
                array( 'title' => 'Solutions',    'slug' => 'solutions',    'sort_order' => 3 ),
                array( 'title' => 'Accessories',  'slug' => 'accessories',  'sort_order' => 4 ),
            );
            foreach ( $subs as $sub ) {
                $wpdb->insert( $sub_table, array(
                    'category_id' => $cl_id,
                    'title'       => $sub['title'],
                    'slug'        => $sub['slug'],
                    'sort_order'  => $sub['sort_order'],
                    'is_active'   => 1,
                ) );
            }
        }

        // Demo subcategories for Kids Glasses.
        $kg_id = $wpdb->get_var( "SELECT id FROM {$cat_table} WHERE slug = 'kids-glasses'" );
        if ( $kg_id ) {
            $subs = array(
                array( 'title' => '2 - 5 years',  'slug' => '2-5-years',  'sort_order' => 1 ),
                array( 'title' => '5 - 8 years',  'slug' => '5-8-years',  'sort_order' => 2 ),
                array( 'title' => '8 - 12 years', 'slug' => '8-12-years', 'sort_order' => 3 ),
                array( 'title' => '12 - 17 years','slug' => '12-17-years','sort_order' => 4 ),
            );
            foreach ( $subs as $sub ) {
                $wpdb->insert( $sub_table, array(
                    'category_id' => $kg_id,
                    'title'       => $sub['title'],
                    'slug'        => $sub['slug'],
                    'sort_order'  => $sub['sort_order'],
                    'is_active'   => 1,
                ) );
            }
        }

        // Demo banner.
        $wpdb->insert( $ban_table, array(
            'title'        => 'FREE LENS REPLACEMENT',
            'subtitle'     => 'Any Frame | Any Power | Any Reason',
            'bg_color'     => '#1a237e',
            'cta_text'     => 'Find Nearby Stores',
            'cta_link'     => '#',
            'text_color'   => '#ffffff',
            'text_align'   => 'left',
            'is_active'    => 1,
            'sort_order'   => 1,
        ) );
    }

    /* ── Categories CRUD ──────────────────────────────────────── */
    public static function get_categories( $active_only = false ) {
        global $wpdb;
        $table = self::categories_table();
        $where = $active_only ? 'WHERE is_active = 1' : '';
        return $wpdb->get_results( "SELECT * FROM {$table} {$where} ORDER BY sort_order ASC", ARRAY_A );
    }

    public static function get_category( $id ) {
        global $wpdb;
        $table = self::categories_table();
        return $wpdb->get_row( $wpdb->prepare(
            "SELECT * FROM {$table} WHERE id = %d", $id
        ), ARRAY_A );
    }

    public static function save_category( $data ) {
        global $wpdb;
        $table = self::categories_table();
        $id    = isset( $data['id'] ) ? absint( $data['id'] ) : 0;

        $fields = array(
            'title'          => sanitize_text_field( $data['title'] ?? '' ),
            'slug'           => sanitize_title( $data['slug'] ?? $data['title'] ?? '' ),
            'icon_url'       => esc_url_raw( $data['icon_url'] ?? '' ),
            'link'           => esc_url_raw( $data['link'] ?? '#' ),
            'badge_text'     => sanitize_text_field( $data['badge_text'] ?? '' ),
            'view_all_text'  => sanitize_text_field( $data['view_all_text'] ?? '' ),
            'view_all_link'  => esc_url_raw( $data['view_all_link'] ?? '' ),
            'sort_order'     => intval( $data['sort_order'] ?? 0 ),
            'is_active'      => intval( $data['is_active'] ?? 1 ),
            'wc_category_id' => absint( $data['wc_category_id'] ?? 0 ),
        );

        if ( $id ) {
            $wpdb->update( $table, $fields, array( 'id' => $id ) );
            return $id;
        } else {
            $wpdb->insert( $table, $fields );
            return $wpdb->insert_id;
        }
    }

    public static function delete_category( $id ) {
        global $wpdb;
        $wpdb->delete( self::subcategories_table(), array( 'category_id' => $id ) );
        return $wpdb->delete( self::categories_table(), array( 'id' => $id ) );
    }

    /* ── Subcategories CRUD ───────────────────────────────────── */
    public static function get_subcategories( $category_id, $active_only = false ) {
        global $wpdb;
        $table = self::subcategories_table();
        $where = $active_only ? 'AND is_active = 1' : '';
        return $wpdb->get_results( $wpdb->prepare(
            "SELECT * FROM {$table} WHERE category_id = %d {$where} ORDER BY sort_order ASC",
            $category_id
        ), ARRAY_A );
    }

    public static function get_subcategory( $id ) {
        global $wpdb;
        $table = self::subcategories_table();
        return $wpdb->get_row( $wpdb->prepare(
            "SELECT * FROM {$table} WHERE id = %d", $id
        ), ARRAY_A );
    }

    public static function save_subcategory( $data ) {
        global $wpdb;
        $table = self::subcategories_table();
        $id    = isset( $data['id'] ) ? absint( $data['id'] ) : 0;

        $fields = array(
            'category_id'    => absint( $data['category_id'] ?? 0 ),
            'title'          => sanitize_text_field( $data['title'] ?? '' ),
            'slug'           => sanitize_title( $data['slug'] ?? $data['title'] ?? '' ),
            'image_url'      => esc_url_raw( $data['image_url'] ?? '' ),
            'link'           => esc_url_raw( $data['link'] ?? '#' ),
            'sort_order'     => intval( $data['sort_order'] ?? 0 ),
            'is_active'      => intval( $data['is_active'] ?? 1 ),
            'wc_category_id' => absint( $data['wc_category_id'] ?? 0 ),
        );

        if ( $id ) {
            $wpdb->update( $table, $fields, array( 'id' => $id ) );
            return $id;
        } else {
            $wpdb->insert( $table, $fields );
            return $wpdb->insert_id;
        }
    }

    public static function delete_subcategory( $id ) {
        global $wpdb;
        return $wpdb->delete( self::subcategories_table(), array( 'id' => $id ) );
    }

    /* ── Banners CRUD ─────────────────────────────────────────── */
    public static function get_banners( $active_only = false ) {
        global $wpdb;
        $table = self::banners_table();
        $where = $active_only ? 'WHERE is_active = 1' : '';
        return $wpdb->get_results( "SELECT * FROM {$table} {$where} ORDER BY sort_order ASC", ARRAY_A );
    }

    public static function get_banner( $id ) {
        global $wpdb;
        $table = self::banners_table();
        return $wpdb->get_row( $wpdb->prepare(
            "SELECT * FROM {$table} WHERE id = %d", $id
        ), ARRAY_A );
    }

    public static function save_banner( $data ) {
        global $wpdb;
        $table = self::banners_table();
        $id    = isset( $data['id'] ) ? absint( $data['id'] ) : 0;

        $fields = array(
            'title'          => sanitize_text_field( $data['title'] ?? '' ),
            'subtitle'       => sanitize_text_field( $data['subtitle'] ?? '' ),
            'bg_image_url'   => esc_url_raw( $data['bg_image_url'] ?? '' ),
            'side_image_url' => esc_url_raw( $data['side_image_url'] ?? '' ),
            'bg_color'       => sanitize_hex_color( $data['bg_color'] ?? '#1a237e' ),
            'cta_text'       => sanitize_text_field( $data['cta_text'] ?? 'Find Nearby Stores' ),
            'cta_link'       => esc_url_raw( $data['cta_link'] ?? '#' ),
            'text_color'     => sanitize_hex_color( $data['text_color'] ?? '#ffffff' ),
            'text_align'     => sanitize_text_field( $data['text_align'] ?? 'left' ),
            'is_active'      => intval( $data['is_active'] ?? 1 ),
            'sort_order'     => intval( $data['sort_order'] ?? 0 ),
        );

        if ( $id ) {
            $wpdb->update( $table, $fields, array( 'id' => $id ) );
            return $id;
        } else {
            $wpdb->insert( $table, $fields );
            return $wpdb->insert_id;
        }
    }

    public static function delete_banner( $id ) {
        global $wpdb;
        return $wpdb->delete( self::banners_table(), array( 'id' => $id ) );
    }

    /* ── Drop tables (uninstall) ──────────────────────────────── */
    public static function drop_tables() {
        global $wpdb;
        $wpdb->query( "DROP TABLE IF EXISTS " . self::subcategories_table() );
        $wpdb->query( "DROP TABLE IF EXISTS " . self::categories_table() );
        $wpdb->query( "DROP TABLE IF EXISTS " . self::banners_table() );
    }
}
