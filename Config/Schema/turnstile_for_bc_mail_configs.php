<?php 
/**
 * Cloudflare Turnstile プラグイン データベーススキーマ（SQLite/MySQL対応）
 */
class TurnstileForBcMailConfigsSchema extends CakeSchema {

    public $file = 'turnstile_for_bc_mail_configs.php';

    public function before($event = []) {
        return true;
    }

    public function after($event = []) {
    }

    public $turnstile_for_bc_mail_configs = [
        'id' => ['type' => 'integer', 'null' => false, 'default' => null, 'unsigned' => false, 'key' => 'primary'],
        'site_key' => ['type' => 'string', 'null' => true, 'default' => null],
        'secret_key' => ['type' => 'string', 'null' => true, 'default' => null],
        'modified' => ['type' => 'datetime', 'null' => true, 'default' => null],
        'created' => ['type' => 'datetime', 'null' => true, 'default' => null],
        'indexes' => [
            'PRIMARY' => ['column' => 'id', 'unique' => 1]
        ],
    ];
}
