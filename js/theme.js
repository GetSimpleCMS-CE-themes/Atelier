/* =========================================================================
   Atelier - theme behaviour
   Colour mode, sticky header, drawer, filters, lightbox and reveal.
   No dependencies.
   ========================================================================= */
(function () {
    'use strict';

    var doc = document;
    var root = doc.documentElement;
    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* ------------------------------------------------------------ colour mode */
    var modeToggle = doc.querySelector('[data-mode-toggle]');

    function setMode(mode, persist) {
        root.setAttribute('data-mode', mode);
        if (persist) {
            try {
                localStorage.setItem('atelier-mode', mode);
            } catch (e) {}
        }
        if (modeToggle) {
            modeToggle.setAttribute('aria-pressed', mode === 'dark' ? 'true' : 'false');
            modeToggle.setAttribute('aria-label', mode === 'dark' ? 'Switch to light mode' : 'Switch to dark mode');
        }
    }

    if (modeToggle) {
        setMode(root.getAttribute('data-mode') === 'dark' ? 'dark' : 'light', false);
        modeToggle.addEventListener('click', function () {
            setMode(root.getAttribute('data-mode') === 'dark' ? 'light' : 'dark', true);
        });
    }

    /* --------------------------------------------------------------- header */
    var head = doc.querySelector('[data-head]');
    var toTop = doc.querySelector('[data-to-top]');
    var overlayHead = head && head.classList.contains('site-head--overlay');

    function onScroll() {
        var y = window.scrollY || window.pageYOffset;
        if (head) {
            head.classList.toggle('is-stuck', y > 24);
        }
        if (toTop) {
            toTop.classList.toggle('is-visible', y > 700);
        }
    }

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    if (toTop) {
        toTop.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });
        });
    }

    /* Overlay header becomes fixed when scrolled: keep the space it leaves. */
    if (overlayHead) {
        var headH = head.offsetHeight;
        root.style.setProperty('--head-h', headH + 'px');
    }

    /* --------------------------------------------------------------- drawer */
    var drawer = doc.querySelector('[data-drawer]');
    var openBtn = doc.querySelector('[data-drawer-open]');
    var closeBtn = drawer ? drawer.querySelector('[data-drawer-close]') : null;
    var lastFocus = null;

    function focusables(el) {
        return Array.prototype.slice.call(
            el.querySelectorAll('a[href], button:not([disabled]), input, select, textarea, [tabindex]:not([tabindex="-1"])')
        ).filter(function (item) {
            return item.offsetParent !== null;
        });
    }

    function openDrawer() {
        if (!drawer) return;
        lastFocus = doc.activeElement;
        drawer.hidden = false;
        requestAnimationFrame(function () {
            drawer.classList.add('is-open');
        });
        doc.body.classList.add('drawer-open');
        if (openBtn) openBtn.setAttribute('aria-expanded', 'true');
        if (closeBtn) closeBtn.focus();
    }

    function closeDrawer() {
        if (!drawer || drawer.hidden) return;
        drawer.classList.remove('is-open');
        doc.body.classList.remove('drawer-open');
        if (openBtn) openBtn.setAttribute('aria-expanded', 'false');
        window.setTimeout(function () {
            drawer.hidden = true;
            if (lastFocus && lastFocus.focus) lastFocus.focus();
        }, 260);
    }

    if (drawer && openBtn) {
        openBtn.addEventListener('click', openDrawer);
        if (closeBtn) closeBtn.addEventListener('click', closeDrawer);
        drawer.addEventListener('click', function (event) {
            if (event.target === drawer) closeDrawer();
        });
        doc.addEventListener('keydown', function (event) {
            if (drawer.hidden) return;
            if (event.key === 'Escape') {
                closeDrawer();
                return;
            }
            if (event.key === 'Tab') {
                var items = focusables(drawer);
                if (!items.length) return;
                var first = items[0];
                var last = items[items.length - 1];
                if (event.shiftKey && doc.activeElement === first) {
                    event.preventDefault();
                    last.focus();
                } else if (!event.shiftKey && doc.activeElement === last) {
                    event.preventDefault();
                    first.focus();
                }
            }
        });
    }

    /* Submenu toggles inside the drawer. */
    Array.prototype.forEach.call(doc.querySelectorAll('[data-drawer] .nav__sub-toggle'), function (button) {
        button.addEventListener('click', function () {
            var item = button.closest('.has-children');
            var sub = item ? item.querySelector('.nav__sub') : null;
            if (!sub) return;
            var open = sub.classList.toggle('is-open');
            button.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    });

    /* Close the drawer when a link inside is followed. */
    if (drawer) {
        Array.prototype.forEach.call(drawer.querySelectorAll('a[href]'), function (link) {
            link.addEventListener('click', function () {
                closeDrawer();
            });
        });
    }

    /* ---------------------------------------------------------------- filters */
    var filterBar = doc.querySelector('[data-filters]');
    var gallery = doc.querySelector('[data-gallery]');

    if (filterBar && gallery) {
        var tiles = Array.prototype.slice.call(gallery.querySelectorAll('.tile'));
        filterBar.addEventListener('click', function (event) {
            var button = event.target.closest('[data-filter]');
            if (!button) return;
            var value = button.getAttribute('data-filter');
            Array.prototype.forEach.call(filterBar.querySelectorAll('[data-filter]'), function (item) {
                var active = item === button;
                item.classList.toggle('is-active', active);
                item.setAttribute('aria-pressed', active ? 'true' : 'false');
            });
            tiles.forEach(function (tile) {
                var category = tile.getAttribute('data-category') || '';
                var show = value === '*' || value === '' || category === value;
                tile.hidden = !show;
                if (show) {
                    tile.classList.add('is-in');
                }
            });
        });
    }

    /* --------------------------------------------------------------- lightbox */
    var lb = doc.querySelector('[data-lightbox-box]');
    if (!lb && gallery) {
        lb = doc.createElement('div');
        lb.className = 'lightbox';
        lb.setAttribute('data-lightbox-box', '');
        lb.setAttribute('role', 'dialog');
        lb.setAttribute('aria-modal', 'true');
        lb.setAttribute('aria-label', 'Image viewer');
        lb.hidden = true;
        lb.innerHTML =
            '<button class="lightbox__close" type="button" aria-label="Close">' +
            '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg>' +
            '</button>' +
            '<button class="lightbox__nav lightbox__nav--prev" type="button" aria-label="Previous image">' +
            '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><path d="M15 5l-7 7 7 7"/></svg>' +
            '</button>' +
            '<img class="lightbox__img" alt="">' +
            '<p class="lightbox__cap"></p>' +
            '<button class="lightbox__nav lightbox__nav--next" type="button" aria-label="Next image">' +
            '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><path d="M9 5l7 7-7 7"/></svg>' +
            '</button>';
        doc.body.appendChild(lb);
    }

    if (lb) {
        var lbImg = lb.querySelector('.lightbox__img');
        var lbCap = lb.querySelector('.lightbox__cap');
        var triggers = Array.prototype.slice.call(doc.querySelectorAll('[data-lightbox]'));
        var current = -1;

        function show(index) {
            if (!triggers.length) return;
            current = (index + triggers.length) % triggers.length;
            var trigger = triggers[current];
            lbImg.src = trigger.getAttribute('data-lightbox');
            lbImg.alt = trigger.getAttribute('data-caption') || '';
            lbCap.textContent = trigger.getAttribute('data-caption') || '';
        }

        function openLightbox(index) {
            show(index);
            lb.hidden = false;
            doc.body.classList.add('drawer-open');
            lb.querySelector('.lightbox__close').focus();
        }

        function closeLightbox() {
            lb.hidden = true;
            doc.body.classList.remove('drawer-open');
            if (triggers[current]) triggers[current].focus();
        }

        triggers.forEach(function (trigger, index) {
            trigger.addEventListener('click', function () {
                openLightbox(index);
            });
        });

        lb.querySelector('.lightbox__close').addEventListener('click', closeLightbox);
        lb.querySelector('.lightbox__nav--prev').addEventListener('click', function () {
            show(current - 1);
        });
        lb.querySelector('.lightbox__nav--next').addEventListener('click', function () {
            show(current + 1);
        });
        lb.addEventListener('click', function (event) {
            if (event.target === lb) closeLightbox();
        });
        doc.addEventListener('keydown', function (event) {
            if (lb.hidden) return;
            if (event.key === 'Escape') closeLightbox();
            if (event.key === 'ArrowLeft') show(current - 1);
            if (event.key === 'ArrowRight') show(current + 1);
        });
    }

    /* ---------------------------------------------------------------- reveal */
    var revealItems = Array.prototype.slice.call(doc.querySelectorAll('[data-reveal]'));

    if (!reduceMotion && 'IntersectionObserver' in window && revealItems.length) {
        var observer = new IntersectionObserver(
            function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-in');
                        observer.unobserve(entry.target);
                    }
                });
            },
            { rootMargin: '0px 0px -8% 0px', threshold: 0.08 }
        );
        revealItems.forEach(function (item) {
            observer.observe(item);
        });
    } else {
        revealItems.forEach(function (item) {
            item.classList.add('is-in');
        });
    }
})();
