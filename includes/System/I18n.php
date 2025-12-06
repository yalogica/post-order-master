<?php
namespace Yalogica\PostOrderMaster\System;

defined( 'ABSPATH' ) || exit;

class I18n {
    public function __construct() {
    }

    public static function getTranslation() {
        $translation = [
            'error_network_response' => esc_html__( 'Network request failed.', 'post-order-master' ),
            'post_types_title' => esc_html__( 'Post types', 'post-order-master' ),
            'post_items_title' => esc_html__( 'Items', 'post-order-master' ),
            'post_items_info' => esc_html__( 'To see items, please select a post type from the left list.', 'post-order-master' ),
            'post_items_no_items' => esc_html__( 'There are no items for the selected post type.', 'post-order-master' ),
            'post_items_btn_save' => esc_html__( 'Save', 'post-order-master' )
        ];

        return $translation;
    }
}