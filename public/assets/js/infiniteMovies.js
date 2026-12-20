(function () {
    const list = document.getElementById("movie-list");
    const pagination = document.getElementById("movie-pagination");
    const sentinel = document.getElementById("movie-scroll-sentinel");
    const status = document.getElementById("movie-load-status");
    const indicator = document.getElementById("movie-page-indicator");

    if (!list || !pagination || !sentinel || !status || !indicator || !("IntersectionObserver" in window)) {
        return;
    }

    const firstPage = indicator.dataset.page;
    let loading = false;
    const observer = new IntersectionObserver(async function (entries) {
        if (loading || !entries.some(function (entry) { return entry.isIntersecting; })) {
            return;
        }

        const next = pagination.querySelector('a[rel="next"]');
        if (!next) {
            observer.disconnect();
            return;
        }

        loading = true;
        observer.unobserve(sentinel);
        status.textContent = "Loading more movies...";

        try {
            const response = await fetch(next.href, { credentials: "same-origin" });
            if (!response.ok) {
                throw new Error("Movie page request failed: " + response.status);
            }

            const page = new DOMParser().parseFromString(await response.text(), "text/html");
            const nextList = page.getElementById("movie-list");
            const nextPagination = page.getElementById("movie-pagination");
            const nextIndicator = page.getElementById("movie-page-indicator");
            if (!nextList || !nextPagination || !nextIndicator) {
                throw new Error("Movie page response was invalid.");
            }

            nextList.querySelectorAll(".movies").forEach(function (movie) {
                list.appendChild(document.importNode(movie, true));
            });

            const following = nextPagination.querySelector('a[rel="next"]');
            indicator.textContent = "Pages " + firstPage + "-" + nextIndicator.dataset.page;
            indicator.removeAttribute("aria-current");
            if (following) {
                next.href = following.href;
                status.textContent = "";
                observer.observe(sentinel);
            } else {
                next.parentElement.remove();
                status.textContent = "All movies loaded.";
                observer.disconnect();
            }
        } catch (error) {
            console.error("Could not load more movies:", error);
            status.textContent = "Could not load more movies. Select Next to try again.";
        } finally {
            loading = false;
        }
    }, { rootMargin: "400px" });

    if (pagination.querySelector('a[rel="next"]')) {
        observer.observe(sentinel);
    }
})();
