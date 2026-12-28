import { beforeEach, describe, expect, it, vi } from 'vitest';
import { mount } from '@vue/test-utils';
import LightStrands from '@/components/LightStrands.vue';

const stubBrowser = (prefersReducedMotion: boolean) => {
    const context = {
        createLinearGradient: () => ({ addColorStop: vi.fn() }),
        clearRect: vi.fn(),
        beginPath: vi.fn(),
        lineTo: vi.fn(),
        stroke: vi.fn(),
        setTransform: vi.fn(),
    };
    vi.spyOn(HTMLCanvasElement.prototype, 'getContext').mockReturnValue(
        context as never,
    );
    vi.stubGlobal('matchMedia', () => ({
        matches: prefersReducedMotion,
        addEventListener: vi.fn(),
        removeEventListener: vi.fn(),
    }));

    // Both observers report once on observe, as they do in a browser.
    class FakeObserver {
        constructor(
            private report: (entries: { isIntersecting: boolean }[]) => void,
        ) {}
        observe() {
            this.report([{ isIntersecting: true }]);
        }
        disconnect() {}
    }
    vi.stubGlobal('ResizeObserver', FakeObserver);
    vi.stubGlobal('IntersectionObserver', FakeObserver);

    const requestFrame = vi.fn(() => 1);
    vi.stubGlobal('requestAnimationFrame', requestFrame);

    return { context, requestFrame };
};

describe('LightStrands', () => {
    beforeEach(() => vi.unstubAllGlobals());

    it('animates until paused, then plays again', async () => {
        const { requestFrame } = stubBrowser(false);
        const button = mount(LightStrands).get('button');

        expect(requestFrame).toHaveBeenCalled();
        expect(button.attributes('aria-label')).toBe(
            'Pause background animation',
        );

        requestFrame.mockClear();
        await button.trigger('click');

        expect(requestFrame).not.toHaveBeenCalled();
        expect(button.attributes('aria-label')).toBe(
            'Play background animation',
        );

        await button.trigger('click');

        expect(requestFrame).toHaveBeenCalled();
    });

    it('draws a still frame when reduced motion is preferred', () => {
        const { context, requestFrame } = stubBrowser(true);
        mount(LightStrands);

        expect(context.stroke).toHaveBeenCalled();
        expect(requestFrame).not.toHaveBeenCalled();
    });
});
