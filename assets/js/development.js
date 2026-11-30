(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {
        initScrollReveal();
        initAccordions();
        init3DCarousel();
        initTrainers();
        initIrlBooking();
        initDevelopmentCalendar();
        initEnrollmentForm();
        initLearnPath();
        initDirectionCards();
        initDevTree();
        initInscriereFilters();
    });

    function initInscriereFilters() {
        var section = document.querySelector('.devpage-inscriere');
        if (!section) return;

        var items = Array.prototype.slice.call(section.querySelectorAll('.devpage-ins-item'));
        var quests = Array.prototype.slice.call(section.querySelectorAll('.devpage-ins-quest'));
        var select = section.querySelector('.devpage-ins-select');
        var empty = section.querySelector('.devpage-ins-empty');
        var reset = section.querySelector('.devpage-ins-reset');
        var count = section.querySelector('.devpage-ins-count');
        var list = section.querySelector('.devpage-ins-list');

        if (!items.length) return;

        var quest = 'all';
        var city = 'all';

        function apply() {
            var shown = 0;

            items.forEach(function (item) {
                var okQuest = (quest === 'all') || (item.getAttribute('data-quest') === quest);
                var okCity = (city === 'all') || (item.getAttribute('data-city') === city);
                var show = okQuest && okCity;

                item.hidden = !show;
                if (show) shown++;
            });

            if (empty) empty.hidden = (shown !== 0);
            if (list) list.hidden = (shown === 0);
            if (count) count.textContent = (shown === 1) ? '1 SESIUNE' : shown + ' SESIUNI';
        }

        quests.forEach(function (btn) {
            btn.addEventListener('click', function () {
                quest = btn.getAttribute('data-quest-filter');
                quests.forEach(function (b) {
                    b.setAttribute('aria-pressed', b === btn ? 'true' : 'false');
                });
                apply();
            });
        });

        if (select) {
            select.addEventListener('change', function () {
                city = select.value;
                apply();
            });
        }

        if (reset) {
            reset.addEventListener('click', function () {
                quest = 'all';
                city = 'all';
                quests.forEach(function (b) {
                    b.setAttribute('aria-pressed', b.getAttribute('data-quest-filter') === 'all' ? 'true' : 'false');
                });
                if (select) select.value = 'all';
                apply();
            });
        }

        apply();
    }

    function initScrollReveal() {

        var sections = document.querySelectorAll(
            '.dev-obiective, .dev-galerie, .dev-about, .dev-principii, .dev-traineri, .dev-pentru-tine, .dev-detalii, .dev-inscriere, .devpage-learn, .devpage-dirs, .devpage-tree, .devpage-book, .devpage-sidequests, .devpage-inscriere'
        );

        var elements = document.querySelectorAll('[data-reveal]');

        if ('IntersectionObserver' in window) {
            var sectionObserver = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting || entry.boundingClientRect.top < window.innerHeight) {
                        entry.target.classList.add('in-view');
                        sectionObserver.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.05,
                rootMargin: '0px 0px -40px 0px'
            });

            sections.forEach(function (sec) {
                sectionObserver.observe(sec);
            });

            var elementObserver = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting || entry.boundingClientRect.top < window.innerHeight) {
                        entry.target.setAttribute('data-inview', '1');
                        elementObserver.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0,
                rootMargin: '0px 0px -8% 0px'
            });

            elements.forEach(function (el) {
                elementObserver.observe(el);
            });
        } else {
            sections.forEach(function (sec) { sec.classList.add('in-view'); });
            elements.forEach(function (el) { el.setAttribute('data-inview', '1'); });
        }
    }

    function initLearnPath() {
        var path = document.querySelector('.devpage-learn-path');
        if (!path) return;

        var easing = 'cubic-bezier(.22, .61, .36, 1)';
        var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

        function measure(card) {
            var cs = window.getComputedStyle(card);
            var h = card.offsetHeight + 'px';
            return {
                height: h,
                minHeight: h,
                marginLeft: cs.marginLeft,
                marginRight: cs.marginRight,
                paddingTop: cs.paddingTop
            };
        }

        function setState(card, state) {
            var from = measure(card);
            if (card._devpageMorph) {
                card._devpageMorph.cancel();
                card._devpageMorph = null;
            }

            card.setAttribute('data-state', state);
            var toggle = card.querySelector('.devpage-learn-card-toggle');
            if (toggle) toggle.setAttribute('aria-expanded', state === 'open' ? 'true' : 'false');

            if (reduceMotion.matches || typeof card.animate !== 'function') {
                if (state === 'closing') card.setAttribute('data-state', 'closed');
                return;
            }

            var morph = card.animate([from, measure(card)], { duration: 400, easing: easing });
            card._devpageMorph = morph;
            morph.onfinish = function () {
                card._devpageMorph = null;
                if (card.getAttribute('data-state') === 'closing') card.setAttribute('data-state', 'closed');
            };

            if (state === 'open') {
                card.querySelectorAll('.devpage-learn-card-title, .devpage-learn-card-desc').forEach(function (el) {
                    el.animate([{ opacity: 0 }, { opacity: 1 }], { duration: 250, delay: 80, easing: 'ease-out', fill: 'backwards' });
                });
            }
        }

        path.addEventListener('click', function (e) {
            var card = e.target.closest('.devpage-learn-card');
            if (!card) return;

            var isOpen = card.getAttribute('data-state') === 'open';
            if (!isOpen) {
                path.querySelectorAll('.devpage-learn-card[data-state="open"]').forEach(function (other) {
                    if (other !== card) setState(other, 'closing');
                });
            }
            setState(card, isOpen ? 'closing' : 'open');
        });
    }

    function initDirectionCards() {
        var track = document.querySelector('.devpage-dirs-track');
        if (!track) return;

        function setExpanded(card, expanded) {
            card.setAttribute('data-expanded', expanded ? 'true' : 'false');
            var more = card.querySelector('.devpage-dir-card-more');
            if (more) more.setAttribute('aria-expanded', expanded ? 'true' : 'false');
        }

        track.addEventListener('click', function (e) {
            var more = e.target.closest('.devpage-dir-card-more');
            var close = e.target.closest('.devpage-dir-card-close');
            if (!more && !close) return;

            var card = e.target.closest('.devpage-dir-card');
            if (!card) return;

            if (more) {
                track.querySelectorAll('.devpage-dir-card[data-expanded="true"]').forEach(function (other) {
                    if (other !== card) setExpanded(other, false);
                });
                setExpanded(card, true);
                var closeBtn = card.querySelector('.devpage-dir-card-close');
                if (closeBtn) closeBtn.focus();
            } else {
                setExpanded(card, false);
                var moreBtn = card.querySelector('.devpage-dir-card-more');
                if (moreBtn) moreBtn.focus();
            }
        });
    }

    function initDevTree() {
        var diagram = document.querySelector('.devpage-tree-diagram');
        if (!diagram) return;

        var svg = diagram.querySelector('.devpage-tree-lines');
        var root = diagram.querySelector('.devpage-tree-root');
        var branches = diagram.querySelectorAll('.devpage-tree-branch');
        if (!svg || !root || !branches.length) return;

        var lines = svg.querySelectorAll('line');

        function position(el) {
            var x = 0;
            var y = 0;
            var node = el;
            while (node && node !== diagram) {
                x += node.offsetLeft;
                y += node.offsetTop;
                node = node.offsetParent;
            }
            return { x: x, y: y, w: el.offsetWidth, h: el.offsetHeight };
        }

        function draw() {
            var vertical = window.getComputedStyle(diagram).flexDirection === 'column';
            var r = position(root);
            var x1 = vertical ? r.x + r.w / 2 : r.x + r.w;
            var y1 = vertical ? r.y + r.h : r.y + r.h / 2;

            svg.setAttribute('viewBox', '0 0 ' + diagram.offsetWidth + ' ' + diagram.offsetHeight);

            branches.forEach(function (branch, i) {
                var track = branch.querySelector('.devpage-tree-nodes');
                if (track) {
                    if (track.scrollWidth > track.clientWidth) {
                        var label = branch.querySelector('.devpage-tree-branch-title');
                        track.setAttribute('tabindex', '0');
                        if (label) track.setAttribute('aria-label', label.textContent);
                    } else {
                        track.removeAttribute('tabindex');
                        track.removeAttribute('aria-label');
                    }
                }

                var line = lines[i];
                if (!line) return;

                var target = vertical ? branch.querySelector('.devpage-tree-branch-title') : branch.querySelector('.devpage-tree-node');
                if (!target) return;

                var t = position(target);
                line.setAttribute('x1', x1);
                line.setAttribute('y1', y1);
                line.setAttribute('x2', vertical ? t.x + t.w / 2 : t.x);
                line.setAttribute('y2', vertical ? t.y : t.y + t.h / 2);
            });
        }

        draw();

        if (document.fonts && document.fonts.ready) {
            document.fonts.ready.then(draw);
        }

        if ('ResizeObserver' in window) {
            var observer = new ResizeObserver(draw);
            observer.observe(diagram);
            branches.forEach(function (branch) {
                observer.observe(branch);
            });
        } else {
            window.addEventListener('resize', draw);
        }
    }

    function initAccordions() {
        var tiles = document.querySelectorAll('.dev-tile');
        if (!tiles.length) return;

        tiles.forEach(function (tile) {
            tile.setAttribute('aria-expanded', 'false');
            window.MS.pressable(tile, function () {
                var open = tile.getAttribute('data-open') !== 'true';
                tile.setAttribute('data-open', open ? 'true' : 'false');
                tile.setAttribute('aria-expanded', open ? 'true' : 'false');
            });
        });
    }

    function init3DCarousel() {
        var carousel = document.querySelector('.dev-carousel');
        if (!carousel) return;
        var ring = ['c', 'mr', 'fr', 'fl', 'ml'];
        var overrides = [['prev', 'ml'], ['next', 'mr'], ['prev-2', 'fl'], ['next-2', 'fr']];
        window.MS.carousel(carousel, {
            slide: '.dev-slide',
            dot: '.dev-dot',
            prev: '.dev-arrow-prev',
            next: '.dev-arrow-next',
            interval: 3500,
            onChange: function (i, slides, dots) {
                slides.forEach(function (slide, k) {
                    var pos = ring[(k - i + slides.length) % slides.length] || 'fr';
                    overrides.forEach(function (o) { if (slide.classList.contains(o[0])) pos = o[1]; });
                    slide.setAttribute('data-pos', k === i ? 'c' : pos);
                });
                dots.forEach(function (d, k) { d.setAttribute('data-state', k === i ? 'on' : 'off'); });
            }
        });
    }

    function initTrainers() {
        var trainers = document.querySelectorAll('.dev-trainer');
        if (!trainers.length) return;

        function toggle(card) {
            var open = card.getAttribute('data-exp') !== '1';
            trainers.forEach(function (other) {
                other.setAttribute('data-exp', '0');
                other.setAttribute('aria-expanded', 'false');
            });
            card.setAttribute('data-exp', open ? '1' : '0');
            card.setAttribute('aria-expanded', open ? 'true' : 'false');
        }

        trainers.forEach(function (card) {
            card.setAttribute('data-exp', '0');
            card.setAttribute('aria-expanded', 'false');
            card.addEventListener('click', function () {
                if (window.innerWidth <= 1024) toggle(card);
            });
            window.MS.pressable(card, function () { toggle(card); }, true);
        });
    }

    function initDevelopmentCalendar() {
        var calEl = document.querySelector('.dev-cal');
        if (!calEl) return;
        if (calEl.closest('.dev-inscriere[data-empty="1"]')) return;
        var sessionsPayload = { locations: [], sessions: {} };

        var dataScript = document.getElementById('dev-sessions-data');
        if (dataScript) {
            try {
                var parsed = JSON.parse(dataScript.textContent || '{}');
                if (parsed && parsed.locations && parsed.sessions) {
                    sessionsPayload = parsed;
                }
            } catch (err) {
                console.warn('Could not parse dev sessions data.', err);
            }
        }

        var locations = sessionsPayload.locations || Object.keys(sessionsPayload.sessions || {});

        var activeCity = locations[0] || '';
        var now = new Date();
        var selectedDay = null;

        function firstMonthKey(city) {
            var first = null;
            ((sessionsPayload.sessions || {})[city] || []).forEach(function (s) {
                var key = s.year * 12 + s.month;
                if (first === null || key < first) first = key;
            });
            var today = now.getFullYear() * 12 + now.getMonth();
            return first === null || first < today ? today : first;
        }
        var startKey = firstMonthKey(activeCity);
        var currentYear = Math.floor(startKey / 12);
        var currentMonth = startKey % 12;
        var pendingTime = null;

        try {
            var msParams = new URLSearchParams(window.location.search);
            var wantCity = msParams.get('ms_city');
            var wantDate = msParams.get('ms_date');
            var wantTime = msParams.get('ms_time');

            if (wantCity && wantDate && /^\d{4}-\d{2}-\d{2}$/.test(wantDate)) {
                var dParts = wantDate.split('-');
                var wantY = parseInt(dParts[0], 10);
                var wantM = parseInt(dParts[1], 10) - 1;
                var wantD = parseInt(dParts[2], 10);

                var pool = (sessionsPayload.sessions && sessionsPayload.sessions[wantCity]) || [];
                var hit = pool.some(function (sess) {
                    return sess.year === wantY && sess.month === wantM && sess.days && sess.days.indexOf(wantD) !== -1;
                });

                if (hit) {
                    activeCity = wantCity;
                    currentYear = wantY;
                    currentMonth = wantM;
                    selectedDay = wantD;
                    pendingTime = wantTime;
                }
            }
        } catch (err) {
        }

        var monthNames = [
            'January', 'February', 'March', 'April', 'May', 'June',
            'July', 'August', 'September', 'October', 'November', 'December'
        ];

        var monthShortNames = ['Ian', 'Feb', 'Mar', 'Apr', 'Mai', 'Iun', 'Iul', 'Aug', 'Sep', 'Oct', 'Noi', 'Dec'];
        var monthNamesRo = ['ianuarie', 'februarie', 'martie', 'aprilie', 'mai', 'iunie', 'iulie', 'august', 'septembrie', 'octombrie', 'noiembrie', 'decembrie'];

        var citiesWrap = calEl.querySelector('.dev-cal-cities');
        var monthLabel = calEl.querySelector('.dev-cal-month-label');
        var daysGrid = calEl.querySelector('.dev-cal-days-grid');
        var eventBars = calEl.querySelector('.dev-cal-event-bars');
        var eventTpl = calEl.querySelector('.dev-cal-event-tpl');
        var prevMonthBtn = calEl.querySelector('.dev-cal-prev-btn');
        var nextMonthBtn = calEl.querySelector('.dev-cal-next-btn');
        var formDateDisplay = document.querySelector('.dev-in-date-display');

        function renderLocations() {
            if (!citiesWrap) return;
            citiesWrap.innerHTML = '';

            locations.forEach(function (city) {
                var btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'dev-city-btn';
                btn.setAttribute('data-city', city);
                btn.setAttribute('data-state', city === activeCity ? 'on' : 'off');
                btn.textContent = city;

                btn.addEventListener('click', function () {
                    activeCity = city;
                    selectedDay = null;
                    var key = firstMonthKey(city);
                    currentYear = Math.floor(key / 12);
                    currentMonth = key % 12;

                    window.MS.clearDate(formDateDisplay);

                    updateLocationPills();
                    renderGrid();
                });

                citiesWrap.appendChild(btn);
            });
        }

        function updateLocationPills() {
            if (!citiesWrap) return;
            var btns = citiesWrap.querySelectorAll('.dev-city-btn');
            btns.forEach(function (btn) {
                var c = btn.getAttribute('data-city');
                var isActive = (c === activeCity);
                btn.setAttribute('data-state', isActive ? 'on' : 'off');
                if (isActive && typeof btn.scrollIntoView === 'function') {
                    try {
                        btn.scrollIntoView({ behavior: 'smooth', inline: 'nearest', block: 'nearest' });
                    } catch (e) { }
                }
            });
        }

        function getSessionsForActiveCityAndMonth() {
            var citySessions = (sessionsPayload.sessions && sessionsPayload.sessions[activeCity]) || [];
            return citySessions.filter(function (s) {
                return s.year === currentYear && s.month === currentMonth;
            });
        }

        function formatSessionDateRange(s) {
            var firstDay = s.days[0];
            var lastDay = s.days[s.days.length - 1];
            var dayPart = (s.days.length === 1) ? String(firstDay) : (firstDay + '–' + lastDay);
            var mName = monthShortNames[s.month] || '';
            return dayPart + ' ' + mName + ' ' + s.year;
        }

        function atFirstMonth() {
            return currentYear * 12 + currentMonth <= now.getFullYear() * 12 + now.getMonth();
        }

        function renderGrid() {
            if (monthLabel) {
                monthLabel.textContent = monthNames[currentMonth] + ' ' + currentYear;
            }
            if (prevMonthBtn) prevMonthBtn.disabled = atFirstMonth();

            if (!daysGrid) return;
            daysGrid.innerHTML = '';

            var firstDayDate = new Date(currentYear, currentMonth, 1);
            var startOffset = (firstDayDate.getDay() + 6) % 7;
            var daysInMonth = new Date(currentYear, currentMonth + 1, 0).getDate();
            var totalCells = Math.ceil((startOffset + daysInMonth) / 7) * 7;

            var activeSessions = getSessionsForActiveCityAndMonth();

            var selectedRunDays = {};
            if (selectedDay !== null) {
                var selectedDayMatches = activeSessions.filter(function (s) {
                    return s.days && s.days.indexOf(selectedDay) !== -1;
                });
                if (selectedDayMatches.length) {
                    selectedDayMatches[0].days.forEach(function (d) { selectedRunDays[d] = true; });
                }
            }

            for (var i = 0; i < totalCells; i++) {
                var dayNum = i - startOffset + 1;
                var matches = [];
                if (dayNum >= 1 && dayNum <= daysInMonth) {
                    activeSessions.forEach(function (s) {
                        if (s.days && s.days.indexOf(dayNum) !== -1) {
                            matches.push(s);
                        }
                    });
                }
                var cell = document.createElement(matches.length ? 'button' : 'div');
                cell.setAttribute('data-day', '');

                if (dayNum < 1 || dayNum > daysInMonth) {
                    cell.setAttribute('data-mark', 'off');
                    cell.setAttribute('data-edge', 'n');
                    cell.textContent = '';
                } else {
                    cell.textContent = String(dayNum);

                    if (matches.length) {
                        var session = matches[0];
                        var posInSession = session.days.indexOf(dayNum);
                        var edge = 'm';

                        if (session.days.length === 1) {
                            edge = 's';
                        } else if (posInSession === 0) {
                            edge = 'l';
                        } else if (posInSession === session.days.length - 1) {
                            edge = 'r';
                        }

                        var isSelected = !!selectedRunDays[dayNum];
                        cell.type = 'button';
                        cell.setAttribute('data-mark', isSelected ? 'sel' : 'on');
                        cell.setAttribute('data-edge', edge);
                        cell.setAttribute('data-num', String(dayNum));
                        cell.setAttribute('aria-pressed', isSelected ? 'true' : 'false');
                        cell.setAttribute('aria-label', dayNum + ' ' + monthNamesRo[currentMonth] + ' ' + currentYear + ', sesiune disponibila');
                    } else {
                        cell.setAttribute('data-mark', 'off');
                        cell.setAttribute('data-edge', 'n');
                    }
                }

                daysGrid.appendChild(cell);
            }

            renderEventBars(activeSessions);
        }

        function renderEventBars(activeSessions) {
            if (!eventBars || !eventTpl) return;

            eventBars.innerHTML = '';

            var daySessions = (selectedDay === null) ? [] : activeSessions.filter(function (s) {
                return s.days && s.days.indexOf(selectedDay) !== -1;
            });

            if (!daySessions.length) {
                eventBars.style.display = 'none';
                return;
            }

            eventBars.style.display = 'flex';

            daySessions.forEach(function (sess) {
                var node = eventTpl.content.firstElementChild.cloneNode(true);
                var time = sess.time || '9:00 - 17:00';
                var timeEl = node.querySelector('.dev-cal-event-time');
                var titleEl = node.querySelector('.dev-cal-event-title');
                var btn = node.querySelector('.dev-cal-signup-btn');

                node.setAttribute('data-time', time);
                if (timeEl) timeEl.textContent = time;
                if (titleEl && sess.title) titleEl.textContent = sess.title;

                if (btn && sess.full) {
                    btn.disabled = true;
                    btn.textContent = 'Complet';
                } else if (btn) {
                    btn.addEventListener('click', function () {
                        applySessionToForm(sess);
                    });
                }

                if (pendingTime && pendingTime === time) {
                    applySessionToForm(sess, true);
                    pendingTime = null;
                }

                eventBars.appendChild(node);
            });
        }

        if (daysGrid) {
            daysGrid.addEventListener('click', function (e) {
                var cell = e.target.closest('button[data-num]');
                if (!cell) return;
                selectedDay = parseInt(cell.getAttribute('data-num'), 10);
                pendingTime = null;
                window.MS.clearDate(formDateDisplay);
                renderGrid();
                var again = daysGrid.querySelector('button[data-num="' + selectedDay + '"]');
                if (again) again.focus();
            });
        }

        function applySessionToForm(sess, skipScroll) {
            var formattedDate = formatSessionDateRange(sess);
            var formattedTime = sess.time || '9:00 - 17:00';

            var iso = sess.year + '-' + String(sess.month + 1).padStart(2, '0') + '-' + String(sess.days[0]).padStart(2, '0');
            if (formDateDisplay) {
                formDateDisplay.textContent = formattedDate + ', ' + formattedTime;
                formDateDisplay.setAttribute('data-selected-iso', iso);
                formDateDisplay.setAttribute('data-selected-city', activeCity);
                formDateDisplay.setAttribute('data-selected-date', formattedDate);
                formDateDisplay.setAttribute('data-selected-time', formattedTime);
                formDateDisplay.classList.remove('error');
            }

            document.dispatchEvent(new CustomEvent('dev:session-selected', {
                detail: {
                    iso: iso,
                    city: activeCity,
                    time: formattedTime,
                    auto: !!skipScroll
                }
            }));

            if (skipScroll) return;

            var formSection = document.getElementById('dev-inscriere-form') || document.getElementById('dev-inscriere');
            if (formSection) {
                formSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }

        if (prevMonthBtn) {
            prevMonthBtn.addEventListener('click', function () {
                if (atFirstMonth()) return;
                currentMonth--;
                if (currentMonth < 0) {
                    currentMonth = 11;
                    currentYear--;
                }
                selectedDay = null;
                renderGrid();
            });
        }

        if (nextMonthBtn) {
            nextMonthBtn.addEventListener('click', function () {
                currentMonth++;
                if (currentMonth > 11) {
                    currentMonth = 0;
                    currentYear++;
                }
                selectedDay = null;
                renderGrid();
            });
        }

        calEl.msLoad = function (payload) {
            sessionsPayload = payload;
            locations = payload.locations;
            activeCity = locations[0] || '';
            var first = firstMonthKey(activeCity);
            currentYear = Math.floor(first / 12);
            currentMonth = first % 12;
            selectedDay = null;
            pendingTime = null;
            renderLocations();
            renderGrid();
        };

        renderLocations();
        renderGrid();
    }

    function initEnrollmentForm() {
        var form = document.querySelector('.dev-in-form');
        var successCard = document.querySelector('.dev-in-done');
        if (!form) return;

        var dateDisplay = form.querySelector('.dev-in-date-display');
        var textFields = ['#dev-in-name', '#dev-in-phone', '#dev-in-email', '#dev-in-city', '#dev-in-terms']
            .map(function (sel) { return form.querySelector(sel); })
            .filter(Boolean);

        document.addEventListener('dev:session-selected', function (e) {
            dateDisplay.setAttribute('data-selected-iso', e.detail.iso);
            dateDisplay.setAttribute('data-selected-city', e.detail.city);
        });

        var booking = window.MS.bookingForm(form, {
            action: 'dev_submit_enrollment',
            url: window.devAjax ? window.devAjax.url : '/wp-admin/admin-ajax.php',
            submit: form.querySelector('.dev-in-submit'),
            errorBox: form.querySelector('.irl-bk-error'),
            dateDisplay: dateDisplay,
            fields: function () { return textFields; },
            extra: function (data) {
                data.append('post_id', form.getAttribute('data-post-id') || 0);
                data.append('session_city', dateDisplay.getAttribute('data-selected-city') || '');
                data.append('date', dateDisplay.getAttribute('data-selected-date') || '');
            },
            onDone: function (res) {
                form.setAttribute('data-hidden', 'true');
                if (!successCard) return;
                successCard.querySelector('.date-pill').textContent = res.date || dateDisplay.getAttribute('data-selected-date') || '';
                successCard.querySelector('.time-pill').textContent = res.time || dateDisplay.getAttribute('data-selected-time') || '';
                successCard.setAttribute('data-visible', 'true');
                successCard.focus();
            }
        });

        var resetBtn = successCard && successCard.querySelector('.dev-in-reset-btn');
        if (resetBtn) {
            resetBtn.addEventListener('click', function () {
                booking.reset();
                successCard.setAttribute('data-visible', 'false');
                form.removeAttribute('data-hidden');
                var first = textFields[0];
                if (first) first.focus();
            });
        }
    }

    function initIrlBooking() {
        var section = document.querySelector('.irl-booking');
        if (!section) return;

        var form = section.querySelector('.irl-bk-form');
        if (!form) return;
        var listing = section.hasAttribute('data-listing');
        var done = section.querySelector('.dev-in-done');
        var submitBtn = form.querySelector('.irl-bk-submit');
        var errorBox = form.querySelector('.irl-bk-error');
        var dateDisplay = form.querySelector('.dev-in-date-display');
        var cards = section.querySelectorAll(listing ? '.irlpage-bk-mode' : '.irl-bk-card');
        var pills = done.querySelector('.dev-in-done-pills');
        var mobile = window.matchMedia('(max-width: 1024px)');
        var dateInput = form.querySelector('[name="date"]');
        var now = new Date();
        var localToday = now.getFullYear() + '-' + String(now.getMonth() + 1).padStart(2, '0') + '-' + String(now.getDate()).padStart(2, '0');
        if (dateInput && localToday > (dateInput.getAttribute('min') || '')) dateInput.setAttribute('min', localToday);

        var panel = section.querySelector('.irl-bk-panel');
        var boxes = section.querySelectorAll('.irlpage-bk-box');
        var gameSelect = form.querySelector('[name="game"]');
        var games = {};
        if (listing) {
            try {
                JSON.parse(document.getElementById('irlpage-booking-data').textContent).forEach(function (g) { games[g.id] = g; });
            } catch (err) { }
        }

        function mode() { return section.getAttribute('data-mode'); }

        function homeStep(m) { return listing ? (m === 'public' ? 'games' : 'intro') : 'cards'; }

        function activeFields(all) {
            return Array.prototype.filter.call(form.querySelectorAll('[name]'), function (el) {
                if (el.name === 'website') return false;
                var scope = el.closest('[data-only]');
                return all || !scope || scope.getAttribute('data-only') === mode();
            });
        }

        var booking = window.MS.bookingForm(form, {
            action: 'irl_submit_booking',
            url: (window.irlAjax || {}).url,
            submit: submitBtn,
            errorBox: errorBox,
            dateDisplay: dateDisplay,
            needsDate: function () { return mode() === 'public'; },
            fields: activeFields,
            extra: function (data) {
                data.append('post_id', gameSelect && mode() === 'private' ? gameSelect.value : section.getAttribute('data-post-id'));
                data.append('mode', mode());
                if (mode() === 'public') data.append('city', dateDisplay.getAttribute('data-selected-city') || '');
            },
            onDone: function (res) {
                pills.hidden = mode() === 'private';
                done.querySelector('.date-pill').textContent = res.date || '';
                var timePill = done.querySelector('.time-pill');
                timePill.textContent = res.time || '';
                timePill.hidden = !res.time;
                showDone(true);
                done.focus();
            }
        });
        var checkValidity = booking.check;

        function setState(newMode, step) {
            section.setAttribute('data-mode', newMode);
            section.setAttribute('data-step', step);
            cards.forEach(function (card) {
                card.setAttribute('aria-pressed', card.getAttribute('data-mode') === newMode ? 'true' : 'false');
            });
            var target = section;
            boxes.forEach(function (box) {
                var on = box.getAttribute('data-mode') === newMode;
                box.setAttribute('data-active', on ? 'true' : 'false');
                box.querySelector('.irlpage-bk-home').inert = !on;
                if (on) {
                    box.querySelector('.irlpage-bk-slot').appendChild(panel);
                    target = box;
                }
            });
            booking.hideError();
            checkValidity();
            if (mobile.matches) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        function showDone(isDone) {
            form.setAttribute('data-hidden', isDone ? 'true' : 'false');
            done.setAttribute('data-visible', isDone ? 'true' : 'false');
        }

        function clearDate() { window.MS.clearDate(dateDisplay); }

        function resetForm() {
            booking.reset();
            showDone(false);
        }

        function resetIfDone() {
            if (done.getAttribute('data-visible') === 'true') resetForm();
        }

        function switchMode(m) {
            if (listing && m === mode()) return;
            resetIfDone();
            setState(m, listing ? homeStep(m) : (m === 'public' ? 'cal' : 'form'));
        }

        cards.forEach(function (card) {
            card.addEventListener('click', function () { switchMode(card.getAttribute('data-mode')); });
        });

        section.querySelector('.irl-bk-back').addEventListener('click', function () {
            var step = section.getAttribute('data-step');
            resetIfDone();
            setState(mode(), (step === 'form' && mode() === 'public') ? 'cal' : homeStep(mode()));
        });

        document.addEventListener('dev:session-selected', function (e) {
            dateDisplay.setAttribute('data-selected-iso', e.detail.iso);
            dateDisplay.setAttribute('data-selected-city', e.detail.city);
            if (!e.detail.auto) setState('public', 'form');
        });

        done.querySelector('.dev-in-reset-btn').addEventListener('click', function () {
            resetForm();
            setState(mode(), mode() === 'public' ? 'cal' : 'form');
        });

        if (listing) initIrlListingBooking(section, games, gameSelect, resetIfDone, clearDate, switchMode, setState, checkValidity);

        checkValidity();
    }

    function initIrlListingBooking(section, games, gameSelect, resetIfDone, clearDate, switchMode, setState, checkValidity) {
        var calWrap = section.querySelector('.irl-bk-cal-wrap');
        var cal = section.querySelector('.dev-cal');

        function loadGame(id) {
            var g = games[id];
            if (!g) return;
            var count = g.sessions.locations.length;
            section.setAttribute('data-post-id', id);
            section.classList.toggle('irl-bk-multi-loc', count > 1);
            calWrap.setAttribute('data-empty', count ? '0' : '1');
            cal.inert = !count;
            cal.setAttribute('aria-hidden', count ? 'false' : 'true');
            if (cal.msLoad) cal.msLoad(g.sessions);
            resetIfDone();
            clearDate();
            setState('public', 'cal');
        }

        section.querySelectorAll('.irlpage-bk-box').forEach(function (box) {
            box.addEventListener('click', function () {
                if (box.getAttribute('data-active') !== 'true') switchMode(box.getAttribute('data-mode'));
            });
        });

        section.querySelector('.irlpage-bk-start').addEventListener('click', function () {
            setState('private', 'form');
        });

        gameSelect.addEventListener('change', function () {
            var g = games[gameSelect.value];
            [['location_type', 'location_types'], ['objective', 'objectives']].forEach(function (pair) {
                var sel = gameSelect.form.querySelector('[name="' + pair[0] + '"]');
                if (!g || !sel) return;
                var keep = sel.value;
                sel.length = 1;
                g[pair[1]].forEach(function (opt) { sel.add(new Option(opt, opt)); });
                sel.value = g[pair[1]].indexOf(keep) !== -1 ? keep : '';
            });
            checkValidity();
        });

        document.querySelectorAll('a[href="#irlpage-booking"]').forEach(function (a) {
            a.addEventListener('click', function (e) {
                e.preventDefault();
                switchMode(a.classList.contains('devpage-book-btn') ? 'private' : 'public');
                section.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        });

        section.querySelectorAll('.irlpage-bk-box[data-active="false"] .irlpage-bk-home').forEach(function (home) { home.inert = true; });

        initIrlGamesCarousel(section, loadGame);
    }

    function initIrlGamesCarousel(section, onPick) {
        var track = section.querySelector('.irlpage-bk-track');
        var items = Array.prototype.slice.call(track.querySelectorAll('.irlpage-bk-game'));
        var dots = section.querySelectorAll('.irlpage-bk-dot');
        var prev = section.querySelector('.irlpage-bk-arrow[data-dir="-1"]');
        var next = section.querySelector('.irlpage-bk-arrow[data-dir="1"]');
        var current = 0;
        var lockUntil = 0;
        var ticking = false;

        function offset(i) {
            return items[i].parentNode.getBoundingClientRect().left - track.getBoundingClientRect().left + track.scrollLeft;
        }

        function setCurrent(i, scroll) {
            current = Math.max(0, Math.min(items.length - 1, i));
            items.forEach(function (b, k) { b.classList.toggle('is-current', k === current); });
            dots.forEach(function (d, k) { d.setAttribute('aria-current', k === current ? 'true' : 'false'); });
            if (prev) prev.disabled = current === 0;
            if (next) next.disabled = current === items.length - 1;
            if (scroll) {
                lockUntil = Date.now() + 600;
                track.scrollTo({ left: offset(current) - offset(0), behavior: 'smooth' });
            }
        }

        items.forEach(function (btn, i) {
            btn.addEventListener('click', function () {
                setCurrent(i, true);
                onPick(btn.getAttribute('data-game-id'));
            });
        });
        dots.forEach(function (dot, i) {
            dot.addEventListener('click', function () { setCurrent(i, true); });
        });
        if (prev) prev.addEventListener('click', function () { setCurrent(current - 1, true); });
        if (next) next.addEventListener('click', function () { setCurrent(current + 1, true); });

        new MutationObserver(function () {
            if (section.getAttribute('data-step') !== 'games') return;
            lockUntil = Date.now() + 100;
            track.scrollLeft = offset(current) - offset(0);
        }).observe(section, { attributes: true, attributeFilter: ['data-step'] });

        track.addEventListener('scroll', function () {
            if (ticking || Date.now() < lockUntil) return;
            ticking = true;
            requestAnimationFrame(function () {
                ticking = false;
                var base = offset(0);
                var best = 0;
                items.forEach(function (_, k) {
                    if (Math.abs(offset(k) - base - track.scrollLeft) < Math.abs(offset(best) - base - track.scrollLeft)) best = k;
                });
                if (track.scrollLeft + track.clientWidth >= track.scrollWidth - 2) {
                    var left = offset(current) - base;
                    var visible = left >= track.scrollLeft - 1 && left + items[current].offsetWidth <= track.scrollLeft + track.clientWidth + 1;
                    best = visible ? current : items.length - 1;
                }
                if (best !== current) setCurrent(best, false);
            });
        }, { passive: true });
    }
})();
