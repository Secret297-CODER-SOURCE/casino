/**
 * T1 Carousel
 * Works with dynamic block output
 */

(function () {
    "use strict";

    function initCarousel(carousel) {
        const track = carousel.querySelector(".like-carousel__track");
        if (!track) return;

        const slides = Array.from(track.children);
        if (slides.length < 2) return;

        let current = 0;
        const delay = 5000;
        let timer = null;

        /* ---------- arrows ---------- */

        const prev = document.createElement("button");
        prev.className = "like-carousel__arrow like-carousel__arrow--prev";
        prev.innerHTML = "‹";

        const next = document.createElement("button");
        next.className = "like-carousel__arrow like-carousel__arrow--next";
        next.innerHTML = "›";

        carousel.appendChild(prev);
        carousel.appendChild(next);

        prev.addEventListener("click", () => {
            goTo(current - 1);
            stop();
        });

        next.addEventListener("click", () => {
            goTo(current + 1);
            stop();
        });

        /* ---------- dots ---------- */

        const dotsWrap = document.createElement("div");
        dotsWrap.className = "like-carousel__dots";

        const dots = slides.map((_, i) => {
            const dot = document.createElement("button");
            dot.className = "like-carousel__dot";
            dot.setAttribute( "aria-label",'Go to slide ' + (i + 1) );

            dot.addEventListener("click", () => {
                goTo(i);
                stop();
            });

            dotsWrap.appendChild(dot);
            return dot;
        });

        carousel.after(dotsWrap);

        /* ---------- move ---------- */

        function goTo(index) {
            current = (index + slides.length) % slides.length;

            track.style.transform = `translateX(-${current * 100}%)`;

            dots.forEach((dot, i) => {
                dot.removeAttribute( "aria-current" );
                if (i === current) { dot.setAttribute( "aria-current", "true" ); }
                dot.classList.toggle("is-active", i === current);
            });
        }

        /* ---------- autoplay ---------- */

        function start() {
            stop();
            timer = setInterval(() => goTo(current + 1), delay);
        }

        function stop() {
            clearInterval(timer);
        }

        carousel.addEventListener("mouseenter", stop);
        carousel.addEventListener("mouseleave", start);

        document.addEventListener("visibilitychange", () => {
            document.hidden ? stop() : start();
        });

        /* ---------- swipe ---------- */

        let startX = 0;
        let delta = 0;

        carousel.addEventListener("touchstart", (e) => {
            startX = e.changedTouches[0].clientX;
        }, { passive: true });

        carousel.addEventListener("touchmove", (e) => {
            delta = e.changedTouches[0].clientX - startX;
        }, { passive: true });

        carousel.addEventListener("touchend", () => {
            if (Math.abs(delta) > 50) {
                goTo(delta < 0 ? current + 1 : current - 1);
            }
        });

        goTo(0);
        start();
    }

    function init() {
        document.querySelectorAll(".like-carousel").forEach(initCarousel);
    }

    /* ---------- init ---------- */

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", init);
    } else {
        init();
    }

})();