<?php
// Shared appearance controls; the caller supplies preferences and form actions.
?>
<fieldset class="settings-theme-picker">
    <legend><?= e(t('settings_theme', $lang)) ?></legend>
    <div class="settings-theme-options">
        <?php foreach (['light', 'dark', 'auto'] as $theme): ?>
        <label class="settings-theme-option">
            <input type="radio" name="theme" value="<?= e($theme) ?>" data-pref-input="theme" <?= $prefs['theme'] === $theme ? 'checked' : '' ?>>
            <span class="settings-theme-preview preview-<?= e($theme) ?>" aria-hidden="true"><span class="preview-window"><span class="preview-sidebar"><i></i><b></b><b></b><b></b></span><span class="preview-content"><b></b><i></i><i></i><i></i></span></span></span>
            <span class="settings-theme-caption"><span class="theme-check" aria-hidden="true">✓</span><?= e(t('settings_theme_' . $theme, $lang)) ?></span>
        </label>
        <?php endforeach; ?>
    </div>
</fieldset>
<div class="form-grid settings-preference-fields">
    <label class="full"><?= e(t('settings_language', $lang)) ?><select name="language" data-pref-input="language"><option value="th" <?= $prefs['language'] === 'th' ? 'selected' : '' ?>>ไทย</option><option value="en" <?= $prefs['language'] === 'en' ? 'selected' : '' ?>>English</option></select></label>
    <label><?= e(t('settings_text_size', $lang)) ?><select name="text_scale" data-pref-input="text_scale"><?php foreach (['small', 'medium', 'large', 'xl'] as $size): ?><option value="<?= e($size) ?>" <?= $prefs['text_scale'] === $size ? 'selected' : '' ?>><?= e(t('settings_text_' . $size, $lang)) ?></option><?php endforeach; ?></select></label>
    <label><?= e(t('settings_ui_size', $lang)) ?><select name="ui_scale" data-pref-input="ui_scale"><?php foreach (['compact', 'comfortable', 'roomy'] as $size): ?><option value="<?= e($size) ?>" <?= $prefs['ui_scale'] === $size ? 'selected' : '' ?>><?= e(t('settings_ui_' . $size, $lang)) ?></option><?php endforeach; ?></select></label>
</div>
