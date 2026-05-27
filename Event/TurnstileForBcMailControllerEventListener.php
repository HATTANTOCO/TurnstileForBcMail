<?php
/**
 * Cloudflare Turnstile プラグイン イベントリスナー
 */
class TurnstileForBcMailControllerEventListener extends BcControllerEventListener {

    public $events = array(
        'Mail.Mail.startup',
        'Mail.Mail.beforeRender'
    );

    /**
     * メールフォーム画面表示前の処理（サイトキーをViewへ渡す）
     */
    public function mailMailBeforeRender(CakeEvent $event) {
        $controller = $event->subject();
        $configModel = ClassRegistry::init('TurnstileForBcMail.TurnstileForBcMailConfig');
        $config = $configModel->find('first', array('conditions' => array('TurnstileForBcMailConfig.id' => 1)));

        $siteKey = !empty($config['TurnstileForBcMailConfig']['site_key']) ? $config['TurnstileForBcMailConfig']['site_key'] : '1x00000000000000000000AA';
        $controller->set('turnstileSiteKey', $siteKey);

        ClassRegistry::removeObject('TurnstileForBcMailConfig');
    }

    /**
     * Mailフォーム送信時のTurnstile認証
     */
    public function mailMailStartup(CakeEvent $event) {
        $controller = $event->subject();

        if (isset($controller->Security)) {
            $controller->Security->unlockedFields[] = 'cf-turnstile-response';
        }

        if ($controller->action === 'submit' && $controller->request->is('post')) {
            if (!empty($controller->request->data['back'])) { return; }

            $turnstileResponse = null;
            if (!empty($controller->request->data['cf-turnstile-response'])) {
                $turnstileResponse = $controller->request->data['cf-turnstile-response'];
            } elseif (!empty($_POST['cf-turnstile-response'])) {
                $turnstileResponse = $_POST['cf-turnstile-response'];
            }

            $redirectBack = function() use ($controller) {
                $passParams = !empty($controller->request->params['pass']) ? $controller->request->params['pass'] : [];
                $formUrlId = isset($passParams) ? $passParams : '';        
                if ($formUrlId) {
                    return $controller->redirect(array('action' => 'index', $formUrlId));
                } else {
                    return $controller->redirect(array('action' => 'index'));
                }
            };

            if (!$turnstileResponse) {
                $controller->BcMessage->setError('スパム防止の認証エラーが発生しました。お手数ですが入力画面からやり直してください。');
                $redirectBack(); return;
            }

            $configModel = ClassRegistry::init('TurnstileForBcMail.TurnstileForBcMailConfig');
            $config = $configModel->find('first', array('conditions' => array('TurnstileForBcMailConfig.id' => 1)));
            
            $secretKey = !empty($config['TurnstileForBcMailConfig']['secret_key']) ? $config['TurnstileForBcMailConfig']['secret_key'] : '';

            ClassRegistry::removeObject('TurnstileForBcMailConfig');

            if (empty($secretKey)) { $secretKey = '1x0000000000000000000000000000000AA'; }

            $postData = array(
                'secret' => $secretKey,
                'response' => $turnstileResponse,
                'remoteip' => $controller->request->clientIp()
            );

            $ch = curl_init('https://challenges.cloudflare.com/turnstile/v0/siteverify');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
            curl_setopt($ch, CURLOPT_TIMEOUT, 5);
            $response = curl_exec($ch);
            curl_close($ch);

            $result = json_decode($response, true);
            if (empty($result['success'])) {
                $controller->BcMessage->setError('認証に失敗しました。お手数ですが入力画面からやり直してください。');
                $redirectBack(); return;
            }
        }
    }
}
