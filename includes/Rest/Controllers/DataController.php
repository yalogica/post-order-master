<?php
namespace Yalogica\PostOrderMaster\Rest\Controllers;

defined( 'ABSPATH' ) || exit;

use Yalogica\PostOrderMaster\Models\DataModel;

class DataController {
    public function __construct() {
    }

    public function registerRestRoutes() {
        register_rest_route(
            POST_ORDER_MASTER_PLUGIN_REST_URL,
            '/post/types',
            [
                [
                    'methods' => \WP_REST_Server::READABLE,
                    'callback' => [ $this, 'getPostTypes' ],
                    'permission_callback' => function() {
                        return current_user_can('edit_posts');
                    }
                ]
            ]
        );

        register_rest_route(
            POST_ORDER_MASTER_PLUGIN_REST_URL,
            '/post/items',
            [
                [
                    'methods' => \WP_REST_Server::READABLE,
                    'callback' => [ $this, 'getPostItems' ],
                    'permission_callback' => function() {
                        return current_user_can('edit_posts');
                    }
                ],
                [
                    'methods' => \WP_REST_Server::EDITABLE,
                    'callback' => [ $this, 'updatePostItems' ],
                    'permission_callback' => function() {
                        return current_user_can('edit_posts');
                    }
                ]
            ]
        );

        register_rest_route(
            POST_ORDER_MASTER_PLUGIN_REST_URL,
            '/post/items/count',
            [
                [
                    'methods' => \WP_REST_Server::READABLE,
                    'callback' => [ $this, 'getPostItemsCount' ],
                    'permission_callback' => function() {
                        return current_user_can( 'edit_posts' );
                    }
                ]
            ]
        );
    }

    public function getPostTypes( \WP_REST_Request $request ) {
        try {
            $post_types = DataModel::getPostTypes();
        
            return new \WP_REST_Response([
                'post_types' => $post_types
            ]);
        } catch (\Exception $e) {
            return new \WP_REST_Response([
                'message' => esc_html__( 'Error retrieving post types', 'post-order-master' )
            ], 500);
        }
    }

    public function getPostItems( \WP_REST_Request $request ) {
        $post_type = sanitize_key( (string)$request->get_param( 'post_type' ) );

        if ( empty( $post_type ) || !post_type_exists( $post_type ) ) {
            return new \WP_REST_Response([
                'message' => esc_html__( 'Invalid post type', 'post-order-master' )
            ], 400);
        }

        try {
            $post_items = DataModel::getPostItems( $post_type );
        
            return new \WP_REST_Response([
                'post_items' => $post_items
            ]);
        } catch (\Exception $e) {
            return new \WP_REST_Response([
                'message' => esc_html__( 'Error retrieving post items', 'post-order-master' )
            ], 500);
        }
    }

    public function updatePostItems( \WP_REST_Request $request ) {
        $items = $request->get_json_params();

        if ( empty( $items ) ) {
            return new \WP_REST_Response([
                'message' => esc_html__( 'No data provided', 'post-order-master' )
            ], 400);
        };

        foreach ( $items as $item ) {
            if ( !isset( $item['id'], $item['parent'], $item['order'] ) ) {
                return new \WP_REST_Response([
                    'message' => esc_html__( 'Missing required fields (id, parent or order)', 'post-order-master' )
                ], 400);
            }
        };

        $updated_ids = [];

        foreach ( $items as $item ) {
            $post_id = (int)$item[ 'id' ];
            $parent_id = (int)$item[ 'parent' ];
            $menu_order = (int)$item[ 'order' ];

            if ( !get_post($post_id) ) {
                continue;
            }

            $result = wp_update_post([
                'ID' => $post_id,
                'post_parent' => $parent_id,
                'menu_order' => $menu_order
            ], true);

            if ( !is_wp_error( $result ) ) {
                $updated_ids[] = $post_id;
            }
        };

        return new \WP_REST_Response([
            'message' => esc_html__( 'Posts are successfully updated', 'post-order-master' ),
            'updated' => $updated_ids
        ], 200);
    }

    public function getPostItemsCount( \WP_REST_Request $request ) {
        $post_type = sanitize_key( (string)$request->get_param('post_type') );

        if ( empty( $post_type ) || !post_type_exists( $post_type ) ) {
            return new \WP_REST_Response([
                'message' => esc_html__( 'Invalid post type', 'post-order-master' )
            ], 400);
        }

        try {
            $count = DataModel::getPostItemsCount( $post_type );
        
            return new \WP_REST_Response([
                'count' => $count,
                'post_type' => $post_type
            ]);
        } catch (\Exception $e) {
            return new \WP_REST_Response([
                'message' => esc_html__( 'Error retrieving post items count', 'post-order-master' )
            ], 500);
        }
    }
}
