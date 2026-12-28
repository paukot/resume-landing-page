const DURATION = 900;

const slowDown = (progress: number) =>
    progress >= 1 ? 1 : 1 - 2 ** (-10 * progress);

/**
 * Click handler for links to a section of the page. The browser makes the jump itself, so focus and history
 * stay native, and the distance is then replayed with a fast start and a slow end.
 */
export const easedJump = (event: MouseEvent) => {
    const link = (event.target as Element).closest('a[href^="#"]');
    const opensElsewhere =
        event.ctrlKey || event.metaKey || event.shiftKey || event.altKey;

    if (
        !link ||
        opensElsewhere ||
        window.matchMedia('(prefers-reduced-motion: reduce)').matches
    ) {
        return;
    }

    const start = window.scrollY;

    requestAnimationFrame((startedAt) => {
        const distance = window.scrollY - start;
        const interrupted = new AbortController();

        for (const type of ['wheel', 'touchstart', 'keydown', 'pointerdown']) {
            window.addEventListener(type, () => interrupted.abort(), {
                passive: true,
                signal: interrupted.signal,
            });
        }

        const step = (now: number) => {
            if (interrupted.signal.aborted) {
                return;
            }

            const progress = Math.min((now - startedAt) / DURATION, 1);
            window.scrollTo(0, start + distance * slowDown(progress));

            if (progress < 1) {
                requestAnimationFrame(step);
            } else {
                interrupted.abort();
            }
        };

        step(startedAt);
    });
};
