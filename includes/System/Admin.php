<?php
namespace Yalogica\PostOrderMaster\System;

defined( 'ABSPATH' ) || exit;

use Yalogica\PostOrderMaster\Models\DataModel;

class Admin {
    public function __construct() {
        add_action( 'init', [ $this, 'init' ] );
    }

    public function init() {
        if ( current_user_can('edit_posts') ) {
            add_action( 'admin_menu', [ $this, 'adminMenu' ] );
            add_action( 'in_admin_header', [ $this, 'removeNotices' ] );
        }
    }

    public function adminMenu() {
        add_menu_page( esc_html__( 'Post Order Master', 'post-order-master' ), esc_html__( 'Post Order Master', 'post-order-master' ), 'edit_posts', 'post-order-master', [ $this, 'showEditor' ],  'data:image/svg+xml;base64,' . base64_encode( DataModel::ICON ) );
    }

    public function showEditor() {
        $page = sanitize_key( filter_input( INPUT_GET, 'page', FILTER_DEFAULT ) );
        if ( in_array( $page, [ 'post-order-master' ] ) ) {
            wp_enqueue_style( 'post-order-master-style', POST_ORDER_MASTER_PLUGIN_URL . 'assets/css/style.css', [], POST_ORDER_MASTER_PLUGIN_VERSION, 'all' );

            wp_enqueue_script( 'post-order-master-editor', POST_ORDER_MASTER_PLUGIN_URL . 'assets/components/editor/index.js', [], POST_ORDER_MASTER_PLUGIN_VERSION, false );
            wp_localize_script( 'post-order-master-editor', 'post_order_master_globals', $this->getGlobalsForEditor() );

            require_once( POST_ORDER_MASTER_PLUGIN_PATH . '/includes/Views/editor.php' );
        }
    }

    private function getGlobalsForEditor() {
        $data = [
            'url' => [
                'docs' => POST_ORDER_MASTER_DOCS_URL
            ]
        ];

        return [
            'data' => $data,
            'i18n' => I18n::getTranslation(),
            'api' => [
                'nonce' => wp_create_nonce( 'wp_rest' ),
                'url' => esc_url_raw( rest_url( POST_ORDER_MASTER_PLUGIN_REST_URL ) )
            ]
        ];
    }

    public function removeNotices() {
        $page = sanitize_key( filter_input( INPUT_GET, 'page', FILTER_DEFAULT ) );
        if ( in_array( $page, [ 'post-order-master' ] ) ) {
            remove_all_actions( 'admin_notices' );
            remove_all_actions( 'all_admin_notices' );
        }
    }
}