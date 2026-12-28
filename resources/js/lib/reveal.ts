import type { ObjectDirective } from 'vue';

let revealsAreSkipped = false;

/** Keeps the page in place for visitors returning to it, who have already seen the pieces arrive. */
export const skipReveals = () => {
    revealsAreSkipped = true;
};

const observers = new WeakMap<HTMLElement, IntersectionObserver>();

/**
 * Brings an element in the first time it is scrolled into view. The value is its place in the queue, so
 * pieces that become visible together appear one after another.
 */
export const vReveal: ObjectDirective<HTMLElement, number | undefined> = {
    // Not `created`: Vue writes the element's own class after that hook, which would drop `reveal`.
    beforeMount(element, { value }) {
        if (
            revealsAreSkipped ||
            window.matchMedia('(prefers-reduced-motion: reduce)').matches
        ) {
            return;
        }

        element.classList.add('reveal');
        element.style.setProperty('--reveal-order', String(value ?? 0));

        const observer = new IntersectionObserver(
            ([entry]) => {
                if (entry.isIntersecting) {
                    element.classList.add('is-revealed');
                    observer.disconnect();
                }
            },
            { rootMargin: '0px 0px -10% 0px' },
        );
        observers.set(element, observer);
    },
    mounted(element) {
        observers.get(element)?.observe(element);
    },
    unmounted(element) {
        observers.get(element)?.disconnect();
    },
};
