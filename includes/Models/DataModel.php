<?php
namespace Yalogica\PostOrderMaster\Models;

defined( 'ABSPATH' ) || exit;

class DataModel {
    public const ICON = "<svg width='24' height='24' viewBox='0 0 24 24' xmlns='http://www.w3.org/2000/svg'>
        <path style='fill:rgba(255,255,255,.5);stroke-width:0;' d='M 7.1660156 1.3339844 C 3.9561987 1.3339844 1.3339844 3.9561987 1.3339844 7.1660156 L 1.3339844 16.833984 C 1.3339842 20.043801 3.9561986 22.666016 7.1660156 22.666016 L 16.833984 22.666016 C 20.043802 22.666016 22.666016 20.043802 22.666016 16.833984 L 22.666016 7.1660156 C 22.666016 3.9561986 20.043801 1.3339842 16.833984 1.3339844 L 7.1660156 1.3339844 z M 10.333984 5.5839844 L 13.666016 5.5839844 A 0.750075 0.750075 0 0 1 14.416016 6.3339844 L 14.416016 9.6660156 A 0.750075 0.750075 0 0 1 13.666016 10.416016 L 12.5 10.416016 L 12.5 11.5 L 16 11.5 A 0.499998 0.499998 0 0 1 16.5 12 A 0.499998 0.499998 0 0 1 16.498047 12.029297 A 0.49999851 0.49999851 0 0 1 16.5 12.058594 L 16.5 13.583984 L 17.666016 13.583984 A 0.750075 0.750075 0 0 1 18.416016 14.333984 L 18.416016 17.666016 A 0.750075 0.750075 0 0 1 17.666016 18.416016 L 14.333984 18.416016 A 0.750075 0.750075 0 0 1 13.583984 17.666016 L 13.583984 14.333984 A 0.750075 0.750075 0 0 1 14.333984 13.583984 L 15.5 13.583984 L 15.5 12.5 L 8.5 12.5 L 8.5 13.583984 L 9.6660156 13.583984 A 0.750075 0.750075 0 0 1 10.416016 14.333984 L 10.416016 17.666016 A 0.750075 0.750075 0 0 1 9.6660156 18.416016 L 6.3339844 18.416016 A 0.750075 0.750075 0 0 1 5.5839844 17.666016 L 5.5839844 14.333984 A 0.750075 0.750075 0 0 1 6.3339844 13.583984 L 7.5 13.583984 L 7.5 12 A 0.499998 0.499998 0 0 1 8 11.5 L 11.5 11.5 L 11.5 10.416016 L 10.333984 10.416016 A 0.750075 0.750075 0 0 1 9.5839844 9.6660156 L 9.5839844 6.3339844 A 0.750075 0.750075 0 0 1 10.333984 5.5839844 z M 11.083984 7.0839844 L 11.083984 8.9160156 L 12.916016 8.9160156 L 12.916016 7.0839844 L 11.083984 7.0839844 z M 7.0839844 15.083984 L 7.0839844 16.916016 L 8.9160156 16.916016 L 8.9160156 15.083984 L 7.0839844 15.083984 z M 15.083984 15.083984 L 15.083984 16.916016 L 16.916016 16.916016 L 16.916016 15.083984 L 15.083984 15.083984 z ' />
        </svg>";

    public static function getPostTypes() {
        $post_types = get_post_types( [ 'public' => true ], 'objects' );
        $result = [];

        foreach ($post_types as $post_type) {
            if ( $post_type->name === 'attachment' ) {
                continue;
            }

            $result[] = [
                'id' => $post_type->name,
                'title' => $post_type->label,
                'hierarchical' => $post_type->hierarchical,
            ];
        }
        
        return $result;
    }

    public static function getPostItems($post_type) {
        global $wpdb;

        /* phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching */
        $result = $wpdb->get_results( 
            $wpdb->prepare("SELECT 
                ID as id, 
                post_title AS title, 
                post_parent AS parent, 
                menu_order AS `order`
                FROM {$wpdb->posts} 
                WHERE post_type = %s AND post_status != 'trash' AND post_status != 'auto-draft'
                ORDER BY post_title",
                $post_type
            ), 
        OBJECT );
        /* phpcs:enable */

        $result = array_map( function( $item ) {
            return [
                'id'     => (int)$item->id,
                'title'  => $item->title,
                'parent' => (int)$item->parent,
                'order'  => (int)$item->order
            ];
        }, $result);

        return $result;
    }

    public static function getPostItemsCount($post_type) {
        global $wpdb;

        /* phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching */
        return (int) $wpdb->get_var(
            $wpdb->prepare(
                "SELECT COUNT(id) FROM {$wpdb->posts} WHERE post_type = %s AND post_status != 'trash'",
                $post_type
            )
        );
        /* phpcs:enable */
    }
}