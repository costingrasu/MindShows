<?php
?>
<div class="dev-in-done" data-visible="false" tabindex="-1" role="status">
    <div class="dev-in-done-header">
        <div class="dev-in-done-dot"></div>
        <div class="dev-in-done-tag"><?php echo esc_html($args['tag']); ?></div>
    </div>
    <div class="dev-in-done-title"><?php echo esc_html($args['title']); ?></div>
    <p class="dev-in-done-msg"><?php echo esc_html($args['msg']); ?></p>
    <div class="dev-in-done-pills">
        <div class="dev-in-done-pill date-pill"><?php echo esc_html($args['date_pill'] ?? ''); ?></div>
        <div class="dev-in-done-pill time-pill"><?php echo esc_html($args['time_pill'] ?? ''); ?></div>
    </div>
    <button type="button" class="dev-in-reset-btn"><?php echo esc_html($args['reset_text']); ?></button>
</div>
