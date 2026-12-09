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


                        /* PROJECT SORTING */

            const sortSelect = document.getElementById("projectSort");
            const projectsList = document.getElementById("projectsList");

            function compareText(a, b) {
                return (a || "").localeCompare(b || "", undefined, {
                    sensitivity: "base"
                });
            }

            /* Projects without a date always go last. */
            function compareDates(a, b, soonestFirst) {
                if (!a && !b) return 0;
                if (!a) return 1;
                if (!b) return -1;
                if (a === b) return 0;
                return (a < b ? -1 : 1) * (soonestFirst ? 1 : -1);
            }

            const sorters = {
                newest: function (a, b) {
                    return Number(b.dataset.id) - Number(a.dataset.id);
                },
                oldest: function (a, b) {
                    return Number(a.dataset.id) - Number(b.dataset.id);
                },
                "name-asc": function (a, b) {
                    return compareText(a.dataset.name, b.dataset.name);
                },
                "name-desc": function (a, b) {
                    return compareText(b.dataset.name, a.dataset.name);
                },
                "due-soonest": function (a, b) {
                    return compareDates(a.dataset.due, b.dataset.due, true);
                },
                "due-latest": function (a, b) {
                    return compareDates(a.dataset.due, b.dataset.due, false);
                },
                "progress-high": function (a, b) {
                    return Number(b.dataset.progress) - Number(a.dataset.progress);
                },
                "progress-low": function (a, b) {
                    return Number(a.dataset.progress) - Number(b.dataset.progress);
                }
            };

            function sortProjects(key) {
                const sorter = sorters[key] || sorters.newest;

                projectCards
                    .slice()
                    .sort(sorter)
                    .forEach(function (card) {
                        projectsList.appendChild(card);
                    });
            }

            if (sortSelect && projectsList) {
                let savedSort = null;

                try {
                    savedSort = localStorage.getItem("projectSort");
                } catch (error) {
                    savedSort = null;
                }

                const startSort = savedSort && sorters[savedSort] ? savedSort : "newest";

                sortSelect.value = startSort;
                sortProjects(startSort);

                sortSelect.addEventListener("change", function () {
                    sortProjects(sortSelect.value);

                    try {
                        localStorage.setItem("projectSort", sortSelect.value);
                    } catch (error) {
                        /* sorting still works if the browser blocks storage */
                    }
                });
            }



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
