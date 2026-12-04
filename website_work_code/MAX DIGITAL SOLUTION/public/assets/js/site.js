(() => {
    document.documentElement.classList.add("js-enabled");

    const themeToggle = document.querySelector("[data-theme-toggle]");
    const themeColorMeta = document.querySelector('meta[name="theme-color"]');

    const setTheme = (theme) => {
        const isBrandTheme = theme !== "monochrome";
        document.documentElement.dataset.theme = isBrandTheme ? "brand" : "monochrome";

        if (themeToggle instanceof HTMLButtonElement) {
            themeToggle.setAttribute("aria-pressed", String(isBrandTheme));
            themeToggle.setAttribute(
                "aria-label",
                isBrandTheme ? "Switch to monochrome theme" : "Switch to logo colors"
            );
        }

        if (themeColorMeta instanceof HTMLMetaElement) {
            themeColorMeta.content = isBrandTheme ? "#f5f7ff" : "#f7f6f2";
        }
    };

    setTheme(document.documentElement.dataset.theme);

    if (themeToggle instanceof HTMLButtonElement) {
        themeToggle.addEventListener("click", () => {
            const nextTheme = document.documentElement.dataset.theme === "monochrome"
                ? "brand"
                : "monochrome";
            setTheme(nextTheme);

            try {
                localStorage.setItem("mds-color-theme", nextTheme);
            } catch (error) {
                if (!(error instanceof DOMException) || error.name !== "SecurityError") {
                    throw error;
                }
                console.warn("Theme preference could not be saved in this browser.");
            }
        });
    }

    const motionPreference = window.matchMedia("(prefers-reduced-motion: reduce)");
    const canObserveMotion = !motionPreference.matches
        && typeof IntersectionObserver === "function";

    if (canObserveMotion) {
        document.querySelectorAll("[data-motion-text]").forEach((heading) => {
            if (
                !(heading instanceof HTMLHeadingElement)
                || !heading.hasAttribute("aria-label")
                || heading.dataset.motionTextReady === "true"
            ) {
                return;
            }

            const walker = document.createTreeWalker(heading, NodeFilter.SHOW_TEXT);
            const textNodes = [];
            let textNode;
            let letterIndex = 0;

            while ((textNode = walker.nextNode())) {
                textNodes.push(textNode);
            }

            textNodes.forEach((node) => {
                const fragment = document.createDocumentFragment();
                const parts = node.textContent.match(/\s+|[^\s]+/g) || [];

                parts.forEach((part) => {
                    if (/^\s+$/.test(part)) {
                        fragment.append(document.createTextNode(part));
                        return;
                    }

                    const word = document.createElement("span");
                    word.className = "motion-word";
                    word.setAttribute("aria-hidden", "true");

                    Array.from(part).forEach((character) => {
                        const letter = document.createElement("span");
                        letter.className = "motion-letter";
                        letter.style.setProperty(
                            "--letter-order",
                            String(Math.min(letterIndex, 32))
                        );
                        letter.textContent = character;
                        word.append(letter);
                        letterIndex += 1;
                    });

                    fragment.append(word);
                });

                node.parentNode.replaceChild(fragment, node);
            });
            heading.dataset.motionTextReady = "true";
        });

        document.querySelectorAll("[data-motion-stagger]").forEach((group) => {
            if (!(group instanceof HTMLElement)) {
                return;
            }

            Array.from(group.children).forEach((item, index) => {
                if (!(item instanceof HTMLElement)) {
                    return;
                }

                item.dataset.motionReveal = "";
                item.style.setProperty(
                    "--motion-delay",
                    `${Math.min(index, 9) * 65}ms`
                );
            });
        });

        const motionTargets = document.querySelectorAll(
            "[data-motion-reveal], [data-motion-text]"
        );

        if (motionTargets.length > 0) {
            const motionObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add("is-visible");
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.12,
                rootMargin: "0px 0px -5% 0px"
            });

            motionTargets.forEach((target) => motionObserver.observe(target));
            document.documentElement.classList.add("motion-enabled");
        }
    }

    const finePointer = window.matchMedia("(hover: hover) and (pointer: fine)");
    if (!motionPreference.matches && finePointer.matches) {
        document.querySelectorAll("[data-team-spotlight]").forEach((portrait) => {
            if (!(portrait instanceof HTMLElement)) {
                return;
            }

            let pointerFrame = 0;
            let pointerX = 0.5;
            let pointerY = 0.5;

            const updatePortraitPointer = () => {
                portrait.style.setProperty("--portrait-pointer-x", `${pointerX * 100}%`);
                portrait.style.setProperty("--portrait-pointer-y", `${pointerY * 100}%`);
                portrait.style.setProperty(
                    "--portrait-parallax-x",
                    `${(pointerX - 0.5) * 4}px`
                );
                portrait.style.setProperty(
                    "--portrait-parallax-y",
                    `${(pointerY - 0.5) * 4}px`
                );
                pointerFrame = 0;
            };

            portrait.addEventListener("pointermove", (event) => {
                if (motionPreference.matches || event.pointerType !== "mouse") {
                    return;
                }

                const bounds = portrait.getBoundingClientRect();
                pointerX = Math.max(0, Math.min(1, (event.clientX - bounds.left) / bounds.width));
                pointerY = Math.max(0, Math.min(1, (event.clientY - bounds.top) / bounds.height));

                if (pointerFrame === 0) {
                    pointerFrame = window.requestAnimationFrame(updatePortraitPointer);
                }
            });

            portrait.addEventListener("pointerenter", () => {
                portrait.dataset.pointerActive = "true";
            });

            portrait.addEventListener("pointerleave", () => {
                portrait.dataset.pointerActive = "false";
                pointerX = 0.5;
                pointerY = 0.5;
                if (pointerFrame === 0) {
                    pointerFrame = window.requestAnimationFrame(updatePortraitPointer);
                }
            });
        });

        const heroArt = document.querySelector(".home-hero-art");
        if (heroArt instanceof HTMLElement) {
            const monogram = heroArt.querySelector(".hero-monogram");
            let pointerX = 0.5;
            let pointerY = 0.5;
            let pointerFrame = 0;

            const updateHeroPointer = () => {
                heroArt.style.setProperty("--pointer-x", `${pointerX * 100}%`);
                heroArt.style.setProperty("--pointer-y", `${pointerY * 100}%`);
                if (monogram instanceof HTMLElement) {
                    monogram.style.setProperty(
                        "--parallax-x",
                        `${(pointerX - 0.5) * 8}px`
                    );
                    monogram.style.setProperty(
                        "--parallax-y",
                        `${(pointerY - 0.5) * 8}px`
                    );
                }
                pointerFrame = 0;
            };

            heroArt.addEventListener("pointermove", (event) => {
                if (motionPreference.matches || event.pointerType !== "mouse") {
                    return;
                }

                const bounds = heroArt.getBoundingClientRect();
                pointerX = Math.max(0, Math.min(1, (event.clientX - bounds.left) / bounds.width));
                pointerY = Math.max(0, Math.min(1, (event.clientY - bounds.top) / bounds.height));

                if (pointerFrame === 0) {
                    pointerFrame = window.requestAnimationFrame(updateHeroPointer);
                }
            });

            heroArt.addEventListener("pointerenter", () => {
                heroArt.dataset.pointerActive = "true";
            });

            heroArt.addEventListener("pointerleave", () => {
                heroArt.dataset.pointerActive = "false";
                pointerX = 0.5;
                pointerY = 0.5;
                if (pointerFrame === 0) {
                    pointerFrame = window.requestAnimationFrame(updateHeroPointer);
                }
            });
        }

        const magneticButton = document.querySelector("[data-magnetic]");
        if (magneticButton instanceof HTMLElement) {
            let pointerFrame = 0;
            let offsetX = 0;
            let offsetY = 0;

            magneticButton.addEventListener("pointermove", (event) => {
                if (motionPreference.matches || event.pointerType !== "mouse") {
                    return;
                }

                const bounds = magneticButton.getBoundingClientRect();
                offsetX = ((event.clientX - bounds.left) / bounds.width - 0.5) * 8;
                offsetY = ((event.clientY - bounds.top) / bounds.height - 0.5) * 6;

                if (pointerFrame === 0) {
                    pointerFrame = window.requestAnimationFrame(() => {
                        magneticButton.style.setProperty("--magnetic-x", `${offsetX}px`);
                        magneticButton.style.setProperty("--magnetic-y", `${offsetY}px`);
                        pointerFrame = 0;
                    });
                }
            });

            magneticButton.addEventListener("pointerleave", () => {
                offsetX = 0;
                offsetY = 0;
                magneticButton.style.setProperty("--magnetic-x", "0px");
                magneticButton.style.setProperty("--magnetic-y", "0px");
            });
        }
    }

    const menuButton = document.querySelector(".menu-toggle");
    const navigation = document.querySelector("#primary-navigation");

    if (!(menuButton instanceof HTMLButtonElement) || !(navigation instanceof HTMLElement)) {
        return;
    }

    const closeMenu = () => {
        menuButton.setAttribute("aria-expanded", "false");
        menuButton.setAttribute("aria-label", "Open navigation");
        navigation.classList.remove("is-open");
    };

    menuButton.addEventListener("click", () => {
        const isExpanded = menuButton.getAttribute("aria-expanded") === "true";
        menuButton.setAttribute("aria-expanded", String(!isExpanded));
        menuButton.setAttribute("aria-label", isExpanded ? "Open navigation" : "Close navigation");
        navigation.classList.toggle("is-open", !isExpanded);
    });

    navigation.addEventListener("click", (event) => {
        if (event.target instanceof HTMLAnchorElement) {
            closeMenu();
        }
    });

    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape") {
            closeMenu();
        }
    });

    const carousel = document.querySelector("[data-carousel]");
    if (carousel instanceof HTMLElement) {
        const slides = Array.from(carousel.querySelectorAll("[data-carousel-slide]"));
        const previous = document.querySelector("[data-carousel-prev]");
        const next = document.querySelector("[data-carousel-next]");
        const status = document.querySelector("[data-carousel-current]");
        let current = 0;
        let timerId = 0;
        let isHovered = false;
        let isFocused = false;
        let isInViewport = true;

        const showSlide = (index) => {
            current = (index + slides.length) % slides.length;
            slides.forEach((slide, slideIndex) => {
                slide.classList.toggle("is-active", slideIndex === current);
            });
            if (status) {
                status.textContent = String(current + 1);
            }
        };

        const restartTimer = () => {
            window.clearInterval(timerId);
            timerId = 0;
            if (
                motionPreference.matches
                || document.hidden
                || isHovered
                || isFocused
                || !isInViewport
            ) {
                return;
            }

            timerId = window.setInterval(() => showSlide(current + 1), 6000);
        };

        previous instanceof HTMLButtonElement && previous.addEventListener("click", () => {
            showSlide(current - 1);
            restartTimer();
        });
        next instanceof HTMLButtonElement && next.addEventListener("click", () => {
            showSlide(current + 1);
            restartTimer();
        });

        carousel.addEventListener("mouseenter", () => {
            isHovered = true;
            restartTimer();
        });
        carousel.addEventListener("mouseleave", () => {
            isHovered = false;
            restartTimer();
        });
        carousel.addEventListener("focusin", () => {
            isFocused = true;
            restartTimer();
        });
        carousel.addEventListener("focusout", (event) => {
            isFocused = event.relatedTarget instanceof Node
                && carousel.contains(event.relatedTarget);
            restartTimer();
        });
        document.addEventListener("visibilitychange", restartTimer);

        if (typeof IntersectionObserver === "function") {
            const carouselObserver = new IntersectionObserver((entries) => {
                isInViewport = entries[0].isIntersecting;
                restartTimer();
            }, { threshold: 0.05 });
            carouselObserver.observe(carousel);
            isInViewport = false;
        }

        if (typeof motionPreference.addEventListener === "function") {
            motionPreference.addEventListener("change", restartTimer);
        } else {
            motionPreference.addListener(restartTimer);
        }

        showSlide(0);
        restartTimer();
    }

    const initializeLoopingSlider = ({
        root,
        viewport,
        track,
        previous,
        next,
        currentStatus,
        totalStatus,
        slideSelector
    }) => {
        if (
            !(root instanceof HTMLElement)
            || !(viewport instanceof HTMLElement)
            || !(track instanceof HTMLElement)
            || !(previous instanceof HTMLButtonElement)
            || !(next instanceof HTMLButtonElement)
        ) {
            return;
        }

        const slides = Array.from(track.querySelectorAll(slideSelector));
        if (slides.length === 0) {
            return;
        }

        let current = 0;
        let visibleCount = 1;
        let step = 0;
        let timerId = 0;
        let transitionId = 0;
        let isAnimating = false;
        let isHovered = false;
        let isFocused = false;
        let isInViewport = false;
        let pointerStartX = null;

        const normalizedIndex = () => (current + slides.length) % slides.length;

        const updateStatus = () => {
            if (currentStatus instanceof HTMLElement) {
                currentStatus.textContent = String(normalizedIndex() + 1);
            }
            if (totalStatus instanceof HTMLElement) {
                totalStatus.textContent = String(slides.length);
            }
        };

        const setTrackPosition = (position, animate) => {
            track.style.transition = animate ? "" : "none";
            track.style.transform = `translate3d(${-step * position}px, 0, 0)`;
        };

        const configureSlider = () => {
            track.querySelectorAll("[data-loop-clone]").forEach((clone) => clone.remove());
            const gap = Number.parseFloat(window.getComputedStyle(track).columnGap) || 0;
            const slideWidth = slides[0].getBoundingClientRect().width;
            step = slideWidth + gap;
            visibleCount = Math.max(
                1,
                Math.min(
                    slides.length,
                    Math.round((viewport.clientWidth + gap) / Math.max(1, step))
                )
            );

            const makeClone = (slide) => {
                const clone = slide.cloneNode(true);
                clone.dataset.loopClone = "true";
                clone.setAttribute("aria-hidden", "true");
                clone.inert = true;
                return clone;
            };
            const before = slides.slice(-visibleCount).map(makeClone);
            const after = slides.slice(0, visibleCount).map(makeClone);
            track.prepend(...before);
            track.append(...after);
            current = normalizedIndex();
            setTrackPosition(visibleCount + current, false);
            updateStatus();
            window.requestAnimationFrame(() => {
                track.style.transition = "";
            });
        };

        const restartTimer = () => {
            window.clearInterval(timerId);
            timerId = 0;
            if (
                motionPreference.matches
                || document.hidden
                || isHovered
                || isFocused
                || !isInViewport
                || isAnimating
                || slides.length < 2
            ) {
                return;
            }

            timerId = window.setInterval(() => move(1), 5000);
        };

        const finishTransition = (id) => {
            if (id !== transitionId || !isAnimating) {
                return;
            }
            if (current >= slides.length) {
                current = 0;
                setTrackPosition(visibleCount, false);
            } else if (current < 0) {
                current = slides.length - 1;
                setTrackPosition(visibleCount + current, false);
            }

            isAnimating = false;
            previous.disabled = false;
            next.disabled = false;
            updateStatus();
            restartTimer();
        };

        const move = (direction) => {
            if (isAnimating || slides.length < 2) {
                return;
            }

            current = direction > 0
                ? (current === slides.length - 1 ? slides.length : current + 1)
                : (current === 0 ? -1 : current - 1);
            isAnimating = true;
            previous.disabled = true;
            next.disabled = true;
            updateStatus();
            const id = ++transitionId;
            setTrackPosition(visibleCount + current, true);
            window.setTimeout(
                () => finishTransition(id),
                motionPreference.matches ? 30 : 650
            );
        };

        track.addEventListener("transitionend", (event) => {
            if (event.target === track && event.propertyName === "transform") {
                finishTransition(transitionId);
            }
        });
        previous.addEventListener("click", () => move(-1));
        next.addEventListener("click", () => move(1));
        viewport.addEventListener("keydown", (event) => {
            if (event.key === "ArrowLeft" || event.key === "ArrowRight") {
                event.preventDefault();
                move(event.key === "ArrowLeft" ? -1 : 1);
            }
        });
        viewport.addEventListener("pointerdown", (event) => {
            if (event.isPrimary) {
                pointerStartX = event.clientX;
            }
        });
        viewport.addEventListener("pointerup", (event) => {
            if (pointerStartX === null) {
                return;
            }
            const distance = event.clientX - pointerStartX;
            pointerStartX = null;
            if (Math.abs(distance) >= 48) {
                move(distance < 0 ? 1 : -1);
            }
        });
        viewport.addEventListener("pointercancel", () => {
            pointerStartX = null;
        });
        root.addEventListener("mouseenter", () => {
            isHovered = true;
            restartTimer();
        });
        root.addEventListener("mouseleave", () => {
            isHovered = false;
            restartTimer();
        });
        root.addEventListener("focusin", () => {
            isFocused = true;
            restartTimer();
        });
        root.addEventListener("focusout", (event) => {
            isFocused = event.relatedTarget instanceof Node
                && root.contains(event.relatedTarget);
            restartTimer();
        });
        document.addEventListener("visibilitychange", restartTimer);
        if (typeof IntersectionObserver === "function") {
            const sliderObserver = new IntersectionObserver((entries) => {
                isInViewport = entries[0].isIntersecting;
                restartTimer();
            }, { threshold: 0.05 });
            sliderObserver.observe(viewport);
        } else {
            isInViewport = true;
        }
        if (typeof motionPreference.addEventListener === "function") {
            motionPreference.addEventListener("change", restartTimer);
        } else {
            motionPreference.addListener(restartTimer);
        }

        let resizeFrame = 0;
        window.addEventListener("resize", () => {
            if (resizeFrame) {
                window.cancelAnimationFrame(resizeFrame);
            }
            resizeFrame = window.requestAnimationFrame(() => {
                isAnimating = false;
                previous.disabled = false;
                next.disabled = false;
                configureSlider();
                restartTimer();
                resizeFrame = 0;
            });
        });

        configureSlider();
        updateStatus();
        restartTimer();
    };

    const logoSlider = document.querySelector("[data-logo-slider]");
    if (logoSlider instanceof HTMLElement) {
        initializeLoopingSlider({
            root: logoSlider,
            viewport: logoSlider.querySelector("[data-logo-viewport]"),
            track: logoSlider.querySelector("[data-logo-track]"),
            previous: logoSlider.querySelector("[data-logo-prev]"),
            next: logoSlider.querySelector("[data-logo-next]"),
            currentStatus: logoSlider.querySelector("[data-logo-current]"),
            totalStatus: logoSlider.querySelector("[data-logo-total]"),
            slideSelector: "[data-logo-slide]"
        });
    }

    const teamSlider = document.querySelector("[data-team-slider]");
    if (teamSlider instanceof HTMLElement) {
        initializeLoopingSlider({
            root: teamSlider,
            viewport: teamSlider.querySelector("[data-team-viewport]"),
            track: teamSlider.querySelector("[data-team-track]"),
            previous: teamSlider.querySelector("[data-team-prev]"),
            next: teamSlider.querySelector("[data-team-next]"),
            currentStatus: teamSlider.querySelector("[data-team-current]"),
            totalStatus: teamSlider.querySelector("[data-team-total]"),
            slideSelector: "[data-team-profile]"
        });
    }

    const inquiryForm = document.querySelector("[data-inquiry-form]");
    if (inquiryForm instanceof HTMLFormElement) {
        const steps = Array.from(inquiryForm.querySelectorAll("[data-inquiry-step]"));
        const nextButton = inquiryForm.querySelector("[data-inquiry-next]");
        const backButton = inquiryForm.querySelector("[data-inquiry-back]");
        const submitButton = inquiryForm.querySelector("[data-inquiry-submit]");
        const progress = document.querySelector("[data-inquiry-progress]");
        const error = inquiryForm.querySelector("[data-inquiry-error]");
        let currentStep = 0;

        const showStep = (index) => {
            currentStep = Math.max(0, Math.min(index, steps.length - 1));
            steps.forEach((step, stepIndex) => {
                step.classList.toggle("is-active", stepIndex === currentStep);
            });
            if (progress) {
                progress.textContent = String(currentStep + 1);
            }
            if (backButton instanceof HTMLButtonElement) {
                backButton.hidden = currentStep === 0;
            }
            if (nextButton instanceof HTMLButtonElement) {
                nextButton.hidden = currentStep === steps.length - 1;
            }
            if (submitButton instanceof HTMLButtonElement) {
                submitButton.hidden = currentStep !== steps.length - 1;
            }
            if (error) {
                error.textContent = "";
            }
        };

        if (nextButton instanceof HTMLButtonElement) {
            nextButton.addEventListener("click", () => {
                const field = steps[currentStep]?.querySelector("input, select, textarea");
                if (field instanceof HTMLInputElement || field instanceof HTMLSelectElement || field instanceof HTMLTextAreaElement) {
                    if (!field.checkValidity()) {
                        if (error) {
                            error.textContent = "Please complete this step before continuing.";
                        }
                        field.reportValidity();
                        return;
                    }
                }
                showStep(currentStep + 1);
            });
        }

        if (backButton instanceof HTMLButtonElement) {
            backButton.addEventListener("click", () => showStep(currentStep - 1));
        }

        showStep(0);
    }
})();
