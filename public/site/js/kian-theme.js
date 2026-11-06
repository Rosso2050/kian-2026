/**
 * KIAN Modern E-Commerce UI Controller
 * Light / Dark Theme, Product Gallery, Filters & Interactivity
 */

(function () {
    'use strict';

    // 1. Theme Management
    function initTheme() {
        var stored = localStorage.getItem('kian_theme');
        var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
        var theme = stored ? stored : (prefersDark ? 'dark' : 'light');
        setTheme(theme);

        // Bind all theme toggles
        document.querySelectorAll('.kian-theme-toggle').forEach(function (btn) {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                var current = document.documentElement.getAttribute('data-theme') || 'light';
                var next = current === 'dark' ? 'light' : 'dark';
                setTheme(next);
            });
        });
    }

    function setTheme(theme) {
        document.documentElement.setAttribute('data-theme', theme);
        localStorage.setItem('kian_theme', theme);
        if (theme === 'dark') {
            document.body.classList.add('dark-mode');
        } else {
            document.body.classList.remove('dark-mode');
        }
    }

    // 2. Product Details Gallery Switcher
    function initGallery() {
        var mainImg = document.getElementById('kian-main-image');
        var thumbs = document.querySelectorAll('.kian-thumb-item');

        thumbs.forEach(function (thumb) {
            thumb.addEventListener('click', function () {
                var newSrc = this.getAttribute('data-full-img');
                if (mainImg && newSrc) {
                    mainImg.style.opacity = '0.3';
                    mainImg.src = newSrc;
                    setTimeout(function () {
                        mainImg.style.opacity = '1';
                    }, 120);
                }
                thumbs.forEach(function (t) { t.classList.remove('active'); });
                this.classList.add('active');
            });
        });
    }

    // 3. Product Quantity Selector
    function initQuantity() {
        document.querySelectorAll('.kian-qty-control').forEach(function (ctrl) {
            var input = ctrl.querySelector('.kian-qty-input');
            var btnMinus = ctrl.querySelector('.kian-qty-minus');
            var btnPlus = ctrl.querySelector('.kian-qty-plus');

            if (!input) return;

            if (btnMinus) {
                btnMinus.addEventListener('click', function () {
                    var val = parseInt(input.value) || 1;
                    if (val > 1) {
                        input.value = val - 1;
                        triggerChange(input);
                    }
                });
            }

            if (btnPlus) {
                btnPlus.addEventListener('click', function () {
                    var val = parseInt(input.value) || 1;
                    var max = parseInt(input.getAttribute('max')) || 999;
                    if (val < max) {
                        input.value = val + 1;
                        triggerChange(input);
                    }
                });
            }
        });
    }

    function triggerChange(el) {
        var event = new Event('change', { bubbles: true });
        el.dispatchEvent(event);
    }

    // 4. Product Details Tabs
    function initTabs() {
        document.querySelectorAll('.kian-tab-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var targetId = this.getAttribute('data-tab-target');
                if (!targetId) return;

                document.querySelectorAll('.kian-tab-btn').forEach(function (b) { b.classList.remove('active'); });
                document.querySelectorAll('.kian-tab-pane').forEach(function (p) { p.classList.remove('active'); });

                this.classList.add('active');
                var pane = document.getElementById(targetId);
                if (pane) pane.classList.add('active');
            });
        });
    }

    // 5. Store Catalog Live Client-Side Filtering
    function initCatalogFilters() {
        var searchInput = document.getElementById('kian-catalog-search');
        var sortSelect = document.getElementById('kian-catalog-sort');
        var inStockCheck = document.getElementById('kian-filter-instock');
        var cards = document.querySelectorAll('.kian-product-card-wrap');
        var countEl = document.getElementById('kian-filtered-count');

        if (!cards.length) return;

        function applyFilters() {
            var query = searchInput ? searchInput.value.toLowerCase().trim() : '';
            var inStockOnly = inStockCheck ? inStockCheck.checked : false;
            var visibleCount = 0;

            cards.forEach(function (card) {
                var title = (card.getAttribute('data-title') || '').toLowerCase();
                var code = (card.getAttribute('data-code') || '').toLowerCase();
                var inStock = card.getAttribute('data-instock') === '1';

                var matchQuery = !query || title.indexOf(query) !== -1 || code.indexOf(query) !== -1;
                var matchStock = !inStockOnly || inStock;

                if (matchQuery && matchStock) {
                    card.style.display = '';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            if (countEl) {
                countEl.textContent = visibleCount;
            }

            var emptyMsg = document.getElementById('kian-catalog-empty');
            if (emptyMsg) {
                emptyMsg.style.display = visibleCount === 0 ? 'block' : 'none';
            }
        }

        if (searchInput) {
            searchInput.addEventListener('input', applyFilters);
        }
        if (inStockCheck) {
            inStockCheck.addEventListener('change', applyFilters);
        }

        // Sorting
        if (sortSelect) {
            sortSelect.addEventListener('change', function () {
                var grid = document.querySelector('.kian-products-grid');
                if (!grid) return;

                var cardArr = Array.prototype.slice.call(cards);
                var val = this.value;

                cardArr.sort(function (a, b) {
                    var priceA = parseFloat(a.getAttribute('data-price')) || 0;
                    var priceB = parseFloat(b.getAttribute('data-price')) || 0;
                    var idA = parseInt(a.getAttribute('data-id')) || 0;
                    var idB = parseInt(b.getAttribute('data-id')) || 0;

                    if (val === 'price_asc') return priceA - priceB;
                    if (val === 'price_desc') return priceB - priceA;
                    return idB - idA; // default newest
                });

                cardArr.forEach(function (c) {
                    grid.appendChild(c);
                });
            });
        }
    }

    // 6. Mobile Drawer Toggler & Submenu Accordion
    function initMobileMenu() {
        var togglers = document.querySelectorAll('.mobile-menu-toggler');
        var overlay = document.querySelector('.mobile-menu-overlay');
        var closeBtn = document.querySelector('.mobile-menu-close');

        togglers.forEach(function (btn) {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                document.body.classList.toggle('mmenu-active');
            });
        });

        if (overlay) {
            overlay.addEventListener('click', function (e) {
                e.preventDefault();
                document.body.classList.remove('mmenu-active');
            });
        }

        if (closeBtn) {
            closeBtn.addEventListener('click', function (e) {
                e.preventDefault();
                document.body.classList.remove('mmenu-active');
            });
        }

        // Handle Escape key to close mobile menu
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && document.body.classList.contains('mmenu-active')) {
                document.body.classList.remove('mmenu-active');
            }
        });

        // Mobile menu category submenu toggle
        document.querySelectorAll('.mobile-menu li > a').forEach(function (link) {
            var sub = link.nextElementSibling;
            if (sub && (sub.tagName === 'UL' || sub.classList.contains('sub-menu'))) {
                link.addEventListener('click', function (e) {
                    if (link.getAttribute('href') === '#' || link.getAttribute('href') === '') {
                        e.preventDefault();
                        if (sub.style.display === 'block') {
                            sub.style.display = 'none';
                        } else {
                            sub.style.display = 'block';
                        }
                    }
                });
            }
        });
    }

    // Initialize on DOM ready
    document.addEventListener('DOMContentLoaded', function () {
        initTheme();
        initGallery();
        initQuantity();
        initTabs();
        initCatalogFilters();
        initMobileMenu();
    });

})();
