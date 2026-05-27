<?php
/**
 * Cloudflare Turnstile プラグイン 設定画面ビュー
 */
?>
<p class="bca-main__description">
    Cloudflare Turnstileを利用するには、事前に「サイトキー」と「シークレットキー」を取得する必要があります。
</p>

<?php echo $this->BcForm->create('TurnstileForBcMailConfig', ['url' => ['action' => 'index']]) ?>

<div class="section">
    <table cellpadding="0" cellspacing="0" class="form-table bca-form-table">
        <tr>
            <th class="col-head bca-form-table__label">
                <?php echo $this->BcForm->label('site_key', 'サイトキー (Site Key)') ?>
            </th>
            <td class="col-input bca-form-table__input">
                <?php echo $this->BcForm->input('site_key', ['type' => 'text', 'size' => 60, 'maxlength' => 255, 'class' => 'bca-textbox__input']) ?>
                <br>
                    <strong>空欄の場合</strong>：自動的に「常に成功（合格）」となる公式テストキー（<code>1x00000000000000000000AA</code>）が適用されます。<br>
                    <strong>常に失敗（認証エラー）のテストしたい場合</strong>：<code>2x00000000000000000000AB</code> を入力してみてください。
            </td>
        </tr>
        <tr>
            <th class="col-head bca-form-table__label">
                <?php echo $this->BcForm->label('secret_key', 'シークレットキー (Secret Key)') ?>
            </th>
            <td class="col-input bca-form-table__input">
                <?php echo $this->BcForm->input('secret_key', ['type' => 'text', 'size' => 60, 'maxlength' => 255, 'class' => 'bca-textbox__input']) ?>
                <br>
                    <strong>空欄の場合</strong>：自動的に「常に成功（合格）」となる公式テストキー（<code>1x0000000000000000000000000000000AA</code>）が適用されます。<br>
                    <strong>常に失敗（認証エラー）のテストしたい場合</strong>：<code>2x0000000000000000000000000000000AA</code> を入力してみてください。
            </td>
        </tr>
    </table>
</div>

<div class="submit bca-actions">
    <div class="bca-actions__main">
        <?php echo $this->BcForm->submit('保存', ['div' => false, 'class' => 'bca-btn bca-actions__item', 'id' => 'BtnSave']) ?>
    </div>
</div>

<?php echo $this->BcForm->end() ?>
