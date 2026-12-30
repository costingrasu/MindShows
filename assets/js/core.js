(function () {
    'use strict';

    var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    var rules = {
        name: { msg: 'Introdu numele complet.', test: function (v) { return v.trim().length >= 2; } },
        phone: { msg: 'Introdu un număr de telefon valid (10-15 cifre).', test: function (v) { var digits = v.replace(/\D/g, '').length; return /^[+\d\s().\/-]+$/.test(v.trim()) && digits >= 10 && digits <= 15; } },
        email: { msg: 'Introdu o adresă de e-mail validă.', test: function (v) { return emailRegex.test(v.trim()); } },
        city: { msg: 'Introdu un oras valid.', test: function (v, el) { return v.trim() === '' ? !el.required : v.trim().length >= 2; } },
        participants: { msg: 'Introdu un numar de participanti intre 1 si 999.', test: function (v) { var n = Number(v); return v !== '' && Math.floor(n) === n && n >= 1 && n <= 999; } },
        date: { msg: 'Alege data de azi sau o data din viitor.', test: function (v, el) { return v !== '' && v >= (el.getAttribute('min') || ''); } },
        location: { msg: 'Introdu locatia evenimentului.', test: function (v) { return v.trim().length >= 2; } },
        location_type: { msg: 'Alege tipul locatiei.', test: function (v) { return v !== ''; } },
        objective: { msg: 'Alege obiectivul evenimentului.', test: function (v) { return v !== ''; } },
        game: { msg: 'Alege jocul.', test: function (v) { return v !== ''; } },
        applicant: { msg: 'Alege o optiune.', test: function (v) { return v !== ''; } },
        package: { msg: 'Alege pachetul.', test: function (v) { return v !== ''; } },
        series: { msg: 'Alege seria.', test: function (v) { return v !== ''; } },
        terms: { msg: 'Trebuie să accepți termenii și condițiile.', test: function (v, el) { return el.checked; } }
    };

    function fieldValid(el) {
        var rule = rules[el.name];
        return !rule || rule.test(el.value, el);
    }

    function showFieldError(el, show) {
        var group = el.closest('.dev-in-field-group, .lt-form-field, .custom-form-row, .terms-wrapper');
        var msg = group && group.querySelector('.dev-in-error-msg');
        if (show && group && !msg) {
            msg = document.createElement('span');
            msg.className = 'dev-in-error-msg';
            msg.setAttribute('role', 'alert');
            if (el.id) msg.id = el.id + '-error';
            group.appendChild(msg);
        }
        if (msg && show) msg.textContent = el.getAttribute('data-error') || rules[el.name].msg;
        if (msg && msg.id && show) el.setAttribute('aria-describedby', msg.id);
        if (msg && !show) {
            el.removeAttribute('aria-describedby');
            msg.remove();
        }
        el.classList.toggle('error', show);
        el.setAttribute('aria-invalid', show ? 'true' : 'false');
    }

    function bindValidation(fields, onChange) {
        fields.forEach(function (el) {
            if (!el || !rules[el.name]) return;
            el.addEventListener('blur', function () {
                if (el.value !== '' || el.classList.contains('error')) showFieldError(el, !fieldValid(el));
            });
            el.addEventListener(el.tagName === 'SELECT' ? 'change' : 'input', function () {
                if (el.classList.contains('error')) showFieldError(el, !fieldValid(el));
                onChange();
            });
        });
    }

    var DATE_ATTRS = ['data-selected-date', 'data-selected-time', 'data-selected-iso', 'data-selected-city'];
    var DATE_PLACEHOLDER = 'Selecteaza o data din calendar';

    function clearDate(display) {
        if (!display) return;
        display.textContent = DATE_PLACEHOLDER;
        DATE_ATTRS.forEach(function (a) { display.removeAttribute(a); });
        showDateError(display, false);
    }

    function hasDate(display) {
        return !!display && display.hasAttribute('data-selected-date') && display.hasAttribute('data-selected-iso');
    }

    function showDateError(display, show) {
        var group = display.closest('.dev-in-field-group');
        var msg = group && group.querySelector('.dev-in-error-msg');
        if (show && group && !msg) {
            msg = document.createElement('span');
            msg.className = 'dev-in-error-msg';
            msg.setAttribute('role', 'alert');
            if (display.id) msg.id = display.id + '-error';
            group.appendChild(msg);
        }
        if (msg && show) msg.textContent = 'Alege o data din calendar.';
        if (msg && !show) msg.remove();
        display.classList.toggle('error', show);
    }

    var reduceMotion = window.matchMedia ? window.matchMedia('(prefers-reduced-motion: reduce)') : { matches: false };

    function carousel(root, o) {
        var slides = Array.prototype.slice.call(root.querySelectorAll(o.slide));
        if (!slides.length) return null;
        var dots = o.dot ? Array.prototype.slice.call(root.querySelectorAll(o.dot)) : [];
        var prev = o.prev ? root.querySelector(o.prev) : null;
        var next = o.next ? root.querySelector(o.next) : null;
        var states = ['active', 'prev', 'next', 'prev-2', 'next-2'];
        var n = slides.length, i = 0, timer = null, hover = false, focus = false;

        function render() {
            slides.forEach(function (s) { states.forEach(function (c) { s.classList.remove(c); }); });
            slides[i].classList.add('active');
            if (n > 1) {
                slides[(i - 1 + n) % n].classList.add('prev');
                slides[(i + 1) % n].classList.add('next');
            }
            if (n > 3) {
                slides[(i - 2 + n) % n].classList.add('prev-2');
                slides[(i + 2) % n].classList.add('next-2');
            }
            dots.forEach(function (d, k) {
                d.classList.toggle('active', k === i);
                d.setAttribute('aria-current', k === i ? 'true' : 'false');
            });
            if (o.onChange) o.onChange(i, slides, dots);
        }
        function go(k) { i = (k + n) % n; render(); }
        function stop() { clearInterval(timer); timer = null; }
        function start() {
            stop();
            if (n > 1 && !reduceMotion.matches && !hover && !focus && !document.hidden) {
                timer = setInterval(function () { go(i + 1); }, o.interval || 3500);
            }
        }
        function user(k) { go(k); start(); }

        if (prev) prev.addEventListener('click', function () { user(i - 1); });
        if (next) next.addEventListener('click', function () { user(i + 1); });
        dots.forEach(function (d, k) { d.addEventListener('click', function () { user(k); }); });
        if (o.clickSides !== false) slides.forEach(function (s, k) {
            s.addEventListener('click', function () {
                if (s.classList.contains('prev') || s.classList.contains('next')) user(k);
            });
        });

        var x0 = null;
        root.addEventListener('touchstart', function (e) { x0 = e.changedTouches[0].screenX; stop(); }, { passive: true });
        root.addEventListener('touchend', function (e) {
            if (x0 === null) return;
            var dx = e.changedTouches[0].screenX - x0;
            x0 = null;
            if (Math.abs(dx) > 45) go(i + (dx < 0 ? 1 : -1));
            start();
        }, { passive: true });
        root.addEventListener('mouseenter', function () { hover = true; stop(); });
        root.addEventListener('mouseleave', function () { hover = false; start(); });
        root.addEventListener('focusin', function () { focus = true; stop(); });
        root.addEventListener('focusout', function (e) { if (!root.contains(e.relatedTarget)) { focus = false; start(); } });
        document.addEventListener('visibilitychange', start);

        render();
        start();
        return { go: user };
    }

    function bookingForm(form, o) {
        var submit = o.submit;
        var errorBox = o.errorBox;
        var display = o.dateDisplay;
        var label = submit.textContent;
        var sending = false;

        function needsDate() { return o.needsDate ? o.needsDate() : !!display; }
        function hideError() { if (errorBox) errorBox.hidden = true; }
        function check() {
            var ok = o.fields().every(fieldValid) && (!needsDate() || hasDate(display));
            submit.disabled = !ok || sending;
            return ok;
        }

        bindValidation(o.fields(true), function () { hideError(); check(); });
        if (display) {
            new MutationObserver(function () {
                if (hasDate(display)) showDateError(display, false);
                check();
            }).observe(display, { attributes: true, attributeFilter: ['data-selected-date', 'data-selected-iso'] });
        }

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            if (sending) return;
            o.fields().forEach(function (el) { showFieldError(el, !fieldValid(el)); });
            if (needsDate()) showDateError(display, !hasDate(display));
            if (!check()) return;

            var data = new FormData();
            data.append('action', o.action);
            var hp = form.querySelector('[name="website"]');
            data.append('website', hp ? hp.value : '');
            o.fields().forEach(function (el) { data.append(el.name, el.value); });
            if (needsDate()) {
                data.append('date_iso', display.getAttribute('data-selected-iso') || '');
                data.append('time', display.getAttribute('data-selected-time') || '');
            }
            if (o.extra) o.extra(data);

            sending = true;
            submit.disabled = true;
            submit.textContent = 'Se trimite...';
            hideError();

            fetch(o.url || '/wp-admin/admin-ajax.php', { method: 'POST', body: data, credentials: 'same-origin' })
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    if (!res || !res.success) throw { serverMessage: res && res.data && res.data.message };
                    o.onDone(res.data || {});
                })
                .catch(function (err) {
                    if (!errorBox) return;
                    errorBox.textContent = (err && err.serverMessage) || 'A apărut o eroare. Te rugăm să încerci din nou.';
                    errorBox.hidden = false;
                })
                .finally(function () {
                    sending = false;
                    submit.textContent = label;
                    check();
                });
        });

        function reset() {
            form.reset();
            o.fields(true).forEach(function (el) { showFieldError(el, false); });
            clearDate(display);
            hideError();
            check();
        }

        check();
        window.addEventListener('pageshow', check);
        return { check: check, reset: reset, hideError: hideError };
    }

    function pressable(el, fn, onlyKeys) {
        if (!el.hasAttribute('tabindex')) el.setAttribute('tabindex', '0');
        if (!el.hasAttribute('role')) el.setAttribute('role', 'button');
        if (!onlyKeys) el.addEventListener('click', fn);
        el.addEventListener('keydown', function (e) {
            if (e.target !== el || (e.key !== 'Enter' && e.key !== ' ')) return;
            e.preventDefault();
            fn(e);
        });
    }

    window.MS = {
        rules: rules,
        fieldValid: fieldValid,
        showFieldError: showFieldError,
        bindValidation: bindValidation,
        clearDate: clearDate,
        hasDate: hasDate,
        carousel: carousel,
        pressable: pressable,
        bookingForm: bookingForm
    };
})();
