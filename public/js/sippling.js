/* =========================================================
   SIPLING FRONTEND
   Mobile Menu & Frontend Interaction
========================================================= */

document.addEventListener("DOMContentLoaded", function () {

    /* =====================================================
       MOBILE MENU
    ===================================================== */

    const mobileToggle = document.getElementById("mobileToggle");
    const mobileMenu = document.getElementById("mobileMenu");

    if (mobileToggle && mobileMenu) {

        mobileToggle.addEventListener("click", function () {

            mobileMenu.classList.toggle("show");

            const isOpen = mobileMenu.classList.contains("show");

            mobileToggle.setAttribute(
                "aria-expanded",
                isOpen ? "true" : "false"
            );

            const icon = mobileToggle.querySelector("i");

            if (icon) {
                icon.classList.toggle("fa-bars", !isOpen);
                icon.classList.toggle("fa-xmark", isOpen);
            }

        });


        /* ================================================
           CLOSE MENU AFTER CLICKING LINK
        ================================================ */

        const mobileLinks = mobileMenu.querySelectorAll("a");

        mobileLinks.forEach(function (link) {

            link.addEventListener("click", function () {

                mobileMenu.classList.remove("show");

                mobileToggle.setAttribute(
                    "aria-expanded",
                    "false"
                );

                const icon = mobileToggle.querySelector("i");

                if (icon) {
                    icon.classList.remove("fa-xmark");
                    icon.classList.add("fa-bars");
                }

            });

        });


        /* ================================================
           CLOSE MENU WHEN CLICKING OUTSIDE
        ================================================ */

        document.addEventListener("click", function (event) {

            const clickedInsideMenu =
                mobileMenu.contains(event.target);

            const clickedToggle =
                mobileToggle.contains(event.target);

            if (
                !clickedInsideMenu &&
                !clickedToggle &&
                mobileMenu.classList.contains("show")
            ) {

                mobileMenu.classList.remove("show");

                mobileToggle.setAttribute(
                    "aria-expanded",
                    "false"
                );

                const icon = mobileToggle.querySelector("i");

                if (icon) {
                    icon.classList.remove("fa-xmark");
                    icon.classList.add("fa-bars");
                }

            }

        });

    }


    /* =====================================================
       SMOOTH SCROLL
    ===================================================== */

    const anchorLinks = document.querySelectorAll(
        'a[href^="#"]'
    );

    anchorLinks.forEach(function (link) {

        link.addEventListener("click", function (event) {

            const targetId =
                link.getAttribute("href");

            if (
                !targetId ||
                targetId === "#"
            ) {
                return;
            }

            const target =
                document.querySelector(targetId);

            if (!target) {
                return;
            }

            event.preventDefault();

            const navbar =
                document.querySelector(".sipling-navbar");

            const navbarHeight =
                navbar ? navbar.offsetHeight : 0;

            const targetPosition =
                target.getBoundingClientRect().top +
                window.scrollY -
                navbarHeight;

            window.scrollTo({
                top: targetPosition,
                behavior: "smooth"
            });

        });

    });


    /* =====================================================
       CLOSE MOBILE MENU WHEN RESIZING TO DESKTOP
    ===================================================== */

    window.addEventListener("resize", function () {

        if (
            window.innerWidth > 768 &&
            mobileMenu
        ) {

            mobileMenu.classList.remove("show");

            if (mobileToggle) {

                mobileToggle.setAttribute(
                    "aria-expanded",
                    "false"
                );

                const icon =
                    mobileToggle.querySelector("i");

                if (icon) {
                    icon.classList.remove("fa-xmark");
                    icon.classList.add("fa-bars");
                }

            }

        }

    });


    /* =====================================================
       NAVBAR ACTIVE SECTION
    ===================================================== */

    const sections = document.querySelectorAll(
        "section[id]"
    );

    const desktopLinks =
        document.querySelectorAll(
            '.desktop-nav a[href^="#"]'
        );

    if (
        sections.length &&
        desktopLinks.length
    ) {

        window.addEventListener(
            "scroll",
            function () {

                let currentSection = "";

                const scrollPosition =
                    window.scrollY + 150;

                sections.forEach(function (section) {

                    const sectionTop =
                        section.offsetTop;

                    const sectionHeight =
                        section.offsetHeight;

                    if (
                        scrollPosition >= sectionTop &&
                        scrollPosition <
                            sectionTop + sectionHeight
                    ) {
                        currentSection =
                            section.getAttribute("id");
                    }

                });


                desktopLinks.forEach(function (link) {

                    link.classList.remove("active");

                    const href =
                        link.getAttribute("href");

                    if (
                        href ===
                        "#" + currentSection
                    ) {
                        link.classList.add("active");
                    }

                });

            }
        );

    }


    /* =====================================================
       ESC KEY — CLOSE MOBILE MENU
    ===================================================== */

    document.addEventListener(
        "keydown",
        function (event) {

            if (
                event.key === "Escape" &&
                mobileMenu &&
                mobileMenu.classList.contains("show")
            ) {

                mobileMenu.classList.remove("show");

                if (mobileToggle) {

                    mobileToggle.setAttribute(
                        "aria-expanded",
                        "false"
                    );

                    const icon =
                        mobileToggle.querySelector("i");

                    if (icon) {
                        icon.classList.remove("fa-xmark");
                        icon.classList.add("fa-bars");
                    }

                }

            }

        }
    );

});