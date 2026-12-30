(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {
        var section = document.querySelector('.service-form-section');
        if (!section) return;

        var LAST = 6;
        var form = section.querySelector('.service-form');
        var row = section.querySelector('.service-form-row');
        var done = section.querySelector('.service-done');
        var next = form.querySelector('[data-next]');
        var back = form.querySelector('[data-back]');
        var submit = form.querySelector('[type="submit"]');
        var place = form.elements.place;
        var placeUnknown = form.elements.place_unknown;
        var addDetails = form.querySelector('[data-add-details]');
        var detailsGroup = document.getElementById('service-details-group');
        var step = 1;
        var seen = 1;

        function all(selector, root) { return Array.prototype.slice.call((root || section).querySelectorAll(selector)); }
        function checked(name) { return all('input[name="' + name + '"]:checked', form); }
        function values(name) { return checked(name).map(function (el) { return el.value; }); }
        function route() { return values('route')[0] || ''; }
        function byMail() { return values('channel')[0] === 'E-mail'; }

        function stepValid(n) {
            if (n === 1) return !!route();
            if (n === 2) return checked('goals').length > 0;
            if (n === 3) return checked('formats').length > 0;
            if (n === 4) return checked('count').length > 0;
            return true;
        }
        function reachable(n) {
            for (var i = 1; i < n; i++) if (!stepValid(i)) return false;
            return n <= seen;
        }

        var booking = window.MS.bookingForm(form, {
            action: 'service_submit_request',
            url: window.serviceAjax && window.serviceAjax.url,
            submit: submit,
            errorBox: form.querySelector('.irl-bk-error'),
            fields: function (every) {
                var el = form.elements;
                return every ? [el.name, el.phone, el.email, el.terms] : [el.name, byMail() ? el.email : el.phone, el.terms];
            },
            extra: function (data) {
                data.append('post_id', section.getAttribute('data-post-id'));
                data.append('route', route());
                values('goals').forEach(function (v) { data.append('goals[]', v); });
                values('formats').forEach(function (v) { data.append('formats[]', v); });
                data.append('count', values('count')[0] || '');
                data.append('channel', values('channel')[0] || '');
                if (placeUnknown.checked) data.append('place_unknown', '1');
                ['idea', 'place', 'company', 'details'].forEach(function (name) { data.append(name, form.elements[name].value); });
            },
            onDone: function () {
                form.hidden = true;
                done.hidden = false;
                section.setAttribute('data-done', '');
                sync();
                row.scrollIntoView({ block: 'start' });
                done.focus({ preventScroll: true });
            }
        });

        function briefLines(n) {
            if (n === 1) {
                var idea = route() === 'other' ? form.elements.idea.value.trim() : '';
                return checked('route').map(function (el) { return el.getAttribute('data-label'); }).concat(idea || []);
            }
            if (n === 2) return values('goals');
            if (n === 3) return values('formats');
            if (n === 4) return values('count');
            if (placeUnknown.checked) return ['Nu este stabilită încă'];
            if (place.value.trim()) return [place.value.trim()];
            return seen > 5 ? ['Nespecificată'] : [];
        }

        function sync() {
            var current = route();
            var finished = section.hasAttribute('data-done');

            all('.service-step', form).forEach(function (el) { el.hidden = Number(el.getAttribute('data-step')) !== step; });
            all('.service-opts[data-route]', form).forEach(function (el) { el.hidden = el.getAttribute('data-route') !== current; });
            form.querySelector('[data-idea]').hidden = current !== 'other';
            form.querySelector('[data-contact="phone"]').hidden = byMail();
            form.querySelector('[data-contact="email"]').hidden = !byMail();
            place.disabled = placeUnknown.checked;

            back.hidden = step === 1;
            next.hidden = step === LAST;
            next.disabled = !stepValid(step);
            submit.hidden = step !== LAST;

            section.setAttribute('data-step', step);
            section.querySelector('.service-box .service-symbol').setAttribute('data-symbol', current);
            all('.service-dots span', form).forEach(function (el, i) { el.classList.toggle('on', i === step - 1); });

            all('[data-brief]').forEach(function (out) {
                out.textContent = '';
                briefLines(Number(out.getAttribute('data-brief'))).forEach(function (line) {
                    var span = document.createElement('span');
                    span.textContent = line;
                    out.appendChild(span);
                });
            });
            all('[data-goto]').forEach(function (btn) {
                var n = Number(btn.getAttribute('data-goto'));
                btn.disabled = finished || !reachable(n);
                if (n === step && !finished) btn.setAttribute('aria-current', 'step');
                else btn.removeAttribute('aria-current');
            });
        }

        function go(n) {
            step = n;
            seen = Math.max(seen, n);
            booking.hideError();
            sync();
            form.querySelector('.service-count').textContent = 'Pasul ' + step + ' din ' + LAST;
            var question = document.getElementById('service-q' + step);
            question.focus({ preventScroll: true });
            var top = row.getBoundingClientRect().top;
            if (top < 100 || top > window.innerHeight * 0.6) row.scrollIntoView({ block: 'start' });
        }

        form.addEventListener('change', function (e) {
            var el = e.target;
            if (el.name === 'route') {
                checked('goals').concat(checked('formats'), checked('count'), checked('place_unknown')).forEach(function (box) { box.checked = false; });
                place.value = '';
                seen = 1;
            }
            if ((el.name === 'goals' || el.name === 'formats') && el.checked) {
                checked(el.name).forEach(function (box) {
                    if (box !== el && (el.hasAttribute('data-exclusive') || box.hasAttribute('data-exclusive'))) box.checked = false;
                });
            }
            if (el === placeUnknown && el.checked) place.value = '';
            sync();
            if (el.name === 'channel') {
                booking.hideError();
                booking.check();
            }
        });
        form.addEventListener('input', function (e) {
            if (e.target === place || e.target.name === 'idea') sync();
        });

        form.addEventListener('keydown', function (e) {
            if (e.key !== 'Enter' || e.target.tagName !== 'INPUT' || step === LAST) return;
            e.preventDefault();
            if (stepValid(step)) go(step + 1);
        });

        next.addEventListener('click', function () { if (stepValid(step)) go(step + 1); });
        back.addEventListener('click', function () { go(step - 1); });
        all('[data-goto]').forEach(function (btn) {
            btn.addEventListener('click', function () { go(Number(btn.getAttribute('data-goto'))); });
        });

        function showDetails(show) {
            detailsGroup.hidden = !show;
            addDetails.hidden = show;
            addDetails.setAttribute('aria-expanded', show ? 'true' : 'false');
        }
        addDetails.addEventListener('click', function () {
            showDetails(true);
            form.elements.details.focus();
        });

        done.querySelector('[data-again]').addEventListener('click', function () {
            booking.reset();
            section.removeAttribute('data-done');
            done.hidden = true;
            form.hidden = false;
            showDetails(false);
            seen = 1;
            go(1);
        });

        sync();
        window.addEventListener('pageshow', function () {
            if (form.elements.details.value) showDetails(true);
            sync();
        });
    });
})();
