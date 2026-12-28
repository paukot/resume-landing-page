import { nextTick, ref } from 'vue';
import { router } from '@inertiajs/vue3';
import { home } from '@/routes';

/** The project whose card and page are treated as one thing that grows and shrinks. */
export const activeProjectId = ref<number | null>(null);

let openedFromHome = false;
let needsScrollToCard = false;

/** Names shared by a card and its page, so the browser can morph one into the other. */
export const transitionName = (projectId: number, part: 'page' | 'image') =>
    activeProjectId.value === projectId
        ? { viewTransitionName: `project-${part}` }
        : undefined;

export const canMorph = () =>
    'startViewTransition' in document &&
    !window.matchMedia('(prefers-reduced-motion: reduce)').matches;

export const prepareOpening = (projectId: number) => {
    activeProjectId.value = projectId;
    openedFromHome = true;
};

/**
 * Goes back in history when the visitor came from the home page, so their place there and the Back button stay
 * right. Someone who opened a shared link has no such history and is taken to the project's card instead.
 */
export const closeProject = () => {
    if (!openedFromHome) {
        needsScrollToCard = true;
        router.visit(home.url(), {
            replace: true,
            preserveScroll: true,
            viewTransition: canMorph(),
        });

        return;
    }

    openedFromHome = false;

    if (!canMorph()) {
        window.history.back();

        return;
    }

    document.startViewTransition(
        () =>
            new Promise<void>((resolve) => {
                const stopListening = router.on('navigate', () => {
                    stopListening();
                    void nextTick(resolve);
                });
                window.history.back();
            }),
    );
};

/** Returns the visitor to the card they opened. Called by the card itself once it is on the page. */
export const welcomeBack = (projectId: number, card: HTMLElement) => {
    if (activeProjectId.value !== projectId) {
        return;
    }

    if (needsScrollToCard) {
        needsScrollToCard = false;
        card.scrollIntoView({ block: 'center' });
    }

    card.querySelector('a')?.focus({ preventScroll: true });
};
