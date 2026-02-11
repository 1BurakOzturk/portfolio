document.addEventListener("DOMContentLoaded", () => {

    // --- Mobile Menu Logic ---
    const mobileToggle = document.querySelector(".mobile-toggle");
    const mobileNav = document.querySelector(".mobile-nav");
    const mobileLinks = document.querySelectorAll(".mobile-nav a");
    const body = document.body;

    if (mobileToggle && mobileNav) {
        mobileToggle.addEventListener("click", () => {
            // Toggle Classes
            mobileNav.classList.toggle("is-open");
            mobileToggle.classList.toggle("is-active"); // For potential hamburger animation

            // Toggle body scroll
            if (mobileNav.classList.contains("is-open")) {
                body.style.overflow = "hidden";
            } else {
                body.style.overflow = "";
            }
        });

        // Close menu when a link is clicked
        mobileLinks.forEach(link => {
            link.addEventListener("click", () => {
                mobileNav.classList.remove("is-open");
                mobileToggle.classList.remove("is-active");
                body.style.overflow = "";
            });
        });
    }

});
