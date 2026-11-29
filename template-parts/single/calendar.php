<?php
$event_title = $args['event_title'] ?? '';
$signup_text = $args['signup_text'] ?? 'Sign Up';
$disabled    = !empty($args['disabled']);
?>
<div class="dev-cal"<?php echo !empty($args['reveal']) ? ' data-reveal' : ''; ?><?php if ($disabled) : ?> inert aria-hidden="true"<?php endif; ?>>
    <div class="dev-cal-cities"></div>
    <div class="dev-cal-divider"></div>

    <div class="dev-cal-month-bar">
        <div class="dev-cal-month-label" aria-live="polite"></div>
        <div class="dev-cal-arrows">
            <button type="button" class="dev-cal-arrow-btn dev-cal-prev-btn" aria-label="Luna anterioara"<?php echo $disabled ? ' tabindex="-1"' : ''; ?>>
                <span class="dev-cal-arrow-left"></span>
            </button>
            <button type="button" class="dev-cal-arrow-btn dev-cal-next-btn" aria-label="Luna urmatoare"<?php echo $disabled ? ' tabindex="-1"' : ''; ?>>
                <span class="dev-cal-arrow-right"></span>
            </button>
        </div>
    </div>

    <div class="dev-cal-divider"></div>

    <div class="dev-cal-body">
        <div class="dev-cal-weekdays" aria-hidden="true">
            <div class="dev-cal-wd">Mo</div>
            <div class="dev-cal-wd">Tu</div>
            <div class="dev-cal-wd">We</div>
            <div class="dev-cal-wd">Th</div>
            <div class="dev-cal-wd">Fr</div>
            <div class="dev-cal-wd">Sa</div>
            <div class="dev-cal-wd">Su</div>
        </div>

        <div class="dev-cal-days-grid"></div>
    </div>

    <div class="dev-cal-divider"<?php echo !empty($args['divider_gap']) ? ' style="margin-top:13px;"' : ''; ?>></div>

    <div class="dev-cal-event-bars" style="display:none;" aria-live="polite"></div>

    <template class="dev-cal-event-tpl">
        <div class="dev-cal-event-bar">
            <div class="dev-cal-event-inner">
                <div class="dev-cal-event-meta">
                    <div class="dev-cal-event-time">9:00 - 17:00</div>
                    <div class="dev-cal-event-title"><?php echo esc_html($event_title); ?></div>
                </div>
                <button type="button" class="dev-cal-signup-btn ms-btn"><?php echo esc_html($signup_text); ?></button>
            </div>
        </div>
    </template>
</div>
