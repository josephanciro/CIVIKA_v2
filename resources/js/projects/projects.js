document.addEventListener("DOMContentLoaded", function () {
            // Page-specific behavior stays here; shared navigation lives in components/sidebar.js.
            const filterButtons = document.querySelectorAll(".project-filters button");
            const projectCards = Array.from(document.querySelectorAll(".project-card"));
            const progressBars = document.querySelectorAll(".progress");
            const reduceMotion = window.matchMedia(
                "(prefers-reduced-motion: reduce)"
            ).matches;

            let filterRun = 0;

            /* ANIMATED PROGRESS BARS */

            function animateProgressBars() {
                progressBars.forEach(function (bar, index) {
                    if (reduceMotion) {
                        bar.classList.add("animate-progress");
                        return;
                    }

                    window.setTimeout(function () {
                        bar.classList.add("animate-progress");
                    }, 350 + index * 100);
                });
            }

            animateProgressBars();

            /* PROJECT FILTER ANIMATIONS */

            function showCard(card) {
                card.classList.remove("filter-hidden", "filter-exit");
                card.classList.add("filter-enter");

                if (reduceMotion) {
                    card.classList.add("filter-visible");
                    return;
                }

                /* Force the browser to register the initial state. */
                void card.offsetWidth;

                requestAnimationFrame(function () {
                    card.classList.add("filter-visible");
                });
            }

            function hideCard(card, currentRun) {
                card.classList.remove("filter-enter", "filter-visible");

                if (reduceMotion) {
                    card.classList.add("filter-hidden");
                    card.classList.remove("filter-exit");
                    return;
                }

                card.classList.add("filter-exit");

                window.setTimeout(function () {
                    if (currentRun !== filterRun) return;

                    card.classList.add("filter-hidden");
                    card.classList.remove("filter-exit");
                }, 230);
            }

            filterButtons.forEach(function (button) {
                button.addEventListener("click", function () {
                    const selectedFilter = button.dataset.filter;
                    const currentRun = ++filterRun;

                    filterButtons.forEach(function (item) {
                        item.classList.remove("active");
                        item.setAttribute("aria-pressed", "false");
                    });

                    button.classList.add("active");
                    button.setAttribute("aria-pressed", "true");

                    projectCards.forEach(function (card) {
                        const matches =
                            selectedFilter === "all" ||
                            selectedFilter === card.dataset.status;

                        if (matches) {
                            if (card.classList.contains("filter-hidden")) {
                                showCard(card);
                            } else if (
                                card.classList.contains("filter-exit")
                            ) {
                                card.classList.remove("filter-exit");
                                showCard(card);
                            }
                        } else if (
                            !card.classList.contains("filter-hidden")
                        ) {
                            hideCard(card, currentRun);
                        }
                    });
                });
            });

            /* SCROLL REVEAL ANIMATIONS */

            if ("IntersectionObserver" in window && !reduceMotion) {
                const revealTargets = document.querySelectorAll(
                    ".project-details, .project-description"
                );

                revealTargets.forEach(function (element) {
                    element.classList.add("reveal-on-scroll");
                });

                const revealObserver = new IntersectionObserver(
                    function (entries, observer) {
                        entries.forEach(function (entry) {
                            if (entry.isIntersecting) {
                                entry.target.classList.add("revealed");
                                observer.unobserve(entry.target);
                            }
                        });
                    },
                    {
                        threshold: 0.12,
                        rootMargin: "0px 0px -25px 0px"
                    }
                );

                revealTargets.forEach(function (element) {
                    revealObserver.observe(element);
                });
            }

            /* SMOOTH PRESS FEEDBACK */

            document.querySelectorAll(".create-btn, .view-project").forEach(
                function (link) {
                    link.addEventListener("pointerdown", function () {
                        link.style.transition = "transform .12s ease";
                    });

                    function restoreTransition() {
                        link.style.transition = "";
                    }

                    link.addEventListener("pointerup", restoreTransition);
                    link.addEventListener("pointercancel", restoreTransition);
                    link.addEventListener("blur", restoreTransition);
                }
            );

        });
