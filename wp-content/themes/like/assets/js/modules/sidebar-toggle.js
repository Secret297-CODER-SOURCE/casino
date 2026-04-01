/**
 * Sidebar + Submenu Toggle
 * Unified auto-init module
 */

(function () {
    "use strict";

    const CLS_CLOSED = "t1-sidebar-closed"; // desktop
    const CLS_OPEN = "t1-sidebar-open";     // mobile
    const BREAKPOINT = 960;

    const isMobile = () =>
        window.matchMedia(`(max-width:${BREAKPOINT}px)`).matches;

    const closeMobile = () =>
        document.body.classList.remove(CLS_OPEN);

    /* ---------- SIDEBAR ---------- */

    function toggleSidebar() {
        if (isMobile()) {
            document.body.classList.toggle(CLS_OPEN);
        } else {
            document.body.classList.toggle(CLS_CLOSED);
        }
        syncAria();
    }

    function syncAria() {
        const expanded = isMobile()
            ? document.body.classList.contains(CLS_OPEN)
            : !document.body.classList.contains(CLS_CLOSED);

        document.querySelectorAll(".t1-sidebar-toggle").forEach((wrapper) => {
            const link = wrapper.querySelector(".wp-block-button__link");
            if (link) {
                link.setAttribute("aria-expanded", expanded ? "true" : "false");
            }
        });
    }

    /* ---------- SUBMENU ---------- */

    function initSubmenus() {
        document.querySelectorAll(".t1-submenu-toggle").forEach((button) => {

            button.addEventListener("click", function (e) {
                e.preventDefault();

                const li = button.closest(".menu-item");
                if (!li) return;

                const submenu = li.querySelector(".sub-menu");
                if (!submenu) return;

                const isOpen = submenu.classList.contains("is-open");

                // close all
                li.parentElement.querySelectorAll(".sub-menu").forEach(el => {
                    el.classList.remove("is-open");
                });

                document.querySelectorAll(".t1-submenu-toggle").forEach(btn => {
                    btn.classList.remove("is-open");
                    btn.setAttribute("aria-expanded", "false");
                });

                // open current
                if (!isOpen) {
                    submenu.classList.add("is-open");
                    button.classList.add("is-open");
                    button.setAttribute("aria-expanded", "true");
                }
            });

        });
    }

    /* ---------- EVENTS ---------- */

    function bindEvents() {
        document.addEventListener("click", (e) => {
            const btn = e.target.closest(".t1-sidebar-toggle");

            if (btn) {
                e.preventDefault();
                toggleSidebar();
                return;
            }

            // outside click (mobile)
            if (!isMobile()) return;
            if (!document.body.classList.contains(CLS_OPEN)) return;

            const sidebar = document.querySelector(".t1-sidebar");
            if (sidebar && !sidebar.contains(e.target)) {
                closeMobile();
                syncAria();
            }
        });

        document.addEventListener("keydown", (e) => {
            if (e.key !== "Escape") return;

            if (isMobile()) {
                closeMobile();
            } else {
                document.body.classList.add(CLS_CLOSED);
            }
            syncAria();
        });

        window.addEventListener("resize", () => {
            if (!isMobile()) {
                closeMobile();
            }
            syncAria();
        });
    }

    /* ---------- INIT ---------- */

    function init() {
        bindEvents();
        initSubmenus();
        syncAria();
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", init);
    } else {
        init();
    }

})();