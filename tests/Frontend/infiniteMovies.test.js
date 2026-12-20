const test = require("node:test");
const assert = require("node:assert/strict");
const fs = require("node:fs");
const path = require("node:path");
const vm = require("node:vm");

const script = fs.readFileSync(path.join(__dirname, "..", "..", "public", "assets", "js", "infiniteMovies.js"), "utf8");

function createPage(fetch) {
    const movies = [];
    const sentinel = {};
    const status = { textContent: "" };
    const indicator = {
        dataset: { page: "1" },
        textContent: "Page 1",
        removeAttribute() {},
    };
    let next = { href: "http://localhost/home?page=2" };
    next.parentElement = { remove() { next = null; } };
    const list = { appendChild(movie) { movies.push(movie); } };
    const pagination = { querySelector() { return next; } };
    let observer;
    class IntersectionObserver {
        constructor(callback) {
            this.callback = callback;
            observer = this;
        }
        observe() {}
        unobserve() {}
        disconnect() {}
    }
    class DOMParser {
        parseFromString(text) {
            const page = JSON.parse(text);
            return {
                getElementById(id) {
                    if (id === "movie-list") {
                        return { querySelectorAll() { return page.movies; } };
                    }
                    if (id === "movie-pagination") {
                        return { querySelector() { return page.next ? { href: page.next } : null; } };
                    }
                    if (id === "movie-page-indicator") {
                        return { dataset: { page: page.number } };
                    }
                    return null;
                },
            };
        }
    }
    const elements = {
        "movie-list": list,
        "movie-pagination": pagination,
        "movie-scroll-sentinel": sentinel,
        "movie-load-status": status,
        "movie-page-indicator": indicator,
    };
    vm.runInNewContext(script, {
        window: { IntersectionObserver },
        IntersectionObserver,
        DOMParser,
        fetch,
        document: { getElementById(id) { return elements[id]; }, importNode(movie) { return movie; } },
        console: { error() {} },
    });

    return {
        movies,
        status,
        indicator,
        next() { return next; },
        trigger() { return observer.callback([{ isIntersecting: true }]); },
    };
}

test("appends successive pages and stops at the end", async () => {
    const requests = [];
    const page = createPage(async (url) => {
        requests.push(url);
        const second = url.endsWith("page=2");
        return {
            ok: true,
            text: async () => JSON.stringify({
                number: second ? "2" : "3",
                movies: [second ? "second" : "third"],
                next: second ? "http://localhost/home?page=3" : null,
            }),
        };
    });

    await page.trigger();
    await page.trigger();
    assert.deepEqual(page.movies, ["second", "third"]);
    assert.equal(requests.length, 2);
    assert.equal(page.indicator.textContent, "Pages 1-3");
    assert.equal(page.next(), null);
    assert.equal(page.status.textContent, "All movies loaded.");
});

test("preserves the next link if loading fails", async () => {
    const page = createPage(async () => ({ ok: false, status: 500 }));
    await page.trigger();
    assert.equal(page.next().href, "http://localhost/home?page=2");
    assert.match(page.status.textContent, /Select Next to try again/);
    assert.equal(page.movies.length, 0);
});

test("does not fetch the same page twice while loading", async () => {
    let resolveFetch;
    let requests = 0;
    const page = createPage(() => {
        requests++;
        return new Promise((resolve) => { resolveFetch = resolve; });
    });

    const first = page.trigger();
    await page.trigger();
    assert.equal(requests, 1);
    resolveFetch({ ok: true, text: async () => JSON.stringify({ number: "2", movies: [], next: null }) });
    await first;
});
