<?php
$title = 'Turnstile for BcMail';
$description = 'メールフォーム（BcMail）にCloudflare Turnstileのスパムガードを追加します。';
$author = 'HATTA';
$url = 'https://hattantoco.com';

$adminLink = [
    'admin' => true,
    'plugin' => 'turnstile_for_bc_mail',
    'controller' => 'turnstile_for_bc_mail_configs',
    'action' => 'index'
];
