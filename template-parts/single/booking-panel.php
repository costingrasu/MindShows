<?php
$bk         = $args['bk'];
$game_title = $args['game_title'];
$has_dates  = $args['has_dates'];
$games      = $args['games'] ?? array();
?>
<div class="irl-bk-panel" data-reveal>
    <div class="irl-bk-head">
        <button type="button" class="irl-bk-back" aria-label="Inapoi"></button>
        <span class="irl-bk-head-title" data-only-step="cal">Valabilitate</span>
        <span class="irl-bk-head-title" data-only-step="form">Contact</span>
    </div>

    <div class="irl-bk-cal-wrap" data-empty="<?php echo $has_dates ? '0' : '1'; ?>">
        <div class="dev-cal"<?php if (!$has_dates) : ?> inert aria-hidden="true"<?php endif; ?>>
            <div class="dev-cal-cities"></div>
            <div class="dev-cal-divider"></div>

            <div class="dev-cal-month-bar">
                <div class="dev-cal-month-label"></div>
                <div class="dev-cal-arrows">
                    <button type="button" class="dev-cal-arrow-btn dev-cal-prev-btn" aria-label="Luna anterioara"<?php echo $has_dates ? '' : ' tabindex="-1"'; ?>>
                        <span class="dev-cal-arrow-left"></span>
                    </button>
                    <button type="button" class="dev-cal-arrow-btn dev-cal-next-btn" aria-label="Luna urmatoare"<?php echo $has_dates ? '' : ' tabindex="-1"'; ?>>
                        <span class="dev-cal-arrow-right"></span>
                    </button>
                </div>
            </div>

            <div class="dev-cal-divider"></div>

            <div class="dev-cal-body">
                <div class="dev-cal-weekdays">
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

            <div class="dev-cal-divider"></div>

            <div class="dev-cal-event-bars" style="display:none;"></div>

            <template class="dev-cal-event-tpl">
                <div class="dev-cal-event-bar">
                    <div class="dev-cal-event-inner">
                        <div class="dev-cal-event-meta">
                            <div class="dev-cal-event-time">9:00 - 17:00</div>
                            <div class="dev-cal-event-title"><?php echo esc_html($game_title); ?></div>
                        </div>
                        <button type="button" class="dev-cal-signup-btn"><?php echo esc_html($bk['irl_signup_text']); ?></button>
                    </div>
                </div>
            </template>
        </div>
        <?php if (!$has_dates || $games) : ?>
        <div class="dev-inscriere-empty" role="status">
            <div class="dev-inscriere-empty-title"><?php echo esc_html($bk['irl_empty_title']); ?></div>
            <p class="dev-inscriere-empty-text"><?php echo esc_html($bk['irl_empty_text']); ?></p>
        </div>
        <?php endif; ?>
    </div>

    <div class="irl-bk-form-wrap">
        <form class="irl-bk-form" novalidate>
            <?php if ($bk['irl_public_intro'] !== '') : ?>
            <p class="irl-bk-intro" data-only="public"><?php echo esc_html($bk['irl_public_intro']); ?></p>
            <?php endif; ?>
            <?php if ($bk['irl_private_intro'] !== '') : ?>
            <p class="irl-bk-intro" data-only="private"><?php echo esc_html($bk['irl_private_intro']); ?></p>
            <?php endif; ?>

            <?php if ($games) : ?>
            <div class="dev-in-field-group" data-only="private">
                <label class="dev-in-label" for="irl-bk-game">Joc</label>
                <select id="irl-bk-game" name="game" class="dev-in-input">
                    <option value="">Alege jocul</option>
                    <?php foreach ($games as $game_id => $title) : ?>
                    <option value="<?php echo esc_attr($game_id); ?>"><?php echo esc_html($title); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php endif; ?>

            <div class="dev-in-field-group">
                <label class="dev-in-label" for="irl-bk-name">Nume Complet</label>
                <input type="text" id="irl-bk-name" name="name" class="dev-in-input" placeholder="Ionut Trambiceanu" autocomplete="name" maxlength="80">
            </div>

            <div class="dev-in-field-group">
                <label class="dev-in-label" for="irl-bk-phone">Nr. Telefon</label>
                <input type="tel" id="irl-bk-phone" name="phone" class="dev-in-input" placeholder="07..." autocomplete="tel" inputmode="tel" maxlength="20">
            </div>

            <div class="dev-in-field-group">
                <label class="dev-in-label" for="irl-bk-email">E-mail</label>
                <input type="email" id="irl-bk-email" name="email" class="dev-in-input" placeholder="JaneDoe@gmail.com" autocomplete="email" maxlength="100">
            </div>

            <div class="dev-in-field-group">
                <label class="dev-in-label" for="irl-bk-participants">Numar Participanti</label>
                <input type="number" id="irl-bk-participants" name="participants" class="dev-in-input" placeholder="4" min="1" max="999" step="1" inputmode="numeric">
            </div>

            <div class="dev-in-field-group" data-only="public">
                <span class="dev-in-label">Data si Ora</span>
                <div class="dev-in-date-display">Selecteaza o data din calendar</div>
            </div>

            <div class="dev-in-field-group" data-only="private">
                <label class="dev-in-label" for="irl-bk-date">Data</label>
                <input type="date" id="irl-bk-date" name="date" class="dev-in-input" min="<?php echo esc_attr(current_time('Y-m-d')); ?>">
            </div>

            <div class="dev-in-field-group" data-only="private">
                <label class="dev-in-label" for="irl-bk-location">Locatie</label>
                <input type="text" id="irl-bk-location" name="location" class="dev-in-input" placeholder="Constanta" maxlength="120">
            </div>

            <div class="dev-in-field-group" data-only="private">
                <label class="dev-in-label" for="irl-bk-location-type">Tip Locatie</label>
                <select id="irl-bk-location-type" name="location_type" class="dev-in-input">
                    <option value="">Alege tipul locatiei</option>
                    <?php foreach ($bk['irl_location_types'] as $opt) : ?>
                    <option value="<?php echo esc_attr($opt); ?>"><?php echo esc_html($opt); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="dev-in-field-group" data-only="private">
                <label class="dev-in-label" for="irl-bk-objective">Obiectivul Evenimentului</label>
                <select id="irl-bk-objective" name="objective" class="dev-in-input">
                    <option value="">Alege obiectivul</option>
                    <?php foreach ($bk['irl_objectives'] as $opt) : ?>
                    <option value="<?php echo esc_attr($opt); ?>"><?php echo esc_html($opt); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <p class="irl-bk-error" role="alert" hidden></p>

            <button type="submit" class="dev-in-submit irl-bk-submit" disabled><?php echo esc_html($bk['irl_submit_text']); ?></button>
        </form>

        <div class="dev-in-done" data-visible="false">
            <div class="dev-in-done-header">
                <div class="dev-in-done-dot"></div>
                <div class="dev-in-done-tag">Rezervare trimisa</div>
            </div>
            <div class="dev-in-done-title">Multumim!</div>
            <p class="dev-in-done-msg">Te contactam in cel mai scurt timp pentru confirmare si detalii.</p>
            <div class="dev-in-done-pills">
                <div class="dev-in-done-pill date-pill"></div>
                <div class="dev-in-done-pill time-pill"></div>
            </div>
            <button type="button" class="dev-in-reset-btn">Inca o rezervare</button>
        </div>
    </div>
</div>
