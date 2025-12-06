<?php
namespace Yalogica\PostOrderMaster;

defined( 'ABSPATH' ) || exit;

class Plugin {
    public const OPTION_VERSION = '_post_order_master_version';
    public const OPTION_DATE = '_post_order_master_date';

    public function run() {
        $this->updateVersion();
        $this->updateDate();
        $this->load();
    }

    private function updateVersion() {
        if ( version_compare( get_option( self::OPTION_VERSION ), POST_ORDER_MASTER_PLUGIN_VERSION, '<' ) ) {
            update_option( self::OPTION_VERSION, POST_ORDER_MASTER_PLUGIN_VERSION );
        }
    }

    private function updateDate() {
        if ( !get_option( self::OPTION_DATE ) ) {
            update_option( self::OPTION_DATE, time() );
        }
    }

    public function load() {
        new System\I18n();
        new Rest\Routes();
        new System\Admin();
    }
}