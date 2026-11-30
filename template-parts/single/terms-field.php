<?php
$id = $args['id'] ?? 'ms-terms';
?>
<div class="dev-in-field-group ms-terms-group">
    <label class="ms-terms" for="<?php echo esc_attr($id); ?>">
        <input type="checkbox" id="<?php echo esc_attr($id); ?>" name="terms" value="1" class="ms-terms-input">
        <span class="ms-terms-text">Am citit <a href="<?php echo esc_url(mindshows_terms_url()); ?>" target="_blank" rel="noopener">termenii si conditiile</a> si sunt de acord cu prelucrarea datelor.</span>
    </label>
</div>
