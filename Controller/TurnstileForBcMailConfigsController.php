<?php
/**
 * Cloudflare Turnstile プラグイン 設定画面コントローラー
 */
class TurnstileForBcMailConfigsController extends BcPluginAppController {

    public $name = 'TurnstileForBcMailConfigs';
    public $uses = array('TurnstileForBcMail.TurnstileForBcMailConfig');
    public $components = array('BcAuth', 'BcAuthConfigure', 'BcMessage', 'Security');

    /**
     * 画面表示前のレイアウト設定
     */
    public function beforeFilter() {
        parent::beforeFilter();
    }

    /**
     * 管理画面：Turnstile設定トップページ
     */
    public function admin_index() {
        $this->pageTitle = 'Cloudflare Turnstile 設定';

        if ($this->request->is(array('post', 'put'))) {
            $this->request->data['TurnstileForBcMailConfig']['id'] = 1;
            
            if ($this->TurnstileForBcMailConfig->save($this->request->data)) {
                $this->BcMessage->setInfo('Turnstile設定を保存しました。');
                $this->redirect(array('action' => 'index'));
            } else {
                $this->BcMessage->setError('設定の保存に失敗しました。');
            }
        } else {
            // ID:1 の設定データを取得
            $config = $this->TurnstileForBcMailConfig->find('first', array(
                'conditions' => array('TurnstileForBcMailConfig.id' => 1)
            ));

            if ($config) {
                $this->request->data = $config;
            }
        }
    }
}
