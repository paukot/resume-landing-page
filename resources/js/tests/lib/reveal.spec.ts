import { afterEach, describe, expect, it, vi } from 'vitest';
import { mount } from '@vue/test-utils';
import { vReveal } from '@/lib/reveal';

type Report = (entries: { isIntersecting: boolean }[]) => void;

const mountPiece = () => {
    let report: Report = () => {};
    vi.stubGlobal(
        'IntersectionObserver',
        class {
            constructor(callback: Report) {
                report = callback;
            }
            observe = vi.fn();
            disconnect = vi.fn();
        },
    );
    const wrapper = mount({
        directives: { reveal: vReveal },
        template: '<p v-reveal="2" class="card">Text</p>',
    });

    return {
        wrapper,
        scrollTo: (isIntersecting: boolean) => report([{ isIntersecting }]),
    };
};

describe('vReveal', () => {
    afterEach(() => vi.unstubAllGlobals());

    it('keeps a piece hidden until it is scrolled into view', () => {
        const { wrapper, scrollTo } = mountPiece();

        scrollTo(false);
        expect(wrapper.classes()).toEqual(['card', 'reveal']);

        scrollTo(true);
        expect(wrapper.classes()).toContain('is-revealed');
    });

    it('never hides content when reduced motion is preferred', () => {
        vi.stubGlobal('matchMedia', () => ({ matches: true }));

        expect(mountPiece().wrapper.classes()).toEqual(['card']);
    });
});
